<!-- Mobile Toggle Button -->
<button class="btn btn-dark d-md-none position-fixed" id="sidebarToggle" style="top: 10px; left: 10px; z-index: 1050;">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<div class="sidebar position-fixed" id="sidebar" style="width: 250px; transform: translateX(-100%); transition: transform 0.3s; z-index: 1045;">
    <div class="p-3 text-white">
        <div class="d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-shipping-fast"></i> <?= escapeOutput(getSiteSetting('site_name', 'CourierPro')) ?></h5>
            <button class="btn btn-sm btn-outline-light d-md-none" id="sidebarClose">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <hr>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'shipments.php' ? 'active' : '' ?>" href="shipments.php">
                    <i class="fas fa-box"></i> Shipments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'create-shipment.php' ? 'active' : '' ?>" href="create-shipment.php">
                    <i class="fas fa-plus"></i> New Shipment
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'update-tracking.php' ? 'active' : '' ?>" href="update-tracking.php">
                    <i class="fas fa-edit"></i> Update Tracking
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'bulk-import.php' ? 'active' : '' ?>" href="bulk-import.php">
                    <i class="fas fa-upload"></i> Bulk Import
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'banners.php' ? 'active' : '' ?>" href="banners.php">
                    <i class="fas fa-images"></i> Homepage Banners
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white <?= basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : '' ?>" href="settings.php">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link text-danger" href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </div>
</div>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay d-md-none" id="sidebarOverlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1040; display: none;"></div>

<script>
// Mobile sidebar toggle
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    // Show sidebar on desktop
    if (window.innerWidth >= 768) {
        sidebar.style.transform = 'translateX(0)';
    }
    
    // Toggle sidebar
    sidebarToggle?.addEventListener('click', function() {
        sidebar.style.transform = 'translateX(0)';
        sidebarOverlay.style.display = 'block';
    });
    
    // Close sidebar
    function closeSidebar() {
        sidebar.style.transform = 'translateX(-100%)';
        sidebarOverlay.style.display = 'none';
    }
    
    sidebarClose?.addEventListener('click', closeSidebar);
    sidebarOverlay?.addEventListener('click', closeSidebar);
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) {
            sidebar.style.transform = 'translateX(0)';
            sidebarOverlay.style.display = 'none';
        } else {
            sidebar.style.transform = 'translateX(-100%)';
        }
    });
    
    // iOS Safari fix
    if (/iPad|iPhone|iPod/.test(navigator.userAgent)) {
        document.body.style.webkitTextSizeAdjust = '100%';
        document.body.style.webkitTouchCallout = 'none';
    }
});
</script>