<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – EduTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,700;0,9..144,900;1,9..144,700&display=swap" rel="stylesheet">
    <link href="<?= base_url('css/login.css') ?>" rel="stylesheet">
</head>
<body>

    <!-- Left Image Panel (40%) -->
    <div class="auth-left">

        <!-- Background image — swap src for your own photo -->
        <video
            class="auth-left-image"
            src="<?= base_url('images/left.mp4') ?>"
            autoplay
            muted
            loop
            playsinline
        ></video>

        <!-- Tinted overlay -->
        <div class="auth-left-overlay"></div>

        <!-- Subtle grid texture -->
        <div class="auth-grid"></div>

        <!-- All text content -->
        <div class="auth-left-inner">
            <!-- Brand -->
            <div class="auth-left-content">
                <a href="/" class="brand">Edu<span>Track</span></a>
            </div>

            <!-- Quote + pills -->
            <div class="auth-left-content auth-left-body">
                <div class="auth-quote">
                    Welcome<br>back to your <span>academic hub</span>
                </div>
                <div class="auth-quote-sub">
                    Manage student records, track enrollments, and maintain
                    data integrity — all from one secure dashboard.
                </div>

                <div class="feature-pills">
                    <div class="feature-pill">
                        <div class="pill-icon"><i class="bi bi-shield-fill-check"></i></div>
                        <div class="pill-text">Secure login with CSRF protection</div>
                    </div>
                    <div class="feature-pill">
                        <div class="pill-icon"><i class="bi bi-database-fill"></i></div>
                        <div class="pill-text">Full CRUD student management</div>
                    </div>
                    <div class="feature-pill">
                        <div class="pill-icon"><i class="bi bi-phone-fill"></i></div>
                        <div class="pill-text">Responsive Bootstrap 5 interface</div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="auth-left-footer">&copy; <?= date('Y') ?> EduTrack. All rights reserved.</div>
        </div>
    </div>

    <!-- Right Login Form Panel (60%) -->
    <div class="auth-right">
        <div class="auth-box">

            <div class="auth-box-top">
                <h2>Sign In</h2>
                <p>Don't have an account? <a href="/register">Create one free</a></p>
            </div>

            <!-- Error Flash -->
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <!-- Validation Errors -->
            <?php if (isset($validation) && $validation): ?>
                <div class="alert alert-danger mb-3">
                    <?= $validation->listErrors() ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/login">
                <?= csrf_field() ?>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope-fill input-icon"></i>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control"
                               value="<?= old('email') ?>"
                               placeholder="you@example.com"
                               required autofocus>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="password" class="form-label mb-0">Password</label>
                        <a href="/forgot-password" class="forgot-link">Forgot password?</a>
                    </div>
                    <div class="input-icon-wrap mt-1">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control"
                               placeholder="••••••••"
                               required>
                        <button type="button" class="toggle-pass" onclick="togglePass()">
                            <i class="bi bi-eye-fill" id="eye-icon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="mb-4 mt-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember"
                               style="font-size:0.86rem; color:var(--slate); font-weight:500;">
                            Keep me signed in
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
                </button>

                <div class="divider-text">or</div>

                <div class="text-center" style="font-size:0.88rem; color:var(--slate);">
                    New to EduTrack?
                    <a href="/register" style="color:var(--blue); font-weight:700; text-decoration:none;">
                        Create an account
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/login.js') ?>"></script>
</body>
</html>