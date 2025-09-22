<?php
echo "<h2>Email Log Check</h2>";

// Check for log file
$logFile = 'email_log.txt';
echo "<p><strong>Looking for log file:</strong> " . __DIR__ . "/$logFile</p>";

if (file_exists($logFile)) {
    echo "<p style='color: green;'>✅ Log file found!</p>";

    $content = file_get_contents($logFile);
    if (!empty(trim($content))) {
        echo "<h3>Email Log Contents:</h3>";
        echo "<div style='background: #f8f9fa; padding: 15px; border: 1px solid #dee2e6; border-radius: 4px; white-space: pre-wrap; font-family: monospace;'>";
        echo htmlspecialchars($content);
        echo "</div>";
    } else {
        echo "<p style='color: orange;'>⚠️ Log file exists but is empty</p>";
    }
} else {
    echo "<p style='color: red;'>❌ No log file found</p>";
    echo "<p>This means the email function might not be running at all.</p>";
}

echo "<hr>";

// Check mail function
echo "<h3>PHP Mail Function Check</h3>";
if (function_exists('mail')) {
    echo "<p style='color: green;'>✅ mail() function is available</p>";

    // Show mail configuration
    echo "<h4>PHP Mail Settings:</h4>";
    echo "<ul>";
    echo "<li><strong>sendmail_path:</strong> " . (ini_get('sendmail_path') ?: 'Not set') . "</li>";
    echo "<li><strong>SMTP:</strong> " . (ini_get('SMTP') ?: 'Not set') . "</li>";
    echo "<li><strong>smtp_port:</strong> " . (ini_get('smtp_port') ?: 'Not set') . "</li>";
    echo "</ul>";
} else {
    echo "<p style='color: red;'>❌ mail() function is NOT available</p>";
}

echo "<hr>";

// Manual test
echo "<h3>Quick Email Test</h3>";
if (isset($_GET['test'])) {
    echo "<p>Testing basic mail() function...</p>";

    $to = 'test@example.com';
    $subject = 'Test Email';
    $message = 'This is a test email';
    $headers = 'From: test@localhost.test';

    $result = mail($to, $subject, $message, $headers);

    if ($result) {
        echo "<p style='color: green;'>✅ mail() function returned TRUE</p>";
        echo "<p><em>Note: This doesn't mean the email was actually sent, just that PHP tried to send it.</em></p>";
    } else {
        echo "<p style='color: red;'>❌ mail() function returned FALSE</p>";

        $lastError = error_get_last();
        if ($lastError) {
            echo "<p><strong>Last PHP Error:</strong> " . htmlspecialchars($lastError['message']) . "</p>";
        }
    }
} else {
    echo "<p><a href='?test=1' style='background: #007cba; color: white; padding: 8px 12px; text-decoration: none; border-radius: 4px;'>Test mail() function</a></p>";
}
?>

<style>
    body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
    h2, h3, h4 { color: #333; }
    hr { margin: 20px 0; border: none; border-top: 1px solid #ddd; }
</style>
