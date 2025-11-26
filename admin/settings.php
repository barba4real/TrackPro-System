<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

require_once '../includes/functions.php';
$courier = new CourierSystem();

// Handle settings update
if (isset($_POST['update_settings'])) {
    try {
        $settings = [
            // Basic Information
            'site_name' => $_POST['site_name'],
            'site_tagline' => $_POST['site_tagline'],
            'contact_email' => $_POST['contact_email'],
            'contact_phone' => $_POST['contact_phone'],
            'support_email' => $_POST['support_email'],
            'company_address' => $_POST['company_address'],
            'meta_description' => $_POST['meta_description'],
            'meta_keywords' => $_POST['meta_keywords'],
            
            // Business & Branding
            'company_logo' => $_POST['company_logo'] ?? '',
            'favicon_url' => $_POST['favicon_url'] ?? '',
            'primary_color' => $_POST['primary_color'] ?? '#007bff',
            'secondary_color' => $_POST['secondary_color'] ?? '#6c757d',
            'accent_color' => $_POST['accent_color'] ?? '#28a745',
            'business_hours' => $_POST['business_hours'] ?? '',
            'business_license' => $_POST['business_license'] ?? '',
            'tax_id' => $_POST['tax_id'] ?? '',
            
            // Communication
            'smtp_host' => $_POST['smtp_host'] ?? '',
            'smtp_port' => $_POST['smtp_port'] ?? '587',
            'smtp_username' => $_POST['smtp_username'] ?? '',
            'smtp_password' => $_POST['smtp_password'] ?? '',
            'smtp_encryption' => $_POST['smtp_encryption'] ?? 'tls',
            'notification_email' => $_POST['notification_email'] ?? '',
            'sms_gateway' => $_POST['sms_gateway'] ?? '',
            'sms_api_key' => $_POST['sms_api_key'] ?? '',
            
            // UI/UX
            'theme_mode' => $_POST['theme_mode'] ?? 'light',
            'font_family' => $_POST['font_family'] ?? 'Arial, sans-serif',
            'language' => $_POST['language'] ?? 'en',
            'date_format' => $_POST['date_format'] ?? 'M d, Y',
            'time_format' => $_POST['time_format'] ?? '12',
            'currency_symbol' => $_POST['currency_symbol'] ?? '$',
            'currency_code' => $_POST['currency_code'] ?? 'USD',
            
            // Security
            'enable_2fa' => $_POST['enable_2fa'] ?? '0',
            'session_timeout' => $_POST['session_timeout'] ?? '30',
            'password_min_length' => $_POST['password_min_length'] ?? '8',
            'enable_audit_log' => $_POST['enable_audit_log'] ?? '0',
            'gdpr_compliance' => $_POST['gdpr_compliance'] ?? '0',
            
            // Analytics
            'google_analytics_id' => $_POST['google_analytics_id'] ?? '',
            'facebook_pixel_id' => $_POST['facebook_pixel_id'] ?? '',
            'google_tag_manager' => $_POST['google_tag_manager'] ?? '',
            
            // WhatsApp & Copyright
            'whatsapp_number' => $_POST['whatsapp_number'],
            'whatsapp_message' => $_POST['whatsapp_message'],
            'copyright_text' => $_POST['copyright_text'],
            'copyright_year' => $_POST['copyright_year'],
            'copyright_holder' => $_POST['copyright_holder'],
            
            // Social Media
            'show_social_media' => $_POST['show_social_media'] ?? '0',
            'facebook_url' => $_POST['facebook_url'] ?? '',
            'twitter_url' => $_POST['twitter_url'] ?? '',
            'linkedin_url' => $_POST['linkedin_url'] ?? '',
            'instagram_url' => $_POST['instagram_url'] ?? '',
            
            // Page Images
            'about_page_image' => $_POST['about_page_image'] ?? ''
        ];
        
        foreach ($settings as $key => $value) {
            $courier->updateSetting($key, sanitizeInput($value));
        }
        
        // Handle password change
        if (!empty($_POST['current_password']) && !empty($_POST['new_password'])) {
            if ($courier->changeAdminPassword($_SESSION['admin_id'], $_POST['current_password'], $_POST['new_password'])) {
                $success = "Settings and password updated successfully";
            } else {
                $error = "Settings updated but password change failed - incorrect current password";
            }
        } else {
            $success = "Settings updated successfully";
        }
    } catch (Exception $e) {
        $error = "Failed to update settings";
    }
}

// Get current settings
$site_settings = $courier->getAllSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <title>Settings - CourierPro</title>
    <?php include '../favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #343a40; }
        .main-content { margin-left: 250px; }
        @media (max-width: 768px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
            <div class="container-fluid">
                <h4 class="mb-0">Settings</h4>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text">Welcome, <?= escapeOutput($_SESSION['admin_name']) ?></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <?php if (isset($success)): ?>
                <div class="alert alert-success"><?= escapeOutput($success) ?></div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?= escapeOutput($error) ?></div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <!-- Comprehensive Tabbed Settings -->
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#general">General</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#branding">Branding</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#communication">Communication</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#uiux">UI/UX</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#security">Security</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#analytics">Analytics</a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="tab-content">
                                    <!-- General Settings Tab -->
                                    <div class="tab-pane fade show active" id="general">
                                        <h5 class="mb-3">Basic Information</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Site Name</label>
                                                <input type="text" class="form-control" name="site_name" value="<?= escapeOutput($site_settings['site_name']['setting_value'] ?? 'CourierPro') ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Site Tagline</label>
                                                <input type="text" class="form-control" name="site_tagline" value="<?= escapeOutput($site_settings['site_tagline']['setting_value'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Contact Email</label>
                                                <input type="email" class="form-control" name="contact_email" value="<?= escapeOutput($site_settings['contact_email']['setting_value'] ?? '') ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Support Email</label>
                                                <input type="email" class="form-control" name="support_email" value="<?= escapeOutput($site_settings['support_email']['setting_value'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Phone Number</label>
                                                <input type="text" class="form-control" name="contact_phone" value="<?= escapeOutput($site_settings['contact_phone']['setting_value'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Company Address</label>
                                                <textarea class="form-control" name="company_address" rows="3"><?= escapeOutput($site_settings['company_address']['setting_value'] ?? '') ?></textarea>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Meta Description (SEO)</label>
                                                <textarea class="form-control" name="meta_description" rows="3"><?= escapeOutput($site_settings['meta_description']['setting_value'] ?? '') ?></textarea>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Meta Keywords (SEO)</label>
                                                <input type="text" class="form-control" name="meta_keywords" value="<?= escapeOutput($site_settings['meta_keywords']['setting_value'] ?? '') ?>">
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">WhatsApp Integration</h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">WhatsApp Number</label>
                                                <input type="text" class="form-control" name="whatsapp_number" value="<?= escapeOutput($site_settings['whatsapp_number']['setting_value'] ?? '') ?>" placeholder="+1234567890">
                                                <small class="text-muted">Include country code</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Default Message</label>
                                                <input type="text" class="form-control" name="whatsapp_message" value="<?= escapeOutput($site_settings['whatsapp_message']['setting_value'] ?? '') ?>" placeholder="Hello! I need help.">
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Copyright Information</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Copyright Year</label>
                                                <input type="text" class="form-control" name="copyright_year" value="<?= escapeOutput($site_settings['copyright_year']['setting_value'] ?? date('Y')) ?>">
                                            </div>
                                            <div class="col-md-8 mb-3">
                                                <label class="form-label">Copyright Holder</label>
                                                <input type="text" class="form-control" name="copyright_holder" value="<?= escapeOutput($site_settings['copyright_holder']['setting_value'] ?? 'CourierPro') ?>">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Full Copyright Text</label>
                                            <input type="text" class="form-control" name="copyright_text" value="<?= escapeOutput($site_settings['copyright_text']['setting_value'] ?? '© 2024 CourierPro. All rights reserved.') ?>">
                                        </div>
                                    </div>
                                    
                                    <!-- Business & Branding Tab -->
                                    <div class="tab-pane fade" id="branding">
                                        <h5 class="mb-3">Business & Branding</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Company Logo URL</label>
                                                <input type="text" class="form-control" name="company_logo" value="<?= escapeOutput($site_settings['company_logo']['setting_value'] ?? '') ?>" placeholder="assets/images/logo.png">
                                                <small class="text-muted">Relative path or full URL to your company logo</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Favicon Path</label>
                                                <input type="text" class="form-control" name="favicon_url" value="<?= escapeOutput($site_settings['favicon_url']['setting_value'] ?? '') ?>" placeholder="assets/images/favicon">
                                                <small class="text-muted">Path to favicon folder (without trailing slash)</small>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Brand Colors</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Primary Color</label>
                                                <input type="color" class="form-control form-control-color" name="primary_color" value="<?= escapeOutput($site_settings['primary_color']['setting_value'] ?? '#007bff') ?>">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Secondary Color</label>
                                                <input type="color" class="form-control form-control-color" name="secondary_color" value="<?= escapeOutput($site_settings['secondary_color']['setting_value'] ?? '#6c757d') ?>">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Accent Color</label>
                                                <input type="color" class="form-control form-control-color" name="accent_color" value="<?= escapeOutput($site_settings['accent_color']['setting_value'] ?? '#28a745') ?>">
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Business Information</h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Business Hours</label>
                                                <input type="text" class="form-control" name="business_hours" value="<?= escapeOutput($site_settings['business_hours']['setting_value'] ?? 'Mon-Fri: 9AM-6PM') ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Business License</label>
                                                <input type="text" class="form-control" name="business_license" value="<?= escapeOutput($site_settings['business_license']['setting_value'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Tax ID / Registration Number</label>
                                            <input type="text" class="form-control" name="tax_id" value="<?= escapeOutput($site_settings['tax_id']['setting_value'] ?? '') ?>">
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Social Media</h6>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" name="show_social_media" value="1" <?= ($site_settings['show_social_media']['setting_value'] ?? '1') === '1' ? 'checked' : '' ?>>
                                            <label class="form-check-label">Show Social Media Links</label>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Facebook URL</label>
                                                <input type="url" class="form-control" name="facebook_url" value="<?= escapeOutput($site_settings['facebook_url']['setting_value'] ?? '') ?>" placeholder="https://facebook.com/yourpage">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Twitter URL</label>
                                                <input type="url" class="form-control" name="twitter_url" value="<?= escapeOutput($site_settings['twitter_url']['setting_value'] ?? '') ?>" placeholder="https://twitter.com/yourhandle">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">LinkedIn URL</label>
                                                <input type="url" class="form-control" name="linkedin_url" value="<?= escapeOutput($site_settings['linkedin_url']['setting_value'] ?? '') ?>" placeholder="https://linkedin.com/company/yourcompany">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Instagram URL</label>
                                                <input type="url" class="form-control" name="instagram_url" value="<?= escapeOutput($site_settings['instagram_url']['setting_value'] ?? '') ?>" placeholder="https://instagram.com/yourhandle">
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Page Images</h6>
                                        <div class="mb-3">
                                            <label class="form-label">About Page Image</label>
                                            <input type="text" class="form-control" name="about_page_image" value="<?= escapeOutput($site_settings['about_page_image']['setting_value'] ?? '') ?>" placeholder="https://example.com/about-image.jpg">
                                            <small class="text-muted">Image displayed on the About Us page</small>
                                        </div>
                                    </div>
                                    
                                    <!-- Communication Settings Tab -->
                                    <div class="tab-pane fade" id="communication">
                                        <h5 class="mb-3">Email Configuration (SMTP)</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">SMTP Host</label>
                                                <input type="text" class="form-control" name="smtp_host" value="<?= escapeOutput($site_settings['smtp_host']['setting_value'] ?? '') ?>" placeholder="smtp.gmail.com">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">SMTP Port</label>
                                                <input type="number" class="form-control" name="smtp_port" value="<?= escapeOutput($site_settings['smtp_port']['setting_value'] ?? '587') ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">SMTP Username</label>
                                                <input type="text" class="form-control" name="smtp_username" value="<?= escapeOutput($site_settings['smtp_username']['setting_value'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">SMTP Password</label>
                                                <input type="password" class="form-control" name="smtp_password" value="<?= escapeOutput($site_settings['smtp_password']['setting_value'] ?? '') ?>">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Encryption</label>
                                                <select class="form-select" name="smtp_encryption">
                                                    <option value="tls" <?= ($site_settings['smtp_encryption']['setting_value'] ?? 'tls') === 'tls' ? 'selected' : '' ?>>TLS</option>
                                                    <option value="ssl" <?= ($site_settings['smtp_encryption']['setting_value'] ?? '') === 'ssl' ? 'selected' : '' ?>>SSL</option>
                                                    <option value="none" <?= ($site_settings['smtp_encryption']['setting_value'] ?? '') === 'none' ? 'selected' : '' ?>>None</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Notification Email</label>
                                                <input type="email" class="form-control" name="notification_email" value="<?= escapeOutput($site_settings['notification_email']['setting_value'] ?? '') ?>">
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">SMS Configuration</h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">SMS Gateway</label>
                                                <select class="form-select" name="sms_gateway">
                                                    <option value="">Select Gateway</option>
                                                    <option value="twilio" <?= ($site_settings['sms_gateway']['setting_value'] ?? '') === 'twilio' ? 'selected' : '' ?>>Twilio</option>
                                                    <option value="nexmo" <?= ($site_settings['sms_gateway']['setting_value'] ?? '') === 'nexmo' ? 'selected' : '' ?>>Nexmo</option>
                                                    <option value="textlocal" <?= ($site_settings['sms_gateway']['setting_value'] ?? '') === 'textlocal' ? 'selected' : '' ?>>TextLocal</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">SMS API Key</label>
                                                <input type="password" class="form-control" name="sms_api_key" value="<?= escapeOutput($site_settings['sms_api_key']['setting_value'] ?? '') ?>">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- UI/UX Settings Tab -->
                                    <div class="tab-pane fade" id="uiux">
                                        <h5 class="mb-3">User Interface & Experience</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Theme Mode</label>
                                                <select class="form-select" name="theme_mode">
                                                    <option value="light" <?= ($site_settings['theme_mode']['setting_value'] ?? 'light') === 'light' ? 'selected' : '' ?>>Light</option>
                                                    <option value="dark" <?= ($site_settings['theme_mode']['setting_value'] ?? '') === 'dark' ? 'selected' : '' ?>>Dark</option>
                                                    <option value="auto" <?= ($site_settings['theme_mode']['setting_value'] ?? '') === 'auto' ? 'selected' : '' ?>>Auto</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Font Family</label>
                                                <select class="form-select" name="font_family">
                                                    <option value="Arial, sans-serif" <?= ($site_settings['font_family']['setting_value'] ?? 'Arial, sans-serif') === 'Arial, sans-serif' ? 'selected' : '' ?>>Arial</option>
                                                    <option value="Helvetica, sans-serif" <?= ($site_settings['font_family']['setting_value'] ?? '') === 'Helvetica, sans-serif' ? 'selected' : '' ?>>Helvetica</option>
                                                    <option value="Georgia, serif" <?= ($site_settings['font_family']['setting_value'] ?? '') === 'Georgia, serif' ? 'selected' : '' ?>>Georgia</option>
                                                    <option value="Times, serif" <?= ($site_settings['font_family']['setting_value'] ?? '') === 'Times, serif' ? 'selected' : '' ?>>Times</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Localization</h6>
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Language</label>
                                                <select class="form-select" name="language">
                                                    <option value="en" <?= ($site_settings['language']['setting_value'] ?? 'en') === 'en' ? 'selected' : '' ?>>English</option>
                                                    <option value="es" <?= ($site_settings['language']['setting_value'] ?? '') === 'es' ? 'selected' : '' ?>>Spanish</option>
                                                    <option value="fr" <?= ($site_settings['language']['setting_value'] ?? '') === 'fr' ? 'selected' : '' ?>>French</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Date Format</label>
                                                <select class="form-select" name="date_format">
                                                    <option value="M d, Y" <?= ($site_settings['date_format']['setting_value'] ?? 'M d, Y') === 'M d, Y' ? 'selected' : '' ?>>Jan 15, 2024</option>
                                                    <option value="d/m/Y" <?= ($site_settings['date_format']['setting_value'] ?? '') === 'd/m/Y' ? 'selected' : '' ?>>15/01/2024</option>
                                                    <option value="Y-m-d" <?= ($site_settings['date_format']['setting_value'] ?? '') === 'Y-m-d' ? 'selected' : '' ?>>2024-01-15</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label class="form-label">Time Format</label>
                                                <select class="form-select" name="time_format">
                                                    <option value="12" <?= ($site_settings['time_format']['setting_value'] ?? '12') === '12' ? 'selected' : '' ?>>12 Hour</option>
                                                    <option value="24" <?= ($site_settings['time_format']['setting_value'] ?? '') === '24' ? 'selected' : '' ?>>24 Hour</option>
                                                </select>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Currency Settings</h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Currency Symbol</label>
                                                <input type="text" class="form-control" name="currency_symbol" value="<?= escapeOutput($site_settings['currency_symbol']['setting_value'] ?? '$') ?>" maxlength="3">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Currency Code</label>
                                                <input type="text" class="form-control" name="currency_code" value="<?= escapeOutput($site_settings['currency_code']['setting_value'] ?? 'USD') ?>" maxlength="3">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Security & Compliance Tab -->
                                    <div class="tab-pane fade" id="security">
                                        <h5 class="mb-3">Security Settings</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="enable_2fa" value="1" <?= ($site_settings['enable_2fa']['setting_value'] ?? '0') === '1' ? 'checked' : '' ?>>
                                                    <label class="form-check-label">Enable Two-Factor Authentication</label>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Session Timeout (minutes)</label>
                                                <input type="number" class="form-control" name="session_timeout" value="<?= escapeOutput($site_settings['session_timeout']['setting_value'] ?? '30') ?>" min="5" max="1440">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Minimum Password Length</label>
                                                <input type="number" class="form-control" name="password_min_length" value="<?= escapeOutput($site_settings['password_min_length']['setting_value'] ?? '8') ?>" min="6" max="20">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <div class="form-check form-switch mt-4">
                                                    <input class="form-check-input" type="checkbox" name="enable_audit_log" value="1" <?= ($site_settings['enable_audit_log']['setting_value'] ?? '1') === '1' ? 'checked' : '' ?>>
                                                    <label class="form-check-label">Enable Audit Logging</label>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Compliance</h6>
                                        <div class="form-check form-switch mb-3">
                                            <input class="form-check-input" type="checkbox" name="gdpr_compliance" value="1" <?= ($site_settings['gdpr_compliance']['setting_value'] ?? '1') === '1' ? 'checked' : '' ?>>
                                            <label class="form-check-label">GDPR Compliance Mode</label>
                                            <small class="form-text text-muted d-block">Enables privacy controls and data protection features</small>
                                        </div>
                                        
                                        <h6 class="mt-4 mb-3">Admin Password</h6>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Current Password</label>
                                                <input type="password" class="form-control" name="current_password" placeholder="Enter current password">
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">New Password</label>
                                                <input type="password" class="form-control" name="new_password" placeholder="Enter new password">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Analytics & Tracking Tab -->
                                    <div class="tab-pane fade" id="analytics">
                                        <h5 class="mb-3">Analytics & Tracking</h5>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Google Analytics ID</label>
                                                <input type="text" class="form-control" name="google_analytics_id" value="<?= escapeOutput($site_settings['google_analytics_id']['setting_value'] ?? '') ?>" placeholder="G-XXXXXXXXXX">
                                                <small class="text-muted">Google Analytics 4 Measurement ID</small>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label">Facebook Pixel ID</label>
                                                <input type="text" class="form-control" name="facebook_pixel_id" value="<?= escapeOutput($site_settings['facebook_pixel_id']['setting_value'] ?? '') ?>" placeholder="123456789012345">
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Google Tag Manager ID</label>
                                            <input type="text" class="form-control" name="google_tag_manager" value="<?= escapeOutput($site_settings['google_tag_manager']['setting_value'] ?? '') ?>" placeholder="GTM-XXXXXXX">
                                        </div>
                                        
                                        <div class="alert alert-info">
                                            <h6><i class="fas fa-info-circle"></i> Analytics Integration</h6>
                                            <p class="mb-0">These tracking codes will be automatically added to all pages. Make sure you have proper privacy policies in place when using tracking technologies.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mt-4 pt-3 border-top">
                                    <button type="submit" name="update_settings" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save"></i> Save All Settings
                                    </button>
                                    <button type="button" class="btn btn-secondary ms-2" onclick="location.reload()">
                                        <i class="fas fa-undo"></i> Reset
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <!-- System Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-info-circle"></i> System Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Site Name:</strong> <?= escapeOutput(getSiteSetting('site_name', 'CourierPro')) ?></p>
                            <p><strong>Version:</strong> 1.0.0</p>
                            <p><strong>PHP Version:</strong> <?= phpversion() ?></p>
                            <p><strong>Database:</strong> MySQL</p>
                            <p><strong>Theme:</strong> <?= escapeOutput(getSiteSetting('theme_mode', 'Light')) ?></p>
                            <p><strong>Language:</strong> <?= escapeOutput(strtoupper(getSiteSetting('language', 'EN'))) ?></p>
                            <p><strong>Currency:</strong> <?= escapeOutput(getSiteSetting('currency_code', 'USD')) ?></p>
                            <p><strong>Last Backup:</strong> Never</p>
                        </div>
                    </div>

                    <!-- Current Settings Summary -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-cog"></i> Settings Summary</h5>
                        </div>
                        <div class="card-body">
                            <small class="text-muted">
                                <strong>Business Hours:</strong><br>
                                <?= escapeOutput(getSiteSetting('business_hours', 'Not set')) ?><br><br>
                                
                                <strong>Contact Email:</strong><br>
                                <?= escapeOutput(getSiteSetting('contact_email', 'Not set')) ?><br><br>
                                
                                <strong>SMTP Configured:</strong><br>
                                <?= getSiteSetting('smtp_host') ? '<span class="text-success">Yes</span>' : '<span class="text-warning">No</span>' ?><br><br>
                                
                                <strong>Analytics:</strong><br>
                                <?= getSiteSetting('google_analytics_id') ? '<span class="text-success">GA4 Active</span>' : '<span class="text-muted">Not configured</span>' ?><br><br>
                                
                                <strong>Security:</strong><br>
                                2FA: <?= getSiteSetting('enable_2fa', '0') === '1' ? '<span class="text-success">Enabled</span>' : '<span class="text-warning">Disabled</span>' ?><br>
                                Session: <?= escapeOutput(getSiteSetting('session_timeout', '30')) ?> min
                            </small>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-tools"></i> Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button class="btn btn-outline-primary btn-sm" onclick="testEmailSettings()">
                                    <i class="fas fa-envelope"></i> Test Email Settings
                                </button>
                                <button class="btn btn-outline-success btn-sm" onclick="exportSettings()">
                                    <i class="fas fa-download"></i> Export Settings
                                </button>
                                <button class="btn btn-outline-warning btn-sm" onclick="clearCache()">
                                    <i class="fas fa-broom"></i> Clear Cache
                                </button>
                                <button class="btn btn-outline-info btn-sm" onclick="backupDatabase()">
                                    <i class="fas fa-database"></i> Backup Database
                                </button>
                                <a href="license-info.php" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-key"></i> License Info
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
            function testEmailSettings() {
                alert('Email test functionality would be implemented here');
            }
            function exportSettings() {
                alert('Settings export functionality would be implemented here');
            }
            function clearCache() {
                alert('Cache clearing functionality would be implemented here');
            }
            function backupDatabase() {
                alert('Database backup functionality would be implemented here');
            }
            </script>
        </div>
    </div>
</body>
</html>