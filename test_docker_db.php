<?php
/**
 * =========================================================
 * SISTEM ORDER - Docker Database Test
 * =========================================================
 */

// Load environment variables from .env file
$envFile = '.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
            putenv(trim($key) . '=' . trim($value));
        }
    }
}

// Set DB_HOST to 'db' for Docker environment
$_ENV['DB_HOST'] = 'db';
putenv('DB_HOST=db');

// Load configuration
require_once '.config.php';

echo "Sistem Order - Docker Database Test\n";
echo "===================================\n\n";

try {
    echo "Testing Docker database connection...\n";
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
        echo "The database schema should have been loaded automatically by Docker.\n";
        echo "Check the docker-compose.yml file and the database.sql file.\n";
    }
    
    echo "\n✅ Docker database setup is working correctly!\n";
    echo "Access your application at: http://localhost:9090\n";
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "Make sure Docker containers are running: docker compose up -d\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>