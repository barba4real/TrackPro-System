<?php
session_start();
require_once '../includes/functions.php';

if (!isset($_SESSION['admin_logged_in'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$courier = new CourierSystem();
$input = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'get') {
    $banners = $courier->getBanners(false);
    $banner = array_filter($banners, fn($b) => $b['id'] == $_GET['id']);
    echo json_encode(array_values($banner)[0] ?? null);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $input['action'] ?? '';
    
    if ($action === 'save') {
        $data = [
            'id' => $input['id'] ?? null,
            'title' => $input['title'],
            'subtitle' => $input['subtitle'],
            'image_url' => $input['image_url'],
            'button_text' => $input['button_text'],
            'button_link' => $input['button_link'],
            'display_order' => $input['display_order'],
            'is_active' => $input['is_active']
        ];
        
        $result = $courier->saveBanner($data);
        echo json_encode(['success' => $result]);
        
    } elseif ($action === 'delete') {
        $result = $courier->deleteBanner($input['id']);
        echo json_encode(['success' => $result]);
    }
}
?>