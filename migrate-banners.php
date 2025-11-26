<?php
require_once 'config/database.php';

try {
    $database = new Database();
    $db = $database->connect();
    
    // Create banners table
    $db->exec("CREATE TABLE IF NOT EXISTS banners (
        id INT PRIMARY KEY AUTO_INCREMENT,
        title VARCHAR(255) NOT NULL,
        subtitle TEXT,
        image_url VARCHAR(500),
        button_text VARCHAR(100),
        button_link VARCHAR(255),
        display_order INT DEFAULT 0,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Insert default banners
    $stmt = $db->prepare("INSERT IGNORE INTO banners (id, title, subtitle, image_url, button_text, button_link, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    $banners = [
        [1, 'Fast & Reliable Shipping', 'Professional courier services with real-time tracking and guaranteed delivery', 'https://images.unsplash.com/photo-1566576912321-d58ddd7a6088?w=1200&h=600&fit=crop', 'Track Package', 'tracking.php', 1],
        [2, 'Global Delivery Network', 'Worldwide shipping solutions connecting businesses and customers across continents', 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=1200&h=600&fit=crop', 'Learn More', '#services', 2],
        [3, 'Same Day Express', 'Ultra-fast delivery within hours for urgent shipments and time-sensitive packages', 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1200&h=600&fit=crop', 'Get Quote', 'customer/', 3]
    ];
    
    foreach ($banners as $banner) {
        $stmt->execute($banner);
    }
    
    echo "✅ Banners table created and default data inserted successfully!<br>";
    echo "<a href='index.php'>← Back to Homepage</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>