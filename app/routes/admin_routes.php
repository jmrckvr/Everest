<?php

/**
 * Admin Routes Middleware
 * Enforces admin-only access to protected admin pages and routes
 * Include this at the top of each admin page
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Import auth if not already imported
if (!isset($auth)) {
    include_once(__DIR__ . '/../config/auth.php');
}

/**
 * RequireAdminAccess - Check and enforce admin access
 * Call this function at the start of each admin page
 */
function requireAdminAccess()
{
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        header('Location: /Login');
        exit('Access denied: Please log in');
    }

    // Check if user has admin role
    if (($_SESSION['role'] ?? 'customer') !== 'admin') {
        // If customer trying to access admin panel, redirect to user homepage
        header('Location: /User_Homepage');
        exit('Access denied: Admin access required');
    }
}

/**
 * GetAdminPath - Generate correct path based on current location
 * Handles relative path generation for includes
 */
function getAdminPath($page)
{
    $base = dirname(dirname(__DIR__)) . '/app/pages/';
    return $page;
}

/**
 * IsAdminAccessible - Check if current user can access admin pages
 * Returns: true if admin, false otherwise
 */
function isAdminAccessible()
{
    if (!isset($_SESSION['user_id'])) {
        return false;
    }

    return ($_SESSION['role'] ?? 'customer') === 'admin';
}

/**
 * AdminRedirect - Redirect non-admin users appropriately
 * Called if a user tries to access admin resources without permission
 */
function adminRedirect()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: /Login');
    } else {
        header('Location: /User_Homepage');
    }
    exit;
}

/**
 * RequireLogin - Check if user is logged in, redirect to login if not
 */
function requireLogin()
{
    if (!isset($_SESSION['user_id'])) {
        header('Location: /Login');
        exit('Please log in first');
    }
}

/**
 * GetCurrentUserRole - Get the role of currently logged-in user
 */
function getCurrentUserRole()
{
    return $_SESSION['role'] ?? 'guest';
}

/**
 * Log admin action - Record admin activity for audit trail
 * (Useful for tracking admin modifications)
 */
function logAdminAction($action, $details = '')
{
    $user_id = $_SESSION['user_id'] ?? null;
    $user_email = $_SESSION['email'] ?? 'unknown';
    $timestamp = date('Y-m-d H:i:s');

    // In production, this could be stored in a database table
    // For now, log to a file or return for logging
    $log_entry = "[{$timestamp}] Admin {$user_email} (ID: {$user_id}): {$action}";
    if ($details) {
        $log_entry .= " - {$details}";
    }

    // Could implement file logging or database logging here
    // error_log($log_entry);

    return $log_entry;
}

// Export functions for use
