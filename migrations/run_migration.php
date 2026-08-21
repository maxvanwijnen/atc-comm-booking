<?php
require_once('../conf/db_connect.php');

echo "Running database migration...\n";

try {
    // Check if account_type column exists
    $stmt = $connect->prepare("SHOW COLUMNS FROM flight_schools LIKE 'account_type'");
    $stmt->execute();
    $accountTypeExists = $stmt->rowCount() > 0;
    
    // Check if zip_code column exists
    $stmt = $connect->prepare("SHOW COLUMNS FROM flight_schools LIKE 'zip_code'");
    $stmt->execute();
    $zipCodeExists = $stmt->rowCount() > 0;
    
    // Check if password_reset_code column exists
    $stmt = $connect->prepare("SHOW COLUMNS FROM flight_schools LIKE 'password_reset_code'");
    $stmt->execute();
    $passwordResetCodeExists = $stmt->rowCount() > 0;
    
    // Check if password_reset_expires column exists
    $stmt = $connect->prepare("SHOW COLUMNS FROM flight_schools LIKE 'password_reset_expires'");
    $stmt->execute();
    $passwordResetExpiresExists = $stmt->rowCount() > 0;
    
    if (!$accountTypeExists) {
        echo "Adding account_type column...\n";
        $connect->exec("ALTER TABLE flight_schools ADD COLUMN account_type VARCHAR(20) DEFAULT 'fto' AFTER creation_time");
    } else {
        echo "account_type column already exists\n";
    }
    
    if (!$zipCodeExists) {
        echo "Adding zip_code column...\n";
        $connect->exec("ALTER TABLE flight_schools ADD COLUMN zip_code VARCHAR(20) AFTER country");
    } else {
        echo "zip_code column already exists\n";
    }
    
    if (!$passwordResetCodeExists) {
        echo "Adding password_reset_code column...\n";
        $connect->exec("ALTER TABLE flight_schools ADD COLUMN password_reset_code VARCHAR(255) NULL AFTER zip_code");
    } else {
        echo "password_reset_code column already exists\n";
    }
    
    if (!$passwordResetExpiresExists) {
        echo "Adding password_reset_expires column...\n";
        $connect->exec("ALTER TABLE flight_schools ADD COLUMN password_reset_expires INT NULL AFTER password_reset_code");
    } else {
        echo "password_reset_expires column already exists\n";
    }
    
    // Update existing records
    $connect->exec("UPDATE flight_schools SET account_type = 'fto' WHERE account_type IS NULL OR account_type = ''");
    
    echo "Migration completed successfully!\n";
    
    // Show current table structure
    echo "\nCurrent flight_schools table structure:\n";
    $stmt = $connect->prepare("DESCRIBE flight_schools");
    $stmt->execute();
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($columns as $column) {
        echo "- {$column['Field']} ({$column['Type']})\n";
    }
    
} catch (PDOException $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
}
?>
