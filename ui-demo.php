<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UI Demo - EcoSound AI Monitor</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Enhanced UI Styles -->
    <link rel="stylesheet" href="assets/css/animations.css">
    <link rel="stylesheet" href="assets/css/enhanced-ui.css">
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-green-800 text-white shadow-lg sticky top-0 z-50 transition-all duration-300">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-leaf text-3xl"></i>
                    <div>
                        <h1 class="text-2xl font-bold">EcoSound AI Monitor</h1>
                        <p class="text-sm text-green-200">UI Demo Page</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="showNotification('Welcome to the demo!', 'success')" class="btn-enhanced hover:bg-green-700 px-4 py-2 rounded-lg">
                        <i class="fas fa-bell mr-2"></i> Test Notification
                    </button>
                    <a href="index.php" class="btn-enhanced bg-green-600 hover:bg-green-500 px-4 py-2 rounded-lg">
                        <i class="fas fa-home mr-2"></i> Home
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Hero Section -->
        <div class="bg-gradient-to-r from-green-600 to-green-800 text-white rounded-2xl p-12 mb-8 animate-fade-in">
            <h2 class="text-4xl font-bold mb-4">Enhanced UI Components</h2>
            <p class="text-xl text-green-100 mb-6">Modern, clean, at responsive design para sa EcoSound AI Monitor</p>
            <div class="flex gap-4">
                <button onclick="showNotification('Success notification!', 'success')" class="btn-modern btn-primary-modern">
                    <i class="fas fa-check mr-2"></i> Success
                </button>
                <button onclick="showNotification('Warning notification!', 'warning')" class="btn-modern btn-secondary-modern">
                    <i class="fas fa-exclamation-triangle mr-2"></i> Warning
                </button>
                <button onclick="showNotification('Error notification!', 'danger')" class="btn-modern btn-secondary-modern">
                    <i class="fas fa-times mr-2"></i> Error
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="mb-8">
            <h3 class="text-2xl font-bold mb-6">Stat Cards with Animations</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="stat-card-modern animate-fade-in-up stagger-1">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4 class="text-gray-600 mb-2">Total Users</h4>
                    <p class="text-3xl font-bold" data-counter="1250">0</p>
                    <span class="badge-modern badge-success mt-2">
                        <i class="fas fa-arrow-up mr-1"></i> 12%
                    </span>
                </div>
                
                <div class="stat-card-modern animate-fade-in-up stagger-2">
                    <div class="stat-icon">
                        <i class="fas fa-bell"></i>
                    </div>
                    <h4 class="text-gray-600 mb-2">Active Alerts</h4>
                    <p class="text-3xl font-bold" data-counter="48">0</p>
                    <span class="badge-modern badge-warning mt-2">
                        <i class="fas fa-minus mr-1"></i> 0%
                    </span>
                </div>
                
                <div class="stat-card-modern animate-fade-in-up stagger-3">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h4 class="text-gray-600 mb-2">Resolved</h4>
                    <p class="text-3xl font-bold" data-counter="892">0</p>
                    <span class="badge-modern badge-success mt-2">
                        <i class="fas fa-arrow-up mr-1"></i> 8%
                    </span>
                </div>
                
                <div class="stat-card-modern animate-fade-in-up stagger-4">
                    <div class="stat-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 class="text-gray-600 mb-2">Pending</h4>
                    <p class="text-3xl font-bold" data-counter="23">0</p>
                    <span class="badge-modern badge-info mt-2">
                        <i class="fas fa-arrow-down mr-1"></i> 5%
                    </span>
                </div>
            </div>
        </div>

        <!-- Feature Cards -->
        <div class="mb-8">
            <h3 class="text-2xl font-bold mb-6">Feature Cards</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="feature-card-modern animate-fade-in-up stagger-1">
                    <div class="feature-icon-modern">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Real-Time Protection</h3>
                    <p class="text-gray-600 mb-4">
                        24/7 monitoring with instant threat detection and alerts.
                    </p>
                    <div class="progress-modern mb-3">
                        <div class="progress-bar-modern" style="width: 95%"></div>
                    </div>
                    <button class="btn-modern btn-primary-modern w-full">
                        Learn More
                    </button>
                </div>
                
                <div class="feature-card-modern animate-fade-in-up stagger-2">
                    <div class="feature-icon-modern">
                        <i class="fas fa-brain"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">AI-Powered Analysis</h3>
                    <p class="text-gray-600 mb-4">
                        Advanced machine learning for accurate sound classification.
                    </p>
                    <div class="progress-modern mb-3">
                        <div class="progress-bar-modern" style="width: 90%"></div>
                    </div>
                    <button class="btn-modern btn-primary-modern w-full">
                        Learn More
                    </button>
                </div>
                
                <div class="feature-card-modern animate-fade-in-up stagger-3">
                    <div class="feature-icon-modern">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Analytics Dashboard</h3>
                    <p class="text-gray-600 mb-4">
                        Comprehensive insights and reporting for better decisions.
                    </p>
                    <div class="progress-modern mb-3">
                        <div class="progress-bar-modern" style="width: 85%"></div>
                    </div>
                    <button class="btn-modern btn-primary-modern w-full">
                        Learn More
                    </button>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="mb-8">
            <h3 class="text-2xl font-bold mb-6">Buttons with Effects</h3>
            <div class="flex flex-wrap gap-4">
                <button class="btn-modern btn-primary-modern ripple">
                    <i class="fas fa-save mr-2"></i> Save Changes
                </button>
                <button class="btn-modern btn-secondary-modern">
                    <i class="fas fa-times mr-2"></i> Cancel
                </button>
                <button class="btn-modern btn-primary-modern" onclick="showLoading(this); setTimeout(() => hideLoading(this), 2000)">
                    <i class="fas fa-download mr-2"></i> Download
                </button>
                <button class="btn-modern btn-primary-modern" data-tooltip="Click to refresh data">
                    <i class="fas fa-sync-alt mr-2"></i> Refresh
                </button>
            </div>
        </div>

        <!-- Badges -->
        <div class="mb-8">
            <h3 class="text-2xl font-bold mb-6">Badges</h3>
            <div class="flex flex-wrap gap-3">
                <span class="badge-modern badge-success">Active</span>
                <span class="badge-modern badge-warning">Pending</span>
                <span class="badge-modern badge-danger">Critical</span>
                <span class="badge-modern badge-info">Info</span>
                <span class="badge-modern badge-success badge-pulse">Live</span>
            </div>
        </div>

        <!-- Alerts -->
        <div class="mb-8">
            <h3 class="text-2xl font-bold mb-6">Alerts</h3>
            <div class="space-y-4">
                <div class="alert-modern alert-success">
                    <i class="fas fa-check-circle text-2xl"></i>
                    <div>
                        <strong>Success!</strong> Your changes have been saved successfully.
                    </div>
                </div>
                
                <div class="alert-modern alert-warning">
                    <i class="fas fa-exclamation-triangle text-2xl"></i>
                    <div>
                        <strong>Warning!</strong> Please review your settings before proceeding.
                    </div>
                </div>
                
                <div class="alert-modern alert-danger">
                    <i class="fas fa-times-circle text-2xl"></i>
                    <div>
                        <strong>Error!</strong> An error occurred while processing your request.
                    </div>
                </div>
                
                <div class="alert-modern alert-info">
                    <i class="fas fa-info-circle text-2xl"></i>
                    <div>
                        <strong>Info!</strong> New features are now available in the dashboard.
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="mb-8">
            <h3 class="text-2xl font-bold mb-6">Enhanced Table</h3>
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Confidence</th>
                        <th>Time</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Chainsaw Detection</td>
                        <td><span class="badge-modern badge-danger">Critical</span></td>
                        <td>95%</td>
                        <td>2 mins ago</td>
                        <td>
                            <button class="btn-modern btn-primary-modern" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Truck Sound</td>
                        <td><span class="badge-modern badge-warning">Warning</span></td>
                        <td>87%</td>
                        <td>5 mins ago</td>
                        <td>
                            <button class="btn-modern btn-primary-modern" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                View
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>Bird Chirping</td>
                        <td><span class="badge-modern badge-success">Normal</span></td>
                        <td>92%</td>
                        <td>10 mins ago</td>
                        <td>
                            <button class="btn-modern btn-primary-modern" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                View
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Form -->
        <div class="mb-8">
            <h3 class="text-2xl font-bold mb-6">Enhanced Form</h3>
            <div class="card-enhanced max-w-2xl">
                <form>
                    <div class="mb-4">
                        <label class="block mb-2 font-semibold text-gray-700">Full Name</label>
                        <input type="text" class="input-modern w-full focus-ring" placeholder="Enter your name">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block mb-2 font-semibold text-gray-700">Email Address</label>
                        <input type="email" class="input-modern w-full focus-ring" placeholder="Enter your email">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block mb-2 font-semibold text-gray-700">Message</label>
                        <textarea class="input-modern w-full focus-ring" rows="4" placeholder="Enter your message"></textarea>
                    </div>
                    
                    <div class="flex gap-4">
                        <button type="submit" class="btn-modern btn-primary-modern">
                            <i class="fas fa-paper-plane mr-2"></i> Submit
                        </button>
                        <button type="reset" class="btn-modern btn-secondary-modern">
                            <i class="fas fa-redo mr-2"></i> Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Progress Bars -->
        <div class="mb-8">
            <h3 class="text-2xl font-bold mb-6">Progress Indicators</h3>
            <div class="space-y-4 max-w-2xl">
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="font-semibold">System Health</span>
                        <span class="text-gray-600">95%</span>
                    </div>
                    <div class="progress-modern">
                        <div class="progress-bar-modern" style="width: 95%"></div>
                    </div>
                </div>
                
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="font-semibold">Detection Accuracy</span>
                        <span class="text-gray-600">90%</span>
                    </div>
                    <div class="progress-modern">
                        <div class="progress-bar-modern" style="width: 90%"></div>
                    </div>
                </div>
                
                <div>
                    <div class="flex justify-between mb-2">
                        <span class="font-semibold">Storage Used</span>
                        <span class="text-gray-600">67%</span>
                    </div>
                    <div class="progress-modern">
                        <div class="progress-bar-modern" style="width: 67%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-green-800 text-white py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p class="text-lg mb-2">EcoSound AI Monitor - Enhanced UI Demo</p>
            <p class="text-green-200">Modern, Clean, at Responsive Design</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="assets/js/ui-enhancements.js"></script>
</body>
</html>
