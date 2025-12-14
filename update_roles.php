<?php
/**
 * Update User Roles Script
 * 
 * This script updates all existing users to conform to the new two-role system:
 * - All existing users with invalid roles will be converted to 'forest_ranger'
 * - Users with 'admin' role will remain as 'admin'
 * - Users with 'forest_ranger' role will remain as 'forest_ranger'
 */

include 'config.php';

echo "Updating user roles to new two-role system...\n";

// Update all users with invalid roles to 'forest_ranger'
$sql = "UPDATE users SET role = 'forest_ranger' WHERE role NOT IN ('admin', 'forest_ranger')";
if ($conn->query($sql) === TRUE) {
    $affected_rows = $conn->affected_rows;
    echo "Updated $affected_rows users with invalid roles to 'forest_ranger'\n";
} else {
    echo "Error updating user roles: " . $conn->error . "\n";
}

// Count users by role
$sql = "SELECT role, COUNT(*) as count FROM users GROUP BY role";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "\nUser role distribution after update:\n";
    while($row = $result->fetch_assoc()) {
        echo "- " . $row['role'] . ": " . $row['count'] . " users\n";
    }
} else {
    echo "No users found in the database.\n";
}

$conn->close();

echo "\nRole update complete!\n";
?>