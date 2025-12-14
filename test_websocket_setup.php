<?php
// Test WebSocket Server Setup
echo "WebSocket Server Setup Test\n";
echo "==========================\n";

// Check if required Python packages are installed
echo "Checking Python dependencies...\n";

// We'll use a simple approach to check if Python is available
exec('python --version 2>&1', $pythonOutput, $pythonReturn);
if ($pythonReturn === 0) {
    echo "✓ Python is available: " . implode(' ', $pythonOutput) . "\n";
} else {
    echo "✗ Python is not available or not in PATH\n";
    exit(1);
}

// Check if required files exist
$requiredFiles = [
    'ai_model/websocket_server.py',
    'start_websocket_server.bat',
    'WEBSOCKET_SERVER_SETUP.md'
];

echo "\nChecking required files...\n";
$allFilesExist = true;
foreach ($requiredFiles as $file) {
    if (file_exists($file)) {
        echo "✓ {$file} exists\n";
    } else {
        echo "✗ {$file} does not exist\n";
        $allFilesExist = false;
    }
}

if ($allFilesExist) {
    echo "\n✓ All WebSocket server files are in place\n";
} else {
    echo "\n✗ Some WebSocket server files are missing\n";
    exit(1);
}

// Check if the port configuration is correct
$websocketFile = 'ai_model/websocket_server.py';
if (file_exists($websocketFile)) {
    $content = file_get_contents($websocketFile);
    if (strpos($content, 'port = 8765') !== false) {
        echo "✓ WebSocket server is configured to use port 8765 (matches frontend expectation)\n";
    } else {
        echo "⚠ WebSocket server port configuration may not match frontend expectation\n";
        // Try to find the port number
        if (preg_match('/port = (\d+)/', $content, $matches)) {
            echo "  Current port configuration: {$matches[1]}\n";
        }
    }
} else {
    echo "✗ Could not check WebSocket server port configuration\n";
}

echo "\nSetup Verification\n";
echo "=================\n";
echo "To test the WebSocket server:\n";
echo "1. Run start_websocket_server.bat or execute 'python ai_model/websocket_server.py'\n";
echo "2. Open your browser and navigate to the Enhanced Monitoring tab\n";
echo "3. Click 'Start Monitoring' and check for a green connection status\n";

echo "\nTest completed.\n";
?>