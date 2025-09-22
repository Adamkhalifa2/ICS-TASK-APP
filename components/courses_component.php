<?php
//include "./conf.php";
class courses_component {  // Changed from CoursesComponent to courses_component

    public function formHeader($conf){?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo $conf['site_name']?></title>
            <link rel="stylesheet" href="css/style.css">
        </head>
        <body>
        <header class="header">
            <nav class="nav container">
                <a href="/ics-task-app/index.php" class="logo"><?php echo "<p>".$conf['site_name']."</p>"; ?></a>
                <ul class="nav-links" id="navLinks">
                    <li><a href="/ics-task-app/index.php">Home</a></li>
                    <li><a href="/ics-task-app/courses.php">Courses</a></li>
                </ul>
                <div class="auth-buttons" id="authButtons">
                    <?php
                    // Check if user is logged in and show appropriate buttons
                    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                        <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['firstname']); ?>!</span>
                        <a href="/ics-task-app/logout.php" class="btn btn-secondary" id="logoutBtn">Sign Out</a>
                    <?php else: ?>
                        <a href="/ics-task-app/login.php" class="btn btn-secondary" id="loginBtn">Login</a>
                        <a href="/ics-task-app/signup.php" class="btn btn-primary" id="signupBtn">Sign Up</a>
                    <?php endif; ?>
                </div>
            </nav>
        </header>
        <?php
    }

    // Add methods to match what your index.php expects
    public function header($conf) {
        $this->formHeader($conf);
    }

    public function nav($conf) {
        // Navigation is already included in formHeader
        // This method can be empty or just return
    }

    public function banner($conf) {?>
        <section class="hero-banner">
            <div class="container">
                <h1>Welcome to <?php echo $conf['site_name']; ?></h1>
                <p>Discover our comprehensive collection of courses designed to help you achieve the impossible.</p>
            </div>
        </section>
        <?php
    }

    public function content($conf) {
        $this->publicCourses();
    }

    public function publicCourses(){?>
        <main class="container">
            <section class="dashboard">
                <div class="dashboard-header">
                    <h1>All Courses</h1>
                    <p>Discover our comprehensive collection of courses designed to help you achieve the impossible.</p>
                </div>

                <div class="courses-grid">
                    <div class="course-card">
                        <h3>📊 ICS 2201: Software Engineering</h3>
                        <p>Master software development lifecycles, agile methodologies, UML modeling, and project management. Build enterprise-level applications with proper documentation and testing frameworks.</p>
                        <div class="course-meta mb-2">
                            <span>⏱️ 15 weeks</span> | <span>📚 Core Course</span> | <span>🎯 3 Credits</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse('ics2201')">Register Now</button>
                    </div>

                    <div class="course-card">
                        <h3>💻 ICS 2202: Operating Systems</h3>
                        <p>Deep dive into OS internals: process scheduling, memory management, file systems, and kernel programming. Hands-on experience with Linux system calls and shell scripting.</p>
                        <div class="course-meta mb-2">
                            <span>⏱️ 15 weeks</span> | <span>📚 Core Course</span> | <span>🎯 3 Credits</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse('ics2202')">Register Now</button>
                    </div>

                    <div class="course-card">
                        <h3>🌐 ICS 2203: Advanced Networking</h3>
                        <p>Explore network protocols, TCP/IP stack, routing algorithms, network security, wireless technologies, and modern SDN concepts. Lab sessions with Cisco equipment.</p>
                        <div class="course-meta mb-2">
                            <span>⏱️ 15 weeks</span> | <span>📚 Advanced Course</span> | <span>🎯 3 Credits</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse('ics2203')">Register Now</button>
                    </div>

                    <div class="course-card">
                        <h3>🚀 ICS 3104: Internet Application Programming</h3>
                        <p>Build dynamic web applications using PHP, JavaScript, MySQL, and modern frameworks. Create responsive designs, implement user authentication, and deploy to cloud platforms.</p>
                        <div class="course-meta mb-2">
                            <span>⏱️ 15 weeks</span> | <span>📚 Advanced Course</span> | <span>🎯 4 Credits</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse('ics3104')">Register Now</button>
                    </div>

                    <div class="course-card">
                        <h3>⚡ ICS 2205: Digital Logic</h3>
                        <p>Foundation of computer hardware: Boolean algebra, logic gates, combinational and sequential circuits, memory systems, and microprocessor architecture design.</p>
                        <div class="course-meta mb-2">
                            <span>⏱️ 15 weeks</span> | <span>📚 Core Course</span> | <span>🎯 3 Credits</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse('ics2205')">Register Now</button>
                    </div>

                    <div class="course-card">
                        <h3>📈 ICS 2206: Probability and Statistics II</h3>
                        <p>Advanced statistical inference, hypothesis testing, regression analysis, ANOVA, and statistical software applications for data science and research methodologies.</p>
                        <div class="course-meta mb-2">
                            <span>⏱️ 15 weeks</span> | <span>📚 Core Course</span> | <span>🎯 3 Credits</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse('ics2206')">Register Now</button>
                    </div>

                    <div class="course-card">
                        <h3>🇩🇪 HED 2202: German II</h3>
                        <p>Intermediate German language development focusing on advanced grammar structures, vocabulary expansion, cultural studies, and conversational fluency for professional contexts.</p>
                        <div class="course-meta mb-2">
                            <span>⏱️ 15 weeks</span> | <span>📚 Language Course</span> | <span>🎯 2 Credits</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse('hed2202')">Register Now</button>
                    </div>

                    <div class="course-card">
                        <h3>🌟 Maisha Program 4</h3>
                        <p>Leadership development, entrepreneurship skills, career planning, financial literacy, and personal branding. Prepare for professional success with practical life skills training.</p>
                        <div class="course-meta mb-2">
                            <span>⏱️ 15 weeks</span> | <span>📚 Life Skills</span> | <span>🎯 2 Credits</span>
                        </div>
                        <button class="btn btn-primary" onclick="enrollCourse('maisha4')">Register Now</button>
                    </div>
                </div>
            </section>
        </main>
        <?php
    }

    public function footer($conf) {?>
        <footer class="footer">
            <div class="container">
                <p>&copy; 2024 <?php echo $conf['site_name']; ?> All rights reserved.</p>
            </div>
        </footer>
        </body>
        </html>
        <?php
    }
}
?>
