<?php
// Test script for user roles functionality
include 'config.php';

echo "Testing User Roles Validation\n";
echo "===========================\n";

// Test valid roles
$validRoles = ['admin', 'forest_ranger'];
$testRoles = ['admin', 'forest_ranger', 'environmental_officer', 'response_officer', 'invalid_role'];

echo "Valid roles: " . implode(', ', $validRoles) . "\n\n";

foreach ($testRoles as $role) {
    if (in_array($role, $validRoles)) {
        echo "✓ '$role' is a valid role\n";
    } else {
        echo "✗ '$role' is NOT a valid role\n";
    }
}

echo "\nTesting Database Query for Users\n";
echo "===============================\n";

// Test fetching users from database
$stmt = $conn->prepare("SELECT id, fullname, email, username, role FROM users ORDER BY id LIMIT 5");
if ($stmt === false) {
    echo "✗ Prepare failed: " . $conn->error . "\n";
} else {
    echo "✓ Query prepared successfully\n";
    
    if ($stmt->execute()) {
        echo "✓ Query executed successfully\n";
        $result = $stmt->get_result();
        echo "Found " . $result->num_rows . " users\n";
        
        // Display user data
        if ($result->num_rows > 0) {
            echo "\nUser data:\n";
            echo "==========\n";
            while ($row = $result->fetch_assoc()) {
                echo "ID: " . $row['id'] . " | ";
                echo "Name: " . $row['fullname'] . " | ";
                echo "Username: " . $row['username'] . " | ";
                echo "Role: " . $row['role'] . "\n";
                
                // Validate role
                if (in_array($row['role'], $validRoles)) {
                    echo "  ✓ Role is valid\n";
                } else {
                    echo "  ✗ Role is INVALID\n";
                }
            }
        }
        $stmt->close();
    } else {
        echo "✗ Query execution failed: " . $stmt->error . "\n";
        $stmt->close();
    }
}

$conn->close();
echo "\n✓ All tests completed!\n";
?><?php
// Test script for user roles functionality
include 'config.php';

echo "Testing User Roles Validation\n";
echo "===========================\n";

// Test valid roles
$validRoles = ['admin', 'forest_ranger'];
$testRoles = ['admin', 'forest_ranger', 'environmental_officer', 'response_officer', 'invalid_role'];

echo "Valid roles: " . implode(', ', $validRoles) . "\n\n";

foreach ($testRoles as $role) {
    if (in_array($role, $validRoles)) {
        echo "✓ '$role' is a valid role\n";
    } else {
        echo "✗ '$role' is NOT a valid role\n";
    }
}

echo "\nTesting Database Query for Users\n";
echo "===============================\n";

// Test fetching users from database
$stmt = $conn->prepare("SELECT id, fullname, email, username, role FROM users ORDER BY id LIMIT 5");
if ($stmt === false) {
    echo "✗ Prepare failed: " . $conn->error . "\n";
} else {
    echo "✓ Query prepared successfully\n";
    
    if ($stmt->execute()) {
        echo "✓ Query executed successfully\n";
        $result = $stmt->get_result();
        echo "Found " . $result->num_rows . " users\n";
        
        // Display user data
        if ($result->num_rows > 0) {
            echo "\nUser data:\n";
            echo "==========\n";
            while ($row = $result->fetch_assoc()) {
                echo "ID: " . $row['id'] . " | ";
                echo "Name: " . $row['fullname'] . " | ";
                echo "Username: " . $row['username'] . " | ";
                echo "Role: " . $row['role'] . "\n";
                
                // Validate role
                if (in_array($row['role'], $validRoles)) {
                    echo "  ✓ Role is valid\n";
                } else {
                    echo "  ✗ Role is INVALID\n";
                }
            }
        }
        $stmt->close();
    } else {
        echo "✗ Query execution failed: " . $stmt->error . "\n";
        $stmt->close();
    }
}

$conn->close();
echo "\n✓ All tests completed!\n";
?>