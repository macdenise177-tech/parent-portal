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

$error = '';
$success = '';
$user_type = $_GET['type'] ?? 'parent';

// Only allow parent registration (admin accounts created by admin)
if ($user_type !== 'parent') {
    $user_type = 'parent';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Please fill in all required fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } else {
        // Attempt registration as parent
        $result = register($email, $password, $full_name, 'parent', $phone);
        
        if ($result['success']) {
            $success = 'Registration successful! You can now login with your credentials.';
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - School Portal</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <div class="login-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="card shadow-lg border-0">
                        <div class="card-header bg-light text-center py-4">
                            <h1 class="h3 text-primary fw-bold mb-1">
                                <i class="bi bi-mortarboard-fill me-2"></i>School Portal
                            </h1>
                            <p class="text-muted small mb-0">Create Your Parent Account</p>
                        </div>
                        
                        <div class="card-body p-4">
                            <?php if ($error): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <i class="bi bi-exclamation-circle me-2"></i>
                                    <?php echo htmlspecialchars($error); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($success): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle me-2"></i>
                                    <?php echo htmlspecialchars($success); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                                <div class="text-center">
                                    <a href="/index.php" class="btn btn-primary btn-lg">
                                        <i class="bi bi-box-arrow-in-right me-2"></i>Go to Login
                                    </a>
                                </div>
                            <?php else: ?>
                                <form method="POST" action="" id="registerForm">
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="full_name">
                                            <i class="bi bi-person me-1"></i>Full Name <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" id="full_name" name="full_name" class="form-control form-control-lg" 
                                               placeholder="Enter your full name" required
                                               value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="email">
                                            <i class="bi bi-envelope me-1"></i>Email Address <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" id="email" name="email" class="form-control form-control-lg" 
                                               placeholder="Enter your email" required
                                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                                        <div class="form-text">This will be used for login</div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold" for="phone">
                                            <i class="bi bi-telephone me-1"></i>Phone Number
                                        </label>
                                        <input type="tel" id="phone" name="phone" class="form-control form-control-lg" 
                                               placeholder="Enter your phone number"
                                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold" for="password">
                                                <i class="bi bi-lock me-1"></i>Password <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="password" id="password" name="password" class="form-control form-control-lg" 
                                                       placeholder="Create password" required minlength="6">
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password', 'toggleIcon1')">
                                                    <i class="bi bi-eye" id="toggleIcon1"></i>
                                                </button>
                                            </div>
                                            <div class="form-text">Minimum 6 characters</div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold" for="confirm_password">
                                                <i class="bi bi-lock-fill me-1"></i>Confirm Password <span class="text-danger">*</span>
                                            </label>
                                            <div class="input-group">
                                                <input type="password" id="confirm_password" name="confirm_password" class="form-control form-control-lg" 
                                                       placeholder="Confirm password" required minlength="6">
                                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('confirm_password', 'toggleIcon2')">
                                                    <i class="bi bi-eye" id="toggleIcon2"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="terms" required>
                                            <label class="form-check-label" for="terms">
                                                I agree to the <a href="#" class="text-primary">Terms of Service</a> and <a href="#" class="text-primary">Privacy Policy</a>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="bi bi-person-plus me-2"></i>Create Account
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <div class="text-center mt-4">
                                <p class="mb-0">Already have an account? <a class="text-primary fw-semibold" href="parent/login.php">Sign in here</a></p>
                                <p class="mb-0 mt-2"><a href="/parent/login.php" class="text-muted text-decoration-none">Back to login selection</a></p>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-light text-center py-3">
                            <small class="text-muted">
                                <i class="bi bi-info-circle me-1"></i>
                                After registration, contact school admin to link your student
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
        
        // Password confirmation validation
        document.getElementById('registerForm')?.addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                document.getElementById('confirm_password').focus();
            }
        });
    </script>
</body>
</html>
