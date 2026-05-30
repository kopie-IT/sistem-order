<?php
/**
 * =========================================================
 * SISTEM ORDER - Fix Database Permissions Script
 * =========================================================
 * This script helps fix common database permission issues.
 */

// Load configuration
require_once '.config.php';

echo "Sistem Order - Database Permissions Fix Script\n";
echo "==============================================\n\n";

try {
    echo "Connecting to MySQL server as root...\n";
    echo "NOTE: You may need to enter your MySQL root password\n";
    
    // Try to connect as root to fix permissions
    $rootUser = readline("Enter MySQL root username (usually 'root'): ") ?: 'root';
    $rootPass = readline("Enter MySQL root password (leave blank if none): ");
    
    $dsn = "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, $rootUser, $rootPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    echo "✓ Connected to MySQL as root user\n";
    
    // Create database user if needed
    try {
        echo "Creating database user '" . DB_USER . "'...\n";
        $pdo->exec("CREATE USER IF NOT EXISTS '" . DB_USER . "'@'localhost' IDENTIFIED BY '" . DB_PASS . "'");
        echo "✓ User '" . DB_USER . "' created or already exists\n";
    } catch (PDOException $e) {
        echo "ℹ Note: Could not create user (may already exist or insufficient privileges)\n";
    }
    
    // Create database
    try {
        echo "Creating database '" . DB_NAME . "'...\n";
        $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " 
                    CHARACTER SET utf8mb4 
                    COLLATE utf8mb4_unicode_ci");
        echo "✓ Database '" . DB_NAME . "' created or already exists\n";
    } catch (PDOException $e) {
        echo "ℹ Note: Could not create database (may already exist or insufficient privileges)\n";
    }
    
    // Grant privileges
    try {
        echo "Granting privileges to user '" . DB_USER . "'...\n";
        $pdo->exec("GRANT ALL PRIVILEGES ON " . DB_NAME . ".* TO '" . DB_USER . "'@'localhost'");
        $pdo->exec("FLUSH PRIVILEGES");
        echo "✓ Privileges granted to '" . DB_USER . "'\n";
    } catch (PDOException $e) {
        echo "ℹ Note: Could not grant privileges (may already have them or insufficient privileges)\n";
    }
    
    echo "\n✅ Database permissions fix attempt completed!\n";
    echo "Now try running the init_database.php script again.\n";
    
} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n";
    echo "This script requires MySQL root access to fix permissions.\n";
    echo "If you don't have root access:\n";
    echo "1. Contact your database administrator\n";
    echo "2. Manually create the database and user with appropriate permissions\n";
    echo "3. Update .config.php with the correct credentials\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\nFor manual database setup, execute these commands in MySQL:\n";
echo "=========================================================\n";
echo "CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\n";
echo "CREATE USER IF NOT EXISTS '" . DB_USER . "'@'localhost' IDENTIFIED BY '" . DB_PASS . "';\n";
echo "GRANT ALL PRIVILEGES ON " . DB_NAME . ".* TO '" . DB_USER . "'@'localhost';\n";
echo "FLUSH PRIVILEGES;\n";
?>