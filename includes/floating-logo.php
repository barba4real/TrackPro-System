<?php
require_once 'includes/functions.php';
$logo_url = getSiteSetting('company_logo', '');
if (!empty($logo_url)): ?>
<div id="floatingLogo" style="position: fixed; top: 50%; left: 20px; transform: translateY(-50%); z-index: 1000; max-width: 120px; height: auto; background: rgba(255,255,255,0.9); backdrop-filter: blur(10px); border-radius: 12px; padding: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); cursor: pointer; transition: all 0.3s ease;">
    <img src="<?= escapeOutput($logo_url) ?>" alt="<?= escapeOutput(getSiteSetting('site_name', 'Logo')) ?>" style="width: 100%; height: auto; display: block; border-radius: 8px;">
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const logo = document.getElementById('floatingLogo');
    if (logo) {
        logo.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-50%) scale(1.05)';
        });
        logo.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(-50%) scale(1)';
        });
        logo.addEventListener('click', function() {
            window.location.href = 'index.php';
        });
    }
});
</script>
<?php endif; ?>