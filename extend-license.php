<?php
// License Extension Utility (Author/Admin Only)
require_once 'config/database.php';

if ($_POST['extend'] ?? false) {
    $days = (int)($_POST['days'] ?? 375);
    $license_key = 'DEDICATED-CUSTOMER-2024-SHIPPING-EXCLUSIVE';
    
    try {
        $db = new Database();
        $conn = $db->connect();
        
        $new_expiry = date('Y-m-d H:i:s', strtotime("+{$days} days"));
        $stmt = $conn->prepare("UPDATE licenses SET expires_date = ? WHERE license_key = ?");
        
        if ($stmt->execute([$new_expiry, $license_key])) {
            $success = "License extended to: " . $new_expiry;
        } else {
            $error = "Failed to extend license";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>License Extension</title></head>
<body>
    <h2>License Extension Utility</h2>
    <?php if (isset($success)): ?>
        <div style="color: green;"><?= $success ?></div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div style="color: red;"><?= $error ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <label>Extend by days:</label>
        <input type="number" name="days" value="375" min="1" max="3650">
        <button type="submit" name="extend">Extend License</button>
    </form>
</body>
</html>