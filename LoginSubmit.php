<?php
global $connection;
require "db_connection.php";

echo "<pre>";
print_r($_POST);
echo "</pre>";

$email = $_POST["email"];
$password = $_POST["password"];

// Use prepared statement to check user credentials
$prepStmt = $connection->prepare("SELECT email, password FROM users WHERE email = ? AND password = ?");
$prepStmt->bind_param("ss", $email, $password);
$prepStmt->execute();
$result = $prepStmt->get_result();

// Check if any rows were returned (correct way to check login)
if ($result->num_rows > 0) {
    echo "<h1>Successfully Logged In</h1>";

} else {
    echo "<h1>Failed to Log In</h1>";
    echo "<p>Invalid email or password. Please try again.</p>";
}

echo "<button onclick='history.back()'>Go Back</button>"; // Added missing semicolon

// Close statement
$prepStmt->close();
?>
