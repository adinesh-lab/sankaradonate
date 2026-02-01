<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('admin');

$messages = getQueryResult("SELECT * FROM contact_messages ORDER BY created_at DESC");

// Handle message actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        $message_id = intval($_POST['message_id']);
        
        if ($_POST['action'] === 'mark_read') {
            executeQuery("UPDATE contact_messages SET status = 'read' WHERE id = ?", [$message_id]);
        } elseif ($_POST['action'] === 'add_reply' && !empty($_POST['reply_message'])) {
            executeQuery(
                "UPDATE contact_messages SET status = 'replied', reply_message = ? WHERE id = ?",
                [$_POST['reply_message'], $message_id]
            );
        }
        
        setFlashMessage('success', 'Message updated successfully');
        header("Location: messages.php");
        exit;
    } catch (Exception $e) {
        setFlashMessage('error', 'An error occurred: ' . $e->getMessage());
    }
}

$action = $_GET['action'] ?? '';
$message = null;
if ($action === 'view' && isset($_GET['id'])) {
    $message = getQueryRow("SELECT * FROM contact_messages WHERE id = ?", [intval($_GET['id'])]);
    
    // Mark as read
    if ($message && $message['status'] === 'new') {
        executeQuery("UPDATE contact_messages SET status = 'read' WHERE id = ?", [intval($_GET['id'])]);
        $message['status'] = 'read';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages - Admin - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link" href="staff.php">Staff</a></li>
                    <li class="nav-item"><a class="nav-link active" href="messages.php">Messages</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1><i class="fas fa-envelope"></i> Contact Messages</h1>
            </div>
        </div>

        <?php displayFlashMessage(); ?>

        <?php if ($action === 'view' && $message): ?>
            <!-- Message View -->
            <div class="row mb-4">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><?php echo sanitize($message['subject']); ?></h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <strong>From:</strong> <?php echo sanitize($message['name']); ?> (<?php echo sanitize($message['email']); ?>)
                            </div>
                            <div class="mb-3">
                                <strong>Phone:</strong> <?php echo $message['phone'] ?? 'N/A'; ?>
                            </div>
                            <div class="mb-3">
                                <strong>Date:</strong> <?php echo formatDateTime($message['created_at']); ?>
                            </div>
                            <hr>
                            <div class="message-content mb-4">
                                <p><?php echo nl2br(sanitize($message['message'])); ?></p>
                            </div>
                            
                            <?php if (!empty($message['reply_message'])): ?>
                                <hr>
                                <div class="alert alert-info">
                                    <strong>Reply:</strong><br>
                                    <?php echo nl2br(sanitize($message['reply_message'])); ?>
                                </div>
                            <?php else: ?>
                                <form method="POST" action="messages.php?action=view&id=<?php echo $message['id']; ?>">
                                    <input type="hidden" name="action" value="add_reply">
                                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Send Reply</label>
                                        <textarea name="reply_message" class="form-control" rows="5" placeholder="Type your reply here..." required></textarea>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-send"></i> Send Reply
                                        </button>
                                        <a href="messages.php" class="btn btn-secondary">Back to Messages</a>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Messages List -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">All Messages (<?php echo count($messages); ?>)</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>From</th>
                                            <th>Email</th>
                                            <th>Subject</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($messages)): ?>
                                            <?php foreach ($messages as $m): ?>
                                                <tr <?php echo $m['status'] === 'new' ? 'class="table-light font-weight-bold"' : ''; ?>>
                                                    <td><strong><?php echo sanitize($m['name']); ?></strong></td>
                                                    <td><?php echo sanitize($m['email']); ?></td>
                                                    <td><?php echo sanitize($m['subject']); ?></td>
                                                    <td><?php echo formatDate($m['created_at']); ?></td>
                                                    <td>
                                                        <span class="badge 
                                                            <?php
                                                                if ($m['status'] === 'new') echo 'bg-warning';
                                                                elseif ($m['status'] === 'replied') echo 'bg-success';
                                                                else echo 'bg-info';
                                                            ?>
                                                        ">
                                                            <?php echo ucfirst($m['status']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="messages.php?action=view&id=<?php echo $m['id']; ?>" class="btn btn-sm btn-primary">
                                                            <i class="fas fa-eye"></i> View
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="6" class="text-center text-muted">No messages found</td>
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
