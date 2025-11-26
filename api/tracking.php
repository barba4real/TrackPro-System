<?php
header('Content-Type: application/json');
require_once '../includes/functions.php';

$courier = new CourierSystem();

if (isset($_GET['tracking'])) {
    $tracking_number = sanitizeInput($_GET['tracking']);
    $shipment = $courier->getShipmentByTracking($tracking_number);
    
    if ($shipment) {
        $events = $courier->getTrackingEvents($shipment['id']);
        
        // Format response for customer
        $response = [
            'success' => true,
            'tracking_number' => $shipment['tracking_number'],
            'status' => ucfirst(str_replace('_', ' ', $shipment['status'])),
            'sender' => $shipment['sender_name'],
            'receiver' => $shipment['receiver_name'],
            'service_type' => ucfirst($shipment['service_type']),
            'weight' => $shipment['weight'] . ' kg',
            'estimated_delivery' => $shipment['estimated_delivery'] ? date('M d, Y', strtotime($shipment['estimated_delivery'])) : null,
            'events' => array_map(function($event) {
                return [
                    'status' => ucfirst(str_replace('_', ' ', $event['status'])),
                    'description' => $event['description'],
                    'location' => $event['location'],
                    'date' => date('M d, Y H:i', strtotime($event['event_time']))
                ];
            }, $events)
        ];
        
        // If it's a web request, show HTML
        if (!isset($_GET['format']) || $_GET['format'] !== 'json') {
            include '../customer/tracking-result.php';
            exit;
        }
        
        echo json_encode($response);
    } else {
        if (!isset($_GET['format']) || $_GET['format'] !== 'json') {
            include '../customer/tracking-not-found.php';
            exit;
        }
        
        echo json_encode(['success' => false, 'message' => 'Tracking number not found']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Tracking number required']);
}
?>