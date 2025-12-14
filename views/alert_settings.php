<?php
// Only admins can access this page
if ($user['role'] != 'admin') {
    header('Location: dashboard.php');
    exit;
}

// Handle form submissions
$message = '';
$error = '';

// For now, we'll use session storage to simulate saving alert settings
// In a real application, you would save these to a database

// Initialize default settings
$alert_settings = [
    'chainsaw_threshold' => 0.85,
    'truck_threshold' => 0.80,
    'explosion_threshold' => 0.90,
    'email_notifications' => true,
    'sms_notifications' => false,
    'notification_email' => '',
    'notification_phone' => ''
];

// Check if settings are stored in session
if (isset($_SESSION['alert_settings'])) {
    $alert_settings = $_SESSION['alert_settings'];
}

// Update alert settings
if (isset($_POST['update_settings'])) {
    $alert_settings = [
        'chainsaw_threshold' => floatval($_POST['chainsaw_threshold']),
        'truck_threshold' => floatval($_POST['truck_threshold']),
        'explosion_threshold' => floatval($_POST['explosion_threshold']),
        'email_notifications' => isset($_POST['email_notifications']),
        'sms_notifications' => isset($_POST['sms_notifications']),
        'notification_email' => trim($_POST['notification_email']),
        'notification_phone' => trim($_POST['notification_phone'])
    ];
    
    // Save to session (in a real app, save to database)
    $_SESSION['alert_settings'] = $alert_settings;
    
    $message = 'Alert settings updated successfully';
}
?>

<div class="bg-white p-6 rounded-xl shadow-lg">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-green-800">Alert Settings</h2>
        <a href="dashboard.php?tab=admin" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg">
            <i class="fas fa-arrow-left mr-1"></i> Back to Admin Panel
        </a>
    </div>
    
    <?php if ($message): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <!-- Alert Settings Form -->
    <div class="bg-gray-50 p-6 rounded-lg">
        <h3 class="text-xl font-bold mb-4">Detection Thresholds</h3>
        <form method="POST" action="">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-4 rounded-lg shadow">
                    <h4 class="font-bold mb-3 text-green-700">Chainsaw Detection</h4>
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="chainsaw_threshold">
                            Confidence Threshold
                        </label>
                        <input 
                            type="range" 
                            id="chainsaw_threshold" 
                            name="chainsaw_threshold" 
                            min="0.5" 
                            max="1.0" 
                            step="0.05" 
                            value="<?php echo $alert_settings['chainsaw_threshold']; ?>"
                            class="w-full"
                            oninput="document.getElementById('chainsaw_value').textContent = (this.value * 100).toFixed(0) + '%'"
                        >
                        <div class="flex justify-between text-sm text-gray-600 mt-1">
                            <span>50%</span>
                            <span id="chainsaw_value"><?php echo ($alert_settings['chainsaw_threshold'] * 100); ?>%</span>
                            <span>100%</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-4 rounded-lg shadow">
                    <h4 class="font-bold mb-3 text-green-700">Truck Detection</h4>
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="truck_threshold">
                            Confidence Threshold
                        </label>
                        <input 
                            type="range" 
                            id="truck_threshold" 
                            name="truck_threshold" 
                            min="0.5" 
                            max="1.0" 
                            step="0.05" 
                            value="<?php echo $alert_settings['truck_threshold']; ?>"
                            class="w-full"
                            oninput="document.getElementById('truck_value').textContent = (this.value * 100).toFixed(0) + '%'"
                        >
                        <div class="flex justify-between text-sm text-gray-600 mt-1">
                            <span>50%</span>
                            <span id="truck_value"><?php echo ($alert_settings['truck_threshold'] * 100); ?>%</span>
                            <span>100%</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white p-4 rounded-lg shadow">
                    <h4 class="font-bold mb-3 text-green-700">Explosion Detection</h4>
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="explosion_threshold">
                            Confidence Threshold
                        </label>
                        <input 
                            type="range" 
                            id="explosion_threshold" 
                            name="explosion_threshold" 
                            min="0.5" 
                            max="1.0" 
                            step="0.05" 
                            value="<?php echo $alert_settings['explosion_threshold']; ?>"
                            class="w-full"
                            oninput="document.getElementById('explosion_value').textContent = (this.value * 100).toFixed(0) + '%'"
                        >
                        <div class="flex justify-between text-sm text-gray-600 mt-1">
                            <span>50%</span>
                            <span id="explosion_value"><?php echo ($alert_settings['explosion_threshold'] * 100); ?>%</span>
                            <span>100%</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <h3 class="text-xl font-bold mb-4">Notification Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white p-4 rounded-lg shadow">
                    <h4 class="font-bold mb-3 text-green-700">Notification Methods</h4>
                    <div class="mb-3">
                        <label class="inline-flex items-center">
                            <input 
                                type="checkbox" 
                                name="email_notifications" 
                                <?php echo $alert_settings['email_notifications'] ? 'checked' : ''; ?>
                                class="form-checkbox h-5 w-5 text-green-600"
                            >
                            <span class="ml-2 text-gray-700">Email Notifications</span>
                        </label>
                    </div>
                    <div class="mb-3">
                        <label class="inline-flex items-center">
                            <input 
                                type="checkbox" 
                                name="sms_notifications" 
                                <?php echo $alert_settings['sms_notifications'] ? 'checked' : ''; ?>
                                class="form-checkbox h-5 w-5 text-green-600"
                            >
                            <span class="ml-2 text-gray-700">SMS Notifications</span>
                        </label>
                    </div>
                </div>
                
                <div class="bg-white p-4 rounded-lg shadow">
                    <h4 class="font-bold mb-3 text-green-700">Contact Information</h4>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="notification_email">
                            Notification Email
                        </label>
                        <input 
                            type="email" 
                            id="notification_email" 
                            name="notification_email" 
                            value="<?php echo htmlspecialchars($alert_settings['notification_email']); ?>"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="admin@ecosound.com"
                        >
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm font-bold mb-2" for="notification_phone">
                            Phone Number
                        </label>
                        <input 
                            type="text" 
                            id="notification_phone" 
                            name="notification_phone" 
                            value="<?php echo htmlspecialchars($alert_settings['notification_phone']); ?>"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500"
                            placeholder="+1 (555) 123-4567"
                        >
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end">
                <button 
                    type="submit" 
                    name="update_settings"
                    class="bg-green-700 hover:bg-green-800 text-white font-bold py-2 px-6 rounded-lg transition duration-300"
                >
                    <i class="fas fa-save mr-1"></i> Save Settings
                </button>
            </div>
        </form>
    </div>
    
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-bold mb-3 text-blue-800">How Alert Thresholds Work</h3>
        <p class="text-gray-700 mb-3">
            When the AI detects a sound with confidence above the threshold, an alert will be triggered.
        </p>
        <ul class="list-disc pl-6 text-gray-700 space-y-2">
            <li><strong>Chainsaw Detection:</strong> Alerts when chainsaw sounds are detected with confidence above the threshold</li>
            <li><strong>Truck Detection:</strong> Alerts when vehicle sounds are detected with confidence above the threshold</li>
            <li><strong>Explosion Detection:</strong> Alerts when explosive sounds are detected with confidence above the threshold</li>
        </ul>
    </div>
</div>