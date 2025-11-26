<?php
session_start();
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

$courier = new CourierSystem();
$banners = $courier->getBanners(false);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'save') {
        $data = [
            'id' => $_POST['id'] ?: null,
            'title' => $_POST['title'],
            'subtitle' => $_POST['subtitle'],
            'image_url' => $_POST['image_url'],
            'button_text' => $_POST['button_text'],
            'button_link' => $_POST['button_link'],
            'display_order' => $_POST['display_order'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];
        
        if ($courier->saveBanner($data)) {
            $success_message = 'Banner saved successfully!';
        } else {
            $error_message = 'Error saving banner.';
        }
        $banners = $courier->getBanners(false);
    } elseif ($_POST['action'] === 'toggle') {
        $id = $_POST['id'];
        $status = $_POST['status'];
        if ($courier->toggleBannerStatus($id, $status)) {
            $success_message = 'Banner status updated!';
        }
        $banners = $courier->getBanners(false);
    }
}

if (isset($_GET['delete'])) {
    if ($courier->deleteBanner($_GET['delete'])) {
        $success_message = 'Banner deleted successfully!';
    } else {
        $error_message = 'Error deleting banner.';
    }
    $banners = $courier->getBanners(false);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no, user-scalable=no">
    <title>Homepage Banners - <?= escapeOutput(getSiteSetting('site_name', 'CourierPro')) ?></title>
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
                <h4 class="mb-0">Homepage Banners</h4>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text">Welcome, <?= escapeOutput($_SESSION['admin_name']) ?></span>
                </div>
            </div>
        </nav>
        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bannerModal">
                    <i class="fas fa-plus me-2"></i>Add Banner
                </button>
            </div>

            <?php if (isset($success_message)): ?>
                <div class="alert alert-success"><?= $success_message ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-body">
                    <?php if (empty($banners)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-images fa-3x text-muted mb-3"></i>
                            <h5>No banners yet</h5>
                            <p class="text-muted">Create your first homepage banner to get started</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($banners as $banner): ?>
                        <div class="card mb-3">
                            <div class="card-body">
                                <div class="row align-items-center">
                                    <div class="col-md-2">
                                        <img src="<?= escapeOutput($banner['image_url']) ?>" class="img-fluid rounded" style="height: 80px; object-fit: cover; width: 100%;" alt="Banner">
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="mb-1"><?= escapeOutput($banner['title']) ?></h5>
                                        <p class="text-muted mb-2"><?= escapeOutput($banner['subtitle']) ?></p>
                                        <div class="d-flex gap-3">
                                            <small class="text-muted">Order: <?= $banner['display_order'] ?></small>
                                            <small class="badge <?= $banner['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                                                <?= $banner['is_active'] ? 'Active' : 'Inactive' ?>
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 text-end">
                                        <form method="POST" class="d-inline me-2">
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id" value="<?= $banner['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $banner['is_active'] ? 0 : 1 ?>">
                                            <button type="submit" class="btn btn-sm <?= $banner['is_active'] ? 'btn-warning' : 'btn-success' ?>">
                                                <i class="fas fa-<?= $banner['is_active'] ? 'eye-slash' : 'eye' ?>"></i> <?= $banner['is_active'] ? 'Deactivate' : 'Activate' ?>
                                            </button>
                                        </form>
                                        <button class="btn btn-sm btn-outline-primary me-2" onclick="editBanner(<?= htmlspecialchars(json_encode($banner)) ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="?delete=<?= $banner['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this banner?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Banner Modal -->
    <div class="modal fade" id="bannerModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add/Edit Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="save">
                        <input type="hidden" id="bannerId" name="id">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Title *</label>
                                    <input type="text" class="form-control" id="bannerTitle" name="title" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Subtitle</label>
                                    <textarea class="form-control" id="bannerSubtitle" name="subtitle" rows="3"></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Image URL *</label>
                                    <input type="text" class="form-control" id="bannerImage" name="image_url" required>
                                    <div class="form-text">Use high-quality images (1200x600px recommended)</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Button Text</label>
                                    <input type="text" class="form-control" id="bannerButtonText" name="button_text">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Button Link</label>
                                    <input type="text" class="form-control" id="bannerButtonLink" name="button_link">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Display Order</label>
                                    <input type="number" class="form-control" id="bannerOrder" name="display_order" value="1" min="1">
                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="bannerActive" name="is_active" value="1" checked>
                                        <label class="form-check-label">Active</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Banner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function editBanner(banner) {
        document.getElementById('bannerId').value = banner.id;
        document.getElementById('bannerTitle').value = banner.title;
        document.getElementById('bannerSubtitle').value = banner.subtitle;
        document.getElementById('bannerImage').value = banner.image_url;
        document.getElementById('bannerButtonText').value = banner.button_text;
        document.getElementById('bannerButtonLink').value = banner.button_link;
        document.getElementById('bannerOrder').value = banner.display_order;
        document.getElementById('bannerActive').checked = banner.is_active == 1;
        new bootstrap.Modal(document.getElementById('bannerModal')).show();
    }
    </script>
</body>
</html>