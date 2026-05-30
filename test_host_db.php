<?php
/**
 * =========================================================
 * SISTEM ORDER - Host Database Test
 * =========================================================
 */

// Override database settings for host connection (connecting to Docker from host)
define('DB_HOST', 'localhost');
define('DB_NAME', 'rc126893_order');
define('DB_USER', 'rc126893_order');
define('DB_PASS', 'Malaysia@2413');
define('DB_CHARSET', 'utf8mb4');

echo "Sistem Order - Host Database Test\n";
echo "=================================\n\n";

try {
    echo "Testing host database connection (port 3308)...\n";
    echo "DB_HOST: " . DB_HOST . "\n";
    echo "DB_NAME: " . DB_NAME . "\n";
    echo "DB_USER: " . DB_USER . "\n";
    echo "DB_PORT: 3308 (Docker exposed port)\n\n";
    
    // Create database connection with port specified
    $dsn = "mysql:host=" . DB_HOST . ";port=3308;dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $db = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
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
        echo "The database schema may not have been loaded properly.\n";
    }
    
    echo "\n✅ Host database connection is working!\n";
    echo "You can now access your application at: http://localhost:9090\n";
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "Troubleshooting steps:\n";
    echo "1. Make sure Docker containers are running: docker compose up -d\n";
    echo "2. Check if port 3308 is exposed: docker compose ps\n";
    echo "3. Verify database credentials in .env file\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>