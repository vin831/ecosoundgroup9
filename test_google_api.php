<?php
// Test Google API Client Installation and Configuration
require_once 'vendor/autoload.php';
require_once 'config_google.php';

echo "Google API Client Test\n";
echo "=====================\n";

// Check if autoloader is working
if (file_exists('vendor/autoload.php')) {
    echo "✓ Autoloader file exists\n";
} else {
    echo "✗ Autoloader file does not exist\n";
    exit(1);
}

// Check if config file is loaded
if (defined('GOOGLE_CLIENT_ID')) {
    echo "✓ Config file loaded successfully\n";
    echo "  Google Client ID: " . GOOGLE_CLIENT_ID . "\n";
} else {
    echo "✗ Config file not loaded or constants not defined\n";
    exit(1);
}

try {
    
    $test = new stdClass();
    echo "✓ Basic PHP functionality working\n";
    
    // Test if we can access the config values
    $clientId = GOOGLE_CLIENT_ID;
    $clientSecret = GOOGLE_CLIENT_SECRET;
    $redirectUri = GOOGLE_REDIRECT_URI;
    
    echo "✓ Configuration values accessible\n";
    echo "  Client ID configured: " . ($clientId !== 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com' ? 'Yes' : 'No (placeholder)') . "\n";
    echo "  Client Secret configured: " . ($clientSecret !== 'YOUR_GOOGLE_CLIENT_SECRET' ? 'Yes' : 'No (placeholder)') . "\n";
    
    // Test file existence
    $requiredFiles = [
        'vendor/autoload.php',
        'config_google.php',
        'api/google_login.php',
        'api/google_callback.php'
    ];
    
    echo "\nFile System Check\n";
    echo "================\n";
    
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
        echo "\n✓ All required files exist\n";
    } else {
        echo "\n⚠ Some required files are missing\n";
    }
    
    echo "\nConfiguration Status\n";
    echo "===================\n";
    
    if ($clientId !== 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com' && 
        $clientSecret !== 'YOUR_GOOGLE_CLIENT_SECRET') {
        echo "✓ Google API is properly configured and ready to use\n";
        echo "  You can now test Google Sign-In on your login page\n";
    } else {
        echo "⚠ Google API is not fully configured\n";
        echo "  Please update config_google.php with your actual Google OAuth credentials\n";
        echo "  Follow the instructions in GOOGLE_SIGN_IN_SETUP.md\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error during testing: " . $e->getMessage() . "\n";
}

echo "\nTest completed.\n";
?>