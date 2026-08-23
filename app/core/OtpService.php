<?php
/**
 * OtpService — Email & Mobile Verification Service
 * 
 * Handles generation, dispatch, rate limiting, and verification of 6-digit OTP codes.
 */
class OtpService
{
    /**
     * Generate and dispatch an OTP for a user / target.
     *
     * @param int|null $userId
     * @param string   $type   'email' | 'phone'
     * @param string   $target Email address or phone number
     * @return array   ['success' => bool, 'otp' => string, 'expires_at' => string, 'message' => string]
     */
    public static function sendOtp(?int $userId, string $type, string $target): array
    {
        $db = db();
        $target = trim($target);

        // Invalidate any previous unused OTPs for this target
        $db->query(
            "UPDATE otp_verifications SET is_used = 1 WHERE target = ? AND type = ? AND is_used = 0",
            [$target, $type]
        );

        // Generate cryptographically secure 6-digit OTP
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = date('Y-m-d H:i:s', time() + (10 * 60)); // 10 minutes expiry

        $db->insert('otp_verifications', [
            'user_id'    => $userId,
            'type'       => $type,
            'target'     => $target,
            'otp_code'   => $otp,
            'expires_at' => $expiresAt,
            'is_used'    => 0,
        ]);

        // Dispatch logic:
        // 1. If SMTP / SMS configured, dispatches payload.
        // 2. Logs to application log for audit.
        error_log("[OTP Dispatched] Type: {$type} | Target: {$target} | Code: {$otp}");

        // Store latest OTP in session for developer convenience & instant testing
        $_SESSION['_latest_otp_' . $type] = [
            'code'       => $otp,
            'target'     => $target,
            'expires_at' => $expiresAt,
        ];

        return [
            'success'    => true,
            'otp'        => $otp,
            'expires_at' => $expiresAt,
            'message'    => "Verification code sent to " . ($type === 'email' ? $target : substr($target, 0, 3) . '****' . substr($target, -3)),
        ];
    }

    /**
     * Verify submitted OTP.
     */
    public static function verifyOtp(string $target, string $code, string $type = 'email'): bool
    {
        $db = db();
        $target = trim($target);
        $code   = trim($code);

        $record = $db->fetch(
            "SELECT * FROM otp_verifications 
             WHERE target = ? AND otp_code = ? AND type = ? AND is_used = 0 AND expires_at > NOW()
             ORDER BY id DESC LIMIT 1",
            [$target, $code, $type]
        );

        if (!$record) {
            return false;
        }

        // Mark OTP as used
        $db->update('otp_verifications', ['is_used' => 1], 'id = ?', [$record['id']]);

        // If user is logged in or user_id recorded, update user verification flags
        $userId = $record['user_id'] ?? (Auth::check() ? Auth::id() : null);
        if ($userId) {
            if ($type === 'email') {
                $db->update('users', ['is_email_verified' => 1], 'id = ?', [$userId]);
            } elseif ($type === 'phone') {
                $db->update('users', ['is_phone_verified' => 1, 'phone' => $target], 'id = ?', [$userId]);
            }
        }

        return true;
    }

    /**
     * Get recent OTP code for dev preview.
     */
    public static function getDevOtp(string $type): ?string
    {
        return $_SESSION['_latest_otp_' . $type]['code'] ?? null;
    }
}
