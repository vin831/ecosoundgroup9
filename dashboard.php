<?php
session_start();
require_once 'includes/auth.php';

// Check if user is logged in
require_login();

// Get user information
$user_role = get_user_role();
?>
<style>
body {
    background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://i0.wp.com/palawan-news.com/wp-content/uploads/2020/07/denr-logo-0716.jpg?w=720&ssl=1') no-repeat center center fixed;
    background-size: cover;
}
</style>
<?php

include 'config.php';

// Get user information
$stmt = $conn->prepare("SELECT fullname, role FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Check if user exists
if (!$user) {
    // Redirect to login if user not found
    session_destroy();
    header('Location: login.php?error=User not found');
    exit;
}

include 'includes/header.php';
?>

<div class="flex flex-col md:flex-row">
    <!-- Sidebar -->
    <div class="sidebar-modern w-full md:w-64 text-white p-6 mb-6 md:mb-0 md:mr-6 md:sticky md:top-24 md:self-start md:max-h-[calc(100vh-7rem)] overflow-y-auto animate-fade-in-left">
        <div class="text-center mb-8 pb-6 border-b border-green-700">
            <div class="w-16 h-16 bg-white rounded-full mx-auto mb-3 flex items-center justify-center shadow-lg">
                <i class="fas fa-user text-green-800 text-2xl"></i>
            </div>
            <h2 class="text-lg font-bold"><?php echo htmlspecialchars($user['fullname']); ?></h2>
            <p class="text-sm text-green-200 mt-1"><?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?></p>
        </div>
        
        <div class="mb-6">
            <h3 class="text-xs uppercase text-green-300 mb-3 font-semibold tracking-wider flex items-center">
                <i class="fas fa-bars mr-2"></i> Main Menu
            </h3>
            <ul class="space-y-2">
                <li>
                    <a href="dashboard.php?tab=monitoring" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (!isset($_GET['tab']) || $_GET['tab'] == 'monitoring') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-eye mr-3 text-green-200"></i>
                            <span class="font-medium">Live Monitoring</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="dashboard.php?tab=enhanced" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'enhanced') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-bolt mr-3 text-green-200"></i>
                            <span class="font-medium">Enhanced Monitoring</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="dashboard.php?tab=sound_logs" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'sound_logs') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-list mr-3 text-green-200"></i>
                            <span class="font-medium">Sound Events</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="dashboard.php?tab=analytics" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'analytics') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-chart-bar mr-3 text-green-200"></i>
                            <span class="font-medium">Analytics</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="dashboard.php?tab=upload" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'upload') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-upload mr-3 text-green-200"></i>
                            <span class="font-medium">Upload Audio</span>
                        </div>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Role-specific navigation items -->
        <?php if (isset($user['role']) && $user['role'] === 'admin'): ?>
        <div class="mb-6 pt-6 border-t border-green-700">
            <h3 class="text-xs uppercase text-green-300 mb-3 font-semibold tracking-wider flex items-center">
                <i class="fas fa-tools mr-2"></i> Admin Tools
            </h3>
            <ul class="space-y-2">
                <li>
                    <a href="dashboard.php?tab=user_management" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'user_management') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-users mr-3 text-green-200"></i>
                            <span class="font-medium">User Management</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="dashboard.php?tab=patrol" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'patrol') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-3 text-green-200"></i>
                            <span class="font-medium">Patrol Deployment</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="dashboard.php?tab=comprehensive" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'comprehensive') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-tachometer-alt mr-3 text-green-200"></i>
                            <span class="font-medium">Comprehensive</span>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
        <?php endif; ?>
        
        <div class="pt-6 border-t border-green-700">
            <ul class="space-y-2">
                <li>
                    <a href="dashboard.php?tab=settings" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-green-700 <?php echo (isset($_GET['tab']) && $_GET['tab'] == 'settings') ? 'active bg-green-700 shadow-inner' : 'bg-green-800/50'; ?>">
                        <div class="flex items-center">
                            <i class="fas fa-user-cog mr-3 text-green-200"></i>
                            <span class="font-medium">Settings</span>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="logout.php" class="block py-3 px-4 rounded-lg transition-all duration-300 hover:bg-red-700 bg-red-800/50">
                        <div class="flex items-center">
                            <i class="fas fa-sign-out-alt mr-3 text-red-200"></i>
                            <span class="font-medium">Logout</span>
                        </div>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="flex-1 md:pl-4 pt-4">
        <?php
        $tab = isset($_GET['tab']) ? $_GET['tab'] : 'monitoring';
        
        switch ($tab) {
            case 'sound_logs':
                include 'views/sound_logs.php';
                break;
            case 'analytics':
                include 'views/analytics.php';
                break;
            case 'upload':
                include 'views/upload_audio.php';
                break;
            case 'settings':
                include 'views/account_settings.php';
                break;

            case 'enhanced':
                include 'views/enhanced_monitoring.php';
                break;
            case 'user_management':
                if (isset($user['role']) && $user['role'] === 'admin') {
                    include 'views/admin_panel.php';
                } else {
                    include 'views/live_monitoring.php';
                }
                break;

            case 'patrol':
                if (isset($user['role']) && $user['role'] === 'admin') {
                    include 'views/patrol_deployment.php';
                } else {
                    include 'views/live_monitoring.php';
                }
                break;
            case 'comprehensive':
                if (isset($user['role']) && $user['role'] === 'admin') {
                    include 'views/comprehensive_dashboard.php';
                } else {
                    include 'views/live_monitoring.php';
                }
                break;
            default:
                include 'views/live_monitoring.php';
                break;
        }
        ?>
    </div>
</div>

<?php
include 'includes/footer.php';
?>