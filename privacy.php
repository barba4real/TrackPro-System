<?php require_once 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy - <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></title>
    <meta name="description" content="Privacy policy for <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?> courier services. Learn how we protect and handle your personal information.">
    <?php include 'favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php"><i class="fas fa-shipping-fast"></i> <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="index.php">Home</a>
                <a class="nav-link" href="about.php">About</a>
                <a class="nav-link" href="contact.php">Contact</a>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="mb-4">Privacy Policy</h1>
                <p class="text-muted mb-4">Last updated: <?= date('F d, Y') ?></p>

                <div class="card mb-4">
                    <div class="card-body">
                        <h3>1. Information We Collect</h3>
                        <p>We collect information you provide directly to us, such as when you create an account, use our services, or contact us. This includes:</p>
                        <ul>
                            <li>Personal information (name, email, phone number, address)</li>
                            <li>Shipping information (sender and recipient details)</li>
                            <li>Payment information (processed securely through third-party providers)</li>
                            <li>Communication records (customer service interactions)</li>
                        </ul>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h3>2. How We Use Your Information</h3>
                        <p>We use the information we collect to:</p>
                        <ul>
                            <li>Provide, maintain, and improve our courier services</li>
                            <li>Process transactions and send related information</li>
                            <li>Send you technical notices, updates, and support messages</li>
                            <li>Respond to your comments, questions, and customer service requests</li>
                            <li>Monitor and analyze trends, usage, and activities</li>
                        </ul>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h3>3. Information Sharing</h3>
                        <p>We do not sell, trade, or otherwise transfer your personal information to third parties except:</p>
                        <ul>
                            <li>With your consent</li>
                            <li>To trusted service providers who assist in operating our services</li>
                            <li>When required by law or to protect our rights</li>
                            <li>In connection with a merger, acquisition, or sale of assets</li>
                        </ul>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h3>4. Data Security</h3>
                        <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the Internet is 100% secure.</p>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h3>5. Your Rights</h3>
                        <p>You have the right to:</p>
                        <ul>
                            <li>Access, update, or delete your personal information</li>
                            <li>Object to processing of your personal information</li>
                            <li>Request restriction of processing</li>
                            <li>Data portability</li>
                            <li>Withdraw consent at any time</li>
                        </ul>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h3>6. Contact Us</h3>
                        <p>If you have any questions about this Privacy Policy, please contact us:</p>
                        <ul>
                            <li>Email: <?= escapeOutput(getSiteSetting('contact_email', 'privacy@example.com')) ?></li>
                            <li>Phone: <?= escapeOutput(getSiteSetting('contact_phone', '+1 (555) 123-4567')) ?></li>
                            <li>Address: <?= escapeOutput(getSiteSetting('company_address', '123 Business St, City, State 12345')) ?></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

    <?php include 'includes/floating-logo.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>