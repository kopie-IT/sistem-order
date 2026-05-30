<?php
/**
 * =========================================================
 * SISTEM ORDER - Database Connection Test
 * =========================================================
 */

// Load configuration
require_once '.config.php';

echo "Sistem Order - Database Connection Test\n";
echo "=======================================\n\n";

try {
    echo "Testing database connection...\n";
    echo "DB_HOST: " . DB_HOST . "\n";
    echo "DB_NAME: " . DB_NAME . "\n";
    echo "DB_USER: " . DB_USER . "\n";
    
    // Test connection
    $db = getDB();
    echo "✓ Database connection successful\n";
    
    // Test if tables exist
    $stmt = $db->query("SHOW TABLES");
    $tables = $stmt->fetchAll();
    
    if (count($tables) > 0) {
        echo "✓ Database contains " . count($tables) . " tables\n";
        echo "Tables found:\n";
        foreach ($tables as $table) {
            echo "  - " . reset($table) . "\n";
        }
    } else {
        echo "⚠ Database is empty (no tables found)\n";
    }
    
    echo "\n✅ Database setup is working correctly!\n";
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    
    // Try to provide helpful debugging information
    if (strpos(DB_HOST, 'localhost') !== false) {
        echo "Try running: docker compose up -d\n";
        echo "Then access the site at: http://localhost:9090\n";
    }
    
    exit(1);
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>