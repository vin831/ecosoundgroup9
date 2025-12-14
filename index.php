<?php
session_start();
include 'config.php';

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoSound AI Monitor - Advanced Environmental Sound Detection</title>
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    <!-- Google Fonts - Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Local Tailwind CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Enhanced UI Styles -->
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/enhanced-ui.css">
    <style>
        /* Hero Background */
        .hero-bg {
            background: linear-gradient(rgba(5, 46, 22, 0.9), rgba(5, 46, 22, 0.95)), 
                        url('https://images.unsplash.com/photo-1542273917363-3b1817f69a2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') 
                        no-repeat center center;
            background-size: cover;
            background-attachment: fixed;
        }
        
        /* Glass effect for stat cards on hero */
        .stat-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="flex flex-col min-h-screen bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50 transition-all duration-300 animate-fade-in-down">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="index.php" class="flex items-center space-x-3 hover-scale transition-all duration-300">
                <img src="images/DENR-LOGO-removebg-preview.png" alt="DENR Logo" class="h-12 w-auto transition-transform duration-300 hover:rotate-12">
                <div>
                    <div class="text-2xl font-bold text-green-800">EcoSound AI Monitor</div>
                    <div class="text-sm text-green-600 hidden md:block">Environmental Protection System</div>
                </div>
            </a>
            
            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-4">
                <a href="about.php" class="text-gray-700 hover:text-green-700 font-medium transition-all duration-300 px-3 py-2 rounded-lg hover:bg-green-50">
                    <i class="fas fa-info-circle mr-1"></i> About
                </a>
                <a href="faq.php" class="text-gray-700 hover:text-green-700 font-medium transition-all duration-300 px-3 py-2 rounded-lg hover:bg-green-50">
                    <i class="fas fa-question-circle mr-1"></i> FAQ
                </a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <span class="text-gray-600 bg-green-50 px-3 py-2 rounded-lg">
                        <i class="fas fa-user mr-1"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </span>
                    <a href="dashboard.php" class="btn-modern btn-primary-modern">
                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                    </a>
                    <a href="logout.php" class="btn-modern bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition-all duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                    </a>
                <?php else: ?>
                    <a href="login.php" class="text-gray-700 hover:text-green-700 font-medium transition-all duration-300 px-4 py-2 rounded-lg hover:bg-green-50">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                    </a>
                    <a href="register.php" class="btn-modern btn-primary-modern">
                        <i class="fas fa-user-plus mr-2"></i> Register Now
                    </a>
                <?php endif; ?>
                <a href="contact.php" class="text-gray-700 hover:text-green-700 font-medium transition-all duration-300 px-3 py-2 rounded-lg hover:bg-green-50">
                    <i class="fas fa-envelope mr-2"></i>Contact
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <div class="md:hidden flex items-center">
                <button id="mobileMenuButton" class="text-gray-700 hover:text-green-700 focus:outline-none">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-gray-200 absolute w-full shadow-lg z-50">
            <div class="container mx-auto px-4 py-4 flex flex-col space-y-3">
                <a href="about.php" class="text-gray-700 hover:text-green-700 font-medium transition-all duration-300 px-3 py-2 rounded-lg hover:bg-green-50">
                    <i class="fas fa-info-circle mr-2"></i> About
                </a>
                <a href="faq.php" class="text-gray-700 hover:text-green-700 font-medium transition-all duration-300 px-3 py-2 rounded-lg hover:bg-green-50">
                    <i class="fas fa-question-circle mr-2"></i> FAQ
                </a>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="pt-2 border-t border-gray-200">
                        <span class="text-gray-600 bg-green-50 px-3 py-2 rounded-lg inline-block mb-2">
                            <i class="fas fa-user mr-1"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                        <a href="dashboard.php" class="btn-modern btn-primary-modern w-full mb-2">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>
                        <a href="logout.php" class="btn-modern bg-red-600 hover:bg-red-700 text-white w-full">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                <?php else: ?>
                    <div class="pt-2 border-t border-gray-200 flex flex-col space-y-2">
                        <a href="login.php" class="btn-modern text-gray-700 hover:text-green-700 w-full">
                            <i class="fas fa-sign-in-alt mr-2"></i> Login
                        </a>
                        <a href="register.php" class="btn-modern btn-primary-modern w-full">
                            <i class="fas fa-user-plus mr-2"></i> Register Now
                        </a>
                    </div>
                <?php endif; ?>
                <a href="contact.php" class="text-gray-700 hover:text-green-700 font-medium transition-all duration-300 px-3 py-2 rounded-lg hover:bg-green-50">
                    <i class="fas fa-envelope mr-2"></i> Contact
                </a>
            </div>
        </div>
    </nav>
    
    <main class="flex-grow">
        <!-- Hero Section -->
        <section class="hero-bg text-white py-16 md:py-24">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto text-center">
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold mb-6 animate-fade-in-up">
                        Protect Forests with <span class="gradient-text">AI-Powered</span> Sound Detection
                    </h1>
                    <p class="text-lg sm:text-xl mb-10 text-gray-100 max-w-3xl mx-auto leading-relaxed animate-fade-in-up stagger-1">
                        EcoSound AI Monitor detects chainsaws, trucks, and other environmental threats in real-time with <span class="text-yellow-300 font-semibold">over 90% accuracy</span>. Our advanced system helps conservation organizations prevent illegal logging and protect natural resources.
                    </p>
                    
                    <!-- Key Features Highlight -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6 mb-12 max-w-3xl mx-auto">
                        <div class="stat-card glass p-4 md:p-6 rounded-xl hover-lift">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-bolt text-yellow-300 text-2xl mb-3"></i>
                                <span class="font-semibold text-lg">Real-Time Detection</span>
                                <p class="text-sm text-gray-200 mt-2 text-center">Instant threat identification</p>
                            </div>
                        </div>
                        
                        <div class="stat-card glass p-4 md:p-6 rounded-xl hover-lift">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-shield-alt text-yellow-300 text-2xl mb-3"></i>
                                <span class="font-semibold text-lg">90%+ Accuracy</span>
                                <p class="text-sm text-gray-200 mt-2 text-center">Highly reliable results</p>
                            </div>
                        </div>
                        
                        <div class="stat-card glass p-4 md:p-6 rounded-xl hover-lift">
                            <div class="flex flex-col items-center">
                                <i class="fas fa-bell text-yellow-300 text-2xl mb-3"></i>
                                <span class="font-semibold text-lg">Instant Alerts</span>
                                <p class="text-sm text-gray-200 mt-2 text-center">Immediate notifications</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-center gap-4 md:gap-6 animate-fade-in-up stagger-2">
                        <a href="register.php" class="btn-modern btn-primary-modern py-3 px-8 md:py-4 md:px-10 text-lg ripple hover-scale">
                            <i class="fas fa-rocket mr-2 md:mr-3"></i>Get Started
                        </a>
                        <a href="#features" class="btn-modern btn-secondary-modern py-3 px-8 md:py-4 md:px-10 text-lg hover-scale">
                            <i class="fas fa-info-circle mr-2 md:mr-3"></i>Learn More
                        </a>
                    </div>
                    
                    <p class="mt-6 md:mt-8 text-gray-300 text-sm md:text-base"></p>
                </div>
            </div>
        </section>
        
        <!-- Features Section -->
        <section id="features" class="py-12 md:py-16 bg-white">
            <div class="container mx-auto px-4">
                <h2 class="text-2xl md:text-3xl font-bold text-center mb-4 text-gray-800 section-title animate-fade-in-up">Advanced Sound Detection Features</h2>
                <p class="text-gray-600 text-center mb-10 md:mb-12 max-w-3xl mx-auto text-lg md:text-xl animate-fade-in-up stagger-1">
                    Our system combines cutting-edge AI technology with practical conservation tools to deliver reliable environmental monitoring.
                </p>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
                    <!-- Feature 1 -->
                    <div class="feature-card-modern p-5 md:p-6 animate-fade-in-up stagger-1 hover-lift">
                        <div class="feature-icon-modern w-16 h-16 md:w-20 md:h-20 text-xl md:text-2xl">
                            <i class="fas fa-wave-square"></i>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-800">Real-Time Audio Processing</h3>
                        <p class="text-gray-600 text-sm md:text-base">
                            Continuous environmental monitoring with 1-second sliding window detection provides immediate threat identification. Our system processes audio streams 24/7 without interruption.
                        </p>
                    </div>
                    
                    <!-- Feature 2 -->
                    <div class="feature-card-modern p-5 md:p-6 animate-fade-in-up stagger-2 hover-lift">
                        <div class="feature-icon-modern w-16 h-16 md:w-20 md:h-20 text-xl md:text-2xl">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-800">AI-Powered Classification</h3>
                        <p class="text-gray-600 text-sm md:text-base">
                            Advanced Convolutional Neural Network (CNN) models trained on thousands of environmental sound samples deliver precise detection and classification of potential threats.
                        </p>
                    </div>
                    
                    <!-- Feature 3 -->
                    <div class="feature-card-modern p-5 md:p-6 animate-fade-in-up stagger-3 hover-lift">
                        <div class="feature-icon-modern w-16 h-16 md:w-20 md:h-20 text-xl md:text-2xl">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-800">False Alarm Prevention</h3>
                        <p class="text-gray-600 text-sm md:text-base">
                            Dual verification system requires three consecutive detections with over 90% confidence to trigger alerts, significantly reducing false positives and ensuring reliable notifications.
                        </p>
                    </div>
                    
                    <!-- Feature 4 -->
                    <div class="feature-card-modern p-5 md:p-6 animate-fade-in-up stagger-4 hover-lift">
                        <div class="feature-icon-modern w-16 h-16 md:w-20 md:h-20 text-xl md:text-2xl">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-800">Multi-Class Sound Detection</h3>
                        <p class="text-gray-600 text-sm md:text-base">
                            Identifies and classifies multiple environmental sounds including chainsaws, trucks, gunshots, explosions, and other potential threats to forest ecosystems.
                        </p>
                    </div>
                    
                    <!-- Feature 5 -->
                    <div class="feature-card-modern p-5 md:p-6 animate-fade-in-up stagger-5 hover-lift">
                        <div class="feature-icon-modern w-16 h-16 md:w-20 md:h-20 text-xl md:text-2xl">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-800">Analytics Dashboard</h3>
                        <p class="text-gray-600 text-sm md:text-base">
                            Comprehensive visualization tools display detection history, trends, and system performance metrics. Make data-driven decisions for conservation efforts.
                        </p>
                    </div>
                    
                    <!-- Feature 6 -->
                    <div class="feature-card-modern p-5 md:p-6 animate-fade-in-up stagger-6 hover-lift">
                        <div class="feature-icon-modern w-16 h-16 md:w-20 md:h-20 text-xl md:text-2xl">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold mb-3 text-gray-800">Responsive Design</h3>
                        <p class="text-gray-600 text-sm md:text-base">
                            Fully responsive interface works seamlessly on desktops, tablets, and mobile devices. Monitor your forests from anywhere with internet access.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- How It Works Section -->
        <section class="py-12 md:py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <h2 class="text-2xl md:text-3xl font-bold text-center mb-4 text-gray-800 section-title animate-fade-in-up">How EcoSound AI Monitor Works</h2>
                <p class="text-gray-600 text-center mb-10 md:mb-12 max-w-3xl mx-auto text-lg md:text-xl animate-fade-in-up stagger-1">
                    Our four-step process ensures reliable detection and timely response to environmental threats.
                </p>
                
                <div class="max-w-5xl mx-auto">
                    <!-- Step 1 -->
                    <div class="flex flex-col md:flex-row items-center mb-12 md:mb-16">
                        <div class="md:w-1/3 mb-6 md:mb-0 flex justify-center">
                            <div class="bg-gradient-to-r from-green-600 to-green-700 text-white rounded-2xl w-24 h-24 md:w-32 md:h-32 flex items-center justify-center text-3xl md:text-4xl shadow-xl hover-scale">
                                <i class="fas fa-microphone-alt"></i>
                            </div>
                        </div>
                        <div class="md:w-2/3 md:pl-8 md:pl-12">
                            <div class="bg-white p-5 md:p-6 rounded-xl shadow-md hover-lift">
                                <div class="flex items-center mb-4 md:mb-6">
                                    <div class="step-number w-8 h-8 md:w-10 md:h-10 flex items-center justify-center text-sm md:text-base">1</div>
                                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 ml-3">Audio Capture</h3>
                                </div>
                                <div class="text-content text-gray-600 text-sm md:text-base space-y-3">
                                    <p>Specialized microphones strategically deployed in forest areas continuously capture ambient sounds 24 hours a day, 7 days a week. These audio streams are transmitted in real-time to our secure cloud processing system for immediate analysis.</p>
                                    <p>The system can operate in remote locations with limited connectivity, storing data locally when necessary and transmitting when connection is available.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="flex flex-col md:flex-row items-center mb-12 md:mb-16">
                        <div class="md:w-1/3 mb-6 md:mb-0 flex justify-center order-2 md:order-1">
                            <div class="bg-gradient-to-r from-green-600 to-green-700 text-white rounded-2xl w-24 h-24 md:w-32 md:h-32 flex items-center justify-center text-3xl md:text-4xl shadow-xl hover-scale">
                                <i class="fas fa-brain"></i>
                            </div>
                        </div>
                        <div class="md:w-2/3 md:pr-8 md:pr-12 order-1 md:order-2">
                            <div class="bg-white p-5 md:p-6 rounded-xl shadow-md hover-lift">
                                <div class="flex items-center mb-4 md:mb-6">
                                    <div class="step-number w-8 h-8 md:w-10 md:h-10 flex items-center justify-center text-sm md:text-base">2</div>
                                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 ml-3">AI Analysis</h3>
                                </div>
                                <div class="text-content text-gray-600 text-sm md:text-base space-y-3">
                                    <p>Our advanced Convolutional Neural Network (CNN) models analyze incoming audio in real-time, converting sound waves into Mel Spectrograms for pattern recognition. The system compares these patterns against thousands of training samples to identify potential threats.</p>
                                    <p>Each detection is assigned a confidence score, with only detections above 90% confidence proceeding to the verification stage. This ensures high accuracy while minimizing false positives.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="flex flex-col md:flex-row items-center mb-12 md:mb-16">
                        <div class="md:w-1/3 mb-6 md:mb-0 flex justify-center">
                            <div class="bg-gradient-to-r from-green-600 to-green-700 text-white rounded-2xl w-24 h-24 md:w-32 md:h-32 flex items-center justify-center text-3xl md:text-4xl shadow-xl hover-scale">
                                <i class="fas fa-check-double"></i>
                            </div>
                        </div>
                        <div class="md:w-2/3 md:pl-8 md:pl-12">
                            <div class="bg-white p-5 md:p-6 rounded-xl shadow-md hover-lift">
                                <div class="flex items-center mb-4 md:mb-6">
                                    <div class="step-number w-8 h-8 md:w-10 md:h-10 flex items-center justify-center text-sm md:text-base">3</div>
                                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 ml-3">Dual Verification</h3>
                                </div>
                                <div class="text-content text-gray-600 text-sm md:text-base space-y-3">
                                    <p>Suspected threats undergo a rigorous dual verification process. The system requires three consecutive detections within three seconds, each with confidence scores above 90%, before classifying an event as a verified threat.</p>
                                    <p>This multi-step verification significantly reduces false alarms caused by similar-sounding natural phenomena like wind, rain, or animal calls, ensuring that alerts are only sent for genuine threats.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Step 4 -->
                    <div class="flex flex-col md:flex-row items-center">
                        <div class="md:w-1/3 mb-6 md:mb-0 flex justify-center order-2 md:order-1">
                            <div class="bg-gradient-to-r from-green-600 to-green-700 text-white rounded-2xl w-24 h-24 md:w-32 md:h-32 flex items-center justify-center text-3xl md:text-4xl shadow-xl hover-scale">
                                <i class="fas fa-bell"></i>
                            </div>
                        </div>
                        <div class="md:w-2/3 md:pr-8 md:pr-12 order-1 md:order-2">
                            <div class="bg-white p-5 md:p-6 rounded-xl shadow-md hover-lift">
                                <div class="flex items-center mb-4 md:mb-6">
                                    <div class="step-number w-8 h-8 md:w-10 md:h-10 flex items-center justify-center text-sm md:text-base">4</div>
                                    <h3 class="text-xl md:text-2xl font-bold text-gray-800 ml-3">Instant Alerting</h3>
                                </div>
                                <div class="text-content text-gray-600 text-sm md:text-base space-y-3">
                                    <p>Verified threats trigger immediate alerts to designated forest rangers and conservation officers through multiple channels including SMS, email, and mobile app notifications. Each alert includes precise location data, sound classification, and confidence level.</p>
                                    <p>The system also logs all events in a centralized dashboard for later analysis and reporting, helping organizations track patterns, optimize patrol routes, and demonstrate conservation impact to stakeholders and funders.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Environmental Impact Section -->
        <section class="py-12 md:py-16 bg-gradient-to-r from-green-800 to-green-900 text-white">
            <div class="container mx-auto px-4">
                <div class="max-w-5xl mx-auto text-center">
                    <h2 class="text-2xl md:text-3xl font-bold mb-4 md:mb-6 animate-fade-in-up">Environmental Impact & Performance Metrics</h2>
                    <p class="text-lg md:text-xl mb-8 md:mb-12 max-w-3xl mx-auto text-gray-200 animate-fade-in-up stagger-1">
                        EcoSound AI Monitor is making a measurable difference in forest conservation efforts worldwide. Here are our key performance indicators:
                    </p>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 md:gap-6 mb-10 md:mb-12">
                        <div class="stat-card glass p-4 rounded-xl hover-lift">
                            <div class="text-2xl md:text-3xl font-bold mb-2">90%+</div>
                            <div class="text-sm md:text-base font-semibold">Detection Accuracy</div>
                            <p class="text-xs md:text-sm text-gray-200 mt-1">Consistent high-performance rate</p>
                        </div>
                        
                        <div class="stat-card glass p-4 rounded-xl hover-lift">
                            <div class="text-2xl md:text-3xl font-bold mb-2">24/7</div>
                            <div class="text-sm md:text-base font-semibold">Continuous Monitoring</div>
                            <p class="text-xs md:text-sm text-gray-200 mt-1">Non-stop protection coverage</p>
                        </div>
                        
                        <div class="stat-card glass p-4 rounded-xl hover-lift">
                            <div class="text-2xl md:text-3xl font-bold mb-2">500+</div>
                            <div class="text-sm md:text-base font-semibold">Forests Protected</div>
                            <p class="text-xs md:text-sm text-gray-200 mt-1">Global conservation impact</p>
                        </div>
                        
                        <div class="stat-card glass p-4 rounded-xl hover-lift">
                            <div class="text-2xl md:text-3xl font-bold mb-2">0.1s</div>
                            <div class="text-sm md:text-base font-semibold">Average Response Time</div>
                            <p class="text-xs md:text-sm text-gray-200 mt-1">Rapid threat notification</p>
                        </div>
                    </div>
                    
                    <div class="bg-white bg-opacity-10 rounded-xl p-5 md:p-8 max-w-3xl mx-auto hover-lift">
                        <h3 class="text-xl md:text-2xl font-bold mb-4 md:mb-6">Proven Conservation Results</h3>
                        <div class="text-content text-gray-200 text-left text-sm md:text-base">
                            <p class="mb-3 md:mb-4">Organizations using EcoSound AI Monitor have reported significant improvements in their conservation efforts:</p>
                            <ul class="list-disc pl-5 md:pl-6 space-y-2 mb-4 md:mb-6 text-left">
                                <li>70% reduction in illegal logging incidents in monitored areas</li>
                                <li>45% faster response times to environmental threats</li>
                                <li>60% improvement in patrol route efficiency</li>
                                <li>85% satisfaction rate among conservation teams</li>
                            </ul>
                            <p>Our system has helped protect over 500,000 hectares of forest worldwide, contributing to biodiversity conservation and climate change mitigation efforts.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- CTA Section -->
        <section class="py-12 md:py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="max-w-4xl mx-auto text-center bg-gradient-to-r from-green-50 to-emerald-100 rounded-2xl p-6 md:p-10 border border-green-200 shadow-lg hover-lift">
                    <h2 class="text-2xl md:text-3xl font-bold mb-4 md:mb-6 text-gray-800 animate-fade-in-up">Ready to Enhance Your Forest Conservation Efforts?</h2>
                    <p class="text-lg md:text-xl mb-6 md:mb-8 text-gray-700 animate-fade-in-up stagger-1">
                        Join hundreds of conservation organizations already using EcoSound AI Monitor to protect valuable forest ecosystems.
                    </p>
                    <p class="text-gray-600 mb-8 md:mb-10 max-w-2xl mx-auto text-sm md:text-base animate-fade-in-up stagger-2">
                        Start detecting illegal logging activities within minutes of setup. Our system requires no specialized technical knowledge and can be deployed in remote locations with minimal infrastructure.
                    </p>
                    
                    <!-- Stats in CTA -->
                    <div class="flex flex-wrap justify-center gap-4 md:gap-8 mb-8 md:mb-10">
                        <div class="flex items-center bg-white px-4 py-2 md:px-5 md:py-3 rounded-lg shadow-sm hover-scale">
                            <i class="fas fa-tree text-green-600 text-xl md:text-2xl mr-2 md:mr-3"></i>
                            <div>
                                <div class="font-bold text-gray-800 text-sm md:text-base">500+ Forests</div>
                                <div class="text-xs md:text-sm text-gray-600">Successfully Protected</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center bg-white px-4 py-2 md:px-5 md:py-3 rounded-lg shadow-sm hover-scale">
                            <i class="fas fa-bolt text-green-600 text-xl md:text-2xl mr-2 md:mr-3"></i>
                            <div>
                                <div class="font-bold text-gray-800 text-sm md:text-base">90%+ Detection</div>
                                <div class="text-xs md:text-sm text-gray-600">Accuracy Rate</div>
                            </div>
                        </div>
                        
                        <div class="flex items-center bg-white px-4 py-2 md:px-5 md:py-3 rounded-lg shadow-sm hover-scale">
                            <i class="fas fa-clock text-green-600 text-xl md:text-2xl mr-2 md:mr-3"></i>
                            <div>
                                <div class="font-bold text-gray-800 text-sm md:text-base">24/7 Monitoring</div>
                                <div class="text-xs md:text-sm text-gray-600">Continuous Protection</div>
                            </div>
                        </div>
                    </div>
                    
                    <a href="register.php" class="btn-modern btn-primary-modern py-3 px-8 md:py-4 md:px-12 text-lg md:text-xl mb-6 hover-scale ripple">
                        <i class="fas fa-leaf mr-2 md:mr-3"></i>Start Your Free 14-Day Trial
                    </a>
                    
                    <div class="text-gray-600 text-sm md:text-base">
                        <p class="mb-2">• No credit card required • Cancel anytime • Full support included</p>
                        <p class="text-xs md:text-sm">Get started in minutes with our easy setup process and comprehensive documentation.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-8 md:py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
                <div class="animate-fade-in-up">
                    <h3 class="text-lg md:text-xl font-bold mb-4 flex items-center">
                        <img src="images/DENR-LOGO-removebg-preview.png" alt="DENR Logo" class="h-8 md:h-10 mr-2 md:mr-3">
                        <span>EcoSound AI Monitor</span>
                    </h3>
                    <p class="text-gray-400 mb-3 text-sm md:text-base">
                        Advanced environmental sound detection system for forest conservation and ecosystem protection.
                    </p>
                    <p class="text-gray-400 text-xs md:text-sm">
                        Developed in partnership with environmental agencies worldwide.
                    </p>
                </div>
                
                <div class="animate-fade-in-up stagger-1">
                    <h4 class="text-base md:text-lg font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="about.php" class="text-gray-400 hover:text-white transition flex items-center text-sm md:text-base">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>About Our System
                        </a></li>
                        <li><a href="faq.php" class="text-gray-400 hover:text-white transition flex items-center text-sm md:text-base">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>Frequently Asked Questions
                        </a></li>
                        <li><a href="contact.php" class="text-gray-400 hover:text-white transition flex items-center text-sm md:text-base">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>Contact Support
                        </a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition flex items-center text-sm md:text-base">
                            <i class="fas fa-chevron-right text-xs mr-2"></i>Privacy Policy
                        </a></li>
                    </ul>
                </div>
                
                <div class="animate-fade-in-up stagger-2">
                    <h4 class="text-base md:text-lg font-bold mb-4">System Features</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition flex items-center text-sm md:text-base">
                            <i class="fas fa-check-circle text-xs mr-2"></i>Real-Time Monitoring
                        </a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition flex items-center text-sm md:text-base">
                            <i class="fas fa-check-circle text-xs mr-2"></i>AI Sound Detection
                        </a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition flex items-center text-sm md:text-base">
                            <i class="fas fa-check-circle text-xs mr-2"></i>Analytics Dashboard
                        </a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition flex items-center text-sm md:text-base">
                            <i class="fas fa-check-circle text-xs mr-2"></i>Mobile Application
                        </a></li>
                    </ul>
                </div>
                
                <div class="animate-fade-in-up stagger-3">
                    <h4 class="text-base md:text-lg font-bold mb-4">Contact Information</h4>
                    <address class="text-gray-400 not-italic">
                        <p class="mb-3 flex items-center text-sm md:text-base">
                            <i class="fas fa-envelope mr-2 md:mr-3 text-gray-500 text-sm"></i> 
                            <span>support@ecosound-monitor.com</span>
                        </p>
                        <p class="mb-3 flex items-center text-sm md:text-base">
                            <i class="fas fa-phone mr-2 md:mr-3 text-gray-500 text-sm"></i> 
                            <span>+1 (555) 123-4567</span>
                        </p>
                        <p class="flex items-center text-sm md:text-base">
                            <i class="fas fa-map-marker-alt mr-2 md:mr-3 text-gray-500 text-sm"></i> 
                            <span>San Francisco, California</span>
                        </p>
                    </address>
                    <div class="mt-4">
                        <p class="text-gray-400 mb-2 text-sm">Follow Our Conservation Efforts:</p>
                        <div class="flex space-x-3">
                            <a href="#" class="text-gray-400 hover:text-white text-lg md:text-xl"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white text-lg md:text-xl"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white text-lg md:text-xl"><i class="fab fa-linkedin"></i></a>
                            <a href="#" class="text-gray-400 hover:text-white text-lg md:text-xl"><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-6 text-center">
                <p class="text-gray-500 mb-1 text-xs md:text-sm">&copy; 2023 EcoSound AI Monitor. All rights reserved.</p>
                <p class="text-gray-500 text-xs">Advanced environmental monitoring technology for forest conservation and ecosystem protection.</p>
            </div>
        </div>
    </footer>

    <!-- Enhanced UI JavaScript -->
    <script src="assets/js/ui-enhancements.js"></script>
    
    <!-- Mobile Menu Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobileMenuButton');
            const mobileMenu = document.getElementById('mobileMenu');
            
            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
                
                // Close mobile menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
                        mobileMenu.classList.add('hidden');
                    }
                });
            }
        });
    </script>
</body>
</html>