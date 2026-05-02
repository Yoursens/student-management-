<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password – EduTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,700;0,9..144,900;1,9..144,700&display=swap" rel="stylesheet">
    <link href="css/forgot_password.css" rel="stylesheet">
</head>
<body>

    <!-- ── LEFT VIDEO PANEL (40%) ── -->
    <div class="auth-left">

        <!-- Background video — same source as login & register -->
        <video
            class="auth-left-video"
            src="images/left.mp4"
            autoplay
            muted
            loop
            playsinline
        ></video>

        <!-- Tinted overlay -->
        <div class="auth-left-overlay"></div>

        <!-- Subtle grid texture -->
        <div class="auth-grid"></div>

        <!-- Content -->
        <div class="auth-left-inner">

            <!-- Brand -->
            <a href="/" class="brand">Edu<span>Track</span></a>

            <!-- Body -->
            <div class="auth-left-body">

                <!-- GIF Illustration -->
                <div class="auth-gif-wrap">
                    <img src="images/forgot.gif" alt="Forgot Password" class="auth-gif">
                </div>

                <div class="auth-quote">
                    Regain access<br><span>to your learning</span><br>journey.
                </div>
                <p class="auth-quote-sub">
                    Securely reset your password and get back to tracking
                    your progress in no time.
                </p>

                <div class="steps-list">
                    <div class="step-item">
                        <div class="step-circle">1</div>
                        <div class="step-info">
                            <strong>Enter your email</strong>
                            <span>Use your registered account email</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-circle">2</div>
                        <div class="step-info">
                            <strong>Check your inbox</strong>
                            <span>We'll send a secure reset link</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-circle">3</div>
                        <div class="step-info">
                            <strong>Set new password</strong>
                            <span>Click the link and update your credentials</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="auth-left-footer">
                &copy; <?= date('Y') ?> EduTrack. All rights reserved.
            </div>
        </div>
    </div><!-- /.auth-left -->


    <!-- ── RIGHT PANEL (60%) ── -->
    <div class="auth-right">
        <div class="auth-box">

            <!-- Back to Login -->
            <a href="/login" class="back-link">
                <i class="bi bi-arrow-left"></i> Back to Login
            </a>

            <!-- ── FORM STATE ── -->
            <div id="form-state">

                <div class="auth-box-top">
                    <h2>Forgot Password?</h2>
                    <p>
                        No worries! Enter your registered email address and we'll send
                        you instructions to reset your password.
                    </p>
                </div>

                <!-- Flash Messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($validation) && $validation): ?>
                    <div class="alert alert-danger">
                        <?= $validation->listErrors() ?>
                    </div>
                <?php endif; ?>

                <!-- Info Box -->
                <div class="info-box">
                    <i class="bi bi-info-circle-fill"></i>
                    <p>
                        A password reset link will be sent to your email.
                        The link is valid for <strong>30 minutes</strong>.
                    </p>
                </div>

                <!-- Form -->
                <form method="post" action="/forgot-password" id="forgot-form">
                    <?= csrf_field() ?>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-envelope-fill input-icon"></i>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="<?= old('email') ?>"
                                placeholder="your@email.com"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <button type="submit" class="btn-submit" id="submit-btn">
                        <i class="bi bi-send-fill"></i> Send Reset Link
                    </button>
                </form>

                <!-- What Happens Next -->
                <div class="reset-steps">
                    <div class="reset-steps-title">What happens next?</div>
                    <div class="reset-step">
                        <div class="rs-num">1</div>
                        <div class="rs-text">We send a secure reset link to your email</div>
                    </div>
                    <div class="reset-step">
                        <div class="rs-num">2</div>
                        <div class="rs-text">Click the link and set a new password</div>
                    </div>
                    <div class="reset-step">
                        <div class="rs-num">3</div>
                        <div class="rs-text">Sign in with your new credentials</div>
                    </div>
                </div>

                <div class="footer-links">
                    Remember your password? <a href="/login">Sign in</a>
                    &nbsp;&bull;&nbsp;
                    New user? <a href="/register">Register</a>
                </div>

            </div><!-- /#form-state -->


            <!-- ── SUCCESS STATE ── -->
            <div id="success-state" class="success-state">

                <div class="success-icon">
                    <i class="bi bi-envelope-check-fill"></i>
                </div>

                <h3>Check Your Email</h3>
                <p>
                    We've sent a password reset link to
                    <strong id="sent-email"></strong>.
                    Please check your inbox and follow the instructions.
                </p>

                <a href="/login" class="btn-back-login">
                    <i class="bi bi-box-arrow-in-right"></i> Back to Login
                </a>

                <div class="footer-links mt-3">
                    Didn't receive it?
                    <a href="#" onclick="resend(); return false;">Resend email</a>
                </div>

            </div><!-- /#success-state -->

        </div><!-- /.auth-box -->
    </div><!-- /.auth-right -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/forgot_password.js"></script>
</body>
</html>