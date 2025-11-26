<?php
// Database migration script - run this once to fix the database structure
require_once '../config/database.php';

try {
    $db = new Database();
    $connection = $db->connect();
    
    echo "Starting database migration...\n";
    
    // Add new columns to shipments table
    $queries = [
        "ALTER TABLE shipments ADD COLUMN sender_name VARCHAR(100) AFTER tracking_number",
        "ALTER TABLE shipments ADD COLUMN sender_phone VARCHAR(20) AFTER sender_name", 
        "ALTER TABLE shipments ADD COLUMN sender_address TEXT AFTER sender_phone",
        "ALTER TABLE shipments ADD COLUMN receiver_name VARCHAR(100) AFTER sender_address",
        "ALTER TABLE shipments ADD COLUMN receiver_phone VARCHAR(20) AFTER receiver_name",
        "ALTER TABLE shipments ADD COLUMN receiver_address TEXT AFTER receiver_phone",
        "ALTER TABLE shipments MODIFY COLUMN service_type ENUM('standard', 'express', 'overnight', 'same_day', 'international', 'remote') NOT NULL",
        "ALTER TABLE tracking_events MODIFY COLUMN event_time DATETIME NOT NULL"
    ];
    
    foreach ($queries as $query) {
        try {
            $connection->exec($query);
            echo "✅ Executed: " . substr($query, 0, 50) . "...\n";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
                echo "⚠️ Column already exists: " . substr($query, 0, 50) . "...\n";
            } else {
                echo "❌ Error: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n✅ Database migration completed!\n";
    echo "You can now use the create shipment feature.\n";
    
} catch (Exception $e) {
    echo "❌ Migration failed: " . $e->getMessage() . "\n";
}
?>