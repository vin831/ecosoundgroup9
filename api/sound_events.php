<?php
// Set headers before any output
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// Better path resolution
$baseDir = dirname(dirname(__FILE__));
$configPath = $baseDir . '/config.php';

if (file_exists($configPath)) {
    include $configPath;
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Configuration file not found']);
    exit;
}

// Check if database connection is successful
if (!isset($conn) || !$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

try {
    // Get the last 50 sound events with detailed information
    $query = "
        SELECT 
            se.id,
            se.sound_type,
            se.confidence,
            se.audio_path,
            se.sensor_location as location,
            se.timestamp
        FROM sound_events se 
        ORDER BY se.timestamp DESC 
        LIMIT 50
    ";

    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        throw new Exception('Failed to prepare statement: ' . $conn->error);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();

    $sound_events = [];
    while ($row = $result->fetch_assoc()) {
        $sound_events[] = $row;
    }
    $stmt->close();

    echo json_encode($sound_events);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

$conn->close();
?>