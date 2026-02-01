<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$category_filter = $_GET['category'] ?? '';
$members = [];

if (!empty($category_filter)) {
    $members = getQueryResult("SELECT * FROM members WHERE category = ? AND status = 'active' ORDER BY name", [$category_filter]);
} else {
    $members = getQueryResult("SELECT * FROM members WHERE status = 'active' ORDER BY category, name");
}

$children = getMembersByCategory('child');
$elderly = getMembersByCategory('elderly');
$disabled = getMembersByCategory('disabled');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hand-holding-heart"></i> <?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link active" href="members.php">Members</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <?php echo ucfirst(getUserRole()); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php
                                $role = getUserRole();
                                $dashboards = [
                                    'admin' => 'admin/dashboard.php',
                                    'staff' => 'staff/dashboard.php',
                                    'donor' => 'donor/dashboard.php',
                                    'visitor' => 'visitor/dashboard.php',
                                    'member' => 'members/dashboard.php'
                                ];
                                if (isset($dashboards[$role])):
                                ?>
                                <li><a class="dropdown-item" href="<?php echo $dashboards[$role]; ?>">Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Our Members</h1>
            <p>Meet the individuals we serve and support</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <h5>Filter by Category:</h5>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <a href="members.php" class="btn btn-outline-primary w-100 <?php echo empty($category_filter) ? 'active' : ''; ?>">
                        <i class="fas fa-users"></i> All (<?php echo $children + $elderly + $disabled; ?>)
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="members.php?category=child" class="btn btn-outline-primary w-100 <?php echo $category_filter === 'child' ? 'active' : ''; ?>">
                        <i class="fas fa-child"></i> Children (<?php echo $children; ?>)
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="members.php?category=elderly" class="btn btn-outline-primary w-100 <?php echo $category_filter === 'elderly' ? 'active' : ''; ?>">
                        <i class="fas fa-user-tie"></i> Elderly (<?php echo $elderly; ?>)
                    </a>
                </div>
                <div class="col-md-3 mb-3">
                    <a href="members.php?category=disabled" class="btn btn-outline-primary w-100 <?php echo $category_filter === 'disabled' ? 'active' : ''; ?>">
                        <i class="fas fa-wheelchair"></i> Disabled (<?php echo $disabled; ?>)
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Members Display Section -->
    <section class="members-section">
        <div class="container">
            <?php if (empty($members)): ?>
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> No members found in this category.
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($members as $member): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="member-card">
                                <div class="member-photo">
                                    <?php if (!empty($member['photo']) && file_exists(UPLOAD_PATH . $member['photo'])): ?>
                                        <img src="<?php echo UPLOAD_URL . $member['photo']; ?>" alt="<?php echo sanitize($member['name']); ?>">
                                    <?php else: ?>
                                        <div class="placeholder-photo">
                                            <?php
                                            if ($member['category'] === 'child') {
                                                echo '<i class="fas fa-child"></i>';
                                            } elseif ($member['category'] === 'elderly') {
                                                echo '<i class="fas fa-user-tie"></i>';
                                            } else {
                                                echo '<i class="fas fa-wheelchair"></i>';
                                            }
                                            ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="member-info">
                                    <h5><?php echo sanitize($member['name']); ?></h5>
                                    <p class="member-meta">
                                        <span class="badge bg-info"><?php echo ucfirst($member['category']); ?></span>
                                        <span class="member-age"><?php echo intval($member['age']); ?> years</span>
                                    </p>
                                    <p class="member-health">
                                        <strong>Health:</strong> <?php echo !empty($member['health_condition']) ? sanitize($member['health_condition']) : 'Good'; ?>
                                    </p>
                                    <p class="member-description">
                                        <?php echo !empty($member['description']) ? substr(sanitize($member['description']), 0, 100) . '...' : 'No description'; ?>
                                    </p>
                                    <?php if (isLoggedIn() && getUserRole() === 'visitor'): ?>
                                        <a href="visitor/book-visit.php?member_id=<?php echo $member['id']; ?>" class="btn btn-sm btn-primary w-100">
                                            <i class="fas fa-calendar-check"></i> Book Visit
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p>Community Welfare Management System dedicated to serving those in need with compassion and integrity.</p>
                </div>
                <div class="col-md-6">
                    <h5>Contact Information</h5>
                    <p><i class="fas fa-envelope"></i> <?php echo ORGANIZATION_EMAIL; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo ORGANIZATION_PHONE; ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo ORGANIZATION_ADDRESS; ?></p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
