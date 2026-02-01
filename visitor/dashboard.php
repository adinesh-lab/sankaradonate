<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

redirectIfNoAccess('visitor');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Dashboard - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link active" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="book-visit.php">Book Visit</a></li>
                    <li class="nav-item"><a class="nav-link" href="../logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1><i class="fas fa-calendar-check"></i> Welcome to Visitor Portal</h1>
                <p class="text-muted">Book your visit to meet and spend time with our members</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-heart" style="font-size: 40px; color: #dc3545;"></i>
                        <h5 class="card-title mt-3">Make a Difference</h5>
                        <p class="card-text">Your visit brings joy and happiness to our members.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-calendar-check" style="font-size: 40px; color: #28a745;"></i>
                        <h5 class="card-title mt-3">Easy Booking</h5>
                        <p class="card-text">Book your visit in just a few simple steps.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-smile" style="font-size: 40px; color: #007bff;"></i>
                        <h5 class="card-title mt-3">Spread Smiles</h5>
                        <p class="card-text">Create memorable moments with our members.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> How to Schedule a Visit</h5>
                    </div>
                    <div class="card-body">
                        <ol>
                            <li><strong>Click "Book Visit"</strong> in the navigation menu</li>
                            <li><strong>Fill in your details</strong> and preferred visit date/time</li>
                            <li><strong>Select a member</strong> you wish to visit (optional)</li>
                            <li><strong>Submit</strong> your visit request</li>
                            <li><strong>Wait for approval</strong> from our admin team</li>
                            <li><strong>Receive confirmation</strong> and enjoy your visit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-clock"></i> Visiting Hours</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Monday to Friday:</strong> 10:00 AM to 6:00 PM</p>
                        <p><strong>Saturday:</strong> 10:00 AM to 4:00 PM</p>
                        <p><strong>Sunday:</strong> 2:00 PM to 5:00 PM</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-rules"></i> Guidelines</h5>
                    </div>
                    <div class="card-body">
                        <ul class="mb-0">
                            <li>Maximum visit duration: 2-3 hours</li>
                            <li>Advance booking recommended</li>
                            <li>Be respectful and kind to all members</li>
                            <li>Follow facility rules and instructions</li>
                            <li>Contact us for any special arrangements</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12 text-center">
                <a href="book-visit.php" class="btn btn-lg btn-primary">
                    <i class="fas fa-calendar-check"></i> Book Your Visit Now
                </a>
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
