<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $shipment_id = (int)$_POST['id'];
    
    try {
        $db = new Database();
        $connection = $db->connect();
        
        // Delete tracking events first
        $stmt = $connection->prepare("DELETE FROM tracking_events WHERE shipment_id = ?");
        $stmt->execute([$shipment_id]);
        
        // Delete shipment
        $stmt = $connection->prepare("DELETE FROM shipments WHERE id = ?");
        $stmt->execute([$shipment_id]);
        
        echo json_encode(['success' => true, 'message' => 'Shipment deleted successfully']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
?>