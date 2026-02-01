<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('admin');

$staff = getQueryResult("SELECT * FROM users WHERE role = 'staff' ORDER BY full_name");

// Handle staff actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        if ($_POST['action'] === 'add') {
            $username = sanitize($_POST['username']);
            $email = sanitize($_POST['email']);
            $password = hashPassword($_POST['password']);
            
            executeQuery(
                "INSERT INTO users (username, email, password, role, full_name, phone, status) VALUES (?, ?, ?, 'staff', ?, ?, 'active')",
                [$username, $email, $password, $_POST['full_name'], $_POST['phone'] ?? '']
            );
            setFlashMessage('success', 'Staff member added successfully');
        } elseif ($_POST['action'] === 'edit' && isset($_POST['staff_id'])) {
            $staff_id = intval($_POST['staff_id']);
            
            if (!empty($_POST['password'])) {
                executeQuery(
                    "UPDATE users SET full_name = ?, phone = ?, password = ? WHERE id = ?",
                    [$_POST['full_name'], $_POST['phone'] ?? '', hashPassword($_POST['password']), $staff_id]
                );
            } else {
                executeQuery(
                    "UPDATE users SET full_name = ?, phone = ? WHERE id = ?",
                    [$_POST['full_name'], $_POST['phone'] ?? '', $staff_id]
                );
            }
            setFlashMessage('success', 'Staff member updated successfully');
        } elseif ($_POST['action'] === 'delete' && isset($_POST['staff_id'])) {
            executeQuery("UPDATE users SET status = 'inactive' WHERE id = ?", [intval($_POST['staff_id'])]);
            setFlashMessage('success', 'Staff member removed successfully');
        }
        
        header("Location: staff.php");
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
    <title>Staff - Admin - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link" href="visitors.php">Visitors</a></li>
                    <li class="nav-item"><a class="nav-link active" href="staff.php">Staff</a></li>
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
                    <h1><i class="fas fa-users-cog"></i> Staff Management</h1>
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addStaffModal">
                        <i class="fas fa-user-plus"></i> Add Staff Member
                    </button>
                </div>
            </div>
        </div>

        <?php displayFlashMessage(); ?>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">All Staff Members (<?php echo count($staff); ?>)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Name</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Status</th>
                                        <th>Joined</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($staff)): ?>
                                        <?php foreach ($staff as $s): ?>
                                            <tr>
                                                <td><strong><?php echo sanitize($s['full_name']); ?></strong></td>
                                                <td><?php echo sanitize($s['username']); ?></td>
                                                <td><?php echo sanitize($s['email']); ?></td>
                                                <td><?php echo $s['phone']; ?></td>
                                                <td>
                                                    <span class="badge <?php echo $s['status'] === 'active' ? 'bg-success' : 'bg-secondary'; ?>">
                                                        <?php echo ucfirst($s['status']); ?>
                                                    </span>
                                                </td>
                                                <td><?php echo formatDate($s['created_at']); ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editStaffModal<?php echo $s['id']; ?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <form method="POST" action="staff.php" style="display:inline;">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="staff_id" value="<?php echo $s['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                            <i class="fas fa-trash"></i> Remove
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">No staff members found</td>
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

    <!-- Add Staff Modal -->
    <div class="modal fade" id="addStaffModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Staff Member</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="staff.php">
                    <input type="hidden" name="action" value="add">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Username *</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password *</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Staff Member</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Staff Modals -->
    <?php foreach ($staff as $s): ?>
        <div class="modal fade" id="editStaffModal<?php echo $s['id']; ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Staff Member</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form method="POST" action="staff.php">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="staff_id" value="<?php echo $s['id']; ?>">
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" value="<?php echo sanitize($s['full_name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="<?php echo sanitize($s['email']); ?>" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password (leave blank to keep current)</label>
                                <input type="password" name="password" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Phone</label>
                                <input type="tel" name="phone" class="form-control" value="<?php echo $s['phone']; ?>">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Update Staff Member</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>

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
