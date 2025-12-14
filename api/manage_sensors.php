<?php
// API endpoint for managing sensors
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
        // Get all sensors or a specific sensor
        if (isset($_GET['id'])) {
            getSensor($conn, $_GET['id']);
        } else {
            getSensors($conn);
        }
        break;
        
    case 'POST':
        // Create a new sensor
        createSensor($conn, $data);
        break;
        
    case 'PUT':
        // Update a sensor
        if (isset($_GET['id'])) {
            updateSensor($conn, $_GET['id'], $data);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Sensor ID is required for update']);
        }
        break;
        
    case 'DELETE':
        // Delete a sensor
        if (isset($_GET['id'])) {
            deleteSensor($conn, $_GET['id']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Sensor ID is required for deletion']);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

// Get all sensors
function getSensors($conn) {
    $stmt = $conn->prepare("SELECT id, location_name, latitude, longitude, status, battery_level, last_communication FROM sensors ORDER BY location_name");
    $stmt->execute();
    $result = $stmt->get_result();
    
    $sensors = [];
    while ($row = $result->fetch_assoc()) {
        $sensors[] = $row;
    }
    
    $stmt->close();
    echo json_encode($sensors);
}

// Get a specific sensor
function getSensor($conn, $id) {
    $stmt = $conn->prepare("SELECT id, location_name, latitude, longitude, status, battery_level, last_communication FROM sensors WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($row = $result->fetch_assoc()) {
        echo json_encode($row);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Sensor not found']);
    }
    
    $stmt->close();
}

// Create a new sensor
function createSensor($conn, $data) {
    // Validate required fields
    if (!isset($data['location_name']) || !isset($data['latitude']) || !isset($data['longitude'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required fields: location_name, latitude, longitude']);
        return;
    }
    
    // Validate numeric values
    if (!is_numeric($data['latitude']) || !is_numeric($data['longitude'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Latitude and longitude must be numeric values']);
        return;
    }
    
    // Validate status if provided
    $status = isset($data['status']) ? $data['status'] : 'active';
    $validStatuses = ['active', 'inactive'];
    if (!in_array($status, $validStatuses)) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid status. Must be active or inactive']);
        return;
    }
    
    // Validate battery level if provided
    $batteryLevel = isset($data['battery_level']) ? $data['battery_level'] : 100;
    if (!is_numeric($batteryLevel) || $batteryLevel < 0 || $batteryLevel > 100) {
        http_response_code(400);
        echo json_encode(['error' => 'Battery level must be a number between 0 and 100']);
        return;
    }
    
    // Insert new sensor
    $stmt = $conn->prepare("INSERT INTO sensors (location_name, latitude, longitude, status, battery_level) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sddsi", $data['location_name'], $data['latitude'], $data['longitude'], $status, $batteryLevel);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Sensor created successfully',
            'id' => $stmt->insert_id
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to create sensor',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

// Update a sensor
function updateSensor($conn, $id, $data) {
    // Build the update query dynamically based on provided fields
    $fields = [];
    $params = [];
    $types = '';
    
    if (isset($data['location_name'])) {
        $fields[] = 'location_name = ?';
        $params[] = $data['location_name'];
        $types .= 's';
    }
    
    if (isset($data['latitude'])) {
        if (!is_numeric($data['latitude'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Latitude must be a numeric value']);
            return;
        }
        
        $fields[] = 'latitude = ?';
        $params[] = $data['latitude'];
        $types .= 'd';
    }
    
    if (isset($data['longitude'])) {
        if (!is_numeric($data['longitude'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Longitude must be a numeric value']);
            return;
        }
        
        $fields[] = 'longitude = ?';
        $params[] = $data['longitude'];
        $types .= 'd';
    }
    
    if (isset($data['status'])) {
        $validStatuses = ['active', 'inactive'];
        if (!in_array($data['status'], $validStatuses)) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid status. Must be active or inactive']);
            return;
        }
        
        $fields[] = 'status = ?';
        $params[] = $data['status'];
        $types .= 's';
    }
    
    if (isset($data['battery_level'])) {
        if (!is_numeric($data['battery_level']) || $data['battery_level'] < 0 || $data['battery_level'] > 100) {
            http_response_code(400);
            echo json_encode(['error' => 'Battery level must be a number between 0 and 100']);
            return;
        }
        
        $fields[] = 'battery_level = ?';
        $params[] = $data['battery_level'];
        $types .= 'i';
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
    $query = "UPDATE sensors SET " . implode(', ', $fields) . " WHERE id = ?";
    
    // Prepare and execute the statement
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Sensor updated successfully'
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Sensor not found or no changes made']);
        }
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to update sensor',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

// Delete a sensor
function deleteSensor($conn, $id) {
    // Delete the sensor
    $stmt = $conn->prepare("DELETE FROM sensors WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode([
                'success' => true,
                'message' => 'Sensor deleted successfully'
            ]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Sensor not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode([
            'error' => 'Failed to delete sensor',
            'details' => $conn->error
        ]);
    }
    
    $stmt->close();
}

$conn->close();
?>