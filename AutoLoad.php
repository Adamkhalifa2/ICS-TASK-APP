<?php
require 'vendor/autoload.php';
require 'conf.php';

// Make variables global to match what your files expect
global $components, $formComponents, $conf, $ObjLayout;

$directory = array("global", "components", "FormComponents");

spl_autoload_register(function ($class_name) use ($directory) {
    foreach ($directory as $dir) {
        $file_path = $dir . '/' . $class_name . '.php';
        if (file_exists($file_path)) {
            require_once $file_path;
            return true;
        }
    }
    return false;
});

// Create courses_component object
if (class_exists('courses_component')) {
    $components = new courses_component();
    $ObjLayout = $components; // Keep backward compatibility
} else {
    echo "Warning: courses_component not found<br>";
    $components = null;
}

// Try to create FormComponents - check for both login_component and signup_component
if (class_exists('login_component')) {
    $formComponents = new login_component();
} elseif (class_exists('signup_component')) {
    $formComponents = new signup_component();
} else {
    // Create a fallback FormComponents object with both methods
    $formComponents = new class {
        public function login() {
            echo '
            <main class="container">
                <section class="login-section">
                    <div class="login-container">
                        <h2>Login to Your Account</h2>
                        <form class="login-form" action="LoginSubmit.php" method="POST">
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
                                <a href="signupsubmit.php">Don\'t have an account? Sign up</a>
                            </div>
                        </form>
                    </div>
                </section>
            </main>';
        }

        public function signup() {
            echo '
            <main class="container">
                <section class="signup-section">
                    <div class="signup-container">
                        <h2>Create Your Account</h2>
                        <form class="signup-form" action="signupsubmit.php" method="POST">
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
            </main>';
        }
    };
}

?>

<?php

?>
