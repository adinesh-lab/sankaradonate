<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('admin');

$members = getQueryResult("SELECT * FROM members ORDER BY category, name");

// Handle member operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (isset($_POST['action'])) {
            if ($_POST['action'] === 'add') {
                executeQuery(
                    "INSERT INTO members (name, age, category, health_condition, description, admission_date) 
                     VALUES (?, ?, ?, ?, ?, ?)",
                    [
                        $_POST['name'],
                        intval($_POST['age']),
                        $_POST['category'],
                        $_POST['health_condition'],
                        $_POST['description'],
                        $_POST['admission_date']
                    ]
                );
                setFlashMessage('success', 'Member added successfully');
            } elseif ($_POST['action'] === 'edit' && isset($_POST['id'])) {
                executeQuery(
                    "UPDATE members SET name=?, age=?, category=?, health_condition=?, description=?, status=? WHERE id=?",
                    [
                        $_POST['name'],
                        intval($_POST['age']),
                        $_POST['category'],
                        $_POST['health_condition'],
                        $_POST['description'],
                        $_POST['status'],
                        intval($_POST['id'])
                    ]
                );
                setFlashMessage('success', 'Member updated successfully');
            } elseif ($_POST['action'] === 'delete' && isset($_POST['id'])) {
                executeQuery("UPDATE members SET status='inactive' WHERE id=?", [intval($_POST['id'])]);
                setFlashMessage('success', 'Member deleted successfully');
            }
        }
        header("Location: members.php");
        exit;
    } catch (Exception $e) {
        setFlashMessage('error', 'An error occurred: ' . $e->getMessage());
    }
}

$action = $_GET['action'] ?? '';
$member = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $member = getQueryRow("SELECT * FROM members WHERE id=?", [intval($_GET['id'])]);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members - Admin - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link active" href="members.php">Members</a></li>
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
                <div class="d-flex justify-content-between align-items-center">
                    <h1><i class="fas fa-users"></i> Members Management</h1>
                    <a href="members.php?action=add" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Add Member
                    </a>
                </div>
            </div>
        </div>

        <?php displayFlashMessage(); ?>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <!-- Form -->
            <div class="row mb-4">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><?php echo $action === 'add' ? 'Add New Member' : 'Edit Member'; ?></h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="members.php">
                                <input type="hidden" name="action" value="<?php echo $action; ?>">
                                <?php if ($action === 'edit' && $member): ?>
                                    <input type="hidden" name="id" value="<?php echo $member['id']; ?>">
                                <?php endif; ?>

                                <div class="mb-3">
                                    <label class="form-label">Name *</label>
                                    <input type="text" name="name" class="form-control" value="<?php echo $member['name'] ?? ''; ?>" required>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Age *</label>
                                            <input type="number" name="age" class="form-control" value="<?php echo $member['age'] ?? ''; ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Category *</label>
                                            <select name="category" class="form-control" required>
                                                <option value="">Select Category</option>
                                                <option value="child" <?php echo isset($member) && $member['category'] === 'child' ? 'selected' : ''; ?>>Child</option>
                                                <option value="elderly" <?php echo isset($member) && $member['category'] === 'elderly' ? 'selected' : ''; ?>>Elderly</option>
                                                <option value="disabled" <?php echo isset($member) && $member['category'] === 'disabled' ? 'selected' : ''; ?>>Disabled</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Health Condition</label>
                                    <input type="text" name="health_condition" class="form-control" value="<?php echo $member['health_condition'] ?? ''; ?>" placeholder="e.g., Healthy, Asthma">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="description" class="form-control" rows="4"><?php echo $member['description'] ?? ''; ?></textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Admission Date</label>
                                    <input type="date" name="admission_date" class="form-control" value="<?php echo $member['admission_date'] ?? date('Y-m-d'); ?>">
                                </div>

                                <?php if ($action === 'edit' && $member): ?>
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control" required>
                                            <option value="active" <?php echo $member['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                            <option value="inactive" <?php echo $member['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                            <option value="discharged" <?php echo $member['status'] === 'discharged' ? 'selected' : ''; ?>>Discharged</option>
                                        </select>
                                    </div>
                                <?php endif; ?>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Save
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
                                                        <span class="badge <?php echo $m['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                                            <?php echo ucfirst($m['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="members.php?action=edit&id=<?php echo $m['id']; ?>" class="btn btn-sm btn-warning">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                        <form method="POST" action="members.php" style="display:inline;">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="id" value="<?php echo $m['id']; ?>">
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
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
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Admin Dashboard.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
