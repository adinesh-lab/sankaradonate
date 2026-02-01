<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

$totalMembers = getTotalMembers();
$children = getMembersByCategory('child');
$elderly = getMembersByCategory('elderly');
$disabled = getMembersByCategory('disabled');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?php echo SITE_NAME; ?></title>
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
                    <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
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
            <h1>About Sri Sankara Sevalayam</h1>
            <p>Understanding Our Mission and Values</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="about-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2>Our Story</h2>
                    <p>Sri Sankara Sevalayam is an integrated care facility established with the vision of providing comprehensive welfare services to the most vulnerable sections of society. Located in Karuvalur, our organization operates as an orphanage, old age home, and disabled people care facility.</p>
                    
                    <p>With a population of 50 residents comprising children, elderly individuals, and persons with disabilities, we are committed to providing a safe, nurturing, and inclusive environment where every individual is treated with dignity and respect.</p>

                    <h3 class="mt-4">Our Vision</h3>
                    <p>To create a compassionate community where vulnerable individuals find care, support, and opportunities for holistic development, enabling them to live with dignity and purpose.</p>

                    <h3 class="mt-4">Our Mission</h3>
                    <p>To provide comprehensive welfare services including shelter, nutrition, healthcare, education, and rehabilitation to orphans, elderly citizens, and disabled individuals. We strive to empower our residents through skill development and community engagement.</p>

                    <h3 class="mt-4">Our Services</h3>
                    <div class="services-list">
                        <div class="service-item">
                            <h5><i class="fas fa-children"></i> Orphanage Services</h5>
                            <p>Comprehensive care for orphaned children including shelter, education, healthcare, and emotional support. We focus on their overall development and future prospects.</p>
                        </div>
                        <div class="service-item">
                            <h5><i class="fas fa-user-friends"></i> Elderly Care</h5>
                            <p>Dignified care for senior citizens with regular medical checkups, nutritious meals, recreational activities, and emotional companionship to combat loneliness.</p>
                        </div>
                        <div class="service-item">
                            <h5><i class="fas fa-wheelchair"></i> Disabled Care</h5>
                            <p>Specialized support for individuals with physical and mental disabilities including rehabilitation, skill training, healthcare, and social integration programs.</p>
                        </div>
                        <div class="service-item">
                            <h5><i class="fas fa-heart"></i> Healthcare Services</h5>
                            <p>Regular medical check-ups, vaccinations, emergency care, and treatment for chronic diseases managed by qualified healthcare professionals.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="about-card">
                        <h4>Current Statistics</h4>
                        <div class="stat-box">
                            <div class="stat-icon"><i class="fas fa-users"></i></div>
                            <div class="stat-info">
                                <div class="stat-number"><?php echo $totalMembers; ?></div>
                                <div class="stat-name">Total Members</div>
                            </div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon"><i class="fas fa-child"></i></div>
                            <div class="stat-info">
                                <div class="stat-number"><?php echo $children; ?></div>
                                <div class="stat-name">Children</div>
                            </div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
                            <div class="stat-info">
                                <div class="stat-number"><?php echo $elderly; ?></div>
                                <div class="stat-name">Elderly</div>
                            </div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon"><i class="fas fa-wheelchair"></i></div>
                            <div class="stat-info">
                                <div class="stat-number"><?php echo $disabled; ?></div>
                                <div class="stat-name">Disabled</div>
                            </div>
                        </div>
                    </div>

                    <div class="about-card mt-4">
                        <h4>Our Values</h4>
                        <ul class="values-list">
                            <li><strong>Compassion:</strong> Genuine care for all individuals</li>
                            <li><strong>Dignity:</strong> Respect for human rights and individuality</li>
                            <li><strong>Integrity:</strong> Transparent and ethical operations</li>
                            <li><strong>Inclusivity:</strong> Equal treatment for all</li>
                            <li><strong>Empowerment:</strong> Supporting self-development</li>
                            <li><strong>Community:</strong> Building strong relationships</li>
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
