<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('donor');

$user_id = $_SESSION['user_id'];
$donations = getQueryResult("
    SELECT d.*, SUM(du.amount) as allocated_amount 
    FROM donations d 
    LEFT JOIN donation_usage du ON d.id = du.donation_id 
    WHERE d.user_id = ? 
    GROUP BY d.id 
    ORDER BY d.donation_date DESC
", [$user_id]);

$totalDonated = getQueryRow("SELECT SUM(amount) as total FROM donations WHERE user_id = ?", [$user_id]);
$totalAllocated = getQueryRow("SELECT SUM(du.amount) as total FROM donation_usage du INNER JOIN donations d ON d.id = du.donation_id WHERE d.user_id = ?", [$user_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Dashboard - <?php echo SITE_NAME; ?></title>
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
                <i class="fas fa-heart"></i> Donor Panel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="make-donation.php">Make Donation</a></li>
                    <li class="nav-item"><a class="nav-link" href="history.php">Donation History</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1><i class="fas fa-chart-line"></i> Donor Dashboard</h1>
                <p class="text-muted">Thank you for your support! Here's your donation impact.</p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row">
            <div class="col-md-4">
                <div class="dashboard-stat">
                    <h6>Total Donated</h6>
                    <div class="stat-value"><?php echo formatCurrency($totalDonated['total'] ?? 0); ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-stat" style="border-left-color: #28a745;">
                    <h6>Total Allocated</h6>
                    <div class="stat-value"><?php echo formatCurrency($totalAllocated['total'] ?? 0); ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-stat" style="border-left-color: #ffc107;">
                    <h6>Donations Count</h6>
                    <div class="stat-value"><?php echo count($donations); ?></div>
                </div>
            </div>
        </div>

        <!-- Quick Action -->
        <div class="row mt-4">
            <div class="col-12">
                <a href="make-donation.php" class="btn btn-lg btn-success">
                    <i class="fas fa-gift"></i> Make Another Donation
                </a>
            </div>
        </div>

        <!-- Recent Donations -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Your Donations</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Amount</th>
                                        <th>Date</th>
                                        <th>Method</th>
                                        <th>Allocated</th>
                                        <th>Remaining</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($donations)): ?>
                                        <?php foreach ($donations as $d): ?>
                                            <tr>
                                                <td><strong><?php echo formatCurrency($d['amount']); ?></strong></td>
                                                <td><?php echo formatDate($d['donation_date']); ?></td>
                                                <td><span class="badge bg-info"><?php echo ucfirst($d['payment_method']); ?></span></td>
                                                <td><?php echo formatCurrency($d['allocated_amount'] ?? 0); ?></td>
                                                <td><?php echo formatCurrency($d['amount'] - ($d['allocated_amount'] ?? 0)); ?></td>
                                                <td><span class="badge bg-success">Completed</span></td>
                                                <td>
                                                    <a href="donation-detail.php?id=<?php echo $d['id']; ?>" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <p>You haven't made any donations yet.</p>
                                                <a href="make-donation.php" class="btn btn-primary">Make Your First Donation</a>
                                            </td>
                                        </tr>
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
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Donor Dashboard.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
