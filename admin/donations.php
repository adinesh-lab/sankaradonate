<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('admin');

$donations = getQueryResult("SELECT d.*, SUM(du.amount) as allocated_amount FROM donations d LEFT JOIN donation_usage du ON d.id = du.donation_id WHERE d.status = 'completed' GROUP BY d.id ORDER BY d.donation_date DESC");

// Handle allocation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'allocate') {
    try {
        $donation_id = intval($_POST['donation_id']);
        
        // Delete existing allocations
        executeQuery("DELETE FROM donation_usage WHERE donation_id = ?", [$donation_id]);
        
        // Add new allocations
        if (isset($_POST['categories']) && is_array($_POST['categories'])) {
            foreach ($_POST['categories'] as $index => $category) {
                if (!empty($category) && !empty($_POST['amounts'][$index]) && floatval($_POST['amounts'][$index]) > 0) {
                    executeQuery(
                        "INSERT INTO donation_usage (donation_id, category, amount, usage_date, description) 
                         VALUES (?, ?, ?, ?, ?)",
                        [
                            $donation_id,
                            $category,
                            floatval($_POST['amounts'][$index]),
                            date('Y-m-d'),
                            $_POST['descriptions'][$index] ?? ''
                        ]
                    );
                }
            }
        }
        
        setFlashMessage('success', 'Donation allocation updated successfully');
        header("Location: donations.php");
        exit;
    } catch (Exception $e) {
        setFlashMessage('error', 'An error occurred: ' . $e->getMessage());
    }
}

$action = $_GET['action'] ?? '';
$donation = null;
if ($action === 'allocate' && isset($_GET['id'])) {
    $donation = getQueryRow("SELECT * FROM donations WHERE id = ?", [intval($_GET['id'])]);
    $usages = getQueryResult("SELECT * FROM donation_usage WHERE donation_id = ?", [intval($_GET['id'])]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donations - Admin - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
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
                    <li class="nav-item"><a class="nav-link active" href="donations.php">Donations</a></li>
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
                <h1><i class="fas fa-gift"></i> Donations Management</h1>
            </div>
        </div>

        <?php displayFlashMessage(); ?>

        <?php if ($action === 'allocate' && $donation): ?>
            <!-- Allocation Form -->
            <div class="row mb-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Allocate Donation - <?php echo formatCurrency($donation['amount']); ?> by <?php echo sanitize($donation['donor_name']); ?></h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="donations.php">
                                <input type="hidden" name="action" value="allocate">
                                <input type="hidden" name="donation_id" value="<?php echo $donation['id']; ?>">

                                <div id="allocation-items">
                                    <?php
                                    if (!empty($usages)) {
                                        foreach ($usages as $index => $usage) {
                                            ?>
                                            <div class="allocation-item mb-3">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Category</label>
                                                        <select name="categories[]" class="form-control category-select" required>
                                                            <option value="">Select Category</option>
                                                            <option value="Food" <?php echo $usage['category'] === 'Food' ? 'selected' : ''; ?>>Food</option>
                                                            <option value="Medicine" <?php echo $usage['category'] === 'Medicine' ? 'selected' : ''; ?>>Medicine</option>
                                                            <option value="Maintenance" <?php echo $usage['category'] === 'Maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                                            <option value="Clothing" <?php echo $usage['category'] === 'Clothing' ? 'selected' : ''; ?>>Clothing</option>
                                                            <option value="Education" <?php echo $usage['category'] === 'Education' ? 'selected' : ''; ?>>Education</option>
                                                            <option value="Healthcare" <?php echo $usage['category'] === 'Healthcare' ? 'selected' : ''; ?>>Healthcare</option>
                                                            <option value="Other" <?php echo $usage['category'] === 'Other' ? 'selected' : ''; ?>>Other</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Amount</label>
                                                        <input type="number" step="0.01" name="amounts[]" class="form-control amount-input" value="<?php echo $usage['amount']; ?>" required>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Description</label>
                                                        <input type="text" name="descriptions[]" class="form-control" value="<?php echo sanitize($usage['description']); ?>">
                                                    </div>
                                                    <div class="col-md-1 d-flex align-items-end">
                                                        <button type="button" class="btn btn-sm btn-danger remove-item" style="display: none;">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <div class="allocation-item mb-3">
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <label class="form-label">Category</label>
                                                    <select name="categories[]" class="form-control category-select" required>
                                                        <option value="">Select Category</option>
                                                        <option value="Food">Food</option>
                                                        <option value="Medicine">Medicine</option>
                                                        <option value="Maintenance">Maintenance</option>
                                                        <option value="Clothing">Clothing</option>
                                                        <option value="Education">Education</option>
                                                        <option value="Healthcare">Healthcare</option>
                                                        <option value="Other">Other</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label">Amount</label>
                                                    <input type="number" step="0.01" name="amounts[]" class="form-control amount-input" required>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label">Description</label>
                                                    <input type="text" name="descriptions[]" class="form-control">
                                                </div>
                                                <div class="col-md-1 d-flex align-items-end">
                                                    <button type="button" class="btn btn-sm btn-danger remove-item" style="display: none;">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>

                                <button type="button" class="btn btn-secondary mb-3" id="add-allocation">
                                    <i class="fas fa-plus"></i> Add Another Category
                                </button>

                                <div class="row mt-4">
                                    <div class="col-md-6">
                                        <label class="form-label"><strong>Total Donation:</strong></label>
                                        <h5><?php echo formatCurrency($donation['amount']); ?></h5>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label"><strong>Total Allocated:</strong></label>
                                        <h5 id="total-allocated">₹ 0.00</h5>
                                    </div>
                                </div>

                                <div class="d-flex gap-2 mt-4">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Save Allocation
                                    </button>
                                    <a href="donations.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Donations List -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">All Donations (<?php echo count($donations); ?>)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Donor Name</th>
                                            <th>Email</th>
                                            <th>Amount</th>
                                            <th>Date</th>
                                            <th>Allocated</th>
                                            <th>Balance</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($donations)): ?>
                                            <?php foreach ($donations as $d): ?>
                                                <tr>
                                                    <td><strong><?php echo sanitize($d['donor_name']); ?></strong></td>
                                                    <td><?php echo sanitize($d['donor_email']); ?></td>
                                                    <td><?php echo formatCurrency($d['amount']); ?></td>
                                                    <td><?php echo formatDate($d['donation_date']); ?></td>
                                                    <td><?php echo formatCurrency($d['allocated_amount'] ?? 0); ?></td>
                                                    <td><?php echo formatCurrency($d['amount'] - ($d['allocated_amount'] ?? 0)); ?></td>
                                                    <td><span class="badge bg-success">Completed</span></td>
                                                    <td>
                                                        <a href="donations.php?action=allocate&id=<?php echo $d['id']; ?>" class="btn btn-sm btn-success">
                                                            <i class="fas fa-money-bill"></i> Allocate
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="8" class="text-center text-muted">No donations found</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <footer class="footer mt-5">
        <div class="container">
            <div class="text-center">
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Admin Dashboard.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('add-allocation')?.addEventListener('click', function() {
            const template = document.querySelector('.allocation-item');
            const clone = template.cloneNode(true);
            clone.querySelector('.category-select').value = '';
            clone.querySelector('.amount-input').value = '';
            clone.querySelector('input[name="descriptions[]"]').value = '';
            clone.querySelector('.remove-item').style.display = 'block';
            clone.querySelector('.remove-item').addEventListener('click', function() {
                clone.remove();
                updateTotal();
            });
            document.getElementById('allocation-items').appendChild(clone);
            updateTotal();
        });

        document.querySelectorAll('.remove-item').forEach(btn => {
            if (document.querySelectorAll('.allocation-item').length > 1) {
                btn.style.display = 'block';
            }
            btn.addEventListener('click', function() {
                this.closest('.allocation-item').remove();
                updateTotal();
            });
        });

        document.querySelectorAll('.amount-input').forEach(input => {
            input.addEventListener('change', updateTotal);
        });

        function updateTotal() {
            const amounts = document.querySelectorAll('.amount-input');
            let total = 0;
            amounts.forEach(input => {
                total += parseFloat(input.value) || 0;
            });
            document.getElementById('total-allocated').textContent = '₹ ' + total.toFixed(2);
        }

        updateTotal();
    </script>
</body>
</html>
