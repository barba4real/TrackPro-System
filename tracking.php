<?php
// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Enforce HTTPS in production
if (!isset($_SERVER['HTTPS']) && $_SERVER['SERVER_NAME'] !== 'localhost') {
    header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);
    exit;
}

session_start();
require_once 'includes/functions.php';
$courier = new CourierSystem();

// Rate limiting for tracking requests
if (!isset($_SESSION['tracking_requests'])) {
    $_SESSION['tracking_requests'] = [];
}

// Clean old requests (older than 1 hour)
$_SESSION['tracking_requests'] = array_filter($_SESSION['tracking_requests'], function($time) {
    return (time() - $time) < 3600;
});

// Check rate limit (max 50 requests per hour)
if (count($_SESSION['tracking_requests']) >= 50) {
    $error_message = 'Too many tracking requests. Please try again later.';
    $tracking_number = '';
} else {
    $_SESSION['tracking_requests'][] = time();
}

$tracking_number = isset($error_message) ? '' : sanitizeInput($_POST['t'] ?? $_GET['t'] ?? $_GET['tracking'] ?? '');

// Security: Validate tracking number format
if ($tracking_number && !preg_match('/^[A-Z0-9]{10,20}$/', $tracking_number)) {
    logError('Invalid tracking format attempted', ['tracking' => $tracking_number, 'ip' => $_SERVER['REMOTE_ADDR']]);
    $tracking_number = '';
    $error_message = 'Invalid tracking number format';
}

// Security: Log tracking attempts for monitoring
if ($tracking_number) {
    logError('Tracking attempt', ['tracking' => substr($tracking_number, 0, 5) . '***', 'ip' => $_SERVER['REMOTE_ADDR']]);
}
$shipment = null;
$tracking_events = [];

if ($tracking_number) {
    try {
        $shipment = $courier->getShipmentByTracking($tracking_number);
        if ($shipment) {
            $tracking_events = $courier->getTrackingEvents($shipment['id']);
        }
    } catch (Exception $e) {
        logError('Tracking error', ['error' => $e->getMessage(), 'tracking' => $tracking_number]);
    }
}

function getProgressPercentage($status) {
    $statuses = ['pending' => 10, 'picked_up' => 25, 'in_transit' => 50, 'out_for_delivery' => 80, 'delivered' => 100];
    return $statuses[$status] ?? 0;
}

function getStatusIcon($status) {
    $icons = [
        'pending' => 'clock', 'picked_up' => 'box', 'in_transit' => 'truck',
        'out_for_delivery' => 'shipping-fast', 'delivered' => 'check-circle'
    ];
    return $icons[$status] ?? 'question-circle';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $shipment ? 'Track ' . escapeOutput($tracking_number) : 'Package Tracking' ?> - <?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></title>
    <?php include 'favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        body { background: #f8f9fa; }
        .tracking-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .progress-custom { height: 8px; border-radius: 10px; }
        .status-badge { font-size: 0.9rem; padding: 8px 16px; }
        .timeline-item { position: relative; padding-left: 50px; margin-bottom: 25px; }
        .timeline-icon { position: absolute; left: 0; top: 5px; width: 35px; height: 35px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; }
        .timeline-line { position: absolute; left: 17px; top: 40px; width: 2px; height: calc(100% - 35px); background: #e9ecef; }
        .timeline-item:last-child .timeline-line { display: none; }
        .info-card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .map-container { border-radius: 12px; overflow: hidden; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="tracking-header py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="h3 mb-0"><i class="fas fa-shipping-fast me-2"></i><?= escapeOutput(getSiteSetting('site_name', 'Shipping Pro')) ?></h1>
                    <p class="mb-0 opacity-75">Professional Package Tracking</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="index.php" class="btn btn-light btn-sm"><i class="fas fa-home me-1"></i>Home</a>
                    <a href="contact.php" class="btn btn-outline-light btn-sm ms-2"><i class="fas fa-envelope me-1"></i>Contact</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <!-- Search Section -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <div class="card info-card">
                    <div class="card-body p-4">
                        <h5 class="card-title text-center mb-3"><i class="fas fa-search me-2"></i>Track Your Package</h5>
                        <form method="GET" class="d-flex gap-2">
                            <input type="text" class="form-control form-control-lg" name="t" 
                                   placeholder="Enter tracking number (e.g., CP20241201001)" 
                                   value="<?= escapeOutput($tracking_number) ?>" required>
                            <button class="btn btn-primary btn-lg px-4" type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($tracking_number && !$shipment): ?>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="alert alert-warning text-center py-4">
                        <i class="fas fa-exclamation-triangle fa-2x mb-3"></i>
                        <h5>Package Not Found</h5>
                        <p class="mb-0">No shipment found with tracking number: <strong><?= escapeOutput($tracking_number) ?></strong></p>
                        <small class="text-muted">Please check the tracking number and try again</small>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($shipment): ?>
            <!-- Status Overview -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card info-card">
                        <div class="card-body p-4">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h4 class="mb-2">Tracking: <?= escapeOutput($shipment['tracking_number']) ?></h4>
                                    <div class="d-flex align-items-center gap-3 mb-3">
                                        <span class="status-badge badge bg-<?= getStatusBadge($shipment['status']) ?>">
                                            <i class="fas fa-<?= getStatusIcon($shipment['status']) ?> me-1"></i>
                                            <?= escapeOutput(ucfirst(str_replace('_', ' ', $shipment['status']))) ?>
                                        </span>
                                        <span class="badge bg-secondary"><?= escapeOutput(ucfirst($shipment['service_type'])) ?></span>
                                    </div>
                                    <div class="progress progress-custom mb-2">
                                        <div class="progress-bar bg-success" style="width: <?= getProgressPercentage($shipment['status']) ?>%"></div>
                                    </div>
                                    <small class="text-muted"><?= getProgressPercentage($shipment['status']) ?>% Complete</small>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <?php if ($shipment['estimated_delivery']): ?>
                                        <h6 class="text-muted mb-1">Estimated Delivery</h6>
                                        <p class="h5 mb-0"><?= formatDate($shipment['estimated_delivery']) ?></p>
                                    <?php endif; ?>
                                    <?php if ($shipment['actual_delivery']): ?>
                                        <h6 class="text-success mb-1">Delivered</h6>
                                        <p class="h5 text-success mb-0"><?= formatDate($shipment['actual_delivery']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Package Details -->
                <div class="col-lg-4 mb-4">
                    <div class="card info-card h-100">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="fas fa-box me-2"></i>Package Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <small class="text-muted">Package Type</small>
                                <p class="mb-0 fw-bold"><?= escapeOutput(ucfirst($shipment['package_type'])) ?></p>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted">Weight</small>
                                <p class="mb-0"><?= escapeOutput($shipment['weight']) ?> kg</p>
                            </div>
                            <?php if ($shipment['dimensions']): ?>
                            <div class="mb-3">
                                <small class="text-muted">Dimensions</small>
                                <p class="mb-0"><?= escapeOutput($shipment['dimensions']) ?></p>
                            </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <small class="text-muted">Service</small>
                                <p class="mb-0"><?= escapeOutput(ucfirst(str_replace('_', ' ', $shipment['service_type']))) ?></p>
                            </div>
                            <div>
                                <small class="text-muted">Created</small>
                                <p class="mb-0"><?= formatDate($shipment['created_at']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Addresses -->
                <div class="col-lg-4 mb-4">
                    <div class="card info-card h-100">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Shipping Details</h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-arrow-up text-primary me-2"></i>
                                    <strong>From</strong>
                                </div>
                                <p class="mb-1 fw-bold"><?= escapeOutput($shipment['sender_name']) ?></p>
                                <p class="mb-0 text-muted small"><?= escapeOutput($shipment['sender_address']) ?></p>
                            </div>
                            <hr>
                            <div>
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-arrow-down text-success me-2"></i>
                                    <strong>To</strong>
                                </div>
                                <p class="mb-1 fw-bold"><?= escapeOutput($shipment['receiver_name']) ?></p>
                                <p class="mb-0 text-muted small"><?= escapeOutput($shipment['receiver_address']) ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Live Map -->
                <div class="col-lg-4 mb-4">
                    <div class="card info-card h-100">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0"><i class="fas fa-map me-2"></i><?= $shipment['status'] === 'delivered' ? 'Delivery Location' : 'Live Location' ?></h6>
                        </div>
                        <div class="card-body p-0">
                            <?php 
                            $lastEvent = !empty($tracking_events) ? $tracking_events[0] : null;
                            if ($lastEvent && $lastEvent['location']):
                            ?>
                            <div id="trackingMap" class="map-container" style="height: 250px;"></div>
                            <div class="p-3">
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt me-1"></i>
                                    <?php if ($shipment['status'] === 'delivered'): ?>
                                        Delivered to: <?= escapeOutput($shipment['receiver_address']) ?>
                                    <?php else: ?>
                                        <?= escapeOutput($lastEvent['location']) ?>
                                    <?php endif; ?>
                                </small>
                            </div>
                            <?php else: ?>
                            <div style="height: 250px;" class="d-flex align-items-center justify-content-center bg-light">
                                <div class="text-center">
                                    <i class="fas fa-map-marker-alt fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0 small">Location data pending</p>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tracking Timeline -->
            <div class="row">
                <div class="col-12">
                    <div class="card info-card">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Tracking History</h5>
                        </div>
                        <div class="card-body">
                            <?php if (empty($tracking_events)): ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-clock fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">No tracking events yet. Check back soon for updates.</p>
                                </div>
                            <?php else: ?>
                                <div class="tracking-timeline">
                                    <?php foreach ($tracking_events as $index => $event): ?>
                                    <div class="timeline-item">
                                        <div class="timeline-icon bg-<?= $index === 0 ? 'primary' : 'secondary' ?> text-white">
                                            <i class="fas fa-<?= $index === 0 ? getStatusIcon($event['status']) : 'circle' ?>"></i>
                                        </div>
                                        <div class="timeline-line"></div>
                                        <div class="timeline-content">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1"><?= escapeOutput(ucfirst(str_replace('_', ' ', $event['status']))) ?></h6>
                                                    <p class="mb-2"><?= escapeOutput($event['description']) ?></p>
                                                    <?php if ($event['location']): ?>
                                                    <p class="small text-muted mb-0">
                                                        <i class="fas fa-map-marker-alt me-1"></i><?= escapeOutput($event['location']) ?>
                                                    </p>
                                                    <?php endif; ?>
                                                </div>
                                                <small class="text-muted"><?= formatDate($event['event_time']) ?></small>
                                            </div>
                                        </div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-5 mt-5">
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
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <?php 
    $lastEvent = !empty($tracking_events) ? $tracking_events[0] : null;
    if ($lastEvent && $lastEvent['location']): 
    ?>
    <script>
    window.addEventListener('load', function() {
        try {
            var map = L.map('trackingMap').setView([0, 0], 2);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);
            
            var locationText = '<?= addslashes($lastEvent['location']) ?>';
            
            var coords = {
                'Miami International Airport': [25.7617, -80.1918],
                'New York Distribution Center': [40.7128, -74.0060],
                'Chicago Sorting Facility': [41.8781, -87.6298],
                'Los Angeles Distribution Center': [34.0522, -118.2437],
                'Dallas Transit Center': [32.7767, -96.7970],
                'Seattle Local Depot': [47.6062, -122.3321],
                'Atlanta Distribution Center': [33.7490, -84.3880],
                'Phoenix Sorting Facility': [33.4484, -112.0740]
            };
            
            var shipmentStatus = '<?= $shipment['status'] ?>';
            var deliveryAddress = '<?= addslashes($shipment['receiver_address']) ?>';
            
            // If delivered, show delivery address on map
            if (shipmentStatus === 'delivered') {
                // Try to geocode delivery address or use default coordinates
                var deliveryCoords = getAddressCoordinates(deliveryAddress);
                if (deliveryCoords) {
                    map.setView(deliveryCoords, 12);
                    L.marker(deliveryCoords).addTo(map)
                        .bindPopup('<b>Delivered To</b><br>' + deliveryAddress + '<br><small>Status: Delivered</small>')
                        .openPopup();
                } else {
                    // Fallback to current location or default
                    if (coords[locationText]) {
                        var lat = coords[locationText][0];
                        var lon = coords[locationText][1];
                        map.setView([lat, lon], 10);
                        L.marker([lat, lon]).addTo(map)
                            .bindPopup('<b>Delivered</b><br>' + deliveryAddress + '<br><small><?= escapeOutput($lastEvent['event_time']) ?></small>')
                            .openPopup();
                    } else {
                        map.setView([39.8283, -98.5795], 4);
                    }
                }
            } else {
                // Show current tracking location for non-delivered packages
                if (coords[locationText]) {
                    var lat = coords[locationText][0];
                    var lon = coords[locationText][1];
                    map.setView([lat, lon], 10);
                    L.marker([lat, lon]).addTo(map)
                        .bindPopup('<b>Package Location</b><br>' + locationText + '<br><small><?= escapeOutput($lastEvent['event_time']) ?></small>')
                        .openPopup();
                } else {
                    map.setView([39.8283, -98.5795], 4);
                }
            }
            
            // Function to get coordinates for common addresses
            function getAddressCoordinates(address) {
                var addressCoords = {
                    // Major cities coordinates for delivery addresses
                    'New York': [40.7128, -74.0060],
                    'Los Angeles': [34.0522, -118.2437],
                    'Chicago': [41.8781, -87.6298],
                    'Houston': [29.7604, -95.3698],
                    'Phoenix': [33.4484, -112.0740],
                    'Philadelphia': [39.9526, -75.1652],
                    'San Antonio': [29.4241, -98.4936],
                    'San Diego': [32.7157, -117.1611],
                    'Dallas': [32.7767, -96.7970],
                    'San Jose': [37.3382, -121.8863],
                    'Austin': [30.2672, -97.7431],
                    'Jacksonville': [30.3322, -81.6557],
                    'Fort Worth': [32.7555, -97.3308],
                    'Columbus': [39.9612, -82.9988],
                    'Charlotte': [35.2271, -80.8431],
                    'San Francisco': [37.7749, -122.4194],
                    'Indianapolis': [39.7684, -86.1581],
                    'Seattle': [47.6062, -122.3321],
                    'Denver': [39.7392, -104.9903],
                    'Washington': [38.9072, -77.0369],
                    'Boston': [42.3601, -71.0589],
                    'El Paso': [31.7619, -106.4850],
                    'Nashville': [36.1627, -86.7816],
                    'Detroit': [42.3314, -83.0458],
                    'Oklahoma City': [35.4676, -97.5164],
                    'Portland': [45.5152, -122.6784],
                    'Las Vegas': [36.1699, -115.1398],
                    'Memphis': [35.1495, -90.0490],
                    'Louisville': [38.2527, -85.7585],
                    'Baltimore': [39.2904, -76.6122],
                    'Milwaukee': [43.0389, -87.9065],
                    'Albuquerque': [35.0844, -106.6504],
                    'Tucson': [32.2226, -110.9747],
                    'Fresno': [36.7378, -119.7871],
                    'Sacramento': [38.5816, -121.4944],
                    'Mesa': [33.4152, -111.8315],
                    'Kansas City': [39.0997, -94.5786],
                    'Atlanta': [33.7490, -84.3880],
                    'Long Beach': [33.7701, -118.1937],
                    'Colorado Springs': [38.8339, -104.8214],
                    'Raleigh': [35.7796, -78.6382],
                    'Miami': [25.7617, -80.1918],
                    'Virginia Beach': [36.8529, -75.9780],
                    'Omaha': [41.2565, -95.9345],
                    'Oakland': [37.8044, -122.2711],
                    'Minneapolis': [44.9778, -93.2650],
                    'Tulsa': [36.1540, -95.9928],
                    'Arlington': [32.7357, -97.1081],
                    'Tampa': [27.9506, -82.4572],
                    'New Orleans': [29.9511, -90.0715]
                };
                
                // Check if address contains any city name
                for (var city in addressCoords) {
                    if (address.toLowerCase().includes(city.toLowerCase())) {
                        return addressCoords[city];
                    }
                }
                return null;
            }
        } catch(e) {
            console.log('Map error:', e);
        }
    });
    </script>
    <?php endif; ?>
</body>
</html>