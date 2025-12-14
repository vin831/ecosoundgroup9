<?php
/**
 * Update Database Schema Script
 * 
 * This script updates the database schema to ensure the users table only accepts
 * the two valid roles: 'admin' and 'forest_ranger'
 */

include 'config.php';

echo "Updating database schema...\n";

// Modify the users table to only accept 'admin' and 'forest_ranger' roles
$sql = "ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'forest_ranger') DEFAULT 'forest_ranger'";

if ($conn->query($sql) === TRUE) {
    echo "Database schema updated successfully!\n";
    echo "The users table now only accepts 'admin' and 'forest_ranger' as valid roles.\n";
} else {
    echo "Error updating database schema: " . $conn->error . "\n";
    
    // If the ALTER TABLE fails, try to recreate the table
    echo "Attempting to recreate the users table...\n";
    
    // Backup existing users
    $backupSql = "CREATE TABLE users_backup AS SELECT * FROM users";
    if ($conn->query($backupSql) === TRUE) {
        echo "Users table backed up successfully.\n";
        
        // Drop the original table
        $dropSql = "DROP TABLE users";
        if ($conn->query($dropSql) === TRUE) {
            echo "Original users table dropped.\n";
            
            // Recreate the table with correct schema
            $createSql = "CREATE TABLE users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                fullname VARCHAR(100) NOT NULL,
                email VARCHAR(100) NOT NULL UNIQUE,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin', 'forest_ranger') DEFAULT 'forest_ranger',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )";
            
            if ($conn->query($createSql) === TRUE) {
                echo "Users table recreated with correct schema.\n";
                
                // Restore users with valid roles
                $restoreSql = "INSERT INTO users (id, fullname, email, username, password, role, created_at)
                               SELECT id, fullname, email, username, password, 
                                      CASE WHEN role IN ('admin') THEN role ELSE 'forest_ranger' END as role,
                                      created_at
                               FROM users_backup";
                
                if ($conn->query($restoreSql) === TRUE) {
                    echo "Users restored with valid roles.\n";
                    
                    // Drop backup table
                    $dropBackupSql = "DROP TABLE users_backup";
                    $conn->query($dropBackupSql);
                    echo "Backup table removed.\n";
                } else {
                    echo "Error restoring users: " . $conn->error . "\n";
                }
            } else {
                echo "Error recreating users table: " . $conn->error . "\n";
            }
        } else {
            echo "Error dropping original users table: " . $conn->error . "\n";
        }
    } else {
        echo "Error backing up users table: " . $conn->error . "\n";
    }
}

$conn->close();

echo "\nDatabase schema update complete!\n";
?>