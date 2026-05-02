<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduTrack – Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="css/landing.css" rel="stylesheet">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="site-nav">
        <a href="/" class="nav-brand">Edu<span>Track</span></a>
        <div class="nav-links">
            <a href="#features" class="d-none-sm">Features</a>
            <a href="#how-it-works" class="d-none-sm">How It Works</a>
            <a href="/login" class="btn-nav-login">Log In</a>
            <a href="/register" class="btn-nav-register">Get Started</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">

        <!-- Video Background -->
        <video class="hero-video" autoplay muted loop playsinline>
            <source src="images/hero.mp4" type="video/mp4">
        </video>

        <!-- Overlay -->
        <div class="hero-overlay"></div>

        <div class="hero-grid"></div>
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-badge fade-up">
                        <i class="bi bi-stars"></i> Academic Year 2024–2025
                    </div>
                    <h1 class="fade-up delay-1">
                        Manage Students<br>with <span class="accent">Precision</span><br>& Ease
                    </h1>
                    <p class="lead fade-up delay-2">
                        EduTrack is a modern student management platform built on CodeIgniter 4.
                        Streamline records, track progress, and keep everything organized — all in one place.
                    </p>
                    <div class="hero-cta fade-up delay-3">
                        <a href="/register" class="btn-gold">
                            <i class="bi bi-rocket-takeoff-fill"></i> Get Started Free
                        </a>
                        <a href="#features" class="btn-ghost">
                            <i class="bi bi-play-circle"></i> See Features
                        </a>
                    </div>
                    <div class="hero-stats fade-up delay-4">
                        <div class="stat-item">
                            <div class="stat-num">500+</div>
                            <div class="stat-label">Students Managed</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-num">100%</div>
                            <div class="stat-label">CRUD Functional</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-num">CI4</div>
                            <div class="stat-label">Powered by</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 fade-up delay-5">
                    <div class="hero-visual">
                        <div class="dashboard-mockup">
                            <div class="mockup-bar">
                                <div class="mockup-dot dot-r"></div>
                                <div class="mockup-dot dot-y"></div>
                                <div class="mockup-dot dot-g"></div>
                            </div>
                            <div class="mockup-body">
                                <div class="mock-title">Student Records</div>
                                <?php
                                $students = [
                                    ['JD','Juan Dela Cruz','BSIT','badge-it','#f6ad55'],
                                    ['MS','Maria Santos','BSCS','badge-cs','#68d391'],
                                    ['PR','Pedro Reyes','BSECE','badge-ce','#63b3ed'],
                                    ['AL','Ana Lim','BSMM','badge-mm','#d6bcfa'],
                                ];
                                $colors = ['#f6ad55','#68d391','#63b3ed','#d6bcfa'];
                                foreach ($students as $i => $s): ?>
                                <div class="mock-row">
                                    <div class="mock-avatar" style="background:<?= $colors[$i] ?>">
                                        <?= $s[0] ?>
                                    </div>
                                    <div class="mock-name"><?= $s[1] ?></div>
                                    <span class="mock-badge <?= $s[3] ?>"><?= $s[2] ?></span>
                                    <div class="mock-action">
                                        <div class="mock-btn mock-edit"><i class="bi bi-pencil-fill"></i></div>
                                        <div class="mock-btn mock-del"><i class="bi bi-trash-fill"></i></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <div class="mock-footer">
                                    <span class="mock-footer-text">Showing 4 of 128 students</span>
                                    <button class="mock-add-btn">+ Add Student</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES -->
    <section class="section-features" id="features">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">Why EduTrack</div>
                <h2 class="section-title">Everything You Need<br>to Run Your System</h2>
                <p class="section-sub mx-auto">
                    A complete CRUD solution built with CodeIgniter 4, Bootstrap 5, and MySQL.
                    Secure, responsive, and ready to deploy.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card reveal">
                        <div class="feature-icon"><i class="bi bi-database-fill text-warning"></i></div>
                        <h5>Full CRUD Operations</h5>
                        <p>Create, Read, Update, and Delete student records with a clean MVC architecture powered by CodeIgniter 4.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card reveal">
                        <div class="feature-icon"><i class="bi bi-shield-fill-check text-success"></i></div>
                        <h5>Security First</h5>
                        <p>CSRF protection, output escaping with esc(), and allowedFields model configuration to prevent mass assignment attacks.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card reveal">
                        <div class="feature-icon"><i class="bi bi-phone-fill" style="color:#63b3ed"></i></div>
                        <h5>Responsive UI</h5>
                        <p>Bootstrap 5 powered layouts that look great on any screen size — desktop, tablet, or mobile.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card reveal">
                        <div class="feature-icon"><i class="bi bi-check-circle-fill" style="color:#d6bcfa"></i></div>
                        <h5>Form Validation</h5>
                        <p>Server-side validation with Bootstrap alert displays. Every form field is validated before hitting the database.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card reveal">
                        <div class="feature-icon"><i class="bi bi-bell-fill text-warning"></i></div>
                        <h5>Flash Messages</h5>
                        <p>Instant success and error feedback using CodeIgniter's session flash data — displayed right after each action.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card reveal">
                        <div class="feature-icon"><i class="bi bi-layers-fill" style="color:#fc8181"></i></div>
                        <h5>MVC Architecture</h5>
                        <p>Clean separation of Model, View, and Controller following CodeIgniter 4 best practices for maintainability.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="section-steps" id="how-it-works">
        <div class="container position-relative">
            <div class="text-center mb-5">
                <div class="section-label" style="color:var(--gold)">How It Works</div>
                <h2 class="section-title" style="color:#fff">Up and Running<br>in Minutes</h2>
            </div>
            <div class="row g-0">
                <div class="col-md-3 text-center px-4 mb-4 mb-md-0">
                    <div class="step-num">01</div>
                    <div class="step-title">Create Database</div>
                    <div class="step-desc">Run the SQL script to create ci4_lab_db with the students table structure.</div>
                </div>
                <div class="col-md-1 d-none d-md-flex align-items-center">
                    <div class="step-divider" style="height:80px"></div>
                </div>
                <div class="col-md-3 text-center px-4 mb-4 mb-md-0">
                    <div class="step-num">02</div>
                    <div class="step-title">Configure .env</div>
                    <div class="step-desc">Set your database credentials and base URL in the environment config file.</div>
                </div>
                <div class="col-md-1 d-none d-md-flex align-items-center">
                    <div class="step-divider" style="height:80px"></div>
                </div>
                <div class="col-md-3 text-center px-4">
                    <div class="step-num">03</div>
                    <div class="step-title">Launch & Manage</div>
                    <div class="step-desc">Run php spark serve and start managing student records immediately.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BANNER -->
    <section class="section-cta">
        <div class="container text-center position-relative">
            <h2 class="cta-title">Ready to Get Started?</h2>
            <p class="cta-sub">Create your account and start managing student records today.</p>
            <a href="/register" class="btn-navy">
                <i class="bi bi-person-plus-fill"></i> Create Free Account
            </a>
            <span style="display:inline-block;width:1rem;"></span>
            <a href="/login" class="btn-navy" style="background:rgba(11,20,55,0.15);box-shadow:none;border:2px solid var(--navy);">
                <i class="bi bi-box-arrow-in-right"></i> Sign In
            </a>
        </div>
    </section>

    <!-- FOOTER -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="footer-brand">Edu<span>Track</span></div>
                <div class="footer-desc">A CodeIgniter 4 Student Management System built for Week 5–6 Laboratory 3.</div>
            </div>
            <div class="col-md-2 offset-md-2">
                <div class="footer-heading">Navigation</div>
                <div class="footer-links">
                    <a href="/login">Dashboard</a>
                    <a href="/login">Add Student</a>
                    <a href="#features">Features</a>
                </div>
            </div>
            <div class="col-md-2">
                <div class="footer-heading">Account</div>
                <div class="footer-links">
                    <a href="/login">Login</a>
                    <a href="/register">Register</a>
                    <a href="/forgot-password">Forgot Password</a>
                </div>
            </div>
            <div class="col-md-2">
                <div class="footer-heading">Tech Stack</div>
                <div class="footer-links">
                    <a href="#">CodeIgniter 4</a>
                    <a href="#">Bootstrap 5</a>
                    <a href="#">MySQL</a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> EduTrack — Student Management System</span>
            <span>Built with CodeIgniter 4 &amp; Bootstrap 5</span>
        </div>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/landing.js"></script>
</body>
</html>