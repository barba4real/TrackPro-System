<?php 
require_once 'includes/functions.php';
$courier = new CourierSystem();
$banners = $courier->getBanners(true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?> - <?= escapeOutput(getSiteSetting('site_tagline', 'Professional Shipping Management')) ?></title>
    <meta name="description" content="<?= escapeOutput(getSiteSetting('meta_description', 'Professional courier and shipping management system')) ?>">
    <meta name="keywords" content="<?= escapeOutput(getSiteSetting('meta_keywords', 'courier, shipping, tracking')) ?>">
    <?php include 'favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .hero-carousel { height: 65vh; margin: 0; padding: 0; }
        .carousel-item { height: 65vh; background-size: 100% auto; background-position: center; background-repeat: no-repeat; position: relative; }
        .carousel-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4); }
        .carousel-content { position: relative; z-index: 2; height: 100%; display: flex; flex-direction: column; justify-content: space-between; padding-top: 76px; }
        .feature-card { transition: all 0.3s; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .feature-card:hover { transform: translateY(-10px); box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        .stats-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .service-icon { width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; }
        .tracking-box { background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .section-title { position: relative; display: inline-block; }
        .section-title::after { content: ''; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 50px; height: 3px; background: #667eea; }
        .testimonial-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); }
        .cta-section { background: linear-gradient(45deg, #667eea, #764ba2); }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#"><i class="fas fa-shipping-fast"></i> <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Carousel -->
    <section id="home">
        <?php if (!empty($banners)): ?>
        <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">

            <div class="carousel-inner">
                <?php foreach ($banners as $index => $banner): ?>
                <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>" style="background-image: url('<?= escapeOutput($banner['image_url']) ?>')">
                    <div class="carousel-overlay"></div>
                    <div class="carousel-content">
                        <div class="container text-center text-white">
                            <div class="flex-grow-1 d-flex flex-column justify-content-center">
                                <h1 class="display-3 fw-bold mb-4"><?= escapeOutput($banner['title']) ?></h1>
                                <p class="lead mb-4 fs-4"><?= escapeOutput($banner['subtitle']) ?></p>
                            </div>
                            <div class="row justify-content-center" style="position: absolute; bottom: 40px; left: 0; right: 0;">
                                <div class="col-lg-4 col-md-6">
                                    <div class="tracking-box p-4" style="background: rgba(255,255,255,0.95); border-radius: 15px;">
                                        <h5 class="fw-bold text-dark mb-3"><i class="fas fa-search me-2 text-primary"></i>Track Your Package</h5>
                                        <form action="tracking.php" method="POST">
                                            <div class="input-group input-group-lg">
                                                <input type="text" class="form-control" name="t" placeholder="Enter tracking number" required>
                                                <button class="btn btn-primary px-4" type="submit">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
        <?php else: ?>
        <section class="hero-section" style="height: 65vh; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); margin: 0; padding: 0; display: flex; flex-direction: column; justify-content: space-between; padding-top: 76px;">
            <div class="container text-center text-white">
                <div class="flex-grow-1 d-flex flex-column justify-content-center">
                    <h1 class="display-3 fw-bold mb-4"><?= escapeOutput(getSiteSetting('site_tagline', 'Professional Courier & Freight Management')) ?></h1>
                    <p class="lead mb-4 fs-4">Fast, reliable, and secure shipping solutions with real-time tracking</p>
                </div>
                <div class="row justify-content-center" style="position: absolute; bottom: 40px; left: 0; right: 0;">
                    <div class="col-lg-4 col-md-6">
                        <div class="tracking-box p-4" style="background: rgba(255,255,255,0.95); border-radius: 15px;">
                            <h5 class="fw-bold text-dark mb-3"><i class="fas fa-search me-2 text-primary"></i>Track Your Package</h5>
                            <form action="tracking.php" method="POST">
                                <div class="input-group input-group-lg">
                                    <input type="text" class="form-control" name="t" placeholder="Enter tracking number" required>
                                        <button class="btn btn-primary px-4" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php endif; ?>
    </section>



    <!-- Services Section -->
    <section id="services" class="bg-light" style="margin: 0; padding: 60px 0;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">Our Services</h2>
                <p class="lead text-muted mt-4">Comprehensive shipping solutions tailored for your business needs</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="service-icon bg-primary bg-opacity-10">
                            <i class="fas fa-clock fa-2x text-primary"></i>
                        </div>
                        <h5 class="fw-bold">Same Day Delivery</h5>
                        <p class="text-muted">Urgent packages delivered within hours with real-time tracking and priority handling.</p>
                        <ul class="list-unstyled small text-muted">
                            <li>• 2-6 hour delivery</li>
                            <li>• GPS tracking</li>
                            <li>• 7 days a week</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="service-icon bg-success bg-opacity-10">
                            <i class="fas fa-shipping-fast fa-2x text-success"></i>
                        </div>
                        <h5 class="fw-bold">Express Shipping</h5>
                        <p class="text-muted">Next-day delivery with insurance protection and guaranteed commitment.</p>
                        <ul class="list-unstyled small text-muted">
                            <li>• Next-day delivery</li>
                            <li>• $5,000 insurance</li>
                            <li>• Money-back guarantee</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="service-icon bg-warning bg-opacity-10">
                            <i class="fas fa-truck fa-2x text-warning"></i>
                        </div>
                        <h5 class="fw-bold">Freight Services</h5>
                        <p class="text-muted">Heavy machinery and oversized items with specialized handling equipment.</p>
                        <ul class="list-unstyled small text-muted">
                            <li>• Up to 10,000 kg</li>
                            <li>• Crane & forklift</li>
                            <li>• White glove delivery</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="service-icon bg-info bg-opacity-10">
                            <i class="fas fa-globe fa-2x text-info"></i>
                        </div>
                        <h5 class="fw-bold">International</h5>
                        <p class="text-muted">Global shipping with customs clearance and door-to-door service.</p>
                        <ul class="list-unstyled small text-muted">
                            <li>• 220+ countries</li>
                            <li>• Customs brokerage</li>
                            <li>• Duty calculation</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="service-icon bg-secondary bg-opacity-10">
                            <i class="fas fa-warehouse fa-2x text-secondary"></i>
                        </div>
                        <h5 class="fw-bold">Warehousing</h5>
                        <p class="text-muted">Secure storage solutions with inventory management and distribution services.</p>
                        <ul class="list-unstyled small text-muted">
                            <li>• Climate controlled</li>
                            <li>• Inventory tracking</li>
                            <li>• Pick & pack services</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-card text-center p-4 h-100">
                        <div class="service-icon bg-danger bg-opacity-10">
                            <i class="fas fa-box fa-2x text-danger"></i>
                        </div>
                        <h5 class="fw-bold">Packaging</h5>
                        <p class="text-muted">Professional packaging solutions to protect your items during transit.</p>
                        <ul class="list-unstyled small text-muted">
                            <li>• Custom packaging</li>
                            <li>• Fragile item protection</li>
                            <li>• Eco-friendly materials</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="fw-bold mb-4">Advanced Tracking & Management</h2>
                    <p class="lead text-muted mb-4">Experience the future of package tracking with our cutting-edge technology platform</p>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-map-marker-alt text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-bold mb-1">Real-time GPS Tracking</h6>
                                    <p class="text-muted mb-0 small">Live location updates with interactive maps</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-bell text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-bold mb-1">Smart Notifications</h6>
                                    <p class="text-muted mb-0 small">SMS, email, and push notifications</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-shield-alt text-info"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="fw-bold mb-1">Secure & Reliable</h6>
                                    <p class="text-muted mb-0 small">End-to-end encryption and proof of delivery</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="tracking.php" class="btn btn-primary btn-lg me-3">Track Package</a>
                        <a href="contact.php" class="btn btn-outline-primary btn-lg">Learn More</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&h=400&fit=crop" class="img-fluid rounded-3 shadow-lg" alt="Tracking Dashboard">
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title fw-bold">What Our Customers Say</h2>
                <p class="lead text-muted mt-4">Trusted by thousands of businesses worldwide</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="testimonial-card text-center">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="text-muted mb-4">"Exceptional service! The real-time tracking gave us complete visibility of our shipments. Highly recommended for any business."</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop&crop=face" class="rounded-circle me-3" width="50" height="50" alt="Customer">
                            <div>
                                <h6 class="mb-0">John Smith</h6>
                                <small class="text-muted">CEO, TechCorp</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card text-center">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="text-muted mb-4">"Fast, reliable, and professional. Their same-day delivery service saved our important business deal. Outstanding customer support!"</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=60&h=60&fit=crop&crop=face" class="rounded-circle me-3" width="50" height="50" alt="Customer">
                            <div>
                                <h6 class="mb-0">Sarah Johnson</h6>
                                <small class="text-muted">Manager, RetailPlus</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="testimonial-card text-center">
                        <div class="mb-3">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="text-muted mb-4">"The international shipping service is top-notch. Customs clearance was handled seamlessly. Will definitely use again!"</p>
                        <div class="d-flex align-items-center justify-content-center">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=60&h=60&fit=crop&crop=face" class="rounded-circle me-3" width="50" height="50" alt="Customer">
                            <div>
                                <h6 class="mb-0">Mike Chen</h6>
                                <small class="text-muted">Director, GlobalTrade</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-white">Trusted by Businesses Worldwide</h2>
                <p class="text-white-50">Our numbers speak for our commitment to excellence</p>
            </div>
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-3">
                        <i class="fas fa-box fa-3x text-white mb-3"></i>
                        <h3 class="display-4 fw-bold text-white">250K+</h3>
                        <p class="text-white-50">Packages Delivered</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-3">
                        <i class="fas fa-clock fa-3x text-white mb-3"></i>
                        <h3 class="display-4 fw-bold text-white">99.8%</h3>
                        <p class="text-white-50">On-Time Delivery</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-3">
                        <i class="fas fa-headset fa-3x text-white mb-3"></i>
                        <h3 class="display-4 fw-bold text-white">24/7</h3>
                        <p class="text-white-50">Customer Support</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="p-3">
                        <i class="fas fa-globe fa-3x text-white mb-3"></i>
                        <h3 class="display-4 fw-bold text-white">200+</h3>
                        <p class="text-white-50">Countries Served</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5 text-white">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-4">Ready to Ship with Confidence?</h2>
                    <p class="lead mb-4">Join thousands of satisfied customers who trust us with their most important deliveries</p>
                    <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
                        <a href="tracking.php" class="btn btn-light btn-lg px-5">Track Package</a>
                        <a href="contact.php" class="btn btn-outline-light btn-lg px-5">Contact Sales</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-dark text-white py-5">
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
                        <li class="mb-2"><a href="#services" class="text-white-50 text-decoration-none">Same Day</a></li>
                        <li class="mb-2"><a href="#services" class="text-white-50 text-decoration-none">Express</a></li>
                        <li class="mb-2"><a href="#services" class="text-white-50 text-decoration-none">Freight</a></li>
                        <li class="mb-2"><a href="#services" class="text-white-50 text-decoration-none">International</a></li>
                        <li class="mb-2"><a href="#services" class="text-white-50 text-decoration-none">Warehousing</a></li>
                        <li class="mb-2"><a href="#services" class="text-white-50 text-decoration-none">Packaging</a></li>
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

    <!-- Cookie Consent Modal -->
    <div class="modal fade" id="cookieModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><i class="fas fa-cookie-bite me-2"></i>Cookie Notice</h5>
                </div>
                <div class="modal-body">
                    <p>We use cookies to enhance your browsing experience, serve personalized content, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies.</p>
                    <p class="small text-muted">You can manage your preferences or learn more in our <a href="privacy.php">Privacy Policy</a>.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary" onclick="acceptEssentialCookies()">Essential Only</button>
                    <button type="button" class="btn btn-primary" onclick="acceptAllCookies()">Accept All</button>
                </div>
            </div>
        </div>
    </div>

    <?= renderWhatsAppWidget() ?>
    <?php include 'includes/floating-logo.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Cookie consent management
    function checkCookieConsent() {
        if (!localStorage.getItem('cookieConsent')) {
            var cookieModal = new bootstrap.Modal(document.getElementById('cookieModal'));
            cookieModal.show();
        }
    }
    
    function acceptAllCookies() {
        localStorage.setItem('cookieConsent', 'all');
        bootstrap.Modal.getInstance(document.getElementById('cookieModal')).hide();
    }
    
    function acceptEssentialCookies() {
        localStorage.setItem('cookieConsent', 'essential');
        bootstrap.Modal.getInstance(document.getElementById('cookieModal')).hide();
    }
    
    // Show cookie modal on page load
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(checkCookieConsent, 1000);
    });
    </script>
</body>
</html>