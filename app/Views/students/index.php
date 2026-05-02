<?= $this->extend('layout') ?>
<?= $this->section('styles') ?>
<link rel="stylesheet" href="/css/student-index.css">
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
            <button class="nav-btn" id="themeToggle" title="Toggle Theme">
                <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button class="nav-btn nav-btn-primary" onclick="window.location.href='/students/create'">
                <i class="bi bi-plus-lg"></i>
                <span>New Student</span>
            </button>
            <button class="nav-btn nav-btn-logout" onclick="handleLogout()" title="Logout">
                <i class="bi bi-box-arrow-right"></i>
            </button>
        </div>
    </nav>

    <!-- Flash Messages (inside modern layout) -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="flash-message flash-success">
            <i class="bi bi-check-circle-fill"></i>
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="flash-message flash-error">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Main Content Grid -->
    <div class="content-grid">

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card glass-card" data-stat="students">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number counter" data-target="<?= count($students) ?>">0</h3>
                    <p class="stat-label">Total Students</p>
                </div>
                <div class="stat-trend trend-up">
                    <i class="bi bi-arrow-up"></i> 12%
                </div>
            </div>

            <div class="stat-card glass-card" data-stat="active">
                <div class="stat-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number counter" data-target="<?= count($students) ?>">0</h3>
                    <p class="stat-label">Active Records</p>
                </div>
                <div class="stat-trend trend-up">
                    <i class="bi bi-arrow-up"></i> 8%
                </div>
            </div>

            <div class="stat-card glass-card" data-stat="courses">
                <div class="stat-icon">
                    <i class="bi bi-journal-code"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number">5</h3>
                    <p class="stat-label">Courses</p>
                </div>
                <div class="stat-trend trend-neutral">
                    <i class="bi bi-dash"></i> 0%
                </div>
            </div>

            <div class="stat-card glass-card" data-stat="updated">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-content">
                    <h3 class="stat-number"><?= date('d') ?></h3>
                    <p class="stat-label"><?= date('M Y') ?></p>
                </div>
                <div class="stat-trend trend-neutral">
                    <i class="bi bi-clock"></i> Today
                </div>
            </div>
        </div>

        <!-- Students Table Section -->
        <div class="table-container glass-card">
            <div class="table-header">
                <h2>
                    <i class="bi bi-list-ul"></i>
                    Student Directory
                </h2>
                <div class="table-controls">
                    <div class="search-box">
                        <i class="bi bi-search"></i>
                        <input type="text" id="searchInput" placeholder="Search students...">
                    </div>
                    <button class="filter-btn">
                        <i class="bi bi-funnel"></i>
                        Filter
                    </button>
                </div>
            </div>

            <?php if (empty($students)): ?>
                <div class="empty-state">
                    <div class="empty-illustration">
                        <div class="empty-icon-wrapper">
                            <i class="bi bi-inbox"></i>
                        </div>
                        <div class="empty-glow"></div>
                    </div>
                    <h3>No Students Yet</h3>
                    <p>Your student database is empty. Start by adding your first student record.</p>
                    <button class="btn-empty-cta" onclick="window.location.href='/students/create'">
                        <i class="bi bi-plus-circle-fill"></i>
                        Add First Student
                    </button>
                </div>
            <?php else: ?>
                <div class="students-grid">
                    <?php foreach ($students as $index => $student): ?>
                        <div class="student-card"
                             data-student-id="<?= $student['id'] ?>"
                             style="animation-delay: <?= $index * 0.05 ?>s">

                            <div class="student-card-header">
                                <div class="student-avatar-large">
                                    <div class="avatar-inner">
                                        <?= strtoupper(substr($student['first_name'], 0, 1) . substr($student['last_name'], 0, 1)) ?>
                                    </div>
                                    <div class="avatar-ring"></div>
                                </div>
                                <div class="student-status status-active">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                            </div>

                            <div class="student-card-body">
                                <h3 class="student-name">
                                    <?= esc($student['first_name']) . ' ' . esc($student['last_name']) ?>
                                </h3>
                                <div class="student-meta">
                                    <div class="meta-item">
                                        <i class="bi bi-hash"></i>
                                        <span><?= esc($student['student_number']) ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="bi bi-envelope"></i>
                                        <span><?= esc($student['email']) ?></span>
                                    </div>
                                    <?php if (!empty($student['course'])): ?>
                                        <div class="meta-item">
                                            <i class="bi bi-book"></i>
                                            <span class="course-tag course-<?= strtolower(esc($student['course'])) ?>">
                                                <?= esc($student['course']) ?>
                                            </span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="meta-item">
                                        <i class="bi bi-calendar3"></i>
                                        <span><?= date('M d, Y', strtotime($student['created_at'])) ?></span>
                                    </div>
                                </div>
                            </div>

                            <div class="student-card-footer">
                                <button class="card-action-btn btn-view"
                                        onclick="viewStudent(<?= $student['id'] ?>)">
                                    <i class="bi bi-eye"></i>
                                    View
                                </button>
                                <button class="card-action-btn btn-edit"
                                        onclick="window.location.href='/students/edit/<?= $student['id'] ?>'">
                                    <i class="bi bi-pencil"></i>
                                    Edit
                                </button>
                                <button class="card-action-btn btn-delete"
                                        onclick="handleDelete(<?= $student['id'] ?>, '<?= esc($student['first_name']) ?> <?= esc($student['last_name']) ?>')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<!-- Load External Scripts -->
<script src="<?= base_url('js/students-modern.js') ?>"></script>

<?= $this->endSection() ?>