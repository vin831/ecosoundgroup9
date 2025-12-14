<?php
// API endpoint for managing users
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

include '../config.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Get the raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

switch ($method) {
    case 'GET':
        // Get all users or a specific user
        if (isset($_GET['id'])) {
            getUser($conn, $_GET['id']);
        } else {
            getUsers($conn);
        }
        break;
        
    case 'POST':
        // Create a new user
        createUser($conn, $data);
        break;
        
    case 'PUT':
        // Update a user
        if (isset($_GET['id'])) {
            updateUser($conn, $_GET['id'], $data);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'User ID is required for update']);
        }
        break;
        
    case 'DELETE':
        // Delete a user
        if (isset($_GET['id'])) {
            deleteUser($conn, $_GET['id']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'User ID is required for deletion']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all users
function getUsers($conn) {
    $stmt = $conn->prepare("SELECT id, fullname, email, username, role, created_at FROM users ORDER BY created_at DESC");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    
    $stmt->close();
    echo json_encode($users);
}

// Get a specific user
function getUser($conn, $id) {
    $stmt = $conn->prepare("SELECT id, fullname, email, username, role, created_at FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
    }
    
    $stmt->close();
}

// Create a new user
function createUser($conn, $data) {
    // Validate required fields
    if (!isset($data['fullname']) || !isset($data['email']) || !isset($data['username']) || !isset($data['password']) || !isset($data['role'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields: fullname, email, username, password, role']);
        return;
    }
    
    // Validate email format
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid email format']);
        return;
    }
    
    // Validate password length
    if (strlen($data['password']) < 6) {
        http_response_code(400);
        echo json_encode(['error' => 'Password must be at least 6 characters long']);
        return;
    }
    
    // Validate role
    $validRoles = ['admin', 'forest_ranger'];
    if (!in_array($data['role'], $validRoles)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid role. Valid roles are: admin, forest_ranger']);
        return;
    }
    
    // Check if username or email already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $data['username'], $data['email']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'Username or email already exists']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    
    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $data['fullname'], $data['email'], $data['username'], $hashedPassword, $data['role']);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'User created successfully',
            'id' => $stmt->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to create user',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

// Update a user
function updateUser($conn, $id, $data) {
    // Build the update query dynamically based on provided fields
    $fields = [];
    $params = [];
    $types = '';
    
    if (isset($data['fullname'])) {
        $fields[] = 'fullname = ?';
        $params[] = $data['fullname'];
        $types .= 's';
    }
    
    if (isset($data['email'])) {
        // Validate email format
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid email format']);
            return;
        }
        
        $fields[] = 'email = ?';
        $params[] = $data['email'];
        $types .= 's';
    }
    
    if (isset($data['username'])) {
        $fields[] = 'username = ?';
        $params[] = $data['username'];
        $types .= 's';
    }
    
    if (isset($data['role'])) {
        // Validate role
        $validRoles = ['admin', 'forest_ranger'];
        if (!in_array($data['role'], $validRoles)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid role. Valid roles are: admin, forest_ranger']);
            return;
        }
        
        $fields[] = 'role = ?';
        $params[] = $data['role'];
        $types .= 's';
    }
    
    if (isset($data['password'])) {
        // Validate password length
        if (strlen($data['password']) < 6) {
            http_response_code(400);
            echo json_encode(['error' => 'Password must be at least 6 characters long']);
            return;
        }
        
        $fields[] = 'password = ?';
        $params[] = password_hash($data['password'], PASSWORD_DEFAULT);
        $types .= 's';
    }
    
    // If no fields to update
    if (empty($fields)) {
        http_response_code(400);
        echo json_encode(['error' => 'No valid fields provided for update']);
        return;
    }
    
    // Add ID to parameters
    $params[] = $id;
    $types .= 'i';
    
    // Create the update query
    $query = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
    
    // Prepare and execute the statement
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'User updated successfully'
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User not found or no changes made']);
        }
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to update user',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

// Delete a user
function deleteUser($conn, $id) {
    // Prevent deletion of the main admin user
    $stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        if ($row['role'] === 'admin') {
            // Check if there are other admin users
            $adminStmt = $conn->prepare("SELECT COUNT(*) as admin_count FROM users WHERE role = 'admin' AND id != ?");
            $adminStmt->bind_param("i", $id);
            $adminStmt->execute();
            $adminResult = $adminStmt->get_result();
            $adminRow = $adminResult->fetch_assoc();
            
            if ($adminRow['admin_count'] == 0) {
                http_response_code(400);
                echo json_encode(['error' => 'Cannot delete the last admin user']);
                $adminStmt->close();
                $stmt->close();
                return;
            }
            $adminStmt->close();
        }
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Delete the user
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'User not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to delete user',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

$conn->close();
?>