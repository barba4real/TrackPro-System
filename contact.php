<?php 
session_start();
require_once 'includes/functions.php';

$success = $_SESSION['contact_success'] ?? '';
unset($_SESSION['contact_success']);
$error = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitizeInput($_POST['name']);
    $email = sanitizeInput($_POST['email']);
    $phone = sanitizeInput($_POST['phone']);
    $subject = sanitizeInput($_POST['subject']);
    $message = sanitizeInput($_POST['message']);
    
    // Basic validation
    if (empty($name) || empty($email) || empty($message)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Send email to contact@primescourier.com
        $to = 'contact@primescourier.com';
        $email_subject = 'Contact Form: ' . $subject;
        $email_body = "Name: $name\nEmail: $email\nPhone: $phone\nSubject: $subject\n\nMessage:\n$message";
        $headers = "From: $email\r\nReply-To: $email\r\n";
        
        if (mail($to, $email_subject, $email_body, $headers)) {
            $_SESSION['contact_success'] = 'Thank you for your message! We will get back to you within 24 hours.';
            header('Location: contact.php');
            exit;
        } else {
            $error = 'Sorry, there was an error sending your message. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></title>
    <meta name="description" content="<?= escapeOutput(getSiteSetting('contact_description', 'Get in touch with our courier service team. Contact us for quotes, support, or shipping inquiries.')) ?>">
    <meta name="keywords" content="<?= escapeOutput(getSiteSetting('contact_keywords', 'contact courier, shipping quote, customer support, logistics inquiry')) ?>">
    <?php include 'favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .hero-contact { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 80px 0; }
        .contact-card { border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border-radius: 15px; }
        .contact-info-item { padding: 30px; text-align: center; border-radius: 10px; margin-bottom: 20px; }
        .map-container { height: 300px; border-radius: 15px; overflow: hidden; }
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
                    <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="tracking.php">Track</a></li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-contact">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-4">Get In Touch</h1>
            <p class="lead fs-4">We're here to help with all your shipping and logistics needs</p>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="py-5" style="margin-top: -50px; position: relative; z-index: 10;">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="contact-info-item bg-primary bg-opacity-10">
                        <i class="fas fa-phone fa-3x text-primary mb-3"></i>
                        <h5 class="fw-bold">Call Us</h5>
                        <p class="text-muted mb-2"><?= escapeOutput(getSiteSetting('contact_phone', '+1 (555) 123-4567')) ?></p>
                        <small class="text-muted">Mon-Fri: 8AM-8PM<br>Sat-Sun: 9AM-5PM</small>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="contact-info-item bg-success bg-opacity-10">
                        <i class="fas fa-envelope fa-3x text-success mb-3"></i>
                        <h5 class="fw-bold">Email Us</h5>
                        <p class="text-muted mb-2"><?= escapeOutput(getSiteSetting('contact_email', 'info@courierpro.com')) ?></p>
                        <small class="text-muted">Response within 2 hours<br>during business hours</small>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="contact-info-item bg-info bg-opacity-10">
                        <i class="fas fa-map-marker-alt fa-3x text-info mb-3"></i>
                        <h5 class="fw-bold">Visit Us</h5>
                        <p class="text-muted mb-2"><?= escapeOutput(getSiteSetting('business_address', '123 Business St, City, State 12345')) ?></p>
                        <small class="text-muted">Main Distribution Center<br>Customer Service Desk</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Map -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="contact-card p-5">
                        <h3 class="fw-bold mb-4">Send Us a Message</h3>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success"><i class="fas fa-check-circle me-2"></i><?= $success ?></div>
                        <?php endif; ?>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><i class="fas fa-exclamation-triangle me-2"></i><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="POST">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="name" value="<?= escapeOutput($_POST['name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" name="email" value="<?= escapeOutput($_POST['email'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" name="phone" value="<?= escapeOutput($_POST['phone'] ?? '') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Subject</label>
                                    <select class="form-select" name="subject">
                                        <option value="General Inquiry">General Inquiry</option>
                                        <option value="Shipping Quote">Shipping Quote</option>
                                        <option value="Track Package">Track Package</option>
                                        <option value="Customer Support">Customer Support</option>
                                        <option value="Business Partnership">Business Partnership</option>
                                        <option value="Complaint">Complaint</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message *</label>
                                    <textarea class="form-control" name="message" rows="5" placeholder="Please provide details about your inquiry..." required><?= escapeOutput($_POST['message'] ?? '') ?></textarea>
                                </div>
                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="consent" required>
                                        <label class="form-check-label" for="consent">
                                            I agree to the <a href="privacy.php">Privacy Policy</a> and consent to my data being processed for this inquiry.
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-lg px-5">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="contact-card p-4 mb-4">
                        <h5 class="fw-bold mb-3">Quick Links</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="tracking.php" class="text-decoration-none"><i class="fas fa-search me-2"></i>Track a Package</a></li>
                            <li class="mb-2"><a href="faq.php" class="text-decoration-none"><i class="fas fa-question-circle me-2"></i>FAQ</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none"><i class="fas fa-calculator me-2"></i>Shipping Calculator</a></li>
                            <li class="mb-2"><a href="#" class="text-decoration-none"><i class="fas fa-file-alt me-2"></i>Shipping Guide</a></li>
                        </ul>
                    </div>
                    
                    <div class="contact-card p-4">
                        <h5 class="fw-bold mb-3">Business Hours</h5>
                        <div class="row small">
                            <div class="col-6"><strong>Monday - Friday</strong></div>
                            <div class="col-6">8:00 AM - 8:00 PM</div>
                            <div class="col-6"><strong>Saturday</strong></div>
                            <div class="col-6">9:00 AM - 5:00 PM</div>
                            <div class="col-6"><strong>Sunday</strong></div>
                            <div class="col-6">10:00 AM - 4:00 PM</div>
                        </div>
                        <hr>
                        <p class="small text-muted mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            Emergency and urgent shipments available 24/7 with additional charges.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h3 class="fw-bold">Find Our Location</h3>
                <p class="text-muted">Visit our main distribution center and customer service desk</p>
            </div>
            <div class="map-container bg-light d-flex align-items-center justify-content-center">
                <div class="text-center">
                    <i class="fas fa-map fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Interactive map would be integrated here<br>
                    <small>Google Maps or OpenStreetMap integration</small></p>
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