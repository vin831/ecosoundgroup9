<?php
// Test script for sound logs functionality
include 'config.php';

echo "Testing Sound Logs Database Query\n";
echo "================================\n";

// Check if the sensors table exists
$tableExists = false;
$checkTableQuery = "SHOW TABLES LIKE 'sensors'";
$checkResult = $conn->query($checkTableQuery);
if ($checkResult && $checkResult->num_rows > 0) {
    $tableExists = true;
    echo "✓ Sensors table exists\n";
} else {
    echo "⚠ Sensors table does not exist (this is OK, we'll use a fallback query)\n";
}

// Test the appropriate query based on whether sensors table exists
if ($tableExists) {
    $stmt = $conn->prepare("SELECT se.*, s.location_name as sensor_location FROM sound_events se LEFT JOIN sensors s ON se.location = s.id ORDER BY se.timestamp DESC LIMIT 5");
    echo "Using query with sensors table join\n";
} else {
    $stmt = $conn->prepare("SELECT *, sensor_location as sensor_location FROM sound_events ORDER BY timestamp DESC LIMIT 5");
    echo "Using fallback query without sensors table\n";
}

// Check if prepare was successful
if ($stmt === false) {
    echo "✗ Prepare failed: " . $conn->error . "\n";
    exit(1);
} else {
    echo "✓ Query prepared successfully\n";
}

// Execute the query
if ($stmt->execute()) {
    echo "✓ Query executed successfully\n";
    $result = $stmt->get_result();
    echo "✓ Result fetched successfully\n";
    echo "Found " . $result->num_rows . " sound events\n";
    
    // Display some sample data
    if ($result->num_rows > 0) {
        echo "\nSample data:\n";
        echo "============\n";
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['id'] . " | ";
            echo "Type: " . $row['sound_type'] . " | ";
            echo "Confidence: " . round($row['confidence'] * 100, 1) . "% | ";
            echo "Location: " . ($row['sensor_location'] ?? 'Unknown') . " | ";
            echo "Timestamp: " . $row['timestamp'] . "\n";
        }
    }
    
    $stmt->close();
} else {
    echo "✗ Query execution failed: " . $stmt->error . "\n";
    $stmt->close();
    exit(1);
}

$conn->close();
echo "\n✓ All tests passed!\n";
?>