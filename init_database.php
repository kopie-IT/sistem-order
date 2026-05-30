<?php
/**
 * =========================================================
 * SISTEM ORDER - Database Initialization Script
 * =========================================================
 * This script will create all necessary tables and insert 
 * initial data for the ordering system.
 */

// Load configuration
require_once '.config.php';

echo "Sistem Order - Database Initialization Script\n";
echo "=============================================\n\n";

try {
    // Create database connection without specifying database name
    $dsn = "mysql:host=" . DB_HOST . ";charset=" . DB_CHARSET;
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    
    echo "✓ Connected to MySQL server\n";
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " 
                CHARACTER SET utf8mb4 
                COLLATE utf8mb4_unicode_ci");
    echo "✓ Database '" . DB_NAME . "' created or already exists\n";
    
    // Select the database
    $pdo->exec("USE " . DB_NAME);
    echo "✓ Using database '" . DB_NAME . "'\n";
    
    // Read the database schema from database.sql
    $sqlFile = file_get_contents('database.sql');
    
    if ($sqlFile === false) {
        throw new Exception("Could not read database.sql file");
    }
    
    // Split the SQL file into individual statements
    $statements = explode(';', $sqlFile);
    
    echo "\nCreating tables and inserting initial data...\n";
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
                $successCount++;
            } catch (PDOException $e) {
                // Skip errors for CREATE DATABASE and USE statements if they already exist
                if (strpos($e->getMessage(), 'database exists') === false && 
                    strpos($statement, 'CREATE DATABASE') === false) {
                    echo "⚠ Warning: " . $e->getMessage() . "\n";
                    echo "Statement: " . substr($statement, 0, 100) . "...\n\n";
                    $errorCount++;
                }
            }
        }
    }
    
    echo "\nDatabase initialization completed!\n";
    echo "✓ Successful statements: $successCount\n";
    if ($errorCount > 0) {
        echo "⚠ Warnings: $errorCount\n";
    }
    
    // Test the connection by querying the categories table
    echo "\nTesting database connection...\n";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categories");
    $result = $stmt->fetch();
    echo "✓ Categories table test: " . $result['count'] . " rows found\n";
    
    echo "\n✅ Database initialization completed successfully!\n";
    echo "You can now access your website without the 500 error.\n";

} catch (PDOException $e) {
    echo "❌ Database Error: " . $e->getMessage() . "\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>