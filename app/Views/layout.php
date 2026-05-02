<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Per-page styles -->
    <?= $this->renderSection('styles') ?>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
        }
        .table th {
            background-color: #343a40;
            color: #fff;
        }
        .btn-action {
            margin-right: 4px;
        }
        footer {
            background-color: #343a40;
            color: #adb5bd;
            padding: 1rem 0;
            margin-top: 3rem;
            text-align: center;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>

    <!-- Navbar (hidden on modern EduTrack pages) -->
    <?php if (!isset($hideNav) || !$hideNav): ?>
    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/students">
                <i class="bi bi-mortarboard-fill me-2"></i>Student Management
            </a>
            <ul class="navbar-nav ms-auto flex-row">
                <li class="nav-item me-3">
                    <a class="nav-link active" href="/students">
                        <i class="bi bi-people-fill me-1"></i>Students
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/students/create">
                        <i class="bi bi-person-plus-fill me-1"></i>Add New
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <?php endif; ?>

    <!-- Flash Messages -->
    <?php if (!isset($hideNav) || !$hideNav): ?>
    <div class="container mt-3">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Main Content -->
    <?php if (!isset($hideNav) || !$hideNav): ?>
        <div class="container mt-4">
            <?= $this->renderSection('content') ?>
        </div>
    <?php else: ?>
        <?= $this->renderSection('content') ?>
    <?php endif; ?>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Student Management System &mdash; CodeIgniter 4 &amp; Bootstrap 5</p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>

</body>
</html>