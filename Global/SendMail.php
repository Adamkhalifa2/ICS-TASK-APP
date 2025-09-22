<?php
// Always include config first
require_once __DIR__ . '/../conf.php';

// PHPMailer namespace imports
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

// Check if PHPMailer is available
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
    define('USE_PHPMAILER', true);
} else {
    define('USE_PHPMAILER', false);
}

class SendMail {
    public function Send_Mail($conf, $mailCnt) {
        // Create an instance; passing `true` enables exceptions
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->SMTPDebug = SMTP::DEBUG_OFF;                     // Disable debug output for production
            $mail->isSMTP();                                        // Send using SMTP
            $mail->Host       = $conf['smtp_host'];                 // Set the SMTP server to send through
            $mail->SMTPAuth   = true;                               // Enable SMTP authentication
            $mail->Username   = $conf['smtp_user'];                 // SMTP username
            $mail->Password   = $conf['smtp_pass'];                 // SMTP password
            $mail->SMTPSecure = $conf['smtp_secure'];              // Enable implicit TLS encryption
            $mail->Port       = $conf['smtp_port'];                 // TCP port to connect to

            // Recipients
            $mail->setFrom($mailCnt['mail_from'], $mailCnt['name_from']);
            $mail->addAddress($mailCnt['mail_to'], $mailCnt['name_to']);     // Add a recipient

            // Content
            $mail->isHTML(true);                                    // Set email format to HTML
            $mail->Subject = $mailCnt['subject'];
            $mail->Body    = $mailCnt['body'];

            if (isset($mailCnt['alt_body'])) {
                $mail->AltBody = $mailCnt['alt_body'];
            }

            $mail->send();
            logEmail($mailCnt['mail_to'], $mailCnt['subject'], "SUCCESS - Mail sent successfully");
            return true;

        } catch (Exception $e) {
            $errorMsg = "Mailer Error: {$mail->ErrorInfo}";
            logEmail($mailCnt['mail_to'], $mailCnt['subject'], "ERROR - $errorMsg");
            return false;
        }
    }
}

/**
 * Send welcome email to a new user - Updated to use SendMail class
 */
function sendWelcomeEmail($name, $email) {
    global $conf;

    $subject = "Welcome to {$conf['site_name']}! Account Verification";
    $greeting = !empty($name) ? "Hello " . htmlspecialchars($name) : "Hello";

    // HTML body
    $htmlBody = "
    <html>
    <body style='font-family: Arial, sans-serif; line-height: 1.6; color: #333;'>
        <div style='max-width: 600px; margin: 0 auto; padding: 20px;'>
            <h2 style='color: #007cba;'>{$greeting},</h2>
            <p>Welcome to <strong>{$conf['site_name']}</strong>!</p>
            <p>Your account has been successfully created. Thank you for registering with us.</p>
            <div style='background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                <p><strong>What's next?</strong></p>
                <ul>
                    <li>Your account is now active</li>
                    <li>You can start using our services</li>
                    <li>Check back regularly for updates</li>
                </ul>
            </div>
            <p>If you have any questions, feel free to contact us.</p>
            <hr style='border: 1px solid #eee; margin: 30px 0;'>
            <p style='color: #666; font-size: 14px;'>
                Best regards,<br>
                <strong>{$conf['site_name']} Team</strong><br>
                {$conf['site_email']}
            </p>
        </div>
    </body>
    </html>
    ";

    $textBody = "{$greeting},\n\nWelcome to {$conf['site_name']}!\n\nYour account has been successfully created. Thank you for registering with us.\n\nBest regards,\n{$conf['site_name']} Team";

    // Prepare mail content array
    $mailContent = [
        'mail_from' => $conf['smtp_user'],
        'name_from' => $conf['site_name'],
        'mail_to' => $email,
        'name_to' => $name,
        'subject' => $subject,
        'body' => $htmlBody,
        'alt_body' => $textBody
    ];

    // Log attempt
    logEmail($email, $subject, "ATTEMPTING: SendMail class");

    if (USE_PHPMAILER && $conf['mail_type'] === 'smtp') {
        $sendMail = new SendMail();
        return $sendMail->Send_Mail($conf, $mailContent);
    } else {
        return sendEmailBasic($email, $subject, $htmlBody);
    }
}

/**
 * Fallback email with mail() function
 */
function sendEmailBasic($toEmail, $subject, $htmlBody) {
    global $conf;

    if (!function_exists('mail')) {
        logEmail($toEmail, $subject, "ERROR - mail() function not available");
        return false;
    }

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: {$conf['site_name']} <{$conf['smtp_user']}>\r\n";
    $headers .= "Reply-To: {$conf['smtp_user']}\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    $result = mail($toEmail, $subject, $htmlBody, $headers);

    if ($result) {
        logEmail($toEmail, $subject, "SUCCESS - Basic mail() sent");
        return true;
    } else {
        $lastError = error_get_last();
        $errorMsg = $lastError ? $lastError['message'] : 'Unknown error';
        logEmail($toEmail, $subject, "ERROR - Basic mail() failed: $errorMsg");
        return false;
    }
}

/**
 * Enhanced logging function
 */
function logEmail($email, $subject, $status) {
    $logFile = __DIR__ . '/email_log.txt';
    $timestamp = date('Y-m-d H:i:s');
    $logContent = "[$timestamp] TO: $email | SUBJECT: $subject | STATUS: $status\n";

    if (!file_exists($logFile)) {
        touch($logFile);
    }

    file_put_contents($logFile, $logContent, FILE_APPEND | LOCK_EX);
}

/**
 * Test email configuration
 */
function testEmailConfig() {
    global $conf;

    $issues = [];

    if (empty($conf['smtp_host'])) $issues[] = "smtp_host is empty";
    if (empty($conf['smtp_user'])) $issues[] = "smtp_user is empty";
    if (empty($conf['smtp_pass'])) $issues[] = "smtp_pass is empty";

    if (!empty($issues)) {
        logEmail('CONFIG_TEST', 'Configuration Check', "ERRORS: " . implode(', ', $issues));
        return false;
    }

    logEmail('CONFIG_TEST', 'Configuration Check', "All required fields present");
    return true;
}

/**
 * Quick test function using the SendMail class
 */
function testSendMail($testEmail = null) {
    global $conf;

    $testEmail = $testEmail ?: $conf['smtp_user'];

    $mailContent = [
        'mail_from' => $conf['smtp_user'],
        'name_from' => $conf['site_name'],
        'mail_to' => $testEmail,
        'name_to' => 'Test User',
        'subject' => 'Test Email from ' . $conf['site_name'],
        'body' => '<h2>Test Email</h2><p>This is a test email sent from your ICS Task App!</p><p>If you receive this, your email configuration is working correctly.</p>',
        'alt_body' => 'Test Email - This is a test email sent from your ICS Task App!'
    ];

    $sendMail = new SendMail();
    return $sendMail->Send_Mail($conf, $mailContent);
}
?>
