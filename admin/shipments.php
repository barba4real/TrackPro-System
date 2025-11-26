<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

require_once '../includes/functions.php';
$courier = new CourierSystem();

// Get shipments
$page = (int)($_GET['page'] ?? 1);
$status = $_GET['status'] ?? null;
$shipments = $courier->getAllShipments($page, 20, $status);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <title>Shipments - CourierPro</title>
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
                <h4 class="mb-0">Shipments</h4>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text">Welcome, <?= escapeOutput($_SESSION['admin_name']) ?></span>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="btn-group" role="group">
                        <a href="?status=" class="btn <?= !$status ? 'btn-primary' : 'btn-outline-primary' ?>">All</a>
                        <a href="?status=pending" class="btn <?= $status === 'pending' ? 'btn-warning' : 'btn-outline-warning' ?>">Pending</a>
                        <a href="?status=in_transit" class="btn <?= $status === 'in_transit' ? 'btn-info' : 'btn-outline-info' ?>">In Transit</a>
                        <a href="?status=delivered" class="btn <?= $status === 'delivered' ? 'btn-success' : 'btn-outline-success' ?>">Delivered</a>
                    </div>
                </div>
                <div class="col-md-6 text-end">
                    <a href="create-shipment.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Shipment</a>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tracking #</th>
                                    <th>Sender</th>
                                    <th>Receiver</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($shipments as $shipment): ?>
                                <tr>
                                    <td><strong><?= escapeOutput($shipment['tracking_number']) ?></strong></td>
                                    <td><?= escapeOutput($shipment['sender_name'] ?? 'N/A') ?></td>
                                    <td><?= escapeOutput($shipment['receiver_name'] ?? 'N/A') ?></td>
                                    <td><span class="badge bg-secondary"><?= escapeOutput(ucfirst($shipment['service_type'])) ?></span></td>
                                    <td><span class="badge <?= getStatusBadge($shipment['status']) ?>"><?= escapeOutput(ucfirst($shipment['status'])) ?></span></td>
                                    <td><?= formatDate($shipment['created_at']) ?></td>
                                    <td>
                                        <a href="edit-shipment.php?id=<?= $shipment['id'] ?>" class="btn btn-sm btn-outline-secondary me-1" title="Edit Details"><i class="fas fa-edit"></i></a>
                                        <a href="update-tracking.php?tracking=<?= escapeOutput($shipment['tracking_number']) ?>" class="btn btn-sm btn-outline-primary me-1" title="Update Tracking"><i class="fas fa-route"></i></a>
                                        <button onclick="deleteShipment(<?= $shipment['id'] ?>, '<?= escapeOutput($shipment['tracking_number']) ?>')" class="btn btn-sm btn-outline-danger" title="Delete Shipment"><i class="fas fa-trash"></i></button>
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
    <script>
    function deleteShipment(id, tracking) {
        if (confirm(`Are you sure you want to delete shipment ${tracking}? This action cannot be undone.`)) {
            fetch('delete-shipment.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: `id=${id}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error: ' + data.message);
                }
            });
        }
    }
    </script>
</body>
</html>