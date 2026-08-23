<?php
/**
 * Mailer — Pure PHP SMTP & Logging Mail Engine
 * 
 * Supports:
 * - Native socket-based SMTP (TLS / SSL / Plain) configured via .env
 * - PHPMailer (if installed via composer)
 * - Development logging to storage/logs/mail.log
 */
class Mailer
{
    /**
     * Send an email.
     */
    public static function send(string $to, string $subject, string $body, ?string $toName = null): bool
    {
        $driver = config('mail.driver') ?? env('MAIL_DRIVER', 'smtp');
        $host   = config('mail.host') ?? env('MAIL_HOST', 'smtp.gmail.com');
        $user   = config('mail.username') ?? env('MAIL_USERNAME', '');
        $pass   = config('mail.password') ?? env('MAIL_PASSWORD', '');

        // If SMTP credentials are provided or driver is set to smtp, send via SMTP
        if ($driver === 'smtp' && !empty($host) && !empty($user)) {
            $sent = self::sendDirectSmtp($to, $subject, $body, $toName);
            if ($sent) {
                return true;
            }
        }

        // Fallback / Log Driver
        return self::logMail($to, $subject, $body, $toName);
    }

    /**
     * Send structured OTP Email.
     */
    public static function sendOtp(string $to, string $otp, string $name = 'Candidate'): bool
    {
        $appName = config('app.name', 'Job Portal');
        $subject = "{$otp} is your verification code for {$appName}";

        $body = "
        <div style='font-family: Arial, sans-serif; max-width: 520px; margin: 0 auto; padding: 24px; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px;'>
            <div style='text-align: center; margin-bottom: 24px;'>
                <h2 style='color: #4f46e5; margin: 0; font-size: 22px;'>{$appName}</h2>
                <p style='color: #6b7280; font-size: 13px; margin-top: 4px;'>Account Verification Code</p>
            </div>
            <p style='color: #374151; font-size: 14px;'>Hello <strong>" . htmlspecialchars($name) . "</strong>,</p>
            <p style='color: #4b5563; font-size: 14px; line-height: 1.5;'>Please use the following 6-digit verification code to complete your signup process. This code is valid for 15 minutes.</p>
            
            <div style='text-align: center; margin: 28px 0;'>
                <div style='display: inline-block; background: #f3f4f6; padding: 14px 32px; border-radius: 12px; font-size: 32px; font-weight: bold; letter-spacing: 6px; color: #111827; border: 2px dashed #6366f1;'>
                    {$otp}
                </div>
            </div>

            <p style='color: #6b7280; font-size: 12px; text-align: center;'>If you did not request this code, please ignore this email.</p>
            <div style='border-top: 1px solid #f3f4f6; margin-top: 24px; padding-top: 16px; text-align: center; color: #9ca3af; font-size: 11px;'>
                &copy; " . date('Y') . " {$appName}. All rights reserved.
            </div>
        </div>
        ";

        return self::send($to, $subject, $body, $name);
    }

    /**
     * Pure PHP Socket SMTP Client (No Composer packages needed)
     */
    public static function sendDirectSmtp(string $to, string $subject, string $body, ?string $toName = null): bool
    {
        // Try PHPMailer if present
        if (class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            try {
                $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = config('mail.host') ?? env('MAIL_HOST');
                $mail->SMTPAuth   = true;
                $mail->Username   = config('mail.username') ?? env('MAIL_USERNAME');
                $mail->Password   = config('mail.password') ?? env('MAIL_PASSWORD');
                $mail->SMTPSecure = config('mail.encryption') ?? env('MAIL_ENCRYPTION', 'tls');
                $mail->Port       = (int) (config('mail.port') ?? env('MAIL_PORT', 587));

                $fromEmail = config('mail.from_email') ?? env('MAIL_FROM_EMAIL', config('mail.username') ?? env('MAIL_USERNAME'));
                $fromName  = config('mail.from_name') ?? env('MAIL_FROM_NAME', config('app.name', 'Job Portal'));

                $mail->setFrom($fromEmail, $fromName);
                $mail->addAddress($to, $toName ?? '');
                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';
                $mail->Subject = $subject;
                $mail->Body    = $body;
                $mail->AltBody = strip_tags($body);

                $mail->send();
                return true;
            } catch (\Throwable $e) {
                error_log("PHPMailer error: " . $e->getMessage());
            }
        }

        // Native PHP Socket SMTP Implementation
        $host       = config('mail.host') ?? env('MAIL_HOST', 'smtp.gmail.com');
        $port       = (int) (config('mail.port') ?? env('MAIL_PORT', 587));
        $user       = config('mail.username') ?? env('MAIL_USERNAME', '');
        $pass       = config('mail.password') ?? env('MAIL_PASSWORD', '');
        $encryption = strtolower(config('mail.encryption') ?? env('MAIL_ENCRYPTION', 'tls'));
        $fromEmail  = config('mail.from_email') ?? env('MAIL_FROM_EMAIL', $user);
        $fromName   = config('mail.from_name') ?? env('MAIL_FROM_NAME', 'Job Portal');

        $protocol = ($encryption === 'ssl' || $port === 465) ? 'ssl://' : '';
        $socket = @fsockopen($protocol . $host, $port, $errno, $errstr, 10);
        if (!$socket) {
            error_log("SMTP connection failed to {$host}:{$port} - {$errstr} ({$errno})");
            return false;
        }

        $read = function() use ($socket) {
            $data = '';
            while ($str = fgets($socket, 515)) {
                $data .= $str;
                if (substr($str, 3, 1) === ' ') break;
            }
            return $data;
        };

        $write = function(string $cmd) use ($socket, $read) {
            fputs($socket, $cmd . "\r\n");
            return $read();
        };

        $read(); // Initial greeting

        $write("EHLO " . gethostname());

        if ($encryption === 'tls' || $port === 587) {
            $write("STARTTLS");
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($socket);
                return false;
            }
            $write("EHLO " . gethostname());
        }

        $write("AUTH LOGIN");
        $write(base64_encode($user));
        $res = $write(base64_encode($pass));

        if (strpos($res, '235') === false && strpos($res, '250') === false) {
            error_log("SMTP Authentication failed: " . $res);
            fclose($socket);
            return false;
        }

        $write("MAIL FROM: <{$fromEmail}>");
        $write("RCPT TO: <{$to}>");
        $write("DATA");

        $headers = [
            "MIME-Version: 1.0",
            "Content-type: text/html; charset=UTF-8",
            "From: {$fromName} <{$fromEmail}>",
            "To: " . ($toName ? "{$toName} <{$to}>" : $to),
            "Subject: {$subject}",
            "Date: " . date('r'),
        ];

        $payload = implode("\r\n", $headers) . "\r\n\r\n" . $body . "\r\n.";
        $write($payload);
        $write("QUIT");
        fclose($socket);

        return true;
    }

    /**
     * Log email entry for development / debug fallback.
     */
    private static function logMail(string $to, string $subject, string $body, ?string $toName): bool
    {
        $logDir  = BASE_PATH . '/storage/logs';
        $logFile = $logDir . '/mail.log';

        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }

        $entry = str_repeat('=', 60) . "\n"
               . "Date:    " . date('Y-m-d H:i:s') . "\n"
               . "To:      " . ($toName ? "{$toName} <{$to}>" : $to) . "\n"
               . "Subject: {$subject}\n"
               . str_repeat('-', 60) . "\n"
               . strip_tags($body) . "\n"
               . str_repeat('=', 60) . "\n\n";

        return (bool) @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }
}
