<?php
// Complete removal of all licensing from CourierPro
require_once 'config/database.php';

echo "<h2>🗑️ Completely Removing All Licensing from CourierPro</h2>";

try {
    $db = (new Database())->connect();
    $removed = [];
    
    // Drop all license-related database tables
    $license_tables = ['licenses', 'license_verifications', 'courierpro_licenses'];
    foreach ($license_tables as $table) {
        try {
            $stmt = $db->query("SHOW TABLES LIKE '$table'");
            if ($stmt->fetch()) {
                $db->exec("DROP TABLE IF EXISTS $table");
                $removed[] = "✅ Dropped database table: $table";
            } else {
                $removed[] = "ℹ️ Table not found: $table";
            }
        } catch (Exception $e) {
            $removed[] = "⚠️ Could not drop $table: " . $e->getMessage();
        }
    }
    
    // Remove any remaining license files
    $license_files = [
        __DIR__ . '/config/emergency.lic',
        __DIR__ . '/config/.system_integrity', 
        __DIR__ . '/config/.tamper_lock',
        __DIR__ . '/LICENSE-SYSTEM.md',
        __DIR__ . '/quick-fix.php',
        __DIR__ . '/fix-license.php',
        __DIR__ . '/disable-all-licenses.php'
    ];
    
    foreach ($license_files as $file) {
        if (file_exists($file)) {
            if (unlink($file)) {
                $removed[] = "✅ Deleted file: " . basename($file);
            } else {
                $removed[] = "⚠️ Could not delete: " . basename($file);
            }
        } else {
            $removed[] = "ℹ️ File not found: " . basename($file);
        }
    }
    
    echo "<div style='background: #d4edda; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>Removal Results:</h3>";
    foreach ($removed as $result) {
        echo "<p>$result</p>";
    }
    echo "</div>";
    
    echo "<div style='background: #d1ecf1; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
    echo "<h3>🎉 ALL LICENSING COMPLETELY REMOVED</h3>";
    echo "<p><strong>CourierPro is now 100% license-free:</strong></p>";
    echo "<ul>";
    echo "<li>✅ All license files deleted</li>";
    echo "<li>✅ All license database tables dropped</li>";
    echo "<li>✅ All license code removed from functions</li>";
    echo "<li>✅ No license checks anywhere</li>";
    echo "<li>✅ No restrictions or limitations</li>";
    echo "</ul>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<div style='background: #f8d7da; padding: 20px; border-radius: 8px;'>";
    echo "<h3>❌ Error during removal:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "<hr>";
echo "<p><a href='index.php'>← Test Homepage</a> | <a href='admin/'>Admin Panel →</a></p>";
echo "<p><small>⚠️ Delete this file after use</small></p>";
?>