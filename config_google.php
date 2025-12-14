<?php
// Google OAuth Configuration
// 
// IMPORTANT: Replace these placeholders with your actual Google OAuth credentials
// Follow the instructions in GOOGLE_SIGN_IN_SETUP.md to get your credentials
//
// Example values:
// define('GOOGLE_CLIENT_ID', '1234567890-example.apps.googleusercontent.com');
// define('GOOGLE_CLIENT_SECRET', 'GOCSPX-ExampleSecret123');
//

// Load environment variables
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '=') !== false && strpos($line, '#') !== 0) {
            list($key, $value) = explode('=', $line, 2);
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Define constants from environment variables or use defaults
define('GOOGLE_CLIENT_ID', $_ENV['GOOGLE_CLIENT_ID'] ?? '');
define('GOOGLE_CLIENT_SECRET', $_ENV['GOOGLE_CLIENT_SECRET'] ?? '');
define('GOOGLE_REDIRECT_URI', $_ENV['GOOGLE_REDIRECT_URI'] ?? 'http://localhost/Ecosound/api/google_callback.php');
?>