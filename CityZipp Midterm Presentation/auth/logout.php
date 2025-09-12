<?php
session_start();
require_once '../config/database.php';

// Log the logout activity if user was logged in
if (isset($_SESSION['user_id'])) {
    logActivity('user_logout', 'User logged out successfully', $_SESSION['user_id']);
}

// Clear remember me cookie if it exists
if (isset($_COOKIE['remember_token'])) {
    try {
        $pdo = getDBConnection();
        $stmt = $pdo->prepare("UPDATE users SET remember_token = NULL, remember_token_expires = NULL WHERE remember_token = ?");
        $stmt->execute([$_COOKIE['remember_token']]);
    } catch (Exception $e) {
        // Log error but don't stop logout process
        logActivity('logout_error', 'Error clearing remember token: ' . $e->getMessage());
    }
    
    // Remove the cookie
    setcookie('remember_token', '', time() - 3600, '/', '', true, true);
}

// Destroy session
session_destroy();

// Redirect to home page
header('Location: ../index.php');
exit();
?>
