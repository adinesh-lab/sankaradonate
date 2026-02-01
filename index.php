<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$totalMembers = getTotalMembers();
$children = getMembersByCategory('child');
$elderly = getMembersByCategory('elderly');
$disabled = getMembersByCategory('disabled');
$totalDonations = getTotalDonations();

// Get latest donations
$latestDonations = getQueryResult("
    SELECT d.*, SUM(du.amount) as usage_amount 
    FROM donations d 
    LEFT JOIN donation_usage du ON d.id = du.donation_id 
    WHERE d.status = 'completed' 
    GROUP BY d.id 
    ORDER BY d.donation_date DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="members.php">Members</a></li>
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

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title">Sri Sankara Sevalayam</h1>
            <p class="hero-subtitle">Community Welfare Management System</p>
            <p class="hero-description">Dedicated to serving orphans, elderly, and disabled individuals with compassion and care</p>
            <a href="about.php" class="btn btn-light btn-lg">Learn More</a>
            <?php if (!isLoggedIn()): ?>
                <a href="login.php" class="btn btn-outline-light btn-lg ms-2">Login</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="stat-card">
                        <h3 class="stat-number"><?php echo $totalMembers; ?></h3>
                        <p class="stat-label">Total Members</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <h3 class="stat-number"><?php echo $children; ?></h3>
                        <p class="stat-label">Children</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <h3 class="stat-number"><?php echo $elderly; ?></h3>
                        <p class="stat-label">Elderly People</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-card">
                        <h3 class="stat-number"><?php echo $disabled; ?></h3>
                        <p class="stat-label">Disabled Persons</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title">Our Services</h2>
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <i class="fas fa-home"></i>
                        <h5>Orphanage Care</h5>
                        <p>Safe and nurturing environment for orphaned children with education and healthcare</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <i class="fas fa-users"></i>
                        <h5>Elderly Care</h5>
                        <p>Compassionate care and support for senior citizens with dignity and respect</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <i class="fas fa-wheelchair"></i>
                        <h5>Disability Support</h5>
                        <p>Specialized care and rehabilitation for people with disabilities</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <i class="fas fa-heart"></i>
                        <h5>Community Help</h5>
                        <p>Integrated approach to welfare and development of all members</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Donations Section -->
    <section class="donations-section">
        <div class="container">
            <h2 class="section-title">Latest Donations & Impact</h2>
            <p class="text-center text-muted mb-4">Total donations received: <strong><?php echo formatCurrency($totalDonations); ?></strong></p>
            
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>Donor</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Usage Breakdown</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($latestDonations as $donation): ?>
                            <tr>
                                <td><?php echo sanitize($donation['donor_name']); ?></td>
                                <td><strong><?php echo formatCurrency($donation['amount']); ?></strong></td>
                                <td><?php echo formatDate($donation['donation_date']); ?></td>
                                <td>
                                    <?php
                                    $usages = getQueryResult("SELECT category, amount FROM donation_usage WHERE donation_id = ?", [$donation['id']]);
                                    if (!empty($usages)):
                                        foreach ($usages as $usage):
                                            echo '<span class="badge bg-info">' . ucfirst($usage['category']) . ': ' . formatCurrency($usage['amount']) . '</span> ';
                                        endforeach;
                                    else:
                                        echo '<span class="text-muted">Pending allocation</span>';
                                    endif;
                                    ?>
                                </td>
                                <td><span class="badge bg-success">Completed</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section">
        <div class="container text-center">
            <h2>Make a Difference</h2>
            <p>Your contribution can change lives. Help us serve those in need.</p>
            <?php if (isLoggedIn() && getUserRole() === 'donor'): ?>
                <a href="donor/make-donation.php" class="btn btn-light btn-lg">Make a Donation</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-light btn-lg">Donate Now</a>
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
