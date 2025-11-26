<?php
require_once __DIR__ . '/../config/database.php';

class CourierSystem {
    public $db;
    
    public function __construct() {
        
        $database = new Database();
        $this->db = $database->connect();
    }
    
    // Generate secure tracking number
    public function generateTrackingNumber() {
        do {
            // Generate cryptographically secure random string
            $random = bin2hex(random_bytes(6)); // 12 characters
            $tracking_number = 'CP' . strtoupper($random);
            
            // Ensure uniqueness in database
            $stmt = $this->db->prepare("SELECT id FROM shipments WHERE tracking_number = ?");
            $stmt->execute([$tracking_number]);
        } while ($stmt->fetch()); // Regenerate if exists
        
        return $tracking_number;
    }
    
    // Generate custom tracking number for imports
    public function generateCustomTrackingNumber($prefix = 'CP', $length = 12) {
        do {
            $random = bin2hex(random_bytes($length / 2));
            $tracking_number = strtoupper($prefix . $random);
            
            $stmt = $this->db->prepare("SELECT id FROM shipments WHERE tracking_number = ?");
            $stmt->execute([$tracking_number]);
        } while ($stmt->fetch());
        
        return $tracking_number;
    }
    

    
    // Create simple shipment (user-friendly method)
    public function createSimpleShipment($data) {
        $tracking_number = $this->generateTrackingNumber();
        
        // Calculate estimated delivery based on service type
        $delivery_days = [
            'same_day' => 1,
            'overnight' => 2,
            'express' => 5,
            'standard' => 7,
            'international' => 14,
            'remote' => 10
        ];
        $days = $delivery_days[$data['service_type']] ?? 7;
        $estimated_delivery = date('Y-m-d H:i:s', strtotime($data['pickup_date'] . ' +' . $days . ' days'));
        
        $stmt = $this->db->prepare("INSERT INTO shipments (tracking_number, sender_name, sender_phone, sender_address, receiver_name, receiver_phone, receiver_address, package_type, weight, dimensions, service_type, pickup_date, estimated_delivery, special_instructions, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        
        $result = $stmt->execute([
            $tracking_number,
            $data['sender_name'],
            $data['sender_phone'],
            $data['sender_address'],
            $data['receiver_name'],
            $data['receiver_phone'],
            $data['receiver_address'],
            $data['package_type'],
            $data['weight'],
            $data['dimensions'],
            $data['service_type'],
            $data['pickup_date'],
            $estimated_delivery,
            $data['special_instructions']
        ]);
        
        if ($result) {
            $shipment_id = $this->db->lastInsertId();
            $this->addTrackingEvent($shipment_id, 'pending', 'Shipment processed and awaiting collection');
            return $tracking_number;
        }
        return false;
    }
    
    // Add tracking event with custom date/time
    public function addTrackingEvent($shipment_id, $status, $description, $location = null, $lat = null, $lng = null, $created_by = null, $event_time = null) {
        // Use provided time or current time
        $event_datetime = $event_time ? $event_time : date('Y-m-d H:i:s');
        
        $stmt = $this->db->prepare("INSERT INTO tracking_events (shipment_id, status, description, location, latitude, longitude, created_by, event_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$shipment_id, $status, $description, $location, $lat, $lng, $created_by, $event_datetime]);
    }
    
    // Update shipment status
    public function updateShipmentStatus($shipment_id, $status, $description = null) {
        $stmt = $this->db->prepare("UPDATE shipments SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
        $result = $stmt->execute([$status, $shipment_id]);
        
        if ($result && $description) {
            $this->addTrackingEvent($shipment_id, $status, $description);
        }
        return $result;
    }
    
    // Get shipment by tracking number
    public function getShipmentByTracking($tracking_number) {
        $stmt = $this->db->prepare("SELECT * FROM shipments WHERE tracking_number = ?");
        $stmt->execute([$tracking_number]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Get tracking events for shipment
    public function getTrackingEvents($shipment_id) {
        $stmt = $this->db->prepare("SELECT * FROM tracking_events WHERE shipment_id = ? ORDER BY event_time DESC");
        $stmt->execute([$shipment_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Banner Management
    public function getBanners($active_only = true) {
        $sql = "SELECT * FROM banners" . ($active_only ? " WHERE is_active = 1" : "") . " ORDER BY display_order ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function saveBanner($data) {
        if (isset($data['id']) && $data['id']) {
            $stmt = $this->db->prepare("UPDATE banners SET title = ?, subtitle = ?, image_url = ?, button_text = ?, button_link = ?, display_order = ?, is_active = ? WHERE id = ?");
            return $stmt->execute([$data['title'], $data['subtitle'], $data['image_url'], $data['button_text'], $data['button_link'], $data['display_order'], $data['is_active'], $data['id']]);
        } else {
            $stmt = $this->db->prepare("INSERT INTO banners (title, subtitle, image_url, button_text, button_link, display_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$data['title'], $data['subtitle'], $data['image_url'], $data['button_text'], $data['button_link'], $data['display_order'], $data['is_active']]);
        }
    }

    public function deleteBanner($id) {
        $stmt = $this->db->prepare("DELETE FROM banners WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function toggleBannerStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE banners SET is_active = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }

    public function changeAdminPassword($admin_id, $current_password, $new_password) {
        // Verify current password
        $stmt = $this->db->prepare("SELECT password FROM users WHERE id = ? AND user_type = 'admin'");
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($admin && password_verify($current_password, $admin['password'])) {
            // Update with new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            return $stmt->execute([$hashed_password, $admin_id]);
        }
        return false;
    }
    
    // Get all shipments with pagination
    public function getAllShipments($page = 1, $limit = 20, $status = null) {
        $offset = ($page - 1) * $limit;
        $where = $status ? "WHERE status = ?" : "";
        
        $sql = "SELECT * FROM shipments $where ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $this->db->prepare($sql);
        
        if ($status) {
            $stmt->execute([$status]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // User authentication
    public function authenticateUser($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    
    // Register new user
    public function registerUser($data) {
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, full_name, phone, user_type) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['username'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['full_name'],
            $data['phone'],
            $data['user_type'] ?? 'customer'
        ]);
    }
    
    // Get dashboard statistics
    public function getDashboardStats() {
        $stats = [];
        
        // Total shipments
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM shipments");
        $stats['total_shipments'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Pending shipments
        $stmt = $this->db->query("SELECT COUNT(*) as pending FROM shipments WHERE status = 'pending'");
        $stats['pending_shipments'] = $stmt->fetch(PDO::FETCH_ASSOC)['pending'];
        
        // In transit shipments
        $stmt = $this->db->query("SELECT COUNT(*) as transit FROM shipments WHERE status IN ('picked_up', 'in_transit', 'out_for_delivery')");
        $stats['in_transit'] = $stmt->fetch(PDO::FETCH_ASSOC)['transit'];
        
        // Delivered today
        $stmt = $this->db->query("SELECT COUNT(*) as delivered FROM shipments WHERE status = 'delivered' AND DATE(actual_delivery) = CURDATE()");
        $stats['delivered_today'] = $stmt->fetch(PDO::FETCH_ASSOC)['delivered'];
        

        
        return $stats;
    }
    
    // Get site setting
    public function getSetting($key, $default = '') {
        try {
            $stmt = $this->db->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
            $stmt->execute([$key]);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result['setting_value'] : $default;
        } catch (Exception $e) {
            return $default;
        }
    }
    
    // Update site setting
    public function updateSetting($key, $value) {
        try {
            // Create table if it doesn't exist
            $this->db->exec("CREATE TABLE IF NOT EXISTS site_settings (
                id INT PRIMARY KEY AUTO_INCREMENT,
                setting_key VARCHAR(100) UNIQUE NOT NULL,
                setting_value TEXT,
                setting_type ENUM('text', 'email', 'phone', 'textarea', 'boolean') DEFAULT 'text',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )");
            
            $stmt = $this->db->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?, updated_at = CURRENT_TIMESTAMP");
            return $stmt->execute([$key, $value, $value]);
        } catch (Exception $e) {
            return false;
        }
    }
    
    // Get all settings
    public function getAllSettings() {
        try {
            $stmt = $this->db->query("SELECT setting_key, setting_value, setting_type FROM site_settings ORDER BY setting_key");
            $settings = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $settings[$row['setting_key']] = $row;
            }
            return $settings;
        } catch (Exception $e) {
            return [];
        }
    }
}

// Security functions
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

function escapeOutput($data) {
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function logError($message, $context = []) {
    error_log(date('Y-m-d H:i:s') . " - " . $message . " - " . json_encode($context));
}



function formatDate($date) {
    return date('M d, Y H:i', strtotime($date));
}

function getStatusBadge($status) {
    $badges = [
        'pending' => 'bg-warning text-dark',
        'picked_up' => 'bg-info text-dark', 
        'in_transit' => 'bg-primary text-white',
        'out_for_delivery' => 'bg-secondary text-white',
        'delivered' => 'bg-success text-white',
        'cancelled' => 'bg-danger text-white'
    ];
    return $badges[$status] ?? 'bg-light text-dark';
}

// Get site setting (global function)
function getSiteSetting($key, $default = '') {
    static $courier = null;
    if ($courier === null) {
        $courier = new CourierSystem();
    }
    return $courier->getSetting($key, $default);
}

// Get formatted copyright text
function getCopyrightText() {
    return getSiteSetting('copyright_text', '© ' . date('Y') . ' CourierPro. All rights reserved.');
}

// WhatsApp floating widget
function renderWhatsAppWidget() {
    $whatsapp_number = getSiteSetting('whatsapp_number');
    $whatsapp_message = getSiteSetting('whatsapp_message', 'Hello! I need help.');
    
    if (empty($whatsapp_number)) return '';
    
    $clean_number = preg_replace('/[^0-9+]/', '', $whatsapp_number);
    $encoded_message = urlencode($whatsapp_message);
    $whatsapp_url = "https://wa.me/{$clean_number}?text={$encoded_message}";
    
    return '
    <div id="whatsapp-widget" style="position: fixed; bottom: 20px; right: 20px; z-index: 1000;">
        <a href="' . $whatsapp_url . '" target="_blank" style="display: flex; align-items: center; justify-content: center; width: 60px; height: 60px; background: #25D366; border-radius: 50%; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.3); transition: transform 0.3s;" onmouseover="this.style.transform=\'scale(1.1)\'" onmouseout="this.style.transform=\'scale(1)\'">
            <i class="fab fa-whatsapp" style="color: white; font-size: 28px;"></i>
        </a>
    </div>';
}
?>