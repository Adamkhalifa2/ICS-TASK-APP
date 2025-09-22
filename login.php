<?php
global $connection;
session_start();
global $components, $formComponents, $conf;
require 'AutoLoad.php';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($_POST['password'])) {
    require "db_connection.php";

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Validate input
    if (empty($email) || empty($password)) {
        $login_error = "Please fill in all fields.";
    } else {
        try {
            // Check if user exists and verify password
            $stmt = $connection->prepare("SELECT id, firstname, lastname, email, password FROM users WHERE email = ?");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // Check both plain text and hashed passwords for compatibility
                if ($password === $user['password'] || password_verify($password, $user['password'])) {
                    // Login successful
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['firstname'] = $user['firstname'];
                    $_SESSION['lastname'] = $user['lastname'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['logged_in'] = true;

                    // Redirect to main page
                    header("Location: index.php");
                    exit();
                } else {
                    $login_error = "Invalid email or password.";
                }
            } else {
                $login_error = "Invalid email or password.";
            }

            $stmt->close();
        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            $login_error = "System error. Please try again later.";
        }
    }
}

// If already logged in, redirect to main page
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: index.php");
    exit();
}

$components->formHeader($conf);
?>

    <!-- Display error message if login failed -->
<?php if (isset($login_error)): ?>
    <div class="error-message" style="margin: 20px auto; max-width: 450px; text-align: center;">
        <h3>Login Failed</h3>
        <p><?php echo htmlspecialchars($login_error); ?></p>
    </div>
<?php endif; ?>

<?php
$formComponents->login();
$components->footer($conf);
?>
