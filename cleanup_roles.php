<?php
/**
 * Cleanup Roles Script
 * 
 * This script removes any unused role-related code and files from the system.
 * It identifies and lists files that may contain references to old roles.
 */

echo "Cleaning up unused role-related code...\n";
echo "=====================================\n\n";

// Define old roles that should no longer be used
$oldRoles = [
    'environmental_officer',
    'response_officer',
    'ngo_watch',
    'lgu',
    'denr',
    'env_protection_group',
    'system_admin',
    'super_admin',
    'barangay_patrol'
];

// Files to check for old role references
$filesToCheck = [
    'views/admin_panel.php',
    'views/patrol_deployment.php',
    'views/comprehensive_dashboard.php',
    'dashboard.php',
    'register.php',
    'login.php'
];

echo "Checking for references to old roles...\n";
echo "-------------------------------------\n";

$foundReferences = [];

foreach ($filesToCheck as $file) {
    $filePath = __DIR__ . '/' . $file;
    
    if (file_exists($filePath)) {
        $content = file_get_contents($filePath);
        $fileReferences = [];
        
        foreach ($oldRoles as $role) {
            if (strpos($content, $role) !== false) {
                $fileReferences[] = $role;
            }
        }
        
        if (!empty($fileReferences)) {
            $foundReferences[$file] = array_unique($fileReferences);
            echo "$file contains references to: " . implode(', ', $fileReferences) . "\n";
        }
    }
}

if (empty($foundReferences)) {
    echo "No references to old roles found in checked files.\n";
} else {
    echo "\nAction required: Please review the above files and remove references to old roles.\n";
}

echo "\nCleanup analysis complete!\n";
echo "Note: This script only identifies potential issues. Manual cleanup may still be required.\n";
?>