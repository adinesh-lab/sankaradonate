<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// If already logged in, redirect based on role
if (isLoggedIn()) {
    $role = getUserRole();
    switch($role) {
        case 'admin':
            redirectTo('admin/dashboard.php');
        case 'staff':
            redirectTo('staff/dashboard.php');
        case 'donor':
            redirectTo('donor/dashboard.php');
        case 'visitor':
            redirectTo('visitor/dashboard.php');
        case 'member':
            redirectTo('members/dashboard.php');
    }
}

$error = '';
$success = '';
$role_type = isset($_GET['role']) ? sanitize($_GET['role']) : '';

// Validate role type
$valid_roles = ['donor', 'visitor', 'staff'];
if (!in_array($role_type, $valid_roles)) {
    $role_type = 'donor'; // Default role
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $full_name = sanitize($_POST['full_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $role = sanitize($_POST['role'] ?? 'donor');
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password) || empty($full_name) || empty($phone)) {
        $error = 'All fields are required';
    } elseif (strlen($username) < 4) {
        $error = 'Username must be at least 4 characters';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address';
    } elseif (!in_array($role, $valid_roles)) {
        $error = 'Invalid user role selected';
    } else {
        try {
            // Check if username already exists
            $existing_user = getQueryRow("SELECT id FROM users WHERE username = ?", [$username]);
            if ($existing_user) {
                $error = 'Username already exists. Please choose a different one.';
            } else {
                // Check if email already exists
                $existing_email = getQueryRow("SELECT id FROM users WHERE email = ?", [$email]);
                if ($existing_email) {
                    $error = 'Email already registered. Please use a different email.';
                } else {
                    // Hash the password
                    $hashed_password = hashPassword($password);
                    
                    // Insert new user
                    $query = "INSERT INTO users (username, email, password, role, full_name, phone, status, created_at) 
                              VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())";
                    $params = [$username, $email, $hashed_password, $role, $full_name, $phone];
                    
                    executeQuery($query, $params);
                    
                    $success = 'Account created successfully! You can now login with your credentials.';
                    
                    // Clear form
                    $username = '';
                    $email = '';
                    $password = '';
                    $confirm_password = '';
                    $full_name = '';
                    $phone = '';
                }
            }
        } catch (Exception $e) {
            $error = 'An error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .register-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 40px;
            width: 100%;
            max-width: 500px;
        }
        .register-container h2 {
            color: #333;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .register-container p {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-control, .form-select {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 15px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 5px;
            padding: 12px;
            color: white;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
        }
        .btn-register:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .alert {
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .login-link {
            text-align: center;
            margin-top: 20px;
            color: #666;
        }
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .role-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .role-btn {
            flex: 1;
            min-width: 120px;
            padding: 10px 15px;
            border: 2px solid #ddd;
            background: white;
            color: #666;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            text-align: center;
        }
        .role-btn:hover {
            border-color: #667eea;
            color: #667eea;
        }
        .role-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            color: white;
        }
        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }
        .password-strength.weak {
            color: #dc3545;
        }
        .password-strength.medium {
            color: #ffc107;
        }
        .password-strength.strong {
            color: #28a745;
        }
        .role-description {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 13px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <h2><i class="fas fa-user-plus"></i> Create Account</h2>
        <p><?php echo SITE_NAME; ?></p>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <div class="alert alert-info">
                <strong>Next Step:</strong> <a href="login.php" class="alert-link">Go to Login</a> to access your account.
            </div>
        <?php endif; ?>
        
        <!-- Role Selection Tabs -->
        <div class="role-tabs">
            <button type="button" class="role-btn <?php echo ($role_type === 'donor') ? 'active' : ''; ?>" onclick="changeRole('donor')">
                <i class="fas fa-heart"></i> Donor
            </button>
            <button type="button" class="role-btn <?php echo ($role_type === 'visitor') ? 'active' : ''; ?>" onclick="changeRole('visitor')">
                <i class="fas fa-calendar"></i> Visitor
            </button>
            <button type="button" class="role-btn <?php echo ($role_type === 'staff') ? 'active' : ''; ?>" onclick="changeRole('staff')">
                <i class="fas fa-users"></i> Staff
            </button>
        </div>
        
        <!-- Role Description -->
        <div class="role-description" id="role-desc">
            <strong><i class="fas fa-heart"></i> Donor Account:</strong> Make donations and track how your contributions help our beneficiaries. Access your donation history and impact reports.
        </div>
        
        <form method="POST" action="" id="registerForm">
            <input type="hidden" name="role" id="roleInput" value="<?php echo $role_type; ?>">
            
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-user"></i> Full Name</label>
                <input type="text" name="full_name" class="form-control" value="<?php echo $full_name ?? ''; ?>" required autofocus>
                <small class="form-text text-muted">Your complete name</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-envelope"></i> Email Address</label>
                <input type="email" name="email" class="form-control" value="<?php echo $email ?? ''; ?>" required>
                <small class="form-text text-muted">We'll use this to verify your account</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-phone"></i> Phone Number</label>
                <input type="tel" name="phone" class="form-control" value="<?php echo $phone ?? ''; ?>" required>
                <small class="form-text text-muted">Contact number for updates</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-user-circle"></i> Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username ?? ''; ?>" required minlength="4">
                <small class="form-text text-muted">Minimum 4 characters, unique username</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-lock"></i> Password</label>
                <input type="password" name="password" class="form-control" id="password" required minlength="6" onkeyup="checkPasswordStrength()">
                <small class="form-text text-muted">Minimum 6 characters</small>
                <div class="password-strength" id="strength"></div>
            </div>
            
            <div class="mb-3">
                <label class="form-label"><i class="fas fa-lock"></i> Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" required minlength="6">
                <small class="form-text text-muted">Re-enter your password</small>
            </div>
            
            <button type="submit" class="btn btn-register">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php"><i class="fas fa-sign-in-alt"></i> Login here</a>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function changeRole(role) {
            document.getElementById('roleInput').value = role;
            
            // Update active button
            document.querySelectorAll('.role-btn').forEach(btn => btn.classList.remove('active'));
            event.target.closest('.role-btn').classList.add('active');
            
            // Update role description
            const descriptions = {
                donor: '<strong><i class="fas fa-heart"></i> Donor Account:</strong> Make donations and track how your contributions help our beneficiaries. Access your donation history and impact reports.',
                visitor: '<strong><i class="fas fa-calendar"></i> Visitor Account:</strong> Book visits to meet our members. View visit guidelines, manage your visit schedule, and stay updated on availability.',
                staff: '<strong><i class="fas fa-users"></i> Staff Account:</strong> Manage member profiles, track donations, and coordinate visitor visits. Help us serve our beneficiaries efficiently.'
            };
            document.getElementById('role-desc').innerHTML = descriptions[role];
            
            // Update URL without reloading
            window.history.replaceState({}, '', '?role=' + role);
        }
        
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strength = document.getElementById('strength');
            let strengthLevel = '';
            let strengthClass = '';
            
            if (password.length === 0) {
                strength.innerHTML = '';
            } else if (password.length < 6) {
                strengthLevel = 'Too short';
                strengthClass = 'weak';
            } else if (password.length < 8) {
                strengthLevel = 'Weak';
                strengthClass = 'weak';
            } else if (/^[a-zA-Z0-9]*$/.test(password)) {
                strengthLevel = 'Medium';
                strengthClass = 'medium';
            } else if (/[a-z]/.test(password) && /[A-Z]/.test(password) && /[0-9]/.test(password) && /[^a-zA-Z0-9]/.test(password)) {
                strengthLevel = 'Strong';
                strengthClass = 'strong';
            } else {
                strengthLevel = 'Medium';
                strengthClass = 'medium';
            }
            
            strength.innerHTML = strengthLevel ? 'Strength: ' + strengthLevel : '';
            strength.className = 'password-strength ' + strengthClass;
        }
        
        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.querySelector('input[name="password"]').value;
            const confirmPassword = document.querySelector('input[name="confirm_password"]').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
            }
        });
    </script>
</body>
</html>
