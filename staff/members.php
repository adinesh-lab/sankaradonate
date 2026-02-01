<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('staff');

$members = getQueryResult("SELECT * FROM members WHERE status = 'active' ORDER BY name");

// Handle member update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'update' && isset($_POST['member_id'])) {
            executeQuery(
                "UPDATE members SET health_condition = ?, description = ? WHERE id = ?",
                [
                    $_POST['health_condition'],
                    $_POST['description'],
                    intval($_POST['member_id'])
                ]
            );
            setFlashMessage('success', 'Member details updated successfully');
            header("Location: members.php");
            exit;
        }
    } catch (Exception $e) {
        setFlashMessage('error', 'An error occurred: ' . $e->getMessage());
    }
}

$action = $_GET['action'] ?? '';
$member = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $member = getQueryRow("SELECT * FROM members WHERE id = ?", [intval($_GET['id'])]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - Staff - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link active" href="members.php">Members</a></li>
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
                <h1><i class="fas fa-users"></i> Members Management</h1>
            </div>
        </div>

        <?php displayFlashMessage(); ?>

        <?php if ($action === 'edit' && $member): ?>
            <!-- Edit Form -->
            <div class="row mb-4">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Update Member Details - <?php echo sanitize($member['name']); ?></h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="members.php">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="member_id" value="<?php echo $member['id']; ?>">

                                <div class="mb-3">
                                    <label class="form-label">Health Condition</label>
                                    <input type="text" name="health_condition" class="form-control" value="<?php echo sanitize($member['health_condition']); ?>" placeholder="e.g., Healthy, Asthma, Diabetes">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="5"><?php echo sanitize($member['description']); ?></textarea>
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                    <a href="members.php" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Members List -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">All Members (<?php echo count($members); ?>)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Age</th>
                                            <th>Category</th>
                                            <th>Health Condition</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($members)): ?>
                                            <?php foreach ($members as $m): ?>
                                                <tr>
                                                    <td><strong><?php echo sanitize($m['name']); ?></strong></td>
                                                    <td><?php echo $m['age']; ?></td>
                                                    <td>
                                                        <span class="badge bg-info"><?php echo ucfirst($m['category']); ?></span>
                                                    </td>
                                                    <td><?php echo !empty($m['health_condition']) ? sanitize($m['health_condition']) : '-'; ?></td>
                                                    <td>
                                                        <span class="badge bg-success">Active</span>
                                                    </td>
                                                    <td>
                                                        <a href="members.php?action=edit&id=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i> Update
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">No members found</td>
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
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Staff Panel.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
