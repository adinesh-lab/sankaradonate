<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('donor');

$user_id = $_SESSION['user_id'];
$donation = null;

if (isset($_GET['id'])) {
    $donation = getQueryRow("SELECT * FROM donations WHERE id = ? AND user_id = ?", [intval($_GET['id']), $user_id]);
    if (!$donation) {
        redirectTo('donor/dashboard.php');
    }
    
    $usages = getQueryResult("SELECT * FROM donation_usage WHERE donation_id = ?", [intval($_GET['id'])]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donation Details - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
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
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="make-donation.php">Make Donation</a></li>
                    <li class="nav-item"><a class="nav-link active" href="history.php">Donation History</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-receipt"></i> Donation Details</h5>
                    </div>
                    <div class="card-body">
                        <?php if ($donation): ?>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <h6 class="text-muted">Donation Amount</h6>
                                    <h3 class="text-success"><?php echo formatCurrency($donation['amount']); ?></h3>
                                </div>
                                <div class="col-md-6">
                                    <h6 class="text-muted">Donation Date</h6>
                                    <h3><?php echo formatDate($donation['donation_date']); ?></h3>
                                </div>
                            </div>

                            <hr>

                            <h5>How Your Donation Was Used:</h5>
                            
                            <?php if (!empty($usages)): ?>
                                <div class="row mt-3">
                                    <?php 
                                    $total_allocated = 0;
                                    foreach ($usages as $usage): 
                                        $total_allocated += $usage['amount'];
                                    ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="card border-left border-success">
                                                <div class="card-body">
                                                    <h6 class="card-title"><?php echo ucfirst($usage['category']); ?></h6>
                                                    <p class="card-text"><?php echo sanitize($usage['description']); ?></p>
                                                    <h5 class="text-success"><?php echo formatCurrency($usage['amount']); ?></h5>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="alert alert-success mt-4">
                                    <strong>Total Allocated: <?php echo formatCurrency($total_allocated); ?></strong><br>
                                    Remaining: <?php echo formatCurrency($donation['amount'] - $total_allocated); ?>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-hourglass-half"></i> Your donation is pending allocation by the admin team. It will be distributed soon.
                                </div>
                            <?php endif; ?>

                            <hr>

                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Payment Method:</strong> <span class="badge bg-info"><?php echo ucfirst($donation['payment_method']); ?></span></p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Status:</strong> <span class="badge bg-success">Completed</span></p>
                                </div>
                            </div>

                            <a href="dashboard.php" class="btn btn-primary mt-3">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        <?php else: ?>
                            <div class="alert alert-danger">Donation not found</div>
                            <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer mt-5">
        <div class="container">
            <div class="text-center">
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Donor Panel.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
