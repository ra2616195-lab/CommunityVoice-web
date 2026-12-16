<?php
/**
 * Application Constants and Helper Functions
 * This file contains global constants and utility functions
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base URL for the application (change this to your local URL)
define('BASE_URL', '');

// Upload directory for suggestion images
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', '/assets/uploads/');

// Maximum upload file size (2MB)
define('MAX_FILE_SIZE', 2 * 1024 * 1024);

// Allowed image file extensions
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);

/**
 * Check if user is logged in
 * @return bool True if user is logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

/**
 * Check if user has specific role
 * @param string $role Role to check (admin, employee, citizen)
 * @return bool True if user has the role, false otherwise
 */
function hasRole($role) {
    return isLoggedIn() && $_SESSION['user_role'] === $role;
}

/**
 * Redirect to specific page
 * @param string $page Page to redirect to
 */
function redirect($page) {
    header("Location: " . $page);
    exit();
}

/**
 * Check if user is authorized to access page
 * If not, redirect to appropriate page
 * @param array $allowedRoles Array of allowed roles
 */
function requireRole($allowedRoles = []) {
    if (!isLoggedIn()) {
        redirect('/auth/login.php');
    }

    if (!empty($allowedRoles) && !in_array($_SESSION['user_role'], $allowedRoles)) {
        redirect('/index.php');
    }
}

/**
 * Sanitize input data to prevent XSS attacks
 * @param string $data Input data to sanitize
 * @return string Sanitized data
 */
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Format date for display
 * @param string $date Date string
 * @return string Formatted date
 */
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

/**
 * Format date and time for display
 * @param string $date Date string
 * @return string Formatted date and time
 */
function formatDateTime($date) {
    return date('M d, Y h:i A', strtotime($date));
}

/**
 * Get status badge HTML based on status
 * @param string $status Status (pending, reviewed, forwarded, rejected)
 * @return string HTML for status badge
 */
function getStatusBadge($status) {
    $badges = [
        'pending' => '<span class="badge bg-warning text-dark">Pending</span>',
        'reviewed' => '<span class="badge bg-info">Reviewed</span>',
        'forwarded' => '<span class="badge bg-success">Forwarded</span>',
        'rejected' => '<span class="badge bg-danger">Rejected</span>'
    ];

    return $badges[$status] ?? '<span class="badge bg-secondary">Unknown</span>';
}

/**
 * Set flash message in session
 * @param string $type Message type (success, error, warning, info)
 * @param string $message Message text
 */
function setFlash($type, $message) {
    $_SESSION['flash_type'] = $type;
    $_SESSION['flash_message'] = $message;
}

/**
 * Get and clear flash message from session
 * @return array|null Flash message array or null
 */
function getFlash() {
    if (isset($_SESSION['flash_message'])) {
        $flash = [
            'type' => $_SESSION['flash_type'],
            'message' => $_SESSION['flash_message']
        ];
        unset($_SESSION['flash_type']);
        unset($_SESSION['flash_message']);
        return $flash;
    }
    return null;
}

/**
 * Upload image file
 * @param array $file File from $_FILES
 * @return array Result array with success status and filename/error
 */
function uploadImage($file) {
    // Check if file was uploaded
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => true, 'filename' => null];
    }

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'File upload error'];
    }

    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'error' => 'File size exceeds 2MB limit'];
    }

    // Check file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, and GIF allowed'];
    }

    // Generate unique filename
    $filename = uniqid() . '_' . time() . '.' . $extension;
    $destination = UPLOAD_DIR . $filename;

    // Create upload directory if it doesn't exist
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ['success' => true, 'filename' => $filename];
    }

    return ['success' => false, 'error' => 'Failed to save file'];
}

?>
