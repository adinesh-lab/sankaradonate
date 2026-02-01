<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('staff');

$totalMembers = getTotalMembers();
$recentDonations = getQueryResult("SELECT * FROM donations WHERE status = 'completed' ORDER BY donation_date DESC LIMIT 5");
$upcomingVisitors = getQueryResult("SELECT v.*, m.name as member_name FROM visitors v LEFT JOIN members m ON v.member_to_visit = m.id WHERE v.status IN ('pending', 'approved') AND v.visit_date >= CURDATE() ORDER BY v.visit_date");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .dashboard-stat { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); margin-bottom: 20px; border-left: 4px solid #007bff; }
        .dashboard-stat h6 { color: #666; margin-bottom: 10px; font-size: 12px; text-transform: uppercase; }
        .dashboard-stat .stat-value { font-size: 28px; font-weight: 700; color: #333; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-user-tie"></i> Staff Panel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="members.php">Members</a></li>
                    <li class="nav-item"><a class="nav-link" href="donations.php">Donations Usage</a></li>
                    <li class="nav-item"><a class="nav-link" href="visitors.php">Manage Visitors</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1><i class="fas fa-chart-line"></i> Staff Dashboard</h1>
                <p class="text-muted">Welcome, Staff Member! Here's an overview of your responsibilities.</p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row">
            <div class="col-md-4">
                <div class="dashboard-stat">
                    <h6>Total Members</h6>
                    <div class="stat-value"><?php echo $totalMembers; ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-stat" style="border-left-color: #28a745;">
                    <h6>Recent Donations</h6>
                    <div class="stat-value"><?php echo count($recentDonations); ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-stat" style="border-left-color: #ffc107;">
                    <h6>Upcoming Visits</h6>
                    <div class="stat-value"><?php echo count($upcomingVisitors); ?></div>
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
                        <a href="members.php" class="btn btn-outline-primary me-2">
                            <i class="fas fa-users"></i> Update Member Details
                        </a>
                        <a href="donations.php" class="btn btn-outline-success me-2">
                            <i class="fas fa-gift"></i> View Donation Usage
                        </a>
                        <a href="visitors.php" class="btn btn-outline-warning">
                            <i class="fas fa-calendar-check"></i> Schedule Visits
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Donations -->
        <div class="row mt-4">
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
                                        <?php foreach ($recentDonations as $d): ?>
                                            <tr>
                                                <td><?php echo sanitize($d['donor_name']); ?></td>
                                                <td><?php echo formatCurrency($d['amount']); ?></td>
                                                <td><?php echo formatDate($d['donation_date']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="3" class="text-center text-muted">No recent donations</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Upcoming Visits -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Upcoming Visits</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Visitor</th>
                                        <th>Member</th>
                                        <th>Date/Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($upcomingVisitors)): ?>
                                        <?php foreach ($upcomingVisitors as $v): ?>
                                            <tr>
                                                <td><?php echo sanitize($v['name']); ?></td>
                                                <td><?php echo !empty($v['member_name']) ? sanitize($v['member_name']) : 'General'; ?></td>
                                                <td><?php echo formatDate($v['visit_date']) . ' ' . date('H:i', strtotime($v['visit_time'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="3" class="text-center text-muted">No upcoming visits</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer mt-5">
        <div class="container">
            <div class="text-center">
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Staff Dashboard.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
