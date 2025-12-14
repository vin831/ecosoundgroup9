<?php
// API endpoint for saving sound events from audio detection monitoring
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Attempt to include config and handle connection errors gracefully
try {
    include '../config.php';
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Database configuration error',
        'details' => $e->getMessage()
    ]);
    exit;
}

// Check if database connection was successful
if (!isset($conn) || !$conn) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Database connection failed',
        'details' => 'Could not connect to database'
    ]);
    exit;
}

// Get the raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate required fields
if (!isset($data['sound_type']) || !isset($data['confidence'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields: sound_type, confidence']);
    exit;
}

$soundType = $data['sound_type'];
$confidence = floatval($data['confidence']);
$timestamp = isset($data['timestamp']) ? $data['timestamp'] : date('Y-m-d H:i:s');
$location = isset($data['location']) ? $data['location'] : 'Default Location';
$probabilities = isset($data['probabilities']) ? $data['probabilities'] : null;

// Insert into database - corrected column names to match schema
try {
    $stmt = $conn->prepare("INSERT INTO sound_events (sound_type, confidence, timestamp, sensor_location) VALUES (?, ?, ?, ?)");
    if (!$stmt) {
        throw new Exception("Failed to prepare statement: " . $conn->error);
    }
    
    $stmt->bind_param("ssss", $soundType, $confidence, $timestamp, $location);

    if ($stmt->execute()) {
        $eventId = $stmt->insert_id;
        
        // Save detailed probabilities if provided
        if ($probabilities && is_array($probabilities)) {
            $detailStmt = $conn->prepare("INSERT INTO detection_details (event_id, sound_class, probability) VALUES (?, ?, ?)");
            if ($detailStmt) {
                foreach ($probabilities as $soundClass => $probability) {
                    $detailStmt->bind_param("isd", $eventId, $soundClass, $probability);
                    $detailStmt->execute();
                }
                $detailStmt->close();
            }
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Sound event saved successfully',
            'id' => $eventId
        ]);
    } else {
        throw new Exception("Failed to execute statement: " . $conn->error);
    }
    
    $stmt->close();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Failed to save sound event',
        'details' => $e->getMessage()
    ]);
}

$conn->close();
?>