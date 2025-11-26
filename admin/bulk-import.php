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

// Handle CSV upload
if (isset($_POST['import_events']) && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file']['tmp_name'];
    
    if (($handle = fopen($file, "r")) !== FALSE) {
        $imported = 0;
        $errors = 0;
        
        // Skip header row
        fgetcsv($handle);
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            try {
                // CSV format: tracking_number, status, description, location, event_date, event_time
                $tracking_number = trim($data[0]);
                $status = trim($data[1]);
                $description = trim($data[2]);
                $location = trim($data[3] ?? '');
                $event_date = trim($data[4]);
                $event_time = trim($data[5] ?? '00:00');
                
                // Get shipment ID
                $shipment = $courier->getShipmentByTracking($tracking_number);
                if ($shipment) {
                    $event_datetime = $event_date . ' ' . $event_time . ':00';
                    $courier->addTrackingEvent(
                        $shipment['id'], 
                        $status, 
                        $description, 
                        $location, 
                        null, 
                        null, 
                        $_SESSION['admin_id'], 
                        $event_datetime
                    );
                    $imported++;
                } else {
                    $errors++;
                }
            } catch (Exception $e) {
                $errors++;
            }
        }
        fclose($handle);
        
        $success = "✅ Imported $imported events successfully. $errors errors.";
    } else {
        $error = "❌ Failed to read CSV file.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <title>Bulk Import - CourierPro</title>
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

    <div class="main-content">
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
            <div class="container-fluid">
                <h4 class="mb-0">📥 Bulk Import Historical Events</h4>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text">Welcome, <?= escapeOutput($_SESSION['admin_name']) ?></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <?php if ($success): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5>📄 CSV Import</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label class="form-label">Select CSV File</label>
                                    <input type="file" class="form-control" name="csv_file" accept=".csv" required>
                                    <small class="text-muted">Upload CSV file with historical tracking events</small>
                                </div>
                                <button type="submit" name="import_events" class="btn btn-primary">
                                    <i class="fas fa-upload"></i> Import Events
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>📋 CSV Format</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Required columns:</strong></p>
                            <ol>
                                <li>tracking_number</li>
                                <li>status</li>
                                <li>description</li>
                                <li>location (optional)</li>
                                <li>event_date (YYYY-MM-DD)</li>
                                <li>event_time (HH:MM)</li>
                            </ol>
                            
                            <p><strong>Example:</strong></p>
                            <code>
                            CPA1B2C3D4E5F6,picked_up,"Package collected",Warehouse,2024-11-28,09:30<br>
                            CPA1B2C3D4E5F6,in_transit,"In transit to hub",Highway,2024-11-28,14:15
                            </code>
                            
                            <div class="alert alert-warning mt-2">
                                <small><strong>Note:</strong> Use secure tracking numbers. Avoid predictable patterns like dates or sequential numbers.</small>
                            </div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h5>📥 Download Template</h5>
                        </div>
                        <div class="card-body">
                            <a href="data:text/csv;charset=utf-8,tracking_number,status,description,location,event_date,event_time%0ACP20241201001,picked_up,Package collected,Warehouse,2024-11-28,09:30" 
                               download="tracking_import_template.csv" class="btn btn-outline-success">
                                <i class="fas fa-download"></i> Download Template
                            </a>
                            <button type="button" class="btn btn-outline-info mt-2" onclick="generateSampleTracking()">
                                <i class="fas fa-random"></i> Generate Sample Tracking
                            </button>
                            <div id="sample-tracking" class="mt-2"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function generateSampleTracking() {
        // Generate secure random tracking number
        const chars = '0123456789ABCDEF';
        let result = 'CP';
        for (let i = 0; i < 12; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        document.getElementById('sample-tracking').innerHTML = 
            '<small class="text-success"><strong>Sample:</strong> ' + result + '</small>';
    }
    </script>
</body>
</html>