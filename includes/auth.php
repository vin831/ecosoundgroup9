<?php
/**
 * Authentication and Authorization Helper
 * Provides functions for checking user roles and permissions
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Redirect to login page if user is not logged in
 */
function require_login() {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Get current user's role
 * @return string|null
 */
function get_user_role() {
    return isset($_SESSION['role']) ? $_SESSION['role'] : null;
}

/**
 * Check if current user is an administrator
 * @return bool
 */
function is_admin() {
    return get_user_role() === 'admin';
}

/**
 * Check if current user is a forest ranger
 * @return bool
 */
function is_forest_ranger() {
    return get_user_role() === 'forest_ranger';
}

/**
 * Require administrator privileges
 * Redirects to dashboard or shows access denied if user is not admin
 * @param bool $redirect Whether to redirect or just return false
 * @return bool
 */
function require_admin($redirect = true) {
    if (!is_logged_in()) {
        if ($redirect) {
            header('Location: login.php');
            exit;
        }
        return false;
    }
    
    if (!is_admin()) {
        if ($redirect) {
            // Show access denied message or redirect to dashboard
            $_SESSION['error'] = 'Access denied. Administrator privileges required.';
            header('Location: dashboard.php');
            exit;
        }
        return false;
    }
    
    return true;
}

/**
 * Check if user has permission to access a specific page
 * @param string $page The page to check access for
 * @return bool
 */
function can_access_page($page) {
    // Pages accessible to all logged-in users
    $public_pages = [
        'dashboard',
        'live_monitoring',
        'sound_logs',
        'analytics',
        'account_settings'
    ];
    
    // Pages that require admin access
    $admin_only_pages = [
        'user_management',
        'admin_panel',
        'sensor_management',
        'system_settings',
        'export_data'
    ];
    
    // Check if it's a public page
    if (in_array($page, $public_pages)) {
        return true;
    }
    
    // Check if it's an admin-only page
    if (in_array($page, $admin_only_pages)) {
        return is_admin();
    }
    
    // Default to allowing access (you can change this behavior)
    return true;
}

/**
 * Redirect user if they don't have access to the current page
 * @param string $page The current page
 */
function enforce_page_access($page) {
    if (!can_access_page($page)) {
        $_SESSION['error'] = 'Access denied to this page.';
        header('Location: dashboard.php');
        exit;
    }
}

?>