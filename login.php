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
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Username and password are required';
    } else {
        try {
            $user = getQueryRow("SELECT * FROM users WHERE username = ? AND status = 'active'", [$username]);
            
            if ($user && verifyPassword($password, $user['password'])) {
                setUserSession($user['id'], $user['username'], $user['role']);
                setFlashMessage('success', 'Login successful!');
                
                switch($user['role']) {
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
            } else {
                $error = 'Invalid username or password';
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
    <title>Login - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            padding: 40px;
            width: 100%;
            max-width: 400px;
        }
        .login-container h2 {
            color: #333;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .login-container p {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-control {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 15px;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 5px;
            padding: 12px;
            color: white;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
        }
        .btn-login:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .alert {
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .demo-creds {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-top: 25px;
            font-size: 12px;
        }
        .demo-creds h6 {
            margin-top: 0;
            color: #333;
            font-weight: 600;
        }
        .demo-creds p {
            margin: 5px 0;
            color: #666;
        }
        .demo-creds code {
            background: white;
            padding: 2px 6px;
            border-radius: 3px;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2><?php echo SITE_NAME; ?></h2>
        <p>Community Welfare Management System</p>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="<?php echo $username; ?>" required autofocus>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-login">Login</button>
        </form>
        
        <div style="text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ddd;">
            <p style="color: #666; margin-bottom: 0;">Don't have an account?</p>
            <a href="register.php" style="color: #667eea; font-weight: 600; text-decoration: none; display: inline-block; margin-top: 10px;">
                <i class="fas fa-user-plus"></i> Create a New Account
            </a>
        </div>
        
        <div class="demo-creds">
            <h6><i class="fas fa-key"></i> Demo Credentials:</h6>
            <p><strong>Admin:</strong> <code>admin</code> / <code>SankaraAdmin@2026</code></p>
            <p><strong>Staff:</strong> <code>staff1</code> / <code>StaffMgmt#456</code></p>
            <p><strong>Donor:</strong> <code>donor1</code> / <code>DonorHub$123</code></p>
            <p><strong>Visitor:</strong> <code>visitor1</code> / <code>VisitPass@456</code></p>
            <p><strong>Member:</strong> <code>member1</code> / <code>MemberPortal#2026</code></p>
            <hr style="margin: 10px 0;">
            <p style="margin: 0; font-size: 11px; color: #999;"><i class="fas fa-info-circle"></i> Or register as a new Donor, Visitor, or Staff member</p>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
