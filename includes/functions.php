<?php
// ===================================
// Session Management and Functions
// ===================================

require_once __DIR__ . '/config.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ===================================
// Session Functions
// ===================================

function setUserSession($user_id, $username, $role) {
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    $_SESSION['role'] = $role;
    $_SESSION['login_time'] = time();
}

function getUserSession() {
    if (isset($_SESSION['user_id'])) {
        return [
            'user_id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'role' => $_SESSION['role']
        ];
    }
    return null;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

function logout() {
    session_unset();
    session_destroy();
}

function checkSessionTimeout() {
    if (isset($_SESSION['login_time'])) {
        if (time() - $_SESSION['login_time'] > SESSION_TIMEOUT) {
            logout();
            return false;
        }
    }
    return true;
}

function hasRole($required_role) {
    if (!isLoggedIn()) {
        return false;
    }
    if (is_array($required_role)) {
        return in_array(getUserRole(), $required_role);
    }
    return getUserRole() === $required_role;
}

function redirectIfNotLoggedIn($redirect_to = 'login.php') {
    if (!isLoggedIn()) {
        header("Location: " . SITE_URL . $redirect_to);
        exit;
    }
}

function redirectIfNoAccess($required_roles = [], $redirect_to = 'index.php') {
    if (!isLoggedIn()) {
        header("Location: " . SITE_URL . "login.php");
        exit;
    }
    
    if (!empty($required_roles) && !hasRole($required_roles)) {
        header("Location: " . SITE_URL . $redirect_to);
        exit;
    }
}

// ===================================
// Database Functions
// ===================================

function executeQuery($query, $params = []) {
    global $conn;
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        throw new Exception("Query preparation failed: " . $conn->error);
    }
    
    if (!empty($params)) {
        $types = '';
        foreach ($params as $param) {
            if (is_int($param)) {
                $types .= 'i';
            } elseif (is_float($param)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        
        $stmt->bind_param($types, ...$params);
    }
    
    if (!$stmt->execute()) {
        throw new Exception("Query execution failed: " . $stmt->error);
    }
    
    return $stmt;
}

function getQueryResult($query, $params = []) {
    $stmt = executeQuery($query, $params);
    $result = $stmt->get_result();
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getQueryRow($query, $params = []) {
    $stmt = executeQuery($query, $params);
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getLastInsertId() {
    global $conn;
    return $conn->insert_id;
}

// ===================================
// Utility Functions
// ===================================

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function formatDate($date) {
    if (empty($date)) return '';
    return date('d-m-Y', strtotime($date));
}

function formatDateTime($datetime) {
    if (empty($datetime)) return '';
    return date('d-m-Y H:i:s', strtotime($datetime));
}

function formatCurrency($amount) {
    return '₹ ' . number_format($amount, 2);
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

function redirectTo($path) {
    header("Location: " . SITE_URL . $path);
    exit;
}

function setFlashMessage($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'info';
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        return ['type' => $type, 'message' => $message];
    }
    return null;
}

function displayFlashMessage() {
    $flash = getFlashMessage();
    if ($flash) {
        $class = 'alert-' . $flash['type'];
        echo '<div class="alert ' . $class . ' alert-dismissible fade show" role="alert">';
        echo $flash['message'];
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
    }
}

// ===================================
// Member Count Functions
// ===================================

function getTotalMembers() {
    $result = getQueryRow("SELECT COUNT(*) as count FROM members WHERE status = 'active'");
    return $result['count'] ?? 0;
}

function getMembersByCategory($category) {
    $result = getQueryRow("SELECT COUNT(*) as count FROM members WHERE category = ? AND status = 'active'", [$category]);
    return $result['count'] ?? 0;
}

function getTotalDonations() {
    $result = getQueryRow("SELECT SUM(amount) as total FROM donations WHERE status = 'completed'");
    return $result['total'] ?? 0;
}
