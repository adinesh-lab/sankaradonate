<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('staff');

$usages = getQueryResult("
    SELECT du.*, d.donor_name, d.amount as total_amount, d.donation_date 
    FROM donation_usage du 
    INNER JOIN donations d ON du.donation_id = d.id 
    ORDER BY du.usage_date DESC
");

// Group by category
$byCategory = [];
foreach ($usages as $usage) {
    $category = $usage['category'];
    if (!isset($byCategory[$category])) {
        $byCategory[$category] = [];
    }
    $byCategory[$category][] = $usage;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donations Usage - Staff - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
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
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="members.php">Members</a></li>
                    <li class="nav-item"><a class="nav-link active" href="donations.php">Donations Usage</a></li>
                    <li class="nav-item"><a class="nav-link" href="visitors.php">Manage Visitors</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1><i class="fas fa-gift"></i> Donations Usage Report</h1>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <?php
            $totalByCategory = [];
            foreach ($byCategory as $category => $items) {
                $total = 0;
                foreach ($items as $item) {
                    $total += $item['amount'];
                }
                $totalByCategory[$category] = $total;
            }
            
            $colors = ['Food' => 'primary', 'Medicine' => 'danger', 'Maintenance' => 'warning', 'Clothing' => 'info', 'Education' => 'success'];
            
            foreach ($totalByCategory as $category => $total):
                $color = $colors[$category] ?? 'secondary';
            ?>
                <div class="col-md-4 mb-3">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo $category; ?></h6>
                            <h3 class="text-<?php echo $color; ?>"><?php echo formatCurrency($total); ?></h3>
                            <small class="text-muted"><?php echo count($byCategory[$category]); ?> allocation(s)</small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Detailed Usage -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">All Donation Usage</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Donor</th>
                                        <th>Category</th>
                                        <th>Amount</th>
                                        <th>Usage Date</th>
                                        <th>Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($usages)): ?>
                                        <?php foreach ($usages as $u): ?>
                                            <tr>
                                                <td><strong><?php echo sanitize($u['donor_name']); ?></strong></td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo $u['category']; ?></span>
                                                </td>
                                                <td><?php echo formatCurrency($u['amount']); ?></td>
                                                <td><?php echo formatDate($u['usage_date']); ?></td>
                                                <td><?php echo !empty($u['description']) ? sanitize($u['description']) : '-'; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">No donation usage found</td>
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
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Staff Panel.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
