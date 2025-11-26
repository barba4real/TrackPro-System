<?php require_once 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></title>
    <meta name="description" content="<?= escapeOutput(getSiteSetting('about_description', 'Learn about our professional courier services, mission, and commitment to reliable shipping solutions.')) ?>">
    <?php include 'favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-about { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 100px 0; }
        .feature-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .timeline { position: relative; }
        .timeline::before { content: ''; position: absolute; left: 50%; top: 0; bottom: 0; width: 2px; background: #667eea; transform: translateX(-50%); }
        .timeline-item { position: relative; margin-bottom: 50px; }
        .timeline-content { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); width: 45%; }
        .timeline-item:nth-child(odd) .timeline-content { margin-left: auto; }
        .timeline-year { position: absolute; left: 50%; top: 20px; transform: translateX(-50%); background: #667eea; color: white; padding: 10px 20px; border-radius: 25px; font-weight: bold; }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-shipping-fast"></i> <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>


                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-about">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">About <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></h1>
            <p class="lead fs-4">Delivering excellence in logistics and courier services since 2010</p>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="fw-bold mb-4">Our Mission</h2>
                    <p class="lead text-muted mb-4">To revolutionize the logistics industry by providing fast, reliable, and technology-driven courier services that connect businesses and individuals across the globe.</p>
                    <p>We believe that every package tells a story - whether it's a birthday gift bringing joy, critical business documents enabling commerce, or medical supplies saving lives. Our commitment is to ensure every story reaches its destination safely and on time.</p>
                    <div class="row mt-4">
                        <div class="col-6">
                            <h4 class="text-primary">250K+</h4>
                            <p class="small text-muted">Packages Delivered</p>
                        </div>
                        <div class="col-6">
                            <h4 class="text-primary">99.8%</h4>
                            <p class="small text-muted">On-Time Rate</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="<?= escapeOutput(getSiteSetting('about_page_image', 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?w=600&h=400&fit=crop')) ?>" class="img-fluid rounded-3 shadow-lg" alt="Our Mission">
                </div>
            </div>
        </div>
    </section>

    <!-- Values -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Core Values</h2>
                <p class="lead text-muted">The principles that guide everything we do</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-4">
                        <div class="feature-icon bg-primary bg-opacity-10">
                            <i class="fas fa-shield-alt fa-2x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Reliability</h5>
                        <p class="text-muted">We understand that your shipments are important. Our commitment to reliability means you can trust us with your most critical deliveries.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-4">
                        <div class="feature-icon bg-success bg-opacity-10">
                            <i class="fas fa-rocket fa-2x text-success"></i>
                        </div>
                        <h5 class="fw-bold">Innovation</h5>
                        <p class="text-muted">We continuously invest in technology and processes to provide faster, smarter, and more efficient shipping solutions.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-4">
                        <div class="feature-icon bg-info bg-opacity-10">
                            <i class="fas fa-users fa-2x text-info"></i>
                        </div>
                        <h5 class="fw-bold">Customer Focus</h5>
                        <p class="text-muted">Every decision we make is centered around providing exceptional service and exceeding customer expectations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Company Timeline -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Our Journey</h2>
                <p class="lead text-muted">Milestones in our growth and expansion</p>
            </div>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-year">2010</div>
                    <div class="timeline-content">
                        <h5>Company Founded</h5>
                        <p>Started as a local courier service with just 2 vehicles and a vision to transform package delivery.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2015</div>
                    <div class="timeline-content">
                        <h5>Technology Integration</h5>
                        <p>Launched our first mobile app and real-time tracking system, revolutionizing customer experience.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2018</div>
                    <div class="timeline-content">
                        <h5>International Expansion</h5>
                        <p>Extended services to 50+ countries with strategic partnerships and customs expertise.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-year">2024</div>
                    <div class="timeline-content">
                        <h5>AI-Powered Logistics</h5>
                        <p>Implemented artificial intelligence for route optimization and predictive delivery analytics.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Complete Logistics Solutions</h2>
                <p class="lead text-muted">From documents to freight, we handle it all</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="feature-icon bg-warning bg-opacity-10 me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-clock text-warning"></i>
                                </div>
                                <h5 class="mb-0">Express Services</h5>
                            </div>
                            <p class="text-muted">Same-day, overnight, and express delivery options for time-sensitive shipments with guaranteed delivery windows.</p>
                            <ul class="list-unstyled small">
                                <li>✓ Same-day delivery in major cities</li>
                                <li>✓ Overnight delivery nationwide</li>
                                <li>✓ Express international shipping</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="feature-icon bg-primary bg-opacity-10 me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-truck text-primary"></i>
                                </div>
                                <h5 class="mb-0">Freight Solutions</h5>
                            </div>
                            <p class="text-muted">Comprehensive freight services for businesses requiring specialized handling of large or heavy items.</p>
                            <ul class="list-unstyled small">
                                <li>✓ LTL and FTL shipping</li>
                                <li>✓ White glove delivery service</li>
                                <li>✓ Specialized equipment available</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5" style="background: linear-gradient(45deg, #667eea, #764ba2);">
        <div class="container text-center text-white">
            <h2 class="fw-bold mb-4">Ready to Experience the Difference?</h2>
            <p class="lead mb-4">Join thousands of satisfied customers who trust us with their shipping needs</p>
            <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
                <a href="tracking.php" class="btn btn-light btn-lg px-5">Track a Package</a>
                <a href="contact.php" class="btn btn-outline-light btn-lg px-5">Get a Quote</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3"><?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></h5>
                    <p class="text-white-50 mb-3"><?= escapeOutput(getSiteSetting('site_description', 'Professional courier and shipping management system with real-time tracking.')) ?></p>
                    <?php if (getSiteSetting('show_social_media', '1') === '1'): ?>
                    <div class="d-flex gap-3">
                        <?php if (getSiteSetting('facebook_url')): ?>
                        <a href="<?= escapeOutput(getSiteSetting('facebook_url')) ?>" class="text-white-50" target="_blank"><i class="fab fa-facebook fa-lg"></i></a>
                        <?php endif; ?>
                        <?php if (getSiteSetting('twitter_url')): ?>
                        <a href="<?= escapeOutput(getSiteSetting('twitter_url')) ?>" class="text-white-50" target="_blank"><i class="fab fa-twitter fa-lg"></i></a>
                        <?php endif; ?>
                        <?php if (getSiteSetting('linkedin_url')): ?>
                        <a href="<?= escapeOutput(getSiteSetting('linkedin_url')) ?>" class="text-white-50" target="_blank"><i class="fab fa-linkedin fa-lg"></i></a>
                        <?php endif; ?>
                        <?php if (getSiteSetting('instagram_url')): ?>
                        <a href="<?= escapeOutput(getSiteSetting('instagram_url')) ?>" class="text-white-50" target="_blank"><i class="fab fa-instagram fa-lg"></i></a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Services</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.php#services" class="text-white-50 text-decoration-none">Same Day</a></li>
                        <li class="mb-2"><a href="index.php#services" class="text-white-50 text-decoration-none">Express</a></li>
                        <li class="mb-2"><a href="index.php#services" class="text-white-50 text-decoration-none">Freight</a></li>
                        <li class="mb-2"><a href="index.php#services" class="text-white-50 text-decoration-none">International</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h6 class="fw-bold mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="tracking.php" class="text-white-50 text-decoration-none">Track Package</a></li>
                        <li class="mb-2"><a href="about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                        <li class="mb-2"><a href="faq.php" class="text-white-50 text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="fw-bold mb-3">Contact Info</h6>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-envelope me-3 text-primary"></i>
                        <span class="text-white-50"><?= escapeOutput(getSiteSetting('contact_email', 'info@example.com')) ?></span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-phone me-3 text-primary"></i>
                        <span class="text-white-50"><?= escapeOutput(getSiteSetting('contact_phone', '+1 (555) 123-4567')) ?></span>
                    </div>
                    <div class="d-flex align-items-start">
                        <i class="fas fa-map-marker-alt me-3 text-primary mt-1"></i>
                        <span class="text-white-50"><?= escapeOutput(getSiteSetting('company_address', '123 Business St, City, State 12345')) ?></span>
                    </div>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-white-50"><?= escapeOutput(getSiteSetting('copyright_text', '© 2024 Shipping Pro. All rights reserved.')) ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="privacy.php" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                    <a href="terms.php" class="text-white-50 text-decoration-none">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <?= renderWhatsAppWidget() ?>
    <?php include 'includes/floating-logo.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>