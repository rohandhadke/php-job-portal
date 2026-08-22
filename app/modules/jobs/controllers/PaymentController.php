<?php
/**
 * PaymentController — Razorpay integration for job listing plans
 * 
 * Flow (Section 6):
 * 1. Employer selects a plan → POST /payment/create-order
 * 2. Server creates Razorpay order, returns order_id to JS
 * 3. JS opens Razorpay checkout modal
 * 4. On success → POST /payment/verify (validates signature server-side)
 * 5. On webhook → POST /webhook/razorpay (backup verification)
 */
class PaymentController
{
    /**
     * POST /payment/create-order — Create a Razorpay order
     * 
     * Expects: plan_id in POST
     * Returns: JSON with order_id, amount, key
     */
    public function createOrder(): void
    {
        $planId = (int) ($_POST['plan_id'] ?? 0);

        $plan = db()->fetch(
            "SELECT * FROM job_listing_plans WHERE id = ? AND is_active = 1",
            [$planId]
        );

        if (!$plan) {
            jsonResponse(['error' => 'Plan not found or inactive.'], 400);
        }

        // Price-lock: use the price FROM THE DATABASE, never from the client
        $amountInPaise = (int) ($plan['price'] * 100);

        $razorpayKey    = config('razorpay.key_id');
        $razorpaySecret = config('razorpay.key_secret');

        // Create order via Razorpay API
        $orderData = json_encode([
            'amount'   => $amountInPaise,
            'currency' => 'INR',
            'receipt'  => 'plan_' . $planId . '_' . Auth::id() . '_' . time(),
            'notes'    => [
                'plan_id'     => $planId,
                'employer_id' => Auth::id(),
                'plan_name'   => $plan['name'],
            ],
        ]);

        $ch = curl_init('https://api.razorpay.com/v1/orders');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $orderData,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_USERPWD        => "{$razorpayKey}:{$razorpaySecret}",
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            error_log("Razorpay order creation failed: {$response}");
            jsonResponse(['error' => 'Payment gateway error. Please try again.'], 500);
        }

        $order = json_decode($response, true);

        // Store pending payment record
        db()->insert('payments', [
            'employer_id'    => Auth::id(),
            'plan_id'        => $planId,
            'razorpay_order_id' => $order['id'],
            'amount'         => $plan['price'],
            'currency'       => 'INR',
            'status'         => 'created',
        ]);

        jsonResponse([
            'order_id' => $order['id'],
            'amount'   => $amountInPaise,
            'currency' => 'INR',
            'key'      => $razorpayKey,
            'name'     => config('app.name'),
            'description' => $plan['name'] . ' — ' . $plan['max_job_posts'] . ' Job Posts',
        ]);
    }

    /**
     * POST /payment/verify — Verify Razorpay payment signature (client-side callback)
     * 
     * Expects: razorpay_order_id, razorpay_payment_id, razorpay_signature
     */
    public function verify(): void
    {
        $orderId   = $_POST['razorpay_order_id'] ?? '';
        $paymentId = $_POST['razorpay_payment_id'] ?? '';
        $signature = $_POST['razorpay_signature'] ?? '';

        if (empty($orderId) || empty($paymentId) || empty($signature)) {
            jsonResponse(['error' => 'Missing payment data.'], 400);
        }

        // Verify signature
        $secret   = config('razorpay.key_secret');
        $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $secret);

        if (!hash_equals($expected, $signature)) {
            error_log("Razorpay signature mismatch: order={$orderId}");
            jsonResponse(['error' => 'Payment verification failed.'], 400);
        }

        // Signature valid — activate the plan
        $this->activatePlan($orderId, $paymentId);

        jsonResponse(['success' => true, 'message' => 'Payment verified. Your plan is now active!']);
    }

    /**
     * POST /webhook/razorpay — Razorpay webhook (backup verification)
     * 
     * No CSRF (server-to-server). Validates via webhook secret signature.
     */
    public function webhook(): void
    {
        $payload = file_get_contents('php://input');
        $webhookSecret = config('razorpay.webhook_secret');

        // Verify webhook signature
        $expectedSignature = hash_hmac('sha256', $payload, $webhookSecret);
        $actualSignature   = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

        if (!hash_equals($expectedSignature, $actualSignature)) {
            http_response_code(400);
            echo 'Invalid signature';
            exit;
        }

        $event = json_decode($payload, true);

        if (($event['event'] ?? '') === 'payment.captured') {
            $payment = $event['payload']['payment']['entity'] ?? [];
            $orderId = $payment['order_id'] ?? '';
            $paymentId = $payment['id'] ?? '';

            if ($orderId && $paymentId) {
                $this->activatePlan($orderId, $paymentId);
            }
        }

        http_response_code(200);
        echo 'OK';
        exit;
    }

    /**
     * Activate a purchased plan after successful payment.
     * Idempotent — safe to call multiple times for the same order.
     */
    private function activatePlan(string $orderId, string $paymentId): void
    {
        $db = db();

        // Find the payment record
        $payment = $db->fetch(
            "SELECT * FROM payments WHERE razorpay_order_id = ?",
            [$orderId]
        );

        if (!$payment || $payment['status'] === 'paid') {
            return; // Already processed or not found
        }

        // Get the plan details
        $plan = $db->fetch(
            "SELECT * FROM job_listing_plans WHERE id = ?",
            [$payment['plan_id']]
        );

        if (!$plan) {
            error_log("Plan not found for payment: order={$orderId}");
            return;
        }

        $db->beginTransaction();

        try {
            // Update payment status
            $db->update('payments', [
                'razorpay_payment_id' => $paymentId,
                'status'              => 'paid',
                'paid_at'             => date('Y-m-d H:i:s'),
            ], 'id = ?', [$payment['id']]);

            // Create purchased plan record
            $db->insert('purchased_plans', [
                'employer_id'    => $payment['employer_id'],
                'plan_id'        => $payment['plan_id'],
                'payment_id'     => $payment['id'],
                'remaining_posts' => $plan['max_job_posts'],
                'status'         => 'active',
                'purchased_at'   => date('Y-m-d H:i:s'),
            ]);

            $db->commit();

            // Notify employer
            NotificationService::notify(
                $payment['employer_id'],
                'Plan Activated',
                "Your {$plan['name']} plan is now active! You have {$plan['max_job_posts']} job posts available.",
                '/employer/jobs/create'
            );

        } catch (Throwable $e) {
            $db->rollBack();
            error_log("Plan activation error: " . $e->getMessage());
        }
    }
}
