<?php
/**
 * Setup Verification Script
 * 
 * This script checks if all required components are properly set up.
 */

echo "EcoSound AI Monitor - Setup Verification\n";
echo str_repeat("=", 40) . "\n\n";

// Check PHP version
echo "PHP Version Check:\n";
$php_version = phpversion();
if (version_compare($php_version, '7.0.0') >= 0) {
    echo "  ✓ PHP $php_version - OK\n";
} else {
    echo "  ✗ PHP $php_version - Upgrade required (minimum 7.0.0)\n";
}

// Check required extensions
echo "\nRequired Extensions:\n";
$extensions = ['mysqli', 'json', 'session', 'pdo'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "  ✓ $ext - Loaded\n";
    } else {
        echo "  ✗ $ext - Not loaded\n";
    }
}

// Check file permissions
echo "\nFile Permissions:\n";
$required_files = [
    'config.php',
    'database.sql',
    'includes/header.php',
    'includes/footer.php'
];

foreach ($required_files as $file) {
    if (file_exists($file)) {
        echo "  ✓ $file - Found\n";
    } else {
        echo "  ✗ $file - Missing\n";
    }
}

// Check directory structure
echo "\nDirectory Structure:\n";
$directories = ['api', 'assets', 'includes', 'views', 'ai_model'];
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        echo "  ✓ $dir - Exists\n";
    } else {
        echo "  ✗ $dir - Missing\n";
    }
}

// Check database connection
echo "\nDatabase Connection:\n";
include 'config.php';

if ($conn) {
    echo "  ✓ Database connection - Successful\n";
    
    // Check if tables exist
    $tables = ['users', 'sound_events', 'sensors', 'alerts'];
    echo "  Checking tables:\n";
    
    foreach ($tables as $table) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        if ($result && $result->num_rows > 0) {
            echo "    ✓ $table - Exists\n";
        } else {
            echo "    ✗ $table - Missing\n";
        }
    }
    
    $conn->close();
} else {
    echo "  ✗ Database connection - Failed\n";
}

echo "\n" . str_repeat("=", 40) . "\n";
echo "Setup verification complete.\n";
?>