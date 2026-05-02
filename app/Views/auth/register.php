<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register – EduTrack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Fraunces:ital,opsz,wght@0,9..144,700;0,9..144,900;1,9..144,700&display=swap" rel="stylesheet">
    <link href="<?= base_url('css/register.css') ?>" rel="stylesheet">
</head>
<body>

    <!-- Left Panel (40%) -->
    <div class="auth-left">

        <!-- Background GIF -->
        <img
            class="auth-left-video"
            src="<?= base_url('images/left.gif') ?>"
            alt=""
            aria-hidden="true"
        >

        <!-- Tinted overlay -->
        <div class="auth-left-overlay"></div>

        <!-- Subtle grid texture -->
        <div class="auth-grid"></div>

        <!-- All text content -->
        <div class="auth-left-inner">

            <!-- Brand -->
            <a href="/" class="brand">Edu<span>Track</span></a>

            <!-- Quote + steps -->
            <div class="auth-left-body">
                <div class="auth-quote">
                    Start managing <span>smarter</span> today
                </div>
                <div class="auth-quote-sub">
                    Join EduTrack and get instant access to a complete student
                    management dashboard with full CRUD functionality.
                </div>

                <div class="steps-list">
                    <div class="step-item">
                        <div class="step-circle">1</div>
                        <div class="step-info">
                            <strong>Create your account</strong>
                            <span>Fill in your details below</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-circle">2</div>
                        <div class="step-info">
                            <strong>Set up your database</strong>
                            <span>Configure your CI4 .env file</span>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-circle">3</div>
                        <div class="step-info">
                            <strong>Start adding students</strong>
                            <span>Full CRUD ready immediately</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="auth-left-footer">&copy; <?= date('Y') ?> EduTrack. All rights reserved.</div>
        </div>
    </div>

    <!-- Right Register Panel (60%) -->
    <div class="auth-right">
        <div class="auth-box">

            <div class="auth-box-top">
                <h2>Create Account</h2>
                <p>Already have an account? <a href="/login">Sign in instead</a></p>
            </div>

            <!-- Validation Errors -->
            <?php if (isset($validation) && $validation): ?>
                <div class="alert alert-danger mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?= $validation->listErrors() ?>
                </div>
            <?php endif; ?>

            <form method="post" action="/register">
                <?= csrf_field() ?>

                <!-- Personal Info -->
                <div class="section-divider">Personal Info</div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">First Name</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-person-fill input-icon"></i>
                            <input type="text"
                                   name="first_name"
                                   class="form-control"
                                   value="<?= old('first_name') ?>"
                                   placeholder="Juan"
                                   required>
                        </div>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Last Name</label>
                        <div class="input-icon-wrap">
                            <i class="bi bi-person-fill input-icon"></i>
                            <input type="text"
                                   name="last_name"
                                   class="form-control"
                                   value="<?= old('last_name') ?>"
                                   placeholder="Dela Cruz"
                                   required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-at input-icon"></i>
                        <input type="text"
                               name="username"
                               class="form-control"
                               value="<?= old('username') ?>"
                               placeholder="juandc"
                               required>
                    </div>
                </div>

                <!-- Account Details -->
                <div class="section-divider">Account Details</div>

                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-envelope-fill input-icon"></i>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= old('email') ?>"
                               placeholder="juan@example.com"
                               required>
                    </div>
                </div>

                <div class="mb-1">
                    <label class="form-label">Password</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password"
                               name="password"
                               id="reg-password"
                               class="form-control"
                               placeholder="Min. 8 characters"
                               required
                               oninput="checkStrength(this.value)">
                        <button type="button" class="toggle-pass" onclick="togglePass('reg-password','eye1')">
                            <i class="bi bi-eye-fill" id="eye1"></i>
                        </button>
                    </div>
                    <!-- Password Strength -->
                    <div class="strength-wrap">
                        <div class="strength-bar">
                            <div class="strength-seg" id="s1"></div>
                            <div class="strength-seg" id="s2"></div>
                            <div class="strength-seg" id="s3"></div>
                            <div class="strength-seg" id="s4"></div>
                        </div>
                        <div class="strength-label" id="strength-label">Enter a password</div>
                    </div>
                </div>

                <div class="mb-4 mt-3">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-icon-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password"
                               name="password_confirm"
                               id="reg-confirm"
                               class="form-control"
                               placeholder="Repeat password"
                               required>
                        <button type="button" class="toggle-pass" onclick="togglePass('reg-confirm','eye2')">
                            <i class="bi bi-eye-fill" id="eye2"></i>
                        </button>
                    </div>
                </div>

                <!-- Terms -->
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="agree" id="agree" required>
                        <label class="form-check-label terms-text" for="agree">
                            I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-register">
                    <i class="bi bi-person-plus-fill me-2"></i>Create My Account
                </button>

                <div class="text-center mt-3" style="font-size:0.88rem; color:var(--slate);">
                    Already registered?
                    <a href="/login" style="color:var(--blue); font-weight:700; text-decoration:none;">
                        Sign in
                    </a>
                </div>

            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('js/register.js') ?>"></script>
</body>
</html>