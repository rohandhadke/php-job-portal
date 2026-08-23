<?php
/**
 * OtpController — Handles Mobile & Email OTP Verification
 */
class OtpController
{
    /**
     * GET /verify-otp — Verification Center
     */
    public function show(): void
    {
        Middleware::handle(['auth']);

        $user = db()->fetch("SELECT * FROM users WHERE id = ?", [Auth::id()]);
        
        view('auth/verify_otp', [
            'pageTitle' => 'Account Verification — Email & Mobile',
            'user'      => $user,
        ]);
    }

    /**
     * POST /verify-otp/send — Dispatch OTP for email or phone
     */
    public function send(): void
    {
        Middleware::handle(['auth']);

        $type   = $_POST['type'] ?? 'email';
        $target = trim($_POST['target'] ?? '');

        if ($type === 'email') {
            $target = $target ?: Auth::user()['email'];
        } elseif ($type === 'phone') {
            if (empty($target)) {
                $target = Auth::user()['phone'] ?? '';
            }
            if (empty($target)) {
                if (isAjax()) { jsonResponse(['success' => false, 'message' => 'Please provide a valid 10-digit mobile number.'], 422); }
                flash('error', 'Please provide a valid mobile number.');
                redirect('/verify-otp');
            }
        }

        $result = OtpService::sendOtp(Auth::id(), $type, $target);

        if (isAjax()) {
            jsonResponse([
                'success' => true,
                'message' => $result['message'],
                'dev_otp' => $result['otp'], // Provided for seamless local testing
            ]);
        }

        flash('success', $result['message'] . " (Test Code: {$result['otp']})");
        redirect('/verify-otp');
    }

    /**
     * POST /verify-otp/check — Validate submitted code
     */
    public function check(): void
    {
        Middleware::handle(['auth']);

        $type   = $_POST['type'] ?? 'email';
        $code   = trim($_POST['otp_code'] ?? '');
        $target = trim($_POST['target'] ?? '');

        if ($type === 'email') {
            $target = $target ?: Auth::user()['email'];
        } elseif ($type === 'phone') {
            $target = $target ?: (Auth::user()['phone'] ?? '');
        }

        if (empty($code) || empty($target)) {
            if (isAjax()) { jsonResponse(['success' => false, 'message' => 'Verification code cannot be empty.'], 422); }
            flash('error', 'Verification code cannot be empty.');
            redirect('/verify-otp');
        }

        $isValid = OtpService::verifyOtp($target, $code, $type);

        if (!$isValid) {
            if (isAjax()) { jsonResponse(['success' => false, 'message' => 'Invalid or expired verification code.'], 422); }
            flash('error', 'Invalid or expired verification code.');
            redirect('/verify-otp');
        }

        // Refresh user in session
        $updatedUser = db()->fetch("SELECT * FROM users WHERE id = ?", [Auth::id()]);
        $_SESSION['user'] = $updatedUser;

        if (isAjax()) {
            jsonResponse([
                'success' => true,
                'message' => ucfirst($type) . ' successfully verified!',
            ]);
        }

        flash('success', ucfirst($type) . ' successfully verified!');
        redirect('/verify-otp');
    }
}
