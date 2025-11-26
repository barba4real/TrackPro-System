<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

require_once '../config/database.php';
require_once '../includes/functions.php';

$db = new Database();
$connection = $db->connect();

// Get stats
$stats = [];
$stmt = $connection->query("SELECT COUNT(*) as total FROM shipments");
$stats['total_shipments'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $connection->query("SELECT COUNT(*) as pending FROM shipments WHERE status = 'pending'");
$stats['pending_shipments'] = $stmt->fetch(PDO::FETCH_ASSOC)['pending'];

$stmt = $connection->query("SELECT COUNT(*) as transit FROM shipments WHERE status IN ('picked_up', 'in_transit', 'out_for_delivery')");
$stats['in_transit'] = $stmt->fetch(PDO::FETCH_ASSOC)['transit'];

$stmt = $connection->query("SELECT COUNT(*) as delivered FROM shipments WHERE status = 'delivered' AND DATE(actual_delivery) = CURDATE()");
$stats['delivered_today'] = $stmt->fetch(PDO::FETCH_ASSOC)['delivered'];



// Get recent shipments
$stmt = $connection->query("SELECT * FROM shipments ORDER BY created_at DESC LIMIT 10");
$recent_shipments = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <title>Admin Dashboard - <?= escapeOutput(getSiteSetting('site_name', 'CourierPro')) ?></title>
    <?php include '../favicon/favicon-links.html'; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/mobile-responsive.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: 100vh; background: #343a40; }
        .main-content { margin-left: 250px; }
        .stat-card { transition: transform 0.2s; }
        .stat-card:hover { transform: translateY(-2px); }
        @media (max-width: 768px) { .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navigation -->
        <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
            <div class="container-fluid">
                <h4 class="mb-0">Dashboard</h4>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text">
                        Welcome, <?= escapeOutput($_SESSION['admin_name']) ?>
                    </span>
                </div>
            </div>
        </nav>

        <!-- Dashboard Content -->
        <div class="container-fluid p-4">
            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stat-card bg-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Total Shipments</h6>
                                    <h3><?= number_format($stats['total_shipments']) ?></h3>
                                </div>
                                <i class="fas fa-box fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card bg-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Pending</h6>
                                    <h3><?= number_format($stats['pending_shipments']) ?></h3>
                                </div>
                                <i class="fas fa-clock fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card bg-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>In Transit</h6>
                                    <h3><?= number_format($stats['in_transit']) ?></h3>
                                </div>
                                <i class="fas fa-shipping-fast fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stat-card bg-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6>Delivered Today</h6>
                                    <h3><?= number_format($stats['delivered_today']) ?></h3>
                                </div>
                                <i class="fas fa-check-circle fa-2x opacity-75"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Quick Actions</h5>
                            <div class="d-grid gap-2 d-md-flex">
                                <a href="create-shipment.php" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Create New Shipment
                                </a>
                                <a href="shipments.php" class="btn btn-outline-primary">
                                    <i class="fas fa-list"></i> View All Shipments
                                </a>
                                <a href="update-tracking.php" class="btn btn-outline-success">
                                    <i class="fas fa-edit"></i> Update Tracking
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Shipments -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Shipments</h5>
                    <a href="shipments.php" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tracking #</th>
                                    <th>Sender</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_shipments as $shipment): ?>
                                <tr>
                                    <td><strong><?= escapeOutput($shipment['tracking_number']) ?></strong></td>
                                    <td><?= escapeOutput($shipment['sender_name'] ?? 'N/A') ?></td>
                                    <td><span class="badge bg-secondary"><?= escapeOutput(ucfirst($shipment['service_type'])) ?></span></td>
                                    <td><span class="badge <?= getStatusBadge($shipment['status']) ?>"><?= escapeOutput(ucfirst($shipment['status'])) ?></span></td>
                                    <td><?= formatDate($shipment['created_at']) ?></td>
                                    <td>
                                        <a href="update-tracking.php?tracking=<?= escapeOutput($shipment['tracking_number']) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>