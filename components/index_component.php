<?php
//include "./conf.php";
class IndexComponent {

    public function header($conf) {?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo $conf['site_name']?></title>
            <link rel="stylesheet" href="/css/style.css">
        </head>
        <body>
        <header class="header">
            <nav class="nav container">
                <a href="/index.php" class="logo"><?php echo "<p>".$conf['site_name']."</p>"; ?></a>
                <ul class="nav-links" id="navLinks">
                    <li><a href="/index.php">Home</a></li>
                    <li><a href="/courses.php">Courses</a></li>
                </ul>
                <div class="auth-buttons" id="authButtons">
                    <a href="/login.php" class="btn btn-secondary" id="loginBtn">Login</a>
                    <a href="/signup.php" class="btn btn-primary" id="signupBtn">Sign Up</a>
                </div>
            </nav>
        </header>
        <?php
    }

    public function banner() {?>
        <section class="hero">
            <div class="container">
                <h1>Master Computer Science</h1>
                <p>Join our comprehensive computing program and build the skills needed for a successful career in technology.</p>
                <a href="/courses.php" class="btn btn-accent">View All Courses</a>
            </div>
        </section>
        <?php
    }

    public function content(){?>
        <main>
            <section class="container">
                <h2 class="text-center mb-4">Featured Courses</h2>
                <div class="courses-grid">
                    <div class="course-card">
                        <h3>🚀 ICS 3104: Internet Application Programming</h3>
                        <p>Build dynamic web applications using PHP, JavaScript, MySQL, and modern frameworks. Create responsive designs and deploy to cloud platforms.</p>
                        <a href="/courses.php" class="btn btn-primary">Learn More</a>
                    </div>
                    <div class="course-card">
                        <h3>💻 ICS 2202: Operating Systems</h3>
                        <p>Deep dive into OS internals: process scheduling, memory management, file systems, and hands-on Linux system programming.</p>
                        <a href="/courses.php" class="btn btn-primary">Learn More</a>
                    </div>
                    <div class="course-card">
                        <h3>📊 ICS 2201: Software Engineering</h3>
                        <p>Master software development lifecycles, agile methodologies, UML modeling, and enterprise-level application development.</p>
                        <a href="/courses.php" class="btn btn-primary">Learn More</a>
                    </div>
                </div>
            </section>

            <section class="container text-center mb-4">
                <h2>Why Choose Our Computing Program?</h2>
                <div class="courses-grid">
                    <div class="course-card">
                        <h3>🎯 Industry-Focused Curriculum</h3>
                        <p>Learn cutting-edge technologies and programming languages that are in high demand in today's job market.</p>
                    </div>
                    <div class="course-card">
                        <h3>🚀 Hands-on Projects</h3>
                        <p>Build real-world applications and develop a strong portfolio that showcases your technical abilities to employers.</p>
                    </div>
                    <div class="course-card">
                        <h3>🏆 Academic Excellence</h3>
                        <p>Join a program recognized for producing skilled computer science graduates ready for the tech industry.</p>
                    </div>
                </div>
            </section>
        </main>
        <?php
    }

    public function footer($conf) {?>
        <footer class="footer">
            <div class="container">
                <p>&copy; 2024 Project All rights reserved.</p>
            </div>
        </footer>
        <?php
    }
}
?>
