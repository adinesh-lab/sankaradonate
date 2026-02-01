<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('admin');

$visitors = getQueryResult("
    SELECT v.*, m.name as member_name 
    FROM visitors v 
    LEFT JOIN members m ON v.member_to_visit = m.id 
    ORDER BY v.visit_date DESC
");

// Handle visitor actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        $visitor_id = intval($_POST['visitor_id']);
        $status = sanitize($_POST['status']);
        
        executeQuery("UPDATE visitors SET status = ? WHERE id = ?", [$status, $visitor_id]);
        setFlashMessage('success', 'Visitor status updated successfully');
        header("Location: visitors.php");
        exit;
    } catch (Exception $e) {
        setFlashMessage('error', 'An error occurred: ' . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitors - Admin - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link" href="donations.php">Donations</a></li>
                    <li class="nav-item"><a class="nav-link active" href="visitors.php">Visitors</a></li>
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
                <h1><i class="fas fa-calendar-check"></i> Visitor Bookings</h1>
            </div>
        </div>

        <?php displayFlashMessage(); ?>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">All Visitor Requests (<?php echo count($visitors); ?>)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Visitor Name</th>
                                        <th>Contact</th>
                                        <th>Member</th>
                                        <th>Visit Date</th>
                                        <th>Time</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($visitors)): ?>
                                        <?php foreach ($visitors as $v): ?>
                                            <tr>
                                                <td><strong><?php echo sanitize($v['name']); ?></strong></td>
                                                <td><?php echo sanitize($v['contact']); ?></td>
                                                <td><?php echo !empty($v['member_name']) ? sanitize($v['member_name']) : 'General Visit'; ?></td>
                                                <td><?php echo formatDate($v['visit_date']); ?></td>
                                                <td><?php echo date('H:i', strtotime($v['visit_time'])); ?></td>
                                                <td><?php echo $v['duration_hours']; ?> hour(s)</td>
                                                <td>
                                                    <span class="badge 
                                                        <?php
                                                            if ($v['status'] === 'approved') echo 'bg-success';
                                                            elseif ($v['status'] === 'rejected') echo 'bg-danger';
                                                            elseif ($v['status'] === 'completed') echo 'bg-info';
                                                            else echo 'bg-warning';
                                                        ?>
                                                    ">
                                                        <?php echo ucfirst($v['status']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <form method="POST" action="visitors.php" style="display:inline;">
                                                        <input type="hidden" name="action" value="update">
                                                        <input type="hidden" name="visitor_id" value="<?php echo $v['id']; ?>">
                                                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                            <option value="pending" <?php echo $v['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                            <option value="approved" <?php echo $v['status'] === 'approved' ? 'selected' : ''; ?>>Approve</option>
                                                            <option value="rejected" <?php echo $v['status'] === 'rejected' ? 'selected' : ''; ?>>Reject</option>
                                                            <option value="completed" <?php echo $v['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                        </select>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center text-muted">No visitor requests found</td>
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
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Admin Dashboard.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
