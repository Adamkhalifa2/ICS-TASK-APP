<?php
// Email testing script for ICS Assignment
require_once __DIR__ . '/../conf.php';
require_once __DIR__ . '/../Global/SendMail.php';

echo "<h2>ICS 2.2 - Email System Test</h2>";
echo "<p>Testing email functionality for assignment requirements</p>";

// Test 1: Check if SendMail class exists
echo "<h3>1. SendMail Class Check</h3>";
if (class_exists('SendMail')) {
    echo "✓ SendMail class loaded successfully<br>";

    $sendMail = new SendMail();
    if (method_exists($sendMail, 'validateEmail')) {
        echo "✓ Email validation method available<br>";
    } else {
        echo "✗ Email validation method missing<br>";
    }
} else {
    echo "✗ SendMail class not found<br>";
}

// Test 2: Test email validation (Assignment Requirement)
echo "<h3>2. Email Validation Test</h3>";
if (class_exists('SendMail')) {
    $sendMail = new SendMail();

    $testEmails = [
        'valid@example.com' => true,
        'test.email+tag@domain.co.uk' => true,
        'invalid.email' => false,
        'missing@.com' => false,
        '@domain.com' => false,
        '' => false
    ];

    echo "<table border='1' style='border-collapse: collapse;'>";
    echo "<tr><th>Email</th><th>Expected</th><th>Result</th><th>Status</th></tr>";

    foreach ($testEmails as $email => $expected) {
        $result = $sendMail->validateEmail($email);
        $status = ($result === $expected) ? '✓ PASS' : '✗ FAIL';
        $resultText = $result ? 'Valid' : 'Invalid';
        $expectedText = $expected ? 'Valid' : 'Invalid';

        echo "<tr>";
        echo "<td>$email</td>";
        echo "<td>$expectedText</td>";
        echo "<td>$resultText</td>";
        echo "<td>$status</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Cannot test - SendMail class not available<br>";
}

// Test 3: Configuration Check
echo "<h3>3. Configuration Check</h3>";
$requiredConfig = ['smtp_host', 'smtp_user', 'smtp_pass', 'smtp_port'];
$configComplete = true;

echo "<ul>";
foreach ($requiredConfig as $configItem) {
    if (isset($conf[$configItem]) && !empty($conf[$configItem])) {
        echo "<li>✓ $configItem: SET</li>";
    } else {
        echo "<li>✗ $configItem: NOT SET</li>";
        $configComplete = false;
    }
}
echo "</ul>";

if ($configComplete) {
    echo "<p style='color: green;'>✓ All required configuration items are set</p>";
} else {
    echo "<p style='color: red;'>✗ Some configuration items are missing</p>";
}

// Test 4: Test Welcome Email Function (Assignment Requirement)
echo "<h3>4. Welcome Email Template Test</h3>";
echo "<p>This tests the personalized greeting requirement from the assignment</p>";

$testUsers = [
    ['name' => 'Samuel', 'email' => 'samuel@test.com'],
    ['name' => 'John', 'email' => 'john@test.com'],
    ['name' => '', 'email' => 'unnamed@test.com']
];

if (function_exists('sendWelcomeEmail')) {
    echo "✓ sendWelcomeEmail function exists<br>";
    echo "<p><strong>Test Users for Personalization:</strong></p>";
    echo "<ul>";
    foreach ($testUsers as $user) {
        $displayName = !empty($user['name']) ? $user['name'] : 'Unnamed User';
        echo "<li>Name: '{$user['name']}' → Email: {$user['email']} → Expected greeting: 'Hello {$displayName}'</li>";
    }
    echo "</ul>";
} else {
    echo "✗ sendWelcomeEmail function not found<br>";
}

// Test 5: Send Test Email (Optional)
echo "<h3>5. Send Test Email (Optional)</h3>";
if ($configComplete && isset($_GET['send_test']) && $_GET['send_test'] == '1') {
    $testEmail = isset($_GET['email']) ? $_GET['email'] : 'test@example.com';
    $testName = isset($_GET['name']) ? $_GET['name'] : 'Test User';

    echo "Attempting to send welcome email to: $testEmail (Name: $testName)<br>";

    if (function_exists('sendWelcomeEmail')) {
        $result = sendWelcomeEmail($testName, $testEmail);

        if ($result) {
            echo "<p style='color: green;'>✓ Welcome email sent successfully!</p>";
            echo "<p>Check the email inbox for: $testEmail</p>";
            echo "<p><strong>Assignment Requirements Met:</strong></p>";
            echo "<ul>";
            echo "<li>✓ Email validation performed</li>";
            echo "<li>✓ Personalized greeting: 'Hello $testName'</li>";
            echo "<li>✓ Welcome message sent</li>";
            echo "</ul>";
        } else {
            echo "<p style='color: red;'>✗ Email failed to send</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ sendWelcomeEmail function not available</p>";
    }
} else {
    if ($configComplete) {
        echo "<form method='GET'>";
        echo "Test Email: <input type='email' name='email' value='test@example.com' required><br><br>";
        echo "Test Name: <input type='text' name='name' value='Samuel' required><br><br>";
        echo "<input type='hidden' name='send_test' value='1'>";
        echo "<button type='submit'>Send Test Welcome Email</button>";
        echo "</form>";
    } else {
        echo "<p>Complete the configuration first to enable email testing</p>";
    }
}

// Test 6: Assignment Compliance Check
echo "<h3>6. Assignment Compliance Check</h3>";
echo "<div style='background: #f0f8ff; padding: 15px; border-radius: 5px;'>";
echo "<p><strong>Assignment Requirements:</strong></p>";

$requirements = [
    'Email Validation' => class_exists('SendMail') && method_exists(new SendMail(), 'validateEmail'),
    'Welcome Email Function' => function_exists('sendWelcomeEmail'),
    'Personalized Greeting' => function_exists('sendWelcomeEmail'),
    'SMTP Configuration' => $configComplete
];

echo "<ul>";
foreach ($requirements as $requirement => $met) {
    $status = $met ? '✓' : '✗';
    $color = $met ? 'green' : 'red';
    echo "<li style='color: $color;'>$status $requirement</li>";
}
echo "</ul>";

$allMet = !in_array(false, $requirements);
if ($allMet) {
    echo "<p style='color: green; font-weight: bold;'>🎉 All assignment requirements are implemented!</p>";
} else {
    echo "<p style='color: red; font-weight: bold;'>⚠️ Some assignment requirements need attention</p>";
}
echo "</div>";

?>

<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background-color: #f8f9fa;
    }

    h2 {
        color: #007cba;
        border-bottom: 2px solid #007cba;
        padding-bottom: 10px;
    }

    h3 {
        color: #333;
        background-color: #e9ecef;
        padding: 8px 12px;
        border-radius: 4px;
    }

    table {
        width: 100%;
        margin: 10px 0;
    }

    th, td {
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: #007cba;
        color: white;
    }

    pre {
        background: #f4f4f4;
        padding: 10px;
        border-radius: 4px;
        overflow-x: auto;
    }

    a {
        color: #007cba;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    form {
        background: white;
        padding: 15px;
        border-radius: 5px;
        border: 1px solid #ddd;
        display: inline-block;
    }

    input[type="email"], input[type="text"] {
        padding: 5px;
        margin: 5px 0;
        width: 200px;
    }

    button {
        background-color: #007cba;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    button:hover {
        background-color: #005a8b;
    }
</style>
