<?php
// API endpoint for chainsaw detection
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include '../config.php';

// Simulate processing delay
sleep(1);

// Get the raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// In a real implementation, you would:
// 1. Receive audio chunk data
// 2. Process with AI model specifically trained for chainsaw detection
// 3. Return detection results

// Simulate different detection results with emphasis on illegal activity sounds
$detectionResults = [
    ['sound_detected' => 'Chainsaw', 'confidence' => round(mt_rand(60, 70) / 100, 2)],
    ['sound_detected' => 'Gunshot', 'confidence' => round(mt_rand(60, 70) / 100, 2)],
    ['sound_detected' => 'Explosion', 'confidence' => round(mt_rand(60, 70) / 100, 2)],
    ['sound_detected' => 'Heavy Machinery', 'confidence' => round(mt_rand(60, 70) / 100, 2)],
    ['sound_detected' => 'Abnormal Bird Call', 'confidence' => round(mt_rand(60, 70) / 100, 2)]
];

// 15% chance of no detection
if (mt_rand(1, 100) <= 15) {
    $response = [
        'sound_detected' => 'None',
        'confidence' => 0,
        'timestamp' => date('Y-m-d H:i:s'),
        'message' => 'No illegal activity sound detected.',
        'severity' => 'low',
        'alert_required' => false
    ];
} else {
    // Select a random sound type (with higher probability for chainsaw)
    $result = $detectionResults[array_rand($detectionResults)];
    
    // Create proper messaging based on sound type
    $message = "No illegal activity sound detected.";
    
    if ($result['sound_detected'] == "Chainsaw") {
        $message = "Chainsaw detected – possible illegal logging.";
    } elseif ($result['sound_detected'] == "Gunshot") {
        $message = "Gunshots detected – possible illegal hunting.";
    } elseif ($result['sound_detected'] == "Explosion") {
        $message = "Explosion/Blasting sounds detected – possible illegal mining.";
    } elseif ($result['sound_detected'] == "Heavy Machinery") {
        $message = "Heavy machinery detected – possible illegal activity.";
    } elseif ($result['sound_detected'] == "Abnormal Bird Call") {
        $message = "Unusual Wildlife Behavior Detected – possible environmental disturbance.";
    }
    
    $response = [
        'sound_detected' => $result['sound_detected'],
        'confidence' => $result['confidence'],
        'timestamp' => date('Y-m-d H:i:s'),
        'severity' => getSeverity($result['sound_detected']),
        'alert_required' => shouldTriggerAlert($result['sound_detected'], $result['confidence']),
        'message' => $message
    ];
    
    // Log to database if it's a significant detection
    if ($response['alert_required'] || $result['confidence'] >= 0.8) {
        logDetectionToDatabase($conn, $result['sound_detected'], $result['confidence']);
    }
}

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

// Function to determine if an alert should be triggered
function shouldTriggerAlert($soundType, $confidence) {
    // Trigger alert for high-risk sounds with confidence >= 0.6
    if (in_array($soundType, ['Chainsaw', 'Explosion', 'Gunshot']) && $confidence >= 0.6) {
        return true;
    }
    
    // Trigger alert for medium-risk sounds with confidence >= 0.6
    if (in_array($soundType, ['Heavy Machinery']) && $confidence >= 0.6) {
        return true;
    }
    
    return false;
}

// Function to log detection to database
function logDetectionToDatabase($conn, $soundType, $confidence) {
    $stmt = $conn->prepare("INSERT INTO sound_events (sound_type, confidence, timestamp) VALUES (?, ?, NOW())");
    $stmt->bind_param("sd", $soundType, $confidence);
    
    if ($stmt->execute()) {
        // Successfully logged
        error_log("Logged detection: $soundType ($confidence)");
    } else {
        error_log("Failed to log detection: " . $conn->error);
    }
    
    $stmt->close();
}

echo json_encode($response);
?>