<?php require_once 'includes/functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></title>
    <meta name="description" content="Frequently asked questions about our courier and shipping services. Find answers to common questions about tracking, delivery, and pricing.">
    <?php include 'favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-faq { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0; }
        .faq-item { border: none; margin-bottom: 10px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .faq-header { background: #f8f9fa; border-radius: 10px 10px 0 0; }
        .faq-button { color: #333; text-decoration: none; font-weight: 500; }
        .faq-button:not(.collapsed) { color: #667eea; }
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
                    <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link active" href="faq.php">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="tracking.php">Track</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-faq">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Frequently Asked Questions</h1>
            <p class="lead fs-4">Find answers to common questions about our services</p>
        </div>
    </section>

    <!-- FAQ Content -->
    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <!-- General Questions -->
                    <h3 class="fw-bold mb-4">General Questions</h3>
                    <div class="accordion mb-5" id="generalFAQ">
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button" type="button" data-bs-toggle="collapse" data-bs-target="#general1">
                                    How do I track my package?
                                </button>
                            </h2>
                            <div id="general1" class="accordion-collapse collapse show" data-bs-parent="#generalFAQ">
                                <div class="accordion-body">
                                    You can track your package using your tracking number on our <a href="tracking.php">tracking page</a>. Simply enter your tracking number and get real-time updates on your shipment's location and delivery status. You'll also receive email and SMS notifications at key delivery milestones.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general2">
                                    What are your delivery time frames?
                                </button>
                            </h2>
                            <div id="general2" class="accordion-collapse collapse" data-bs-parent="#generalFAQ">
                                <div class="accordion-body">
                                    <ul>
                                        <li><strong>Same Day:</strong> 2-6 hours within major cities</li>
                                        <li><strong>Overnight:</strong> Next business day by 10:30 AM</li>
                                        <li><strong>Express:</strong> 1-2 business days</li>
                                        <li><strong>Standard:</strong> 3-5 business days</li>
                                        <li><strong>International:</strong> 5-15 business days depending on destination</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general3">
                                    Do you provide insurance for packages?
                                </button>
                            </h2>
                            <div id="general3" class="accordion-collapse collapse" data-bs-parent="#generalFAQ">
                                <div class="accordion-body">
                                    Yes, we provide comprehensive insurance coverage. Standard coverage up to $100 is included free. Additional coverage is available for high-value items up to $50,000. Insurance covers loss, damage, and theft during transit.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Questions -->
                    <h3 class="fw-bold mb-4">Shipping & Delivery</h3>
                    <div class="accordion mb-5" id="shippingFAQ">
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shipping1">
                                    What items cannot be shipped?
                                </button>
                            </h2>
                            <div id="shipping1" class="accordion-collapse collapse" data-bs-parent="#shippingFAQ">
                                <div class="accordion-body">
                                    Prohibited items include: hazardous materials, flammable liquids, explosives, firearms, illegal substances, perishable food items, live animals, and items exceeding size/weight limits. For a complete list, please contact our customer service team.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shipping2">
                                    What are the size and weight limits?
                                </button>
                            </h2>
                            <div id="shipping2" class="accordion-collapse collapse" data-bs-parent="#shippingFAQ">
                                <div class="accordion-body">
                                    <ul>
                                        <li><strong>Documents:</strong> Up to 2kg, max dimensions 40x30x5 cm</li>
                                        <li><strong>Packages:</strong> Up to 70kg, max dimensions 120x80x80 cm</li>
                                        <li><strong>Freight:</strong> Up to 10,000kg, custom dimensions available</li>
                                    </ul>
                                    Oversized items require special handling and may incur additional charges.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#shipping3">
                                    Do you deliver on weekends?
                                </button>
                            </h2>
                            <div id="shipping3" class="accordion-collapse collapse" data-bs-parent="#shippingFAQ">
                                <div class="accordion-body">
                                    Yes, we offer weekend delivery for express and same-day services in major cities. Saturday delivery is available for most service types with an additional fee. Sunday delivery is available for urgent same-day shipments only.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing Questions -->
                    <h3 class="fw-bold mb-4">Pricing & Payment</h3>
                    <div class="accordion mb-5" id="pricingFAQ">
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pricing1">
                                    How is shipping cost calculated?
                                </button>
                            </h2>
                            <div id="pricing1" class="accordion-collapse collapse" data-bs-parent="#pricingFAQ">
                                <div class="accordion-body">
                                    Shipping costs are calculated based on package weight, dimensions, destination distance, service type, and delivery speed. We use dimensional weight pricing for large, lightweight packages. Get an instant quote using our online calculator or contact us for custom pricing.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pricing2">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="pricing2" class="accordion-collapse collapse" data-bs-parent="#pricingFAQ">
                                <div class="accordion-body">
                                    We accept all major credit cards (Visa, MasterCard, American Express), PayPal, bank transfers, and corporate accounts with credit terms. Cash payments are accepted at our service centers for walk-in customers.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Support Questions -->
                    <h3 class="fw-bold mb-4">Customer Support</h3>
                    <div class="accordion mb-5" id="supportFAQ">
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#support1">
                                    What if my package is lost or damaged?
                                </button>
                            </h2>
                            <div id="support1" class="accordion-collapse collapse" data-bs-parent="#supportFAQ">
                                <div class="accordion-body">
                                    If your package is lost or damaged, please contact our customer service immediately. We will investigate the issue and provide compensation according to our insurance policy. Most claims are resolved within 5-7 business days.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item faq-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button faq-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#support2">
                                    How can I contact customer support?
                                </button>
                            </h2>
                            <div id="support2" class="accordion-collapse collapse" data-bs-parent="#supportFAQ">
                                <div class="accordion-body">
                                    You can reach our customer support team through:
                                    <ul>
                                        <li>Phone: <?= escapeOutput(getSiteSetting('contact_phone', '+1 (555) 123-4567')) ?></li>
                                        <li>Email: <?= escapeOutput(getSiteSetting('contact_email', 'support@example.com')) ?></li>
                                        <li>Live chat on our website</li>
                                        <li>Contact form on our <a href="contact.php">contact page</a></li>
                                    </ul>
                                    Our support team is available 24/7 for urgent issues.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Still have questions -->
                    <div class="text-center mt-5">
                        <div class="card border-0 bg-light p-4">
                            <h4 class="fw-bold mb-3">Still Have Questions?</h4>
                            <p class="text-muted mb-4">Can't find the answer you're looking for? Our customer support team is here to help.</p>
                            <div class="d-flex flex-column flex-md-row gap-3 justify-content-center">
                                <a href="contact.php" class="btn btn-primary btn-lg">Contact Support</a>
                                <a href="tracking.php" class="btn btn-outline-primary btn-lg">Track Package</a>
                            </div>
                        </div>
                    </div>
                </div>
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