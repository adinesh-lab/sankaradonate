<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('donor');

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $user = getQueryRow("SELECT * FROM users WHERE id = ?", [$user_id]);
        
        $amount = floatval($_POST['amount']);
        $payment_method = sanitize($_POST['payment_method']);
        
        if ($amount <= 0) {
            $message = '<div class="alert alert-danger">Please enter a valid amount</div>';
        } else {
            executeQuery(
                "INSERT INTO donations (user_id, donor_name, donor_email, donor_phone, amount, donation_date, payment_method, status) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'completed')",
                [
                    $user_id,
                    $user['full_name'],
                    $user['email'],
                    $user['phone'],
                    $amount,
                    date('Y-m-d'),
                    $payment_method
                ]
            );
            
            setFlashMessage('success', 'Thank you for your generous donation of ' . formatCurrency($amount));
            header("Location: dashboard.php");
            exit;
        }
    } catch (Exception $e) {
        $message = '<div class="alert alert-danger">An error occurred: ' . $e->getMessage() . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Donation - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link active" href="make-donation.php">Make Donation</a></li>
                    <li class="nav-item"><a class="nav-link" href="history.php">Donation History</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-gift"></i> Make a Donation</h5>
                    </div>
                    <div class="card-body">
                        <?php echo $message; ?>
                        
                        <div class="alert alert-info">
                            <strong>Your donation will help us serve our 50 members including:</strong>
                            <ul class="mb-0">
                                <li>20 Children in our orphanage</li>
                                <li>20 Elderly individuals in our old age home</li>
                                <li>10 Disabled persons requiring special care</li>
                            </ul>
                        </div>

                        <form method="POST" action="make-donation.php">
                            <div class="mb-3">
                                <label class="form-label">Donation Amount (₹) *</label>
                                <input type="number" name="amount" class="form-control form-control-lg" placeholder="Enter amount" min="1" step="0.01" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Payment Method *</label>
                                <select name="payment_method" class="form-control" required>
                                    <option value="">Select Payment Method</option>
                                    <option value="cash">Cash</option>
                                    <option value="online">Online Transfer</option>
                                    <option value="cheque">Cheque</option>
                                </select>
                            </div>

                            <div class="mb-3 p-3 bg-light border rounded">
                                <strong>Note:</strong> Your donation will be allocated by our admin team for:
                                <ul class="mb-0">
                                    <li>Food and nutrition</li>
                                    <li>Healthcare and medicine</li>
                                    <li>Clothing and supplies</li>
                                    <li>Education and training</li>
                                    <li>Maintenance and utilities</li>
                                </ul>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-heart"></i> Donate Now
                            </button>

                            <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
                        </form>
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
