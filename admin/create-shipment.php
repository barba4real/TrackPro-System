<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

require_once '../includes/functions.php';
$courier = new CourierSystem();

$success = '';
$error = '';

// Handle form submission
if (isset($_POST['create_shipment'])) {
    // Validate required fields
    $required_fields = ['sender_name', 'sender_phone', 'sender_address', 'receiver_name', 'receiver_phone', 'receiver_address', 'package_type', 'weight', 'service_type'];
    $missing_fields = [];
    
    foreach ($required_fields as $field) {
        if (empty($_POST[$field])) {
            $missing_fields[] = ucwords(str_replace('_', ' ', $field));
        }
    }
    
    if (!empty($missing_fields)) {
        $error = "Please fill in all required fields: " . implode(', ', $missing_fields);
    } else {
        try {
            // Prepare shipment data with simple structure
            $shipment_data = [
                'sender_name' => sanitizeInput($_POST['sender_name']),
                'sender_phone' => sanitizeInput($_POST['sender_phone']),
                'sender_address' => sanitizeInput($_POST['sender_address']),
                'receiver_name' => sanitizeInput($_POST['receiver_name']),
                'receiver_phone' => sanitizeInput($_POST['receiver_phone']),
                'receiver_address' => sanitizeInput($_POST['receiver_address']),
                'package_type' => sanitizeInput($_POST['package_type']),
                'weight' => floatval($_POST['weight']),
                'dimensions' => sanitizeInput($_POST['dimensions'] ?? ''),
                'service_type' => sanitizeInput($_POST['service_type']),
                'pickup_date' => sanitizeInput($_POST['pickup_date']),
                'special_instructions' => sanitizeInput($_POST['special_instructions'] ?? '')
            ];
            
            $tracking_number = $courier->createSimpleShipment($shipment_data);
            if ($tracking_number) {
                $success = "✅ Shipment created successfully!<br><strong>Tracking Number: $tracking_number</strong><br>Please save this number for tracking.";
                // Clear form data
                $_POST = [];
            } else {
                $error = "❌ Failed to create shipment. Please try again.";
            }
        } catch (Exception $e) {
            $error = "❌ Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <title>Create Shipment - CourierPro Admin</title>
    <?php include '../favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #343a40; }
        .main-content { margin-left: 250px; }
        .required { color: red; }
        @media (max-width: 768px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
            <div class="container-fluid">
                <h4 class="mb-0">📦 Create New Shipment</h4>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text">Welcome, <?= escapeOutput($_SESSION['admin_name']) ?></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $success ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $error ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <!-- Sender Information -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5><i class="fas fa-user"></i> 📤 Sender Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Full Name <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="sender_name" value="<?= escapeOutput($_POST['sender_name'] ?? '') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone Number <span class="required">*</span></label>
                                    <input type="tel" class="form-control" name="sender_phone" value="<?= escapeOutput($_POST['sender_phone'] ?? '') ?>" placeholder="+1-234-567-8900" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Complete Address <span class="required">*</span></label>
                                    <textarea class="form-control" name="sender_address" rows="3" required><?= escapeOutput($_POST['sender_address'] ?? '') ?></textarea>
                                    <small class="text-muted">Include street, city, state, zip code</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Receiver Information -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5><i class="fas fa-user-check"></i> 📥 Receiver Information</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Full Name <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="receiver_name" value="<?= escapeOutput($_POST['receiver_name'] ?? '') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Phone Number <span class="required">*</span></label>
                                    <input type="tel" class="form-control" name="receiver_phone" value="<?= escapeOutput($_POST['receiver_phone'] ?? '') ?>" placeholder="+1-234-567-8900" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Complete Address <span class="required">*</span></label>
                                    <textarea class="form-control" name="receiver_address" rows="3" required><?= escapeOutput($_POST['receiver_address'] ?? '') ?></textarea>
                                    <small class="text-muted">Include street, city, state, zip code</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package Details -->
                <div class="row">
                    <div class="col-12 mb-4">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h5><i class="fas fa-box"></i> 📦 Package Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Package Type <span class="required">*</span></label>
                                        <select class="form-select" name="package_type" required>
                                            <option value="">Choose Type</option>
                                            <option value="document" <?= ($_POST['package_type'] ?? '') === 'document' ? 'selected' : '' ?>>📄 Document</option>
                                            <option value="package" <?= ($_POST['package_type'] ?? '') === 'package' ? 'selected' : '' ?>>📦 Package</option>
                                            <option value="freight" <?= ($_POST['package_type'] ?? '') === 'freight' ? 'selected' : '' ?>>🚛 Freight</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Weight (kg) <span class="required">*</span></label>
                                        <input type="number" step="0.1" min="0.1" max="50" class="form-control" name="weight" value="<?= escapeOutput($_POST['weight'] ?? '') ?>" required>
                                        <small class="text-muted">Maximum 50kg</small>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Dimensions (L×W×H cm)</label>
                                        <input type="text" class="form-control" name="dimensions" value="<?= escapeOutput($_POST['dimensions'] ?? '') ?>" placeholder="30×20×10">
                                        <small class="text-muted">Optional</small>
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label">Service Type <span class="required">*</span></label>
                                        <select class="form-select" name="service_type" required>
                                            <option value="">Choose Service</option>
                                            <option value="standard" <?= ($_POST['service_type'] ?? '') === 'standard' ? 'selected' : '' ?>>📦 Standard (2-3 days)</option>
                                            <option value="express" <?= ($_POST['service_type'] ?? '') === 'express' ? 'selected' : '' ?>>⚡ Express (1-2 days)</option>
                                            <option value="overnight" <?= ($_POST['service_type'] ?? '') === 'overnight' ? 'selected' : '' ?>>🌙 Overnight (Next day)</option>
                                            <option value="same_day" <?= ($_POST['service_type'] ?? '') === 'same_day' ? 'selected' : '' ?>>🚀 Same Day (Next day)</option>
                                            <option value="international" <?= ($_POST['service_type'] ?? '') === 'international' ? 'selected' : '' ?>>🌍 International (2 weeks)</option>
                                            <option value="remote" <?= ($_POST['service_type'] ?? '') === 'remote' ? 'selected' : '' ?>>🏔️ Remote Area (10 days)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Scheduling & Instructions -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-warning text-dark">
                                <h5><i class="fas fa-calendar"></i> 📅 Pickup Schedule</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Pickup Date <span class="required">*</span></label>
                                    <input type="date" class="form-control" name="pickup_date" value="<?= $_POST['pickup_date'] ?? date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-secondary text-white">
                                <h5><i class="fas fa-sticky-note"></i> 📝 Special Instructions</h5>
                            </div>
                            <div class="card-body">
                                <textarea class="form-control" name="special_instructions" rows="3" placeholder="Any special handling instructions..."><?= escapeOutput($_POST['special_instructions'] ?? '') ?></textarea>
                                <small class="text-muted">Optional - fragile, urgent, etc.</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <button type="reset" class="btn btn-outline-secondary btn-lg me-3">
                                    <i class="fas fa-undo"></i> Clear Form
                                </button>
                                <button type="submit" name="create_shipment" class="btn btn-primary btn-lg">
                                    <i class="fas fa-plus"></i> Create Shipment
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>