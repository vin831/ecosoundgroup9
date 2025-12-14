<?php
include 'config.php';

// Get all distinct roles
$stmt = $conn->prepare("SELECT DISTINCT role FROM users");
$stmt->execute();
$result = $stmt->get_result();

echo "Current roles in the system:\n";
while ($row = $result->fetch_assoc()) {
    echo "- " . $row['role'] . "\n";
}
$stmt->close();

// Get all users with their roles
$stmt = $conn->prepare("SELECT id, fullname, username, role FROM users ORDER BY role, fullname");
$stmt->execute();
$result = $stmt->get_result();

echo "\n\nAll users in the system:\n";
echo str_pad("ID", 5) . str_pad("Full Name", 25) . str_pad("Username", 15) . "Role\n";
echo str_repeat("-", 60) . "\n";

while ($row = $result->fetch_assoc()) {
    echo str_pad($row['id'], 5) . str_pad($row['fullname'], 25) . str_pad($row['username'], 15) . $row['role'] . "\n";
}
$stmt->close();

$conn->close();
?>