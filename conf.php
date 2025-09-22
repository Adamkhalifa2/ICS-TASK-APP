<?php
// Gmail App Password - Your actual app password
$appPassword = 'zdnnbmcmgqgrdyyd';  // Removed spaces - this is correct format

// Site timezone
$conf['site_timezone'] = 'AFRICA/NAIROBI';

// Site information
$conf['site_name'] = 'ICS 2.2 Task App';
$conf['site_url'] = 'http://localhost/ics-task-app/';
$conf['site_email'] = 'Ndiemaadam@gmail.com';

// Site language
$conf['site_lang'] = 'en';

// Database Constants
$conf['DB_TYPE'] = 'mysqli';
$conf['DB_HOST'] = 'localhost';
$conf['DB_USER'] = 'root';
$conf['DB_PASS'] = '';  // Your XAMPP password (empty by default)
$conf['DB_NAME'] = 'ics_task_app';
$conf['DB_PORT'] = 3306;

// Gmail SMTP configuration - Using your credentials
$conf['mail_type'] = 'smtp';
$conf['smtp_host'] = 'smtp.gmail.com';
$conf['smtp_user'] = 'Ndiemaadam@gmail.com';      // Your Gmail address
$conf['smtp_pass'] = $appPassword;                // Your app password
$conf['smtp_port'] = 587;                         // Port 587 with TLS
$conf['smtp_secure'] = 'tls';                     // TLS encryption

// Additional email settings
$conf['from_email'] = $conf['smtp_user'];
$conf['from_name'] = $conf['site_name'];

// Create PDO connection
try {
    $pdo = new PDO("mysql:host={$conf['DB_HOST']};port={$conf['DB_PORT']};dbname={$conf['DB_NAME']};charset=utf8",
        $conf['DB_USER'], $conf['DB_PASS']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
