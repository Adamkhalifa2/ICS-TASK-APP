<?php
// logout.php
session_start();

// Destroy all session data
session_destroy();

// Clear the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logging Out</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<p>Logging out, please wait...</p>
<script>
    // Redirect after 2 seconds
    setTimeout(() => {
        window.location.href = 'login.php';
    }, 2000);
</script>
</body>
</html>
