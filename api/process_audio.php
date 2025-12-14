<?php
// API endpoint for processing audio chunks in real-time
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include '../config.php';

// Simulate processing delay
sleep(1);

// Get the raw POST data
$input = file_get_contents('php://input');

// In a real implementation, you would:
// 1. Receive audio chunk data
// 2. Process with AI model
// 3. Return detection results

// Function to determine severity level
function getSeverity($soundType) {
    $highRisk = ['Chainsaw', 'Explosion', 'Gunshot'];
    $mediumRisk = ['Heavy Machinery'];
    
    if (in_array($soundType, $highRisk)) {
        return 'high';
    } elseif (in_array($soundType, $mediumRisk)) {
        return 'medium';
    } else {
        return 'low';
    }
}

// Function to get message for sound type
function getMessageForSound($soundType) {
    switch($soundType) {
        case 'Chainsaw':
            return 'Chainsaw detected – possible illegal logging.';
        case 'Gunshot':
            return 'Gunshots detected – possible illegal hunting.';
        case 'Explosion':
            return 'Explosion/Blasting sounds detected – possible illegal mining.';
        case 'Heavy Machinery':
            return 'Heavy machinery detected – possible illegal activity.';
        case 'Abnormal Bird Call':
            return 'Unusual Wildlife Behavior Detected – possible environmental disturbance.';
        case 'Silence':
            return 'No sound detected.';
        default:
            return 'No illegal activity sound detected.';
    }
}

// Simulate different detection results
$soundTypes = [
    ['sound_detected' => 'Chainsaw', 'confidence' => round(mt_rand(85, 98) / 100, 2)],
    ['sound_detected' => 'Gunshot', 'confidence' => round(mt_rand(85, 98) / 100, 2)],
    ['sound_detected' => 'Explosion', 'confidence' => round(mt_rand(85, 98) / 100, 2)],
    ['sound_detected' => 'Heavy Machinery', 'confidence' => round(mt_rand(80, 95) / 100, 2)],
    ['sound_detected' => 'Abnormal Bird Call', 'confidence' => round(mt_rand(75, 90) / 100, 2)],
    ['sound_detected' => 'Silence', 'confidence' => round(mt_rand(90, 99) / 100, 2)]
];

// 20% chance of no detection
if (mt_rand(1, 100) <= 20) {
    $response = [
        'sound_detected' => 'None',
        'confidence' => 0,
        'timestamp' => date('Y-m-d H:i:s'),
        'message' => 'No significant sound detected'
    ];
} else {
    // Select a random sound type
    $result = $soundTypes[array_rand($soundTypes)];
    
    // Save to database if confidence is above threshold
    if ($result['confidence'] >= 0.6) {  // Save detections with 60%+ confidence
        $stmt = $conn->prepare("INSERT INTO sound_events (sound_type, confidence, timestamp, sensor_location) VALUES (?, ?, NOW(), ?)");
        $location = 'Default Location';
        $stmt->bind_param("sds", $result['sound_detected'], $result['confidence'], $location);
        $stmt->execute();
        $stmt->close();
    }
    
    $response = [
        'sound' => $result['sound_detected'],
        'confidence' => $result['confidence'],
        'timestamp' => date('Y-m-d H:i:s'),
        'severity' => getSeverity($result['sound_detected']),
        'message' => getMessageForSound($result['sound_detected'])
    ];
}

echo json_encode($response);
?>