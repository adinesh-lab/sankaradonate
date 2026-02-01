<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $messageText = sanitize($_POST['message'] ?? '');

        if (empty($name) || empty($email) || empty($subject) || empty($messageText)) {
            $message = '<div class="alert alert-danger">All fields are required</div>';
        } else {
            executeQuery(
                "INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)",
                [$name, $email, $phone, $subject, $messageText]
            );
            $message = '<div class="alert alert-success">Thank you! Your message has been received. We will get back to you soon.</div>';
        }
    } catch (Exception $e) {
        $message = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-hand-holding-heart"></i> <?php echo SITE_NAME; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="members.php">Members</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <?php echo ucfirst(getUserRole()); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <?php
                                $role = getUserRole();
                                $dashboards = [
                                    'admin' => 'admin/dashboard.php',
                                    'staff' => 'staff/dashboard.php',
                                    'donor' => 'donor/dashboard.php',
                                    'visitor' => 'visitor/dashboard.php',
                                    'member' => 'members/dashboard.php'
                                ];
                                if (isset($dashboards[$role])):
                                ?>
                                <li><a class="dropdown-item" href="<?php echo $dashboards[$role]; ?>">Dashboard</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Get in touch with us to know more or support our cause</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="contact-info-card">
                        <i class="fas fa-envelope"></i>
                        <h5>Email</h5>
                        <p><a href="mailto:<?php echo ORGANIZATION_EMAIL; ?>"><?php echo ORGANIZATION_EMAIL; ?></a></p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="contact-info-card">
                        <i class="fas fa-phone"></i>
                        <h5>Phone</h5>
                        <p><a href="tel:<?php echo ORGANIZATION_PHONE; ?>"><?php echo ORGANIZATION_PHONE; ?></a></p>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="contact-info-card">
                        <i class="fas fa-map-marker-alt"></i>
                        <h5>Address</h5>
                        <p><?php echo ORGANIZATION_ADDRESS; ?></p>
                    </div>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-lg-8">
                    <h3 class="mb-4">Send us a Message</h3>
                    
                    <?php if (!empty($message)) echo $message; ?>
                    
                    <form method="POST" action="" class="contact-form">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="6" required></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
                    </form>
                </div>

                <div class="col-lg-4">
                    <div class="info-box">
                        <h5>Operating Hours</h5>
                        <p><strong>Monday - Friday:</strong> 9:00 AM - 6:00 PM</p>
                        <p><strong>Saturday:</strong> 10:00 AM - 4:00 PM</p>
                        <p><strong>Sunday:</strong> Closed</p>
                    </div>

                    <div class="info-box mt-4">
                        <h5>How to Support Us</h5>
                        <ul>
                            <li>Make monetary donations</li>
                            <li>Provide food and clothing</li>
                            <li>Volunteer your time</li>
                            <li>Visit and spend time with members</li>
                            <li>Sponsor educational programs</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><?php echo SITE_NAME; ?></h5>
                    <p>Community Welfare Management System dedicated to serving those in need with compassion and integrity.</p>
                </div>
                <div class="col-md-6">
                    <h5>Contact Information</h5>
                    <p><i class="fas fa-envelope"></i> <?php echo ORGANIZATION_EMAIL; ?></p>
                    <p><i class="fas fa-phone"></i> <?php echo ORGANIZATION_PHONE; ?></p>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo ORGANIZATION_ADDRESS; ?></p>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p>&copy; 2026 <?php echo SITE_NAME; ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
