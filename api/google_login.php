<?php
// Google OAuth Login Endpoint
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

include '../config.php';
include '../config_google.php';

// Get the raw POST data
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Validate required fields
if (!isset($data['credential'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Missing required credential']);
    exit;
}

$credential = $data['credential'];

// Check if Google Client ID is properly configured
if (GOOGLE_CLIENT_ID === 'YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com') {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Google Sign-In is not properly configured. Please contact the administrator.'
    ]);
    exit;
}

try {
    // Verify the Google ID token using Google's tokeninfo endpoint
    $payload = verifyGoogleIdTokenWithGoogle($credential, GOOGLE_CLIENT_ID);
    
    if ($payload) {
        $googleId = $payload['sub'];
        $email = $payload['email'];
        $name = $payload['name'] ?? '';
        $picture = $payload['picture'] ?? '';
        
        // Check if user already exists in our database
        $stmt = $conn->prepare("SELECT id, username, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // User exists, log them in
            $user = $result->fetch_assoc();
            
            // Start session and set user data
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['google_authenticated'] = true;
            
            // Determine redirect URL based on user role
            $redirectUrl = 'dashboard.php';
            if ($user['role'] === 'forest_ranger') {
                $redirectUrl = 'dashboard.php';
            } elseif ($user['role'] === 'admin') {
                $redirectUrl = 'dashboard.php';
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Login successful',
                'redirect' => $redirectUrl,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'role' => $user['role']
                ]
            ]);
        } else {
            // User doesn't exist, create a new account
            // Generate a unique username based on email
            $username = generateUniqueUsername($email, $conn);
            
            // Set default role - using forest_ranger as default for new Google sign-ups
            $role = 'forest_ranger';
            
            // Since Google accounts don't have passwords, we'll set a random one
            $randomPassword = bin2hex(random_bytes(16));
            $hashedPassword = password_hash($randomPassword, PASSWORD_DEFAULT);
            
            // Insert new user
            $insertStmt = $conn->prepare("INSERT INTO users (fullname, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
            $insertStmt->bind_param("sssss", $name, $email, $username, $hashedPassword, $role);
            
            if ($insertStmt->execute()) {
                $userId = $conn->insert_id;
                
                // Start session and set user data
                session_start();
                $_SESSION['user_id'] = $userId;
                $_SESSION['username'] = $username;
                $_SESSION['role'] = $role;
                $_SESSION['google_authenticated'] = true;
                
                // Determine redirect URL based on user role
                $redirectUrl = 'dashboard.php';
                if ($role === 'forest_ranger') {
                    $redirectUrl = 'dashboard.php';
                } elseif ($role === 'admin') {
                    $redirectUrl = 'dashboard.php';
                }
                
                echo json_encode([
                    'success' => true,
                    'message' => 'Account created and login successful',
                    'redirect' => $redirectUrl,
                    'user' => [
                        'id' => $userId,
                        'username' => $username,
                        'role' => $role
                    ]
                ]);
            } else {
                http_response_code(500);
                echo json_encode([
                    'success' => false,
                    'message' => 'Failed to create account'
                ]);
            }
            
            $insertStmt->close();
        }
        
        $stmt->close();
    } else {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Invalid Google credential'
        ]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Authentication error: ' . $e->getMessage()
    ]);
}

$conn->close();

/**
 * Verify Google ID Token using Google's tokeninfo endpoint
 */
function verifyGoogleIdTokenWithGoogle($idToken, $clientId) {
    // Call Google's tokeninfo endpoint
    $url = 'https://oauth2.googleapis.com/tokeninfo?id_token=' . $idToken;
    
    // Use cURL to make the request
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode !== 200) {
        return false;
    }
    
    $payload = json_decode($response, true);
    
    // Verify the audience (client ID)
    if (!isset($payload['aud']) || $payload['aud'] !== $clientId) {
        return false;
    }
    
    // Verify expiration
    if (!isset($payload['exp']) || $payload['exp'] < time()) {
        return false;
    }
    
    // Verify email is present
    if (!isset($payload['email'])) {
        return false;
    }
    
    return $payload;
}

/**
 * Generate a unique username based on email
 */
function generateUniqueUsername($email, $conn) {
    // Extract the part before @ from email
    $baseUsername = substr($email, 0, strpos($email, '@'));
    
    // Remove non-alphanumeric characters
    $baseUsername = preg_replace('/[^a-zA-Z0-9]/', '', $baseUsername);
    
    // Ensure it's not too long
    if (strlen($baseUsername) > 20) {
        $baseUsername = substr($baseUsername, 0, 20);
    }
    
    // Check if this username already exists
    $username = $baseUsername;
    $counter = 1;
    
    do {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        
        if ($exists) {
            // Append a number to make it unique
            $username = $baseUsername . $counter;
            $counter++;
        }
    } while ($exists);
    
    return $username;
}
?>