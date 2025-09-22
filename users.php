<?php
global $pdo;
require_once 'conf.php';

// Fetch all users from database
try {
    $stmt = $pdo->query("SELECT id, name, email, created_at FROM users ORDER BY created_at ASC");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    $error = "Failed to fetch users: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Users - ICS 2.2</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Registered Users</h1>
        <p>ICS 2.2 Task App - User Management</p>
    </header>

    <main>
        <?php if (isset($error)): ?>
            <div class="error-message">
                <p><?php echo htmlspecialchars($error); ?></p>
            </div>
        <?php else: ?>
            <div class="users-section">
                <h2>Users Who Have Signed Up</h2>

                <?php if (empty($users)): ?>
                    <div class="no-users">
                        <p>No users have registered yet.</p>
                        <a href="index.php" class="btn-primary">Register First User</a>
                    </div>
                <?php else: ?>
                    <div class="user-count">
                        <p><strong>Total Registered Users: <?php echo count($users); ?></strong></p>
                    </div>

                    <ol class="users-list">
                        <?php foreach ($users as $index => $user): ?>
                            <li class="user-item">
                                <div class="user-info">
                                    <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                                    <p class="email"><?php echo htmlspecialchars($user['email']); ?></p>
                                    <p class="registration-date">
                                        Registered: <?php echo date('M d, Y g:i A', strtotime($user['created_at'])); ?>
                                    </p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="actions">
            <a href="index.php" class="btn-secondary">Register New User</a>
        </div>
    </main>
</div>
</body>
</html>
