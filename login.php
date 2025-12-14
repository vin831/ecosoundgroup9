<?php
session_start();
include 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

// Check for Google error
if (isset($_GET['google_error'])) {
    $error = 'Google Sign-In is not supported with that method. Please use the Google button.';
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Validate input
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        // Check database connection
        if (!$conn) {
            $error = 'Database connection failed. Please try again later.';
        } else {
            // Prepare statement to prevent SQL injection
            $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
            
            if ($stmt === false) {
                $error = 'Database error: ' . $conn->error;
            } else {
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows == 1) {
                    $user = $result->fetch_assoc();
                    
                    // Verify password
                    if (password_verify($password, $user['password'])) {
                        // Set session variables
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['role'] = $user['role'];
                        
                        // Redirect to dashboard
                        header('Location: dashboard.php');
                        exit;
                    } else {
                        $error = 'Invalid username or password.';
                    }
                } else {
                    $error = 'Invalid username or password.';
                }
                
                $stmt->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EcoSound AI Monitor</title>
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Local Tailwind CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Enhanced UI Styles -->
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/enhanced-ui.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #059669 100%);
            position: relative;
            overflow-x: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') no-repeat center center;
            background-size: cover;
            opacity: 0.1;
            z-index: -1;
        }
        
        .login-card {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>
<body class="flex flex-col min-h-screen">
    <!-- Navigation Bar -->
    <nav class="bg-white bg-opacity-10 backdrop-blur-md text-white shadow-lg animate-fade-in-down">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="text-xl md:text-2xl font-bold flex items-center hover-scale transition-all duration-300">
                <i class="fas fa-leaf mr-2 text-green-300"></i>
                <span class="hidden md:inline">EcoSound AI Monitor</span>
                <span class="md:hidden">EcoSound</span>
            </a>
            
            <div class="flex items-center space-x-2 md:space-x-4">
                <a href="about.php" class="hover:bg-white hover:bg-opacity-20 px-3 py-2 rounded-lg transition-all duration-300 hidden md:block">
                    <i class="fas fa-info-circle mr-1"></i> About
                </a>
                <a href="faq.php" class="hover:bg-white hover:bg-opacity-20 px-3 py-2 rounded-lg transition-all duration-300 hidden md:block">
                    <i class="fas fa-question-circle mr-1"></i> FAQ
                </a>
                <a href="contact.php" class="hover:bg-white hover:bg-opacity-20 px-3 py-2 rounded-lg transition-all duration-300">
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
        </div>
    </nav>
    
    <main class="container mx-auto px-4 py-6 md:py-8 flex-grow flex items-center justify-center">
        <div class="w-full max-w-md animate-scale-in">
            <div class="login-card rounded-2xl p-6 md:p-8">
                <!-- Logo -->
               
                
                <!-- Header -->
                <div class="text-center mb-6 animate-fade-in-up stagger-1">
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2">
                        <i class="fas fa-lock text-green-600 mr-2"></i>Welcome Back!
                    </h2>
                    <p class="text-gray-600 text-sm md:text-base">Sign in to your EcoSound account</p>
                </div>
                
                <?php if ($error): ?>
                <div class="alert-modern alert-danger mb-4 animate-fade-in text-sm" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="animate-fade-in-up stagger-2">
                    <div class="mb-4">
                        <label for="username" class="block text-gray-700 font-semibold mb-2 text-sm">
                            <i class="fas fa-user mr-1 text-green-600"></i>Username
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-sm"></i>
                            </div>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                class="input-modern w-full pl-10 pr-4 py-3 text-sm" 
                                placeholder="Enter your username"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password" class="block text-gray-700 font-semibold mb-2 text-sm">
                            <i class="fas fa-lock mr-1 text-green-600"></i>Password
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-key text-gray-400 text-sm"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="input-modern w-full pl-10 pr-4 py-3 text-sm" 
                                placeholder="Enter your password"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-5 gap-2 sm:gap-0">
                        <div class="flex items-center">
                            <input 
                                id="remember" 
                                type="checkbox" 
                                class="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded transition-all duration-300"
                            >
                            <label for="remember" class="ml-2 block text-xs text-gray-700 cursor-pointer">
                                Remember me
                            </label>
                        </div>
                        
                        <div class="text-xs">
                            <a href="#" class="font-medium text-green-600 hover:text-green-700 transition-colors duration-300 hover:underline">
                                Forgot password?
                            </a>
                        </div>
                    </div>
                    
                    <button 
                        type="submit" 
                        class="btn-modern btn-primary-modern w-full py-3 text-base ripple"
                    >
                        <i class="fas fa-sign-in-alt mr-2"></i>Sign In
                    </button>
                </form>
                
                <div class="mt-5 text-center animate-fade-in-up stagger-3">
                    <p class="text-gray-600 text-sm">
                        Don't have an account? 
                        <a href="register.php" class="font-semibold text-green-600 hover:text-green-700 transition-colors duration-300 hover:underline">
                            Register now
                        </a>
                    </p>
                </div>
                
                <div class="mt-4 text-center">
                    <a href="index.php" class="inline-flex items-center text-gray-600 hover:text-green-600 text-sm transition-colors duration-300">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Back to Home
                    </a>
                </div>
                
                <!-- Google Sign-In Button -->
                <div class="mt-6 animate-fade-in-up stagger-4">
                    <div class="relative">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-300"></div>
                        </div>
                        <div class="relative flex justify-center text-xs">
                            <span class="px-3 bg-white text-gray-500">
                                Or continue with
                            </span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button id="googleSignInBtn" class="btn-modern w-full flex items-center justify-center px-4 py-2.5 border-2 border-gray-300 rounded-lg font-medium text-gray-700 bg-white hover:bg-gray-50 hover:border-green-500 transition-all duration-300 text-sm">
                            <i class="fab fa-google text-red-500 mr-2"></i>
                            <span class="hidden sm:inline">Continue with Google</span>
                            <span class="sm:hidden">Google Sign In</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="text-center text-gray-400">
                <p>&copy; 2023 EcoSound AI Monitor. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <!-- Enhanced UI JavaScript -->
    <script src="assets/js/ui-enhancements.js"></script>
    
    <!-- Google Platform Library -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    
    <!-- Google Sign-In Script -->
    <script>
        // Check if Google Client ID is properly configured
        function isGoogleConfigured() {
            const clientId = "<?php echo GOOGLE_CLIENT_ID; ?>";
            return clientId && clientId !== "YOUR_GOOGLE_CLIENT_ID.apps.googleusercontent.com";
        }
        
        // Initialize Google Sign-In
        window.onload = function() {
            // Only initialize Google Sign-In if properly configured
            if (isGoogleConfigured()) {
                google.accounts.id.initialize({
                    client_id: "<?php echo GOOGLE_CLIENT_ID; ?>",
                    callback: handleCredentialResponse
                });
                
                google.accounts.id.renderButton(
                    document.getElementById("googleSignInBtn"),
                    { theme: "outline", size: "large", width: document.getElementById("googleSignInBtn").offsetWidth }
                );
            } else {
                // Hide Google Sign-In button if not configured
                const googleBtn = document.getElementById("googleSignInBtn");
                if (googleBtn) {
                    googleBtn.style.display = "none";
                    // Show a message that Google Sign-In is not configured
                    const container = googleBtn.parentElement;
                    if (container) {
                        const message = document.createElement("p");
                        message.className = "text-sm text-gray-500 mt-2";
                        message.textContent = "Google Sign-In is not available.";
                        container.appendChild(message);
                    }
                }
            }
        };
        
        // Handle Google Sign-In response
        function handleCredentialResponse(response) {
            // Send the credential to your backend for verification
            fetch('/Ecosound/api/google_login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ credential: response.credential })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                const contentType = response.headers.get('content-type');
                if (!contentType || !contentType.includes('application/json')) {
                    throw new Error('Response is not JSON: ' + contentType);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    // Redirect based on user role
                    const redirectUrl = data.redirect || 'dashboard.php';
                    window.location.href = redirectUrl;
                } else {
                    // Display error message
                    alert('Google sign-in failed: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred during Google sign-in.');
            });
        }
    </script>
</body>
</html>