<?= $this->extend('layout') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="/css/student-index.css">
<link rel="stylesheet" href="/css/create.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="modern-container">

    <!-- Animated Background -->
    <div class="bg-animated">
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
    </div>

    <!-- Top Navigation Bar -->
    <nav class="top-nav">
        <div class="nav-brand">
            <div class="brand-icon">
                <i class="bi bi-mortarboard-fill"></i>
            </div>
            <div class="brand-text">
                <h1>EduTrack</h1>
                <span>Student Management Portal</span>
            </div>
        </div>
        <div class="nav-actions">
            <button class="nav-btn" onclick="window.location.href='/students'">
                <i class="bi bi-arrow-left"></i>
                <span>Back</span>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="content-grid">
        <div class="form-wrapper glass-card">

            <!-- Form Header -->
            <div class="form-header">
                <div class="form-header-icon" style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);">
                    <i class="bi bi-pencil-fill"></i>
                </div>
                <div>
                    <h2 class="form-title">Edit Student</h2>
                    <p class="form-subtitle">
                        Editing: <strong><?= esc($student['first_name'] . ' ' . $student['last_name']) ?></strong>
                        &mdash; Added on <?= date('F d, Y', strtotime($student['created_at'])) ?>
                    </p>
                </div>
            </div>

            <!-- Validation Errors -->
            <?php if (isset($validation) && $validation !== null): ?>
                <div class="alert-error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>
                        <strong>Please fix the following errors:</strong>
                        <?= $validation->listErrors() ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="post" action="/students/update/<?= esc($student['id']) ?>">
                <?= csrf_field() ?>

                <!-- Student Number -->
                <div class="form-group">
                    <label class="form-label" for="student_number">
                        Student Number <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-hash input-icon"></i>
                        <input type="text"
                               name="student_number"
                               id="student_number"
                               class="form-input <?= (isset($validation) && $validation?->hasError('student_number')) ? 'input-error' : '' ?>"
                               value="<?= esc($student['student_number']) ?>"
                               placeholder="e.g. 2024-0001">
                    </div>
                    <?php if (isset($validation) && $validation?->hasError('student_number')): ?>
                        <p class="error-msg"><i class="bi bi-x-circle"></i> <?= $validation->getError('student_number') ?></p>
                    <?php endif; ?>
                </div>

                <!-- First & Last Name -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="first_name">
                            First Name <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text"
                                   name="first_name"
                                   id="first_name"
                                   class="form-input <?= (isset($validation) && $validation?->hasError('first_name')) ? 'input-error' : '' ?>"
                                   value="<?= esc($student['first_name']) ?>">
                        </div>
                        <?php if (isset($validation) && $validation?->hasError('first_name')): ?>
                            <p class="error-msg"><i class="bi bi-x-circle"></i> <?= $validation->getError('first_name') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="last_name">
                            Last Name <span class="required">*</span>
                        </label>
                        <div class="input-wrapper">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text"
                                   name="last_name"
                                   id="last_name"
                                   class="form-input <?= (isset($validation) && $validation?->hasError('last_name')) ? 'input-error' : '' ?>"
                                   value="<?= esc($student['last_name']) ?>">
                        </div>
                        <?php if (isset($validation) && $validation?->hasError('last_name')): ?>
                            <p class="error-msg"><i class="bi bi-x-circle"></i> <?= $validation->getError('last_name') ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Email -->
                <div class="form-group">
                    <label class="form-label" for="email">
                        Email Address <span class="required">*</span>
                    </label>
                    <div class="input-wrapper">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-input <?= (isset($validation) && $validation?->hasError('email')) ? 'input-error' : '' ?>"
                               value="<?= esc($student['email']) ?>">
                    </div>
                    <?php if (isset($validation) && $validation?->hasError('email')): ?>
                        <p class="error-msg"><i class="bi bi-x-circle"></i> <?= $validation->getError('email') ?></p>
                    <?php endif; ?>
                </div>

                <!-- Course -->
                <div class="form-group">
                    <label class="form-label" for="course">Course</label>
                    <div class="input-wrapper">
                        <i class="bi bi-book input-icon"></i>
                        <input type="text"
                               name="course"
                               id="course"
                               class="form-input"
                               value="<?= esc($student['course']) ?>"
                               placeholder="e.g. BSIT, BSCS">
                    </div>
                    <p class="form-hint"><i class="bi bi-info-circle"></i> Optional field.</p>
                </div>

                <!-- Buttons -->
                <div class="form-actions">
                    <button type="submit" class="btn-save" style="background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);">
                        <i class="bi bi-floppy-fill"></i>
                        Update Student
                    </button>
                    <a href="/students" class="btn-cancel-link">
                        <i class="bi bi-x-circle"></i>
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>