<?php
require_once __DIR__ . '/.config.php';
require_once __DIR__ . '/utils/Logger.php';

try {
    $db = getDB();
    
    // Modify orders table ENUM to include 'make_payment'
    $db->exec("ALTER TABLE orders MODIFY COLUMN status ENUM('make_payment', 'pending', 'confirmed', 'preparing', 'ready', 'completed', 'cancelled') NOT NULL DEFAULT 'pending'");
    echo "Orders table altered successfully.\n";
    
    // Check if payment_flow exists
    $stmt = $db->query("SELECT COUNT(*) FROM system_settings WHERE setting_key = 'payment_flow'");
    if ($stmt->fetchColumn() == 0) {
        $db->exec("INSERT INTO system_settings (setting_key, setting_value, setting_group, setting_type, setting_label, setting_description, setting_options, urutan) VALUES 
        ('payment_flow', 'pay_first', 'payment', 'select', 'Aliran Pembayaran', 'Bila pelanggan perlu bayar?', 'pay_first:Bayar Dahulu (Sebelum ke Dapur),pay_later:Bayar Kemudian (Terus ke Dapur)', 3)");
        echo "Inserted payment_flow setting.\n";
    } else {
        echo "payment_flow setting already exists.\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
