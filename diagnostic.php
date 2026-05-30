<?php
/**
 * =========================================================
 * SISTEM ORDER - Diagnostic Script
 * =========================================================
 * This script checks the database connection and verifies 
 * that all required tables exist.
 */

// Load configuration
require_once '.config.php';

echo "Sistem Order - Diagnostic Script\n";
echo "================================\n\n";

echo "Checking configuration...\n";
echo "DB_HOST: " . DB_HOST . "\n";
echo "DB_NAME: " . DB_NAME . "\n";
echo "DB_USER: " . DB_USER . "\n";
// Note: We don't display the password for security reasons
echo "\n";

try {
    echo "Testing database connection...\n";
    $db = getDB();
    echo "✓ Database connection successful\n";
    
    // Check if tables exist
    $requiredTables = [
        'users', 'categories', 'menu_items', 'orders', 'order_items', 
        'payments', 'ingredients', 'grocery_lists', 'grocery_items', 
        'activity_logs', 'system_settings'
    ];
    
    echo "\nChecking required tables...\n";
    $missingTables = [];
    
    foreach ($requiredTables as $table) {
        try {
            $stmt = $db->prepare("SELECT 1 FROM `$table` LIMIT 1");
            $stmt->execute();
            echo "✓ Table '$table' exists\n";
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'doesn\'t exist') !== false) {
                echo "✗ Table '$table' is missing\n";
                $missingTables[] = $table;
            } else {
                echo "⚠ Table '$table': " . $e->getMessage() . "\n";
            }
        }
    }
    
    if (empty($missingTables)) {
        echo "\n✅ All required tables exist!\n";
        
        // Check if there's data in categories table
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM categories");
            $result = $stmt->fetch();
            echo "Categories table contains: " . $result['count'] . " rows\n";
        } catch (PDOException $e) {
            echo "Error checking categories data: " . $e->getMessage() . "\n";
        }
    } else {
        echo "\n❌ Missing tables: " . implode(', ', $missingTables) . "\n";
        echo "Run init_database.php to create the missing tables.\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Database connection failed: " . $e->getMessage() . "\n";
    echo "Please check your database configuration in .config.php\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nDiagnostic completed.\n";
?>