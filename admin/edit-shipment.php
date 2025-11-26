<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

require_once '../includes/functions.php';
$courier = new CourierSystem();

$shipment = null;
$success = '';
$error = '';

// Get shipment
if ($_GET['id'] ?? false) {
    $stmt = $courier->db->prepare("SELECT * FROM shipments WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $shipment = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$shipment) {
        header('Location: shipments.php');
        exit;
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $shipment) {
    try {
        $stmt = $courier->db->prepare("UPDATE shipments SET 
            sender_name = ?, sender_phone = ?, sender_address = ?,
            receiver_name = ?, receiver_phone = ?, receiver_address = ?,
            package_type = ?, weight = ?, dimensions = ?, service_type = ?,
            special_instructions = ?
            WHERE id = ?");
        
        $result = $stmt->execute([
            $_POST['sender_name'], $_POST['sender_phone'], $_POST['sender_address'],
            $_POST['receiver_name'], $_POST['receiver_phone'], $_POST['receiver_address'],
            $_POST['package_type'], $_POST['weight'], $_POST['dimensions'], $_POST['service_type'],
            $_POST['special_instructions'], $shipment['id']
        ]);
        
        if ($result) {
            $success = '✅ Shipment updated successfully';
            // Refresh shipment data
            $stmt = $courier->db->prepare("SELECT * FROM shipments WHERE id = ?");
            $stmt->execute([$shipment['id']]);
            $shipment = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $error = '❌ Failed to update shipment';
        }
    } catch (Exception $e) {
        $error = '❌ Database error: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Shipment - CourierPro Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
                <h4 class="mb-0">✏️ Edit Shipment</h4>
                <div class="navbar-nav ms-auto">
                    <a href="shipments.php" class="btn btn-outline-secondary btn-sm">← Back to Shipments</a>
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

            <?php if ($shipment): ?>
            <form method="POST">
                <div class="row">
                    <!-- Sender Details -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-arrow-up me-2"></i>Sender Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Sender Name *</label>
                                    <input type="text" class="form-control" name="sender_name" value="<?= escapeOutput($shipment['sender_name']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Sender Phone</label>
                                    <input type="text" class="form-control" name="sender_phone" value="<?= escapeOutput($shipment['sender_phone']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Sender Address *</label>
                                    <textarea class="form-control" name="sender_address" rows="3" required><?= escapeOutput($shipment['sender_address']) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Receiver Details -->
                    <div class="col-md-6 mb-4">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-arrow-down me-2"></i>Receiver Details</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label">Receiver Name *</label>
                                    <input type="text" class="form-control" name="receiver_name" value="<?= escapeOutput($shipment['receiver_name']) ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Receiver Phone</label>
                                    <input type="text" class="form-control" name="receiver_phone" value="<?= escapeOutput($shipment['receiver_phone']) ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Receiver Address *</label>
                                    <textarea class="form-control" name="receiver_address" rows="3" required><?= escapeOutput($shipment['receiver_address']) ?></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Package Details -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-box me-2"></i>Package Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Package Type</label>
                                <select class="form-select" name="package_type" required>
                                    <option value="document" <?= $shipment['package_type'] === 'document' ? 'selected' : '' ?>>Document</option>
                                    <option value="package" <?= $shipment['package_type'] === 'package' ? 'selected' : '' ?>>Package</option>
                                    <option value="freight" <?= $shipment['package_type'] === 'freight' ? 'selected' : '' ?>>Freight</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Weight (kg)</label>
                                <input type="number" class="form-control" name="weight" step="0.1" value="<?= $shipment['weight'] ?>" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Dimensions</label>
                                <input type="text" class="form-control" name="dimensions" value="<?= escapeOutput($shipment['dimensions']) ?>" placeholder="L x W x H">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Service Type</label>
                                <select class="form-select" name="service_type" required>
                                    <option value="standard" <?= $shipment['service_type'] === 'standard' ? 'selected' : '' ?>>Standard</option>
                                    <option value="express" <?= $shipment['service_type'] === 'express' ? 'selected' : '' ?>>Express</option>
                                    <option value="overnight" <?= $shipment['service_type'] === 'overnight' ? 'selected' : '' ?>>Overnight</option>
                                    <option value="same_day" <?= $shipment['service_type'] === 'same_day' ? 'selected' : '' ?>>Same Day</option>
                                    <option value="international" <?= $shipment['service_type'] === 'international' ? 'selected' : '' ?>>International</option>
                                    <option value="remote" <?= $shipment['service_type'] === 'remote' ? 'selected' : '' ?>>Remote</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Special Instructions</label>
                            <textarea class="form-control" name="special_instructions" rows="2"><?= escapeOutput($shipment['special_instructions']) ?></textarea>
                        </div>
                    </div>
                </div>

                <div class="text-center">
                    <button type="submit" class="btn btn-success btn-lg px-5">
                        <i class="fas fa-save me-2"></i>Update Shipment
                    </button>
                    <a href="shipments.php" class="btn btn-secondary btn-lg px-5 ms-3">Cancel</a>
                </div>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>