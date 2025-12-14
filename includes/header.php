<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoSound AI Monitor</title>
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Local Tailwind CSS -->
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
    
    <!-- Enhanced UI Styles -->
    <link rel="stylesheet" href="assets/css/animations.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="assets/css/enhanced-ui.css?v=<?php echo time(); ?>">
    
    <!-- Chart.js for graphs -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/main.js?v=<?php echo time(); ?>" defer></script>
    <script src="assets/js/ui-enhancements.js?v=<?php echo time(); ?>" defer></script>
</head>
<body class="flex flex-col min-h-screen" style="background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://i0.wp.com/palawan-news.com/wp-content/uploads/2020/07/denr-logo-0716.jpg?w=720&ssl=1') no-repeat center center fixed; background-size: cover;">
    <!-- Navigation Bar -->
    <nav class="bg-green-800 text-white shadow-lg sticky top-0 z-50 transition-all duration-300">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold flex items-center hover-scale transition-all duration-300">
                <img src="images/DENR-LOGO-removebg-preview.png" alt="DENR Logo" class="h-10 mr-3 transition-transform duration-300 hover:rotate-12">
                <div>
                    <div class="text-xl md:text-2xl">EcoSound AI Monitor</div>
                    <div class="text-xs text-green-200 hidden md:block">Environmental Protection System</div>
                </div>
            </a>
            
            <div class="flex items-center space-x-2 md:space-x-4">
                <a href="about.php" class="hover:bg-green-700 px-3 py-2 rounded-lg transition-all duration-300 hidden md:block">
                    <i class="fas fa-info-circle mr-1"></i> About
                </a>
                <a href="faq.php" class="hover:bg-green-700 px-3 py-2 rounded-lg transition-all duration-300 hidden md:block">
                    <i class="fas fa-question-circle mr-1"></i> FAQ
                </a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="hidden md:inline bg-green-700 px-3 py-2 rounded-lg">
                        <i class="fas fa-user mr-1"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </span>
                    <a href="dashboard.php" class="btn-enhanced hover:bg-green-700 px-4 py-2 rounded-lg transition-all duration-300">
                        <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                    </a>
                    <a href="logout.php" class="btn-enhanced bg-red-600 hover:bg-red-700 px-4 py-2 rounded-lg transition-all duration-300">
                        <i class="fas fa-sign-out-alt mr-1"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="btn-enhanced hover:bg-green-700 px-4 py-2 rounded-lg transition-all duration-300">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login
                    </a>
                    <a href="register.php" class="btn-enhanced bg-green-600 hover:bg-green-500 px-4 py-2 rounded-lg transition-all duration-300 shadow-lg">
                        <i class="fas fa-user-plus mr-1"></i> Register
                    </a>
                <?php endif; ?>
                <a href="contact.php" class="btn-enhanced hover:bg-green-700 px-3 py-2 rounded-lg transition-all duration-300">
                    <i class="fas fa-envelope"></i>
                    <span class="hidden md:inline ml-1">Contact</span>
                </a>
            </div>
        </div>
    </nav>
    
    <main class="container mx-auto px-4 py-8 flex-grow">