<?php
// One-time admin password reset script.
// Place in a development/local environment only. Run once and delete this file.

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Restrict to localhost only
$allowed = ['127.0.0.1', '::1'];
$remote = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
if (!in_array($remote, $allowed, true)) {
    http_response_code(403);
    echo "Forbidden. This script may only be run from localhost.";
    exit;
}

$newPassword = 'SankaraAdmin@2026';
$hash = hashPassword($newPassword);

try {
    $stmt = executeQuery("UPDATE users SET password = ? WHERE username = ?", [$hash, 'admin']);
    echo "Admin password has been reset to: <strong>" . htmlspecialchars($newPassword) . "</strong>.\n";
    echo "Please delete this file (tools/reset_admin_password.php) after use.";
} catch (Exception $e) {
    http_response_code(500);
    echo "Error resetting password: " . htmlspecialchars($e->getMessage());
}
