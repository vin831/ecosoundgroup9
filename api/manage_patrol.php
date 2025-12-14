<?php
// API endpoint for managing patrol assignments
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
        // Get all patrol assignments or a specific assignment
        if (isset($_GET['id'])) {
            getPatrolAssignment($conn, $_GET['id']);
        } else {
            getPatrolAssignments($conn);
        }
        break;
        
    case 'POST':
        // Create a new patrol assignment
        createPatrolAssignment($conn, $data);
        break;
        
    case 'PUT':
        // Update a patrol assignment
        if (isset($_GET['id'])) {
            updatePatrolAssignment($conn, $_GET['id'], $data);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Assignment ID is required for update']);
        }
        break;
        
    case 'DELETE':
        // Delete a patrol assignment
        if (isset($_GET['id'])) {
            deletePatrolAssignment($conn, $_GET['id']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Assignment ID is required for deletion']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all patrol assignments with related data
function getPatrolAssignments($conn) {
    $query = "
        SELECT 
            pa.id,
            pa.event_id,
            pa.officer_id,
            pa.assigned_by,
            pa.assignment_date,
            pa.status,
            pa.notes,
            se.sound_type,
            se.confidence,
            se.timestamp as event_timestamp,
            u1.fullname as officer_name,
            u2.fullname as assigned_by_name
        FROM patrol_assignments pa
        LEFT JOIN sound_events se ON pa.event_id = se.id
        LEFT JOIN users u1 ON pa.officer_id = u1.id
        LEFT JOIN users u2 ON pa.assigned_by = u2.id
        ORDER BY pa.assignment_date DESC
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $assignments = [];
    while ($row = $result->fetch_assoc()) {
        $assignments[] = $row;
    }
    
    $stmt->close();
    echo json_encode($assignments);
}

// Get a specific patrol assignment
function getPatrolAssignment($conn, $id) {
    $query = "
        SELECT 
            pa.id,
            pa.event_id,
            pa.officer_id,
            pa.assigned_by,
            pa.assignment_date,
            pa.status,
            pa.notes,
            se.sound_type,
            se.confidence,
            se.timestamp as event_timestamp,
            u1.fullname as officer_name,
            u2.fullname as assigned_by_name
        FROM patrol_assignments pa
        LEFT JOIN sound_events se ON pa.event_id = se.id
        LEFT JOIN users u1 ON pa.officer_id = u1.id
        LEFT JOIN users u2 ON pa.assigned_by = u2.id
        WHERE pa.id = ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Patrol assignment not found']);
    }
    
    $stmt->close();
}

// Create a new patrol assignment
function createPatrolAssignment($conn, $data) {
    // Validate required fields
    if (!isset($data['event_id']) || !isset($data['officer_id']) || !isset($data['assigned_by'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields: event_id, officer_id, assigned_by']);
        return;
    }
    
    // Validate numeric values
    if (!is_numeric($data['event_id']) || !is_numeric($data['officer_id']) || !is_numeric($data['assigned_by'])) {
        http_response_code(400);
        echo json_encode(['error' => 'event_id, officer_id, and assigned_by must be numeric values']);
        return;
    }
    
    // Validate status if provided
    $status = isset($data['status']) ? $data['status'] : 'assigned';
    $validStatuses = ['assigned', 'in_progress', 'completed'];
    if (!in_array($status, $validStatuses)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid status. Must be assigned, in_progress, or completed']);
        return;
    }
    
    // Check if the event exists
    $stmt = $conn->prepare("SELECT id FROM sound_events WHERE id = ?");
    $stmt->bind_param("i", $data['event_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Sound event not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Check if the officer exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->bind_param("i", $data['officer_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Officer not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Check if the assigning user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE id = ?");
    $stmt->bind_param("i", $data['assigned_by']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 0) {
        http_response_code(400);
        echo json_encode(['error' => 'Assigning user not found']);
        $stmt->close();
        return;
    }
    $stmt->close();
    
    // Insert new patrol assignment
    $stmt = $conn->prepare("INSERT INTO patrol_assignments (event_id, officer_id, assigned_by, status, notes) VALUES (?, ?, ?, ?, ?)");
    
    $notes = isset($data['notes']) ? $data['notes'] : null;
    $stmt->bind_param("iiiss", $data['event_id'], $data['officer_id'], $data['assigned_by'], $status, $notes);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Patrol assignment created successfully',
            'id' => $stmt->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to create patrol assignment',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

// Update a patrol assignment
function updatePatrolAssignment($conn, $id, $data) {
    // Build the update query dynamically based on provided fields
    $fields = [];
    $params = [];
    $types = '';
    
    if (isset($data['event_id'])) {
        if (!is_numeric($data['event_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'event_id must be a numeric value']);
            return;
        }
        
        $fields[] = 'event_id = ?';
        $params[] = $data['event_id'];
        $types .= 'i';
    }
    
    if (isset($data['officer_id'])) {
        if (!is_numeric($data['officer_id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'officer_id must be a numeric value']);
            return;
        }
        
        $fields[] = 'officer_id = ?';
        $params[] = $data['officer_id'];
        $types .= 'i';
    }
    
    if (isset($data['assigned_by'])) {
        if (!is_numeric($data['assigned_by'])) {
            http_response_code(400);
            echo json_encode(['error' => 'assigned_by must be a numeric value']);
            return;
        }
        
        $fields[] = 'assigned_by = ?';
        $params[] = $data['assigned_by'];
        $types .= 'i';
    }
    
    if (isset($data['status'])) {
        $validStatuses = ['assigned', 'in_progress', 'completed'];
        if (!in_array($data['status'], $validStatuses)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid status. Must be assigned, in_progress, or completed']);
            return;
        }
        
        $fields[] = 'status = ?';
        $params[] = $data['status'];
        $types .= 's';
    }
    
    if (isset($data['notes'])) {
        $fields[] = 'notes = ?';
        $params[] = $data['notes'];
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
    $query = "UPDATE patrol_assignments SET " . implode(', ', $fields) . " WHERE id = ?";
    
    // Prepare and execute the statement
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Patrol assignment updated successfully'
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Patrol assignment not found or no changes made']);
        }
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to update patrol assignment',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

// Delete a patrol assignment
function deletePatrolAssignment($conn, $id) {
    // Delete the patrol assignment
    $stmt = $conn->prepare("DELETE FROM patrol_assignments WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Patrol assignment deleted successfully'
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Patrol assignment not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to delete patrol assignment',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

$conn->close();
?>