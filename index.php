<?php
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../parent/dashboard.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Portal - Select Login Type</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="bg-light" style="background: url('school.jpg') center center / cover no-repeat fixed; filter: brightness(1.35);">
    <div class="min-vh-100 d-flex align-items-center justify-content-center py-4" style="background: rgba(255,255,255,0.35); backdrop-filter: blur(1px);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <!-- Header -->
                    <div class="text-center mb-5">
                        <div class="mb-4">
                            <i class="bi bi-mortarboard-fill" style="font-size: 4rem; color: #0d6efd;"></i>
                        </div>
                        <h1 class="h2 fw-bold text-dark mb-2">Welcome to the Parent-School Communication Portal</h1>
                        <p class="text-muted lead" style="text decoration:bold">Stay connected to your children's Accademic progress</p>
                        <p class="text-muted">Select your account type to continue</p>
                    </div>

                    <!-- Login Type Selection -->
                    <div class="row g-4">
                        <!-- Parent Login Card -->
                        <div class="col-md-6">
                            <a href="parent/login.php" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm transition-card">
                                    <div class="card-body text-center p-5">
                                        <div class="mb-4">
                                            <i class="bi bi-people-fill" style="font-size: 3rem; color: #0d6efd;"></i>
                                        </div>
                                        <h3 class="card-title fw-bold text-dark mb-3">Parent Login</h3>
                                        <p class="card-text text-muted mb-4">
                                            Access your student's academic progress, attendance, and school communications
                                        </p>
                                        <button class="btn btn-primary btn-lg w-100">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>Login as Parent
                                        </button>
                                    </div>
                                    <div class="card-footer bg-light border-0 text-center py-3">
                                        <small class="text-muted">First time? <a href="register.php" class="fw-semibold text-primary">Register here</a></small>
                                    </div>
                                </div>
                            </a>
                        </div>

                        <!-- Admin Login Card -->
                        <div class="col-md-6">
                            <a href="admin/login.php" class="text-decoration-none">
                                <div class="card h-100 border-0 shadow-sm transition-card">
                                    <div class="card-body text-center p-5">
                                        <div class="mb-4">
                                            <i class="bi bi-shield-lock-fill" style="font-size: 3rem; color: #198754;"></i>
                                        </div>
                                        <h3 class="card-title fw-bold text-dark mb-3">Admin Login</h3>
                                        <p class="card-text text-muted mb-4">
                                            Manage student records, attendance, results, and send communications to parents
                                        </p>
                                        <button class="btn btn-success btn-lg w-100">
                                            <i class="bi bi-box-arrow-in-right me-2"></i>Login as Admin
                                        </button>
                                    </div>
                                    <div class="card-footer bg-light border-0 text-center py-3">
                                        <small class="text-muted">Admin credentials required</small>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Demo Info -->
                    <div class="alert alert-info mt-5" role="alert">
                        <div class="d-flex">
                            <div class="me-3">
                                <i class="bi bi-info-circle-fill"></i>
                            </div>
                            <div>
                                <h5 class="alert-heading mb-2">Demo Credentials</h5>
                                <p class="mb-1"><strong>Parent:</strong> parent@example.com | <strong>Password:</strong> password</p>
                                <p class="mb-0"><strong>Admin:</strong> admin@school.com | <strong>Password:</strong> password</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .transition-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .transition-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.15) !important;
        }
    </style>
</body>
</html>
