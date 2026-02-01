<?php
// ===================================
// Database Connection Configuration
// ===================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'sankaradonate');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// ===================================
// Site Configuration
// ===================================

define('SITE_NAME', 'Sri Sankara Sevalayam');
define('SITE_URL', 'http://localhost/sankaradonate/');
define('ORGANIZATION_EMAIL', 'sss.karuvalurtrust@gmail.com');
define('ORGANIZATION_PHONE', '6383659244');
define('ORGANIZATION_ADDRESS', '6-216/160, Kallankadu Thottam, Ramanathapuram, Karuvalur, Avinashi, Tirupur');

// File paths
define('UPLOAD_PATH', __DIR__ . '/../assets/images/');
define('UPLOAD_URL', SITE_URL . 'assets/images/');

// Session timeout (in seconds)
define('SESSION_TIMEOUT', 3600);

// Pagination
define('ITEMS_PER_PAGE', 10);
