<?php
class login_component {

    public function login() {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Login - Task Management App</title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>
        <main class="container">
            <section class="login-section">
                <div class="login-container">
                    <h2>Login to Your Account</h2>
                    <form class="login-form" action="/ics-task-app/login.php" method="POST">
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Login</button>
                        </div>
                        <div class="form-links">
                            <a href="/ics-task-app/signup.php">Don't have an account? Sign up</a>
                        </div>
                    </form>
                </div>
            </section>
        </main>
        </body>
        </html>
        <?php
    }

    public function signup() {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Sign Up - Task Management App</title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>
        <main class="container">
            <section class="signup-section">
                <div class="signup-container">
                    <h2>Create Your Account</h2>
                    <form class="signup-form" action="/ics-task-app/signupsubmit.php" method="POST">
                        <div class="form-group">
                            <label for="firstname">First Name:</label>
                            <input type="text" id="firstname" name="firstname" required>
                        </div>
                        <div class="form-group">
                            <label for="lastname">Last Name:</label>
                            <input type="text" id="lastname" name="lastname" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password:</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Sign Up</button>
                        </div>
                        <div class="form-links">
                            <a href="/ics-task-app/login.php">Already have an account? Login</a>
                        </div>
                    </form>
                </div>
            </section>
        </main>
        </body>
        </html>
        <?php
    }
}
?>
