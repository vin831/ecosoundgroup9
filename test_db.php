<?php
include 'config.php';

// Test database connection
echo "Database connection test:\n";

// Check if sound_events table exists
$result = $conn->query("SHOW TABLES LIKE 'sound_events'");
if ($result && $result->num_rows > 0) {
    echo "✓ sound_events table exists\n";
} else {
    echo "✗ sound_events table does not exist\n";
}

// Check if detection_details table exists
$result = $conn->query("SHOW TABLES LIKE 'detection_details'");
if ($result && $result->num_rows > 0) {
    echo "✓ detection_details table exists\n";
} else {
    echo "✗ detection_details table does not exist\n";
}

// Try to insert a test record
$stmt = $conn->prepare("INSERT INTO sound_events (sound_type, confidence, timestamp, sensor_location) VALUES (?, ?, ?, ?)");
if ($stmt) {
    $soundType = "Test";
    $confidence = 0.95;
    $timestamp = date('Y-m-d H:i:s');
    $location = "Test Location";
    
    $stmt->bind_param("ssss", $soundType, $confidence, $timestamp, $location);
    if ($stmt->execute()) {
        echo "✓ Successfully inserted test record\n";
        // Delete the test record
        $conn->query("DELETE FROM sound_events WHERE sound_type = 'Test'");
        echo "✓ Cleaned up test record\n";
    } else {
        echo "✗ Failed to insert test record: " . $conn->error . "\n";
    }
    $stmt->close();
} else {
    echo "✗ Failed to prepare statement: " . $conn->error . "\n";
}

$conn->close();
?>