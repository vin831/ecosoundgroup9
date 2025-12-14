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

if (!isset($conn) || !$conn) {
    http_response_code(500);
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

try {
    // Get counts for different event types
    $response = [];

    // Count high risk events (Chainsaw, Explosion, Gunshot)
    $highRiskStmt = $conn->prepare("SELECT COUNT(*) as count FROM sound_events WHERE sound_type IN ('Chainsaw', 'Explosion', 'Gunshot')");
    
    if (!$highRiskStmt) {
        throw new Exception('Failed to prepare high risk statement: ' . $conn->error);
    }
    
    $highRiskStmt->execute();
    $highRiskResult = $highRiskStmt->get_result();
    $response['high_risk'] = $highRiskResult->fetch_assoc()['count'];
    $highRiskStmt->close();

    // Count medium risk events (Heavy Machinery)
    $mediumRiskStmt = $conn->prepare("SELECT COUNT(*) as count FROM sound_events WHERE sound_type IN ('Heavy Machinery')");
    
    if (!$mediumRiskStmt) {
        throw new Exception('Failed to prepare medium risk statement: ' . $conn->error);
    }
    
    $mediumRiskStmt->execute();
    $mediumRiskResult = $mediumRiskStmt->get_result();
    $response['medium_risk'] = $mediumRiskResult->fetch_assoc()['count'];
    $mediumRiskStmt->close();

    // Count wildlife alert events (Abnormal Bird Call)
    $wildlifeStmt = $conn->prepare("SELECT COUNT(*) as count FROM sound_events WHERE sound_type IN ('Abnormal Bird Call')");
    
    if (!$wildlifeStmt) {
        throw new Exception('Failed to prepare wildlife statement: ' . $conn->error);
    }
    
    $wildlifeStmt->execute();
    $wildlifeResult = $wildlifeStmt->get_result();
    $response['wildlife_alert'] = $wildlifeResult->fetch_assoc()['count'];
    $wildlifeStmt->close();

    echo json_encode($response);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

$conn->close();
?>