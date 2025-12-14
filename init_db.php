<?php
/**
 * Database Initialization Script
 * 
 * This script creates the database tables and inserts sample data.
 * Run this script once to set up your database.
 */

include 'config.php';

// Read the SQL file
$sql = file_get_contents('database.sql');

// Split the SQL file into individual statements
$statements = explode(';', $sql);

echo "Initializing database...\n";

foreach ($statements as $statement) {
    $statement = trim($statement);
    
    // Skip empty statements
    if (empty($statement)) {
        continue;
    }
    
    // Execute the statement
    if ($conn->query($statement) === TRUE) {
        echo "Statement executed successfully\n";
    } else {
        echo "Error executing statement: " . $conn->error . "\n";
    }
}

echo "Database initialization complete!\n";

$conn->close();
?>