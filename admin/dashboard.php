<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('admin');

$totalMembers = getTotalMembers();
$totalDonations = getTotalDonations();
$children = getMembersByCategory('child');
$elderly = getMembersByCategory('elderly');
$disabled = getMembersByCategory('disabled');

// Get recent donations
$recentDonations = getQueryResult("
    SELECT * FROM donations 
    WHERE status = 'completed' 
    ORDER BY donation_date DESC 
    LIMIT 5
");

// Get pending visitor requests
$pendingVisitors = getQueryResult("
    SELECT * FROM visitors 
    WHERE status = 'pending' 
    ORDER BY visit_date DESC 
    LIMIT 5
");

// Get staff count
$staffResult = getQueryRow("SELECT COUNT(*) as count FROM users WHERE role = 'staff' AND status = 'active'");
$staffCount = $staffResult['count'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-stat { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .dashboard-stat h6 { color: #666; margin-bottom: 10px; font-size: 12px; text-transform: uppercase; }
        .dashboard-stat .stat-value { font-size: 28px; font-weight: 700; color: #333; }
        .dashboard-stat.stat-primary { border-left: 4px solid #007bff; }
        .dashboard-stat.stat-success { border-left: 4px solid #28a745; }
        .dashboard-stat.stat-warning { border-left: 4px solid #ffc107; }
        .dashboard-stat.stat-danger { border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-shield-alt"></i> Admin Panel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="members.php">Members</a></li>
                    <li class="nav-item"><a class="nav-link" href="donations.php">Donations</a></li>
                    <li class="nav-item"><a class="nav-link" href="visitors.php">Visitors</a></li>
                    <li class="nav-item"><a class="nav-link" href="staff.php">Staff</a></li>
                    <li class="nav-item"><a class="nav-link" href="messages.php">Messages</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1><i class="fas fa-chart-line"></i> Dashboard</h1>
                <p class="text-muted">Welcome, Admin! Here's an overview of your organization.</p>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row">
            <div class="col-md-3">
                <div class="dashboard-stat stat-primary">
                    <h6>Total Members</h6>
                    <div class="stat-value"><?php echo $totalMembers; ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-stat stat-success">
                    <h6>Total Donations</h6>
                    <div class="stat-value"><?php echo formatCurrency($totalDonations); ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-stat stat-warning">
                    <h6>Active Staff</h6>
                    <div class="stat-value"><?php echo $staffCount; ?></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-stat stat-danger">
                    <h6>Pending Visitors</h6>
                    <div class="stat-value"><?php echo count($pendingVisitors); ?></div>
                </div>
            </div>
        </div>

        <!-- Member Distribution -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-users"></i> Member Distribution</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="fas fa-child"></i> Children</span>
                                <strong><?php echo $children; ?> (<?php echo round(($children/$totalMembers)*100); ?>%)</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-info" style="width: <?php echo round(($children/$totalMembers)*100); ?>%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="fas fa-user-tie"></i> Elderly</span>
                                <strong><?php echo $elderly; ?> (<?php echo round(($elderly/$totalMembers)*100); ?>%)</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-warning" style="width: <?php echo round(($elderly/$totalMembers)*100); ?>%"></div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span><i class="fas fa-wheelchair"></i> Disabled</span>
                                <strong><?php echo $disabled; ?> (<?php echo round(($disabled/$totalMembers)*100); ?>%)</strong>
                            </div>
                            <div class="progress">
                                <div class="progress-bar bg-danger" style="width: <?php echo round(($disabled/$totalMembers)*100); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-gift"></i> Recent Donations</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Donor</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($recentDonations)): ?>
                                        <?php foreach ($recentDonations as $donation): ?>
                                            <tr>
                                                <td><?php echo sanitize($donation['donor_name']); ?></td>
                                                <td><strong><?php echo formatCurrency($donation['amount']); ?></strong></td>
                                                <td><?php echo formatDate($donation['donation_date']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">No donations yet</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="donations.php" class="btn btn-sm btn-primary">View All Donations</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0"><i class="fas fa-bolt"></i> Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <a href="members.php?action=add" class="btn btn-outline-primary w-100 mb-2">
                                    <i class="fas fa-user-plus"></i> Add Member
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="visitors.php" class="btn btn-outline-warning w-100 mb-2">
                                    <i class="fas fa-calendar-check"></i> Review Visitors
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="donations.php?action=allocate" class="btn btn-outline-success w-100 mb-2">
                                    <i class="fas fa-money-bill"></i> Allocate Donations
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="staff.php" class="btn btn-outline-info w-100 mb-2">
                                    <i class="fas fa-users-cog"></i> Manage Staff
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer mt-5">
        <div class="container">
            <div class="text-center">
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Admin Dashboard.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
