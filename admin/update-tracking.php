<?php
session_start();

// Session timeout (2 hours)
if (isset($_SESSION['admin_last_activity']) && (time() - $_SESSION['admin_last_activity']) > 7200) {
    session_destroy();
    header('Location: index.php?timeout=1');
    exit;
}

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Update last activity
$_SESSION['admin_last_activity'] = time();

// Regenerate session ID every 30 minutes for security
if (!isset($_SESSION['admin_session_regenerated']) || (time() - $_SESSION['admin_session_regenerated']) > 1800) {
    session_regenerate_id(true);
    $_SESSION['admin_session_regenerated'] = time();
}
$_SESSION['admin_logged_in'] = true; // Compatibility

require_once '../includes/functions.php';
$courier = new CourierSystem();

$success = '';
$error = '';
$shipment = null;

// Handle success message from session
if (isset($_SESSION['update_success'])) {
    $success = $_SESSION['update_success'];
    unset($_SESSION['update_success']); // Clear after displaying
}

// Get shipment by tracking number
if ($_GET['tracking'] ?? false) {
    $shipment = $courier->getShipmentByTracking($_GET['tracking']);
    if (!$shipment) {
        $error = "Shipment not found";
    }
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $shipment_id = $_POST['shipment_id'];
    $status = $_POST['status'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    
    // Combine date and time for event timestamp
    $event_date = $_POST['event_date'] ?? date('Y-m-d');
    $event_time = $_POST['event_time'] ?? date('H:i');
    $event_datetime = $event_date . ' ' . $event_time . ':00';
    
    try {
        // Update shipment status in database
        $db = new Database();
        $conn = $db->connect();
        
        $stmt = $conn->prepare("UPDATE shipments SET status = ? WHERE id = ?");
        $update_result = $stmt->execute([$status, $shipment_id]);
        
        // Add tracking event
        $stmt2 = $conn->prepare("INSERT INTO tracking_events (shipment_id, status, description, location, event_time) VALUES (?, ?, ?, ?, ?)");
        $event_result = $stmt2->execute([$shipment_id, $status, $description, $location, $event_datetime]);
        
        if ($update_result && $event_result) {
            // Store success message in session to avoid URL encoding issues
            $_SESSION['update_success'] = "✅ Status updated to: " . ucfirst(str_replace('_', ' ', $status)) . " at " . date('M d, Y H:i', strtotime($event_datetime));
            header('Location: update-tracking.php?tracking=' . urlencode($_POST['tracking_number']));
            exit;
        } else {
            $error = "❌ Database update failed";
        }
    } catch (Exception $e) {
        $error = "❌ Database error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <title>Update Tracking - CourierPro Admin</title>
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
                <h4 class="mb-0">📝 Update Tracking Status</h4>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text">Welcome, <?= escapeOutput($_SESSION['admin_name']) ?></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">


                <?php if ($success): ?>
                    <div class="alert alert-success"><i class="fas fa-check"></i> <?= $success ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><i class="fas fa-times"></i> <?= $error ?></div>
                <?php endif; ?>

                <!-- Search Form -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5><i class="fas fa-search"></i> Find Shipment</h5>
                    </div>
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-8">
                                <input type="text" class="form-control" name="tracking" 
                                       placeholder="Enter tracking number" value="<?= $_GET['tracking'] ?? '' ?>" required>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if ($shipment): ?>
                <!-- Shipment Details -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5>Shipment Details</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Tracking:</strong> <?= escapeOutput($shipment['tracking_number']) ?></p>
                                <p><strong>Sender:</strong> <?= escapeOutput($shipment['sender_name']) ?></p>
                                <p><strong>Receiver:</strong> <?= escapeOutput($shipment['receiver_name']) ?></p>
                                <p><strong>Service:</strong> <?= escapeOutput(ucfirst($shipment['service_type'])) ?></p>
                                <p><strong>Weight:</strong> <?= escapeOutput($shipment['weight']) ?> kg</p>
                                <p><strong>Current Status:</strong> 
                                    <span class="badge <?= getStatusBadge($shipment['status']) ?>">
                                        <?= escapeOutput(ucfirst(str_replace('_', ' ', $shipment['status']))) ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h5><i class="fas fa-edit"></i> Update Status</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <input type="hidden" name="shipment_id" value="<?= $shipment['id'] ?>">
                                    <input type="hidden" name="tracking_number" value="<?= $shipment['tracking_number'] ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label">New Status</label>
                                        <select class="form-select" name="status" onchange="updateDescription(this.value)" required>
                                            <option value="">Select Status</option>
                                            <option value="pending">📋 Pending</option>
                                            <option value="picked_up">📦 Picked Up</option>
                                            <option value="in_transit">🚛 In Transit</option>
                                            <option value="out_for_delivery">🚚 Out for Delivery</option>
                                            <option value="delivered">✅ Delivered</option>
                                            <option value="cancelled">❌ Cancelled</option>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" name="description" id="description" rows="2" 
                                                  placeholder="Status update description" required></textarea>
                                        <div class="mt-2">
                                            <small class="text-muted">Quick templates:</small><br>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package collected from sender')">Collected</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package arrived at sorting facility')">At Hub</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package in transit to destination')">In Transit</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package arrived at local depot')">Local Depot</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package loaded for delivery')">Loaded</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package out for delivery')">Out for Delivery</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package delivered successfully')">Delivered</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Delivery attempted - recipient not available')">Failed Attempt</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package held at pickup location')">Pickup Ready</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package delayed due to weather conditions')">Weather Delay</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package cleared customs')">Customs Cleared</button>
                                            <button type="button" class="btn btn-sm btn-outline-secondary me-1 mb-1" onclick="setDescription('Package returned to sender')">Returned</button>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label">Location (Optional)</label>
                                        <input type="text" class="form-control" name="location" id="location"
                                               placeholder="Current location">
                                        <div class="mt-2">
                                            <small class="text-muted">Location templates:</small><br>
                                            <button type="button" class="btn btn-sm btn-outline-info me-1 mb-1" onclick="setLocation('New York Distribution Center')">NY Hub</button>
                                            <button type="button" class="btn btn-sm btn-outline-info me-1 mb-1" onclick="setLocation('Chicago Sorting Facility')">Chicago Hub</button>
                                            <button type="button" class="btn btn-sm btn-outline-info me-1 mb-1" onclick="setLocation('Los Angeles Distribution Center')">LA Hub</button>
                                            <button type="button" class="btn btn-sm btn-outline-info me-1 mb-1" onclick="setLocation('Miami International Airport')">Miami Airport</button>
                                            <button type="button" class="btn btn-sm btn-outline-info me-1 mb-1" onclick="setLocation('Dallas Transit Center')">Dallas Hub</button>
                                            <button type="button" class="btn btn-sm btn-outline-info me-1 mb-1" onclick="setLocation('Seattle Local Depot')">Seattle Depot</button>
                                            <button type="button" class="btn btn-sm btn-outline-info me-1 mb-1" onclick="setLocation('Atlanta Distribution Center')">Atlanta Hub</button>
                                            <button type="button" class="btn btn-sm btn-outline-info me-1 mb-1" onclick="setLocation('Phoenix Sorting Facility')">Phoenix Hub</button>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Event Date</label>
                                            <input type="date" class="form-control" name="event_date" 
                                                   value="<?= date('Y-m-d') ?>">
                                            <small class="text-muted">Leave as today for current events</small>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Event Time</label>
                                            <input type="time" class="form-control" name="event_time" 
                                                   value="<?= date('H:i') ?>">
                                            <small class="text-muted">Leave as now for current events</small>
                                        </div>
                                    </div>
                                    
                                    <button type="submit" name="update_status" value="1" class="btn btn-success">
                                        <i class="fas fa-save"></i> Update Status
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tracking History -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-history"></i> Tracking History</h5>
                    </div>
                    <div class="card-body">
                        <?php 
                        $events = $courier->getTrackingEvents($shipment['id']);
                        foreach ($events as $event): 
                        ?>
                        <div class="d-flex mb-3 p-3 border rounded" id="event-<?= $event['id'] ?>">
                            <div class="me-3">
                                <i class="fas fa-circle text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1"><?= ucfirst(str_replace('_', ' ', $event['status'])) ?></h6>
                                <p class="mb-1"><?= $event['description'] ?></p>
                                <?php if ($event['location']): ?>
                                <p class="small text-muted mb-1">
                                    <i class="fas fa-map-marker-alt"></i> <?= $event['location'] ?>
                                </p>
                                <?php endif; ?>
                                <small class="text-muted"><?= formatDate($event['event_time']) ?></small>
                            </div>
                            <div class="ms-2">
                                <button class="btn btn-sm btn-outline-warning me-1" onclick="editEvent(<?= $event['id'] ?>, '<?= addslashes($event['status']) ?>', '<?= addslashes($event['description']) ?>', '<?= addslashes($event['location']) ?>', '<?= $event['event_time'] ?>')" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteEvent(<?= $event['id'] ?>)" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function updateDescription(status) {
        const descriptions = {
            'pending': 'Shipment processed and awaiting collection',
            'picked_up': 'Package collected from sender',
            'in_transit': 'Package in transit to destination',
            'out_for_delivery': 'Package out for delivery',
            'delivered': 'Package delivered successfully',
            'cancelled': 'Shipment cancelled'
        };
        if (descriptions[status]) {
            document.getElementById('description').value = descriptions[status];
        }
    }
    
    function setDescription(text) {
        document.getElementById('description').value = text;
    }
    
    function setLocation(text) {
        document.getElementById('location').value = text;
    }
    
    function editEvent(id, status, description, location, eventTime) {
        if (confirm('Edit this tracking event?')) {
            // Pre-fill form with event data
            document.querySelector('select[name="status"]').value = status;
            document.getElementById('description').value = description;
            document.querySelector('input[name="location"]').value = location;
            
            // Parse datetime
            const dt = new Date(eventTime);
            document.querySelector('input[name="event_date"]').value = dt.toISOString().split('T')[0];
            document.querySelector('input[name="event_time"]').value = dt.toTimeString().slice(0,5);
            
            // Delete the old event first
            deleteEvent(id, false);
            
            // Scroll to form
            document.querySelector('form').scrollIntoView({behavior: 'smooth'});
        }
    }
    
    function deleteEvent(id, confirm_delete = true) {
        if (!confirm_delete || confirm('Delete this tracking event? This cannot be undone.')) {
            fetch('delete-event.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({event_id: id})
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('event-' + id).remove();
                    if (confirm_delete) alert('Event deleted successfully');
                } else {
                    alert('Error deleting event');
                }
            })
            .catch(() => alert('Network error'));
        }
    }
    </script>
</body>
</html>