<?php
session_start();
include 'config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];
    
    // Validate input
    if (empty($fullname) || empty($email) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (!in_array($role, ['admin', 'forest_ranger'])) {
        $error = 'Invalid role selected. Please select either Administrator or Forest Ranger.';
    } else {
        // Check if username or email already exists
        $checkStmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        
        // Check if prepare was successful
        if ($checkStmt === false) {
            $error = 'Database error occurred. Please try again later.';
        } else {
            $checkStmt->bind_param("ss", $username, $email);
            $checkStmt->execute();
            $result = $checkStmt->get_result();
            
            if ($result->num_rows > 0) {
                $error = 'Username or email already exists.';
                $checkStmt->close();
            } else {
                $checkStmt->close();
                
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert new user
                $insertStmt = $conn->prepare("INSERT INTO users (fullname, email, username, password, role) VALUES (?, ?, ?, ?, ?)");
                
                // Check if prepare was successful
                if ($insertStmt === false) {
                    $error = 'Database error occurred. Please try again later.';
                } else {
                    $insertStmt->bind_param("sssss", $fullname, $email, $username, $hashed_password, $role);
                    
                    if ($insertStmt->execute()) {
                        $success = 'Account created successfully! You can now login.';
                    } else {
                        $error = 'Registration failed. Please try again. (' . $conn->error . ')';
                    }
                    
                    $insertStmt->close();
                }
            }
        }
        
        // Statements closed above
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - EcoSound AI Monitor</title>
    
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
            min-height: 100vh;
        }
        
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('images/denr-environment-filephoto-110322.png') no-repeat center center;
            background-size: cover;
            opacity: 0.05;
            z-index: -1;
        }
        
        .register-container {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.85);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .form-input {
            transition: all 0.3s ease;
            border-width: 2px;
        }
        
        .form-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.2);
            transform: translateY(-2px);
        }
        
        .submit-btn {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(4, 120, 87, 0.3);
        }
        
        .submit-btn:active {
            transform: translateY(-1px);
        }
        
        .logo-container {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }
        
        .logo-watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.03;
            width: 80%;
            height: auto;
            pointer-events: none;
            z-index: 0;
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
    
    <main class="container mx-auto px-4 py-8 flex-grow flex items-center justify-center">
        <div class="w-full max-w-md animate-scale-in">
            <div class="register-container rounded-2xl p-6 md:p-8 relative">
                <!-- Logo Watermark -->
                <img src="images/denr-environment-filephoto-110322.png" alt="" class="logo-watermark">
                
                <div class="relative z-10">
                    <div class="text-center mb-6">
                        <div class="logo-container bg-white p-4 rounded-xl shadow-sm inline-block">
                            <img src="images/DENR-LOGO-removebg-preview.png" alt="DENR Logo" class="h-16 mx-auto">
                        </div>
                        <h1 class="text-2xl font-bold text-gray-800 mt-4">EcoSound AI Monitor</h1>
                        <p class="text-gray-600 text-sm mt-1">Environmental Protection System</p>
                    </div>
                    
                    <div class="text-center mb-6 pb-4 border-b border-gray-100">
                        <h2 class="text-xl font-bold text-gray-800">Create Your Account</h2>
                        <p class="text-gray-600 text-sm mt-1">Join our forest protection community</p>
                    </div>
                
                <?php if ($error): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                    <p><?php echo htmlspecialchars($error); ?></p>
                </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                    <p><?php echo htmlspecialchars($success); ?></p>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="" class="space-y-5">
                    <div class="group">
                        <label for="fullname" class="block text-gray-700 font-semibold mb-2 text-sm">Full Name</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-green-600">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                            <input 
                                type="text" 
                                id="fullname" 
                                name="fullname" 
                                class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-300 text-sm" 
                                placeholder="Enter your full name"
                                value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="group">
                        <label for="email" class="block text-gray-700 font-semibold mb-2 text-sm">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-green-600">
                                <i class="fas fa-envelope text-gray-400"></i>
                            </div>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-300 text-sm" 
                                placeholder="Enter your email"
                                value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="group">
                        <label for="username" class="block text-gray-700 font-semibold mb-2 text-sm">Username</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-green-600">
                                <i class="fas fa-user-tag text-gray-400"></i>
                            </div>
                            <input 
                                type="text" 
                                id="username" 
                                name="username" 
                                class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-300 text-sm" 
                                placeholder="Choose a username"
                                value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="group">
                        <label for="role" class="block text-gray-700 font-semibold mb-2 text-sm">Role</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-green-600">
                                <i class="fas fa-user-shield text-gray-400"></i>
                            </div>
                            <select 
                                id="role" 
                                name="role" 
                                class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-300 text-sm appearance-none bg-white"
                                required
                            >
                                <option value="">Select your role</option>
                                <option value="admin" <?php echo (isset($_POST['role']) && $_POST['role'] == 'admin') ? 'selected' : ''; ?>>Administrator</option>
                                <option value="forest_ranger" <?php echo (isset($_POST['role']) && $_POST['role'] == 'forest_ranger') ? 'selected' : ''; ?>>Forest Ranger</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i class="fas fa-chevron-down text-gray-400"></i>
                            </div>
                        </div>
                    </div>
                    
                    <div class="group">
                        <label for="password" class="block text-gray-700 font-semibold mb-2 text-sm">Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-green-600">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-300 text-sm" 
                                placeholder="Create a password"
                                required
                            >
                        </div>
                        <p class="text-xs text-gray-500 mt-1">Must be at least 6 characters long</p>
                    </div>
                    
                    <div class="group">
                        <label for="confirm_password" class="block text-gray-700 font-semibold mb-2 text-sm">Confirm Password</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-green-600">
                                <i class="fas fa-lock text-gray-400"></i>
                            </div>
                            <input 
                                type="password" 
                                id="confirm_password" 
                                name="confirm_password" 
                                class="form-input w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition duration-300 text-sm" 
                                placeholder="Confirm your password"
                                required
                            >
                        </div>
                    </div>
                    
                    <button 
                        type="submit" 
                        class="submit-btn w-full text-white font-bold py-3 px-4 rounded-lg transition duration-300 shadow-md hover:shadow-lg"
                    >
                        <i class="fas fa-user-plus mr-2"></i>Create Account
                    </button>
                </form>
                
                <div class="mt-6 text-center">
                    <p class="text-gray-600">
                        Already have an account? 
                        <a href="login.php" class="font-medium text-green-600 hover:text-green-500">
                            Sign in
                        </a>
                    </p>
                </div>
                
                <div class="mt-4 text-center">
                    <a href="index.php" class="inline-flex items-center text-gray-600 hover:text-green-600 text-sm transition-colors duration-300">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Back to Home
                    </a>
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
</body>
</html>