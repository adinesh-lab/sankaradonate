<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('donor');

$user_id = $_SESSION['user_id'];
$donations = getQueryResult("SELECT * FROM donations WHERE user_id = ? ORDER BY donation_date DESC", [$user_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation History - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php"><i class="fas fa-heart"></i> Donor Panel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="make-donation.php">Make Donation</a></li>
                    <li class="nav-item"><a class="nav-link active" href="history.php">Donation History</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row mb-3">
            <div class="col-12">
                <h1><i class="fas fa-history"></i> Donation History</h1>
                <p class="text-muted">Your past donations and allocation details.</p>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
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
                                            <?php $alloc = getQueryRow("SELECT SUM(amount) as total FROM donation_usage WHERE donation_id = ?", [$d['id']]); ?>
                                            <?php $allocated = floatval($alloc['total'] ?? 0); ?>
                                            <tr>
                                                <td><strong><?php echo formatCurrency($d['amount']); ?></strong></td>
                                                <td><?php echo formatDate($d['donation_date']); ?></td>
                                                <td><span class="badge bg-info"><?php echo sanitize($d['payment_method']); ?></span></td>
                                                <td><?php echo formatCurrency($allocated); ?></td>
                                                <td><?php echo formatCurrency($d['amount'] - $allocated); ?></td>
                                                <td><span class="badge bg-<?php echo ($d['status'] === 'completed') ? 'success' : 'secondary'; ?>"><?php echo ucfirst($d['status']); ?></span></td>
                                                <td>
                                                    <a href="donation-detail.php?id=<?php echo intval($d['id']); ?>" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-eye"></i> View
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <p>No donations found.</p>
                                                <a href="make-donation.php" class="btn btn-primary">Make a Donation</a>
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
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. Donor History.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>