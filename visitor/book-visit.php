<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('visitor');

$members = getQueryResult("SELECT id, name FROM members WHERE status = 'active' ORDER BY name");
$message = '';

// If redirected after successful POST, show success message
if (isset($_GET['success']) && $_GET['success'] == '1') {
    $message = '<div class="alert alert-success">Your visit request has been submitted successfully. You will receive approval confirmation soon.</div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = sanitize($_POST['name'] ?? '');
        $contact = sanitize($_POST['contact'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $visit_date = sanitize($_POST['visit_date'] ?? '');
        $visit_time = sanitize($_POST['visit_time'] ?? '');
        $duration = intval($_POST['duration'] ?? 0);
        $member_id = isset($_POST['member_id']) && $_POST['member_id'] !== '' ? intval($_POST['member_id']) : null;

        // Basic validation
        if (empty($name) || empty($contact) || empty($visit_date) || empty($visit_time) || $duration <= 0) {
            $message = '<div class="alert alert-danger">All required fields must be filled.</div>';
        } elseif (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = '<div class="alert alert-danger">Invalid email address.</div>';
        } elseif ($duration < 1 || $duration > 8) {
            $message = '<div class="alert alert-danger">Duration must be between 1 and 8 hours.</div>';
        } else {
            // Validate date not in past
            $today = date('Y-m-d');
            if ($visit_date < $today) {
                $message = '<div class="alert alert-danger">Visit date cannot be in the past.</div>';
            } else {
                // Validate time format (HH:MM)
                $t = DateTime::createFromFormat('H:i', $visit_time);
                if (!$t || $t->format('H:i') !== $visit_time) {
                    $message = '<div class="alert alert-danger">Invalid visit time format.</div>';
                } else {
                    // If member selected, ensure it exists and is active
                    if ($member_id !== null) {
                        $exists = getQueryRow("SELECT id FROM members WHERE id = ? AND status = 'active'", [$member_id]);
                        if (!$exists) {
                            $message = '<div class="alert alert-danger">Selected member not found.</div>';
                        }
                    }
                }
            }
        }

        // If no error message set, proceed to insert
        if (empty($message)) {
            executeQuery(
                "INSERT INTO visitors (name, contact, email, visit_date, visit_time, duration_hours, member_to_visit, status) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')",
                [$name, $contact, $email ?: null, $visit_date, $visit_time, $duration, $member_id]
            );

            // Post/Redirect/Get to avoid duplicate submissions
            redirectTo('visitor/book-visit.php?success=1');
            exit;
        }
    } catch (Exception $e) {
        $message = '<div class="alert alert-danger">An internal error occurred. Please try again later.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Visit - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-user-friends"></i> Visitor Panel
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link active" href="book-visit.php">Book Visit</a></li>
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
                        <h5 class="mb-0"><i class="fas fa-calendar-check"></i> Book a Visit</h5>
                    </div>
                    <div class="card-body">
                        <?php echo $message; ?>

                        <form method="POST" action="book-visit.php">
                            <div class="mb-3">
                                <label class="form-label">Your Name *</label>
                                <input type="text" name="name" class="form-control" value="<?php echo sanitize($_POST['name'] ?? ''); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Contact Number *</label>
                                <input type="tel" name="contact" class="form-control" value="<?php echo sanitize($_POST['contact'] ?? ''); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" value="<?php echo sanitize($_POST['email'] ?? ''); ?>">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Which Member to Visit?</label>
                                <select name="member_id" class="form-control">
                                    <option value="">-- Any Member / General Visit --</option>
                                    <?php foreach ($members as $m): ?>
                                        <option value="<?php echo $m['id']; ?>" <?php echo (isset($_POST['member_id']) && intval($_POST['member_id']) === intval($m['id'])) ? 'selected' : ''; ?>>
                                            <?php echo sanitize($m['name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Visit Date *</label>
                                        <input type="date" name="visit_date" class="form-control" value="<?php echo sanitize($_POST['visit_date'] ?? ''); ?>" min="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Visit Time *</label>
                                        <input type="time" name="visit_time" class="form-control" value="<?php echo sanitize($_POST['visit_time'] ?? ''); ?>" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Duration (hours) *</label>
                                <input type="number" name="duration" class="form-control" value="<?php echo sanitize($_POST['duration'] ?? '1'); ?>" min="1" max="8" required>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-check"></i> Submit Visit Request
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
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. Visitor Panel.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
