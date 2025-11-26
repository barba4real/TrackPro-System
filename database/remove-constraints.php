<?php
// Remove old foreign key constraints
require_once '../config/database.php';

try {
    $db = new Database();
    $connection = $db->connect();
    
    echo "Removing old foreign key constraints...\n";
    
    $queries = [
        "ALTER TABLE shipments DROP FOREIGN KEY shipments_ibfk_1",
        "ALTER TABLE shipments DROP FOREIGN KEY shipments_ibfk_2", 
        "ALTER TABLE shipments DROP FOREIGN KEY shipments_ibfk_3",
        "ALTER TABLE shipments DROP COLUMN customer_id",
        "ALTER TABLE shipments DROP COLUMN pickup_address_id",
        "ALTER TABLE shipments DROP COLUMN delivery_address_id",
        "ALTER TABLE shipments DROP COLUMN total_cost",
        "ALTER TABLE shipments DROP COLUMN payment_status"
    ];
    
    foreach ($queries as $query) {
        try {
            $connection->exec($query);
            echo "✅ Executed: " . $query . "\n";
        } catch (PDOException $e) {
            echo "⚠️ Skipped (not found): " . $query . "\n";
        }
    }
    
    echo "\n✅ Constraints removed! Now run fix-database.php\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>