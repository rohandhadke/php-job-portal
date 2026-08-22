<?php
/**
 * Mailer — Email Sending Abstraction
 * 
 * In development: writes to storage/logs/mail.log instead of actually sending.
 * In production: uses PHPMailer (Composer dependency) over SMTP.
 *
 * Usage:
 *   Mailer::send('user@example.com', 'Welcome!', '<p>Hello</p>');
 *   Mailer::send('user@example.com', 'Subject', $htmlBody, 'User Name');
 */
class Mailer
{
    /**
     * Send an email.
     *
     * @param string      $to        Recipient email address
     * @param string      $subject   Email subject
     * @param string      $body      HTML body content
     * @param string|null $toName    Recipient display name (optional)
     * @return bool                  True if sent/logged successfully
     */
    public static function send(string $to, string $subject, string $body, ?string $toName = null): bool
    {
        $driver = config('mail.driver') ?? 'log';

        if ($driver === 'log' || config('app.env') === 'development') {
            return self::logMail($to, $subject, $body, $toName);
        }

        return self::sendSmtp($to, $subject, $body, $toName);
    }

    /**
     * Log the email to a file instead of sending it (development mode).
     */
    private static function logMail(string $to, string $subject, string $body, ?string $toName): bool
    {
        $logDir  = BASE_PATH . '/storage/logs';
        $logFile = $logDir . '/mail.log';

        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $entry = str_repeat('=', 60) . "\n"
               . "Date:    " . date('Y-m-d H:i:s') . "\n"
               . "To:      " . ($toName ? "{$toName} <{$to}>" : $to) . "\n"
               . "From:    " . config('mail.from_name') . " <" . config('mail.from_email') . ">\n"
               . "Subject: {$subject}\n"
               . str_repeat('-', 60) . "\n"
               . strip_tags($body) . "\n"
               . str_repeat('=', 60) . "\n\n";

        return (bool) file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }

    /**
     * Send via SMTP using PHPMailer.
     * Requires: composer require phpmailer/phpmailer
     */
    private static function sendSmtp(string $to, string $subject, string $body, ?string $toName): bool
    {
        // Check if PHPMailer is available
        if (!class_exists('PHPMailer\\PHPMailer\\PHPMailer')) {
            error_log('Mailer: PHPMailer not installed. Falling back to log driver.');
            return self::logMail($to, $subject, $body, $toName);
        }

        try {
            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);

            // SMTP configuration
            $mail->isSMTP();
            $mail->Host       = config('mail.host');
            $mail->SMTPAuth   = true;
            $mail->Username   = config('mail.username');
            $mail->Password   = config('mail.password');
            $mail->SMTPSecure = config('mail.encryption');
            $mail->Port       = config('mail.port');

            // Sender
            $mail->setFrom(config('mail.from_email'), config('mail.from_name'));

            // Recipient
            $mail->addAddress($to, $toName ?? '');

            // Content
            $mail->isHTML(true);
            $mail->CharSet = 'UTF-8';
            $mail->Subject = $subject;
            $mail->Body    = $body;
            $mail->AltBody = strip_tags($body);

            $mail->send();
            return true;
        } catch (\Exception $e) {
            error_log("Mailer error: " . $e->getMessage());
            return false;
        }
    }

    // ─── Convenience Methods ────────────────────────────────

    /**
     * Send a notification email to a user.
     */
    public static function sendNotification(string $to, string $title, string $message, ?string $toName = null): bool
    {
        $appName = config('app.name');
        $body    = self::wrapInTemplate($title, $message);
        return self::send($to, "[{$appName}] {$title}", $body, $toName);
    }

    /**
     * Send a contact form notification to the admin.
     */
    public static function sendContactNotification(string $name, string $email, string $subject, string $message): bool
    {
        $adminEmail = config('mail.from_email');
        $body = self::wrapInTemplate(
            "New Contact Form Submission",
            "<p><strong>From:</strong> {$name} ({$email})</p>"
            . "<p><strong>Subject:</strong> {$subject}</p>"
            . "<hr>"
            . "<p>{$message}</p>"
        );
        return self::send($adminEmail, "Contact Form: {$subject}", $body);
    }

    /**
     * Wrap content in a basic HTML email template.
     */
    private static function wrapInTemplate(string $title, string $content): string
    {
        $appName = e(config('app.name'));
        return <<<HTML
<!DOCTYPE html>
<html>
<head><meta charset="UTF-8"></head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 20px 30px; border-radius: 8px 8px 0 0;">
        <h1 style="color: white; margin: 0; font-size: 20px;">{$appName}</h1>
    </div>
    <div style="background: #ffffff; padding: 30px; border: 1px solid #e2e8f0; border-top: none; border-radius: 0 0 8px 8px;">
        <h2 style="margin-top: 0; color: #1a202c;">{$title}</h2>
        {$content}
    </div>
    <p style="text-align: center; color: #a0aec0; font-size: 12px; margin-top: 20px;">
        &copy; {$appName} &mdash; This is an automated message.
    </p>
</body>
</html>
HTML;
    }
}
