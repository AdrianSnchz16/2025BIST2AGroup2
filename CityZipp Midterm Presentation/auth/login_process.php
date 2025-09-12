<?php
session_start();
require_once '../config/database.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../login.php');
    exit();
}

// Validate CSRF token (temporarily disabled for testing)
// if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
//     $_SESSION['login_error'] = 'Invalid request. Please try again.';
//     header('Location: ../login.php');
//     exit();
// }

// Sanitize input
$email = sanitizeInput($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$remember_me = isset($_POST['remember_me']);

// Validate input
if (empty($email) || empty($password)) {
    $_SESSION['login_error'] = 'Please fill in all required fields.';
    header('Location: ../login.php');
    exit();
}

if (!validateEmail($email)) {
    $_SESSION['login_error'] = 'Please enter a valid email address.';
    header('Location: ../login.php');
    exit();
}

try {
    $pdo = getDBConnection();
    
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id, email, password, first_name, last_name, status, login_attempts, last_login_attempt FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if (!$user) {
        $_SESSION['login_error'] = 'Invalid email or password.';
        header('Location: ../login.php');
        exit();
    }
    
    // Check if account is active
    if ($user['status'] !== 'active') {
        $_SESSION['login_error'] = 'Your account is not active. Please contact support.';
        header('Location: ../login.php');
        exit();
    }
    
    // Check login attempts
    if ($user['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
        $last_attempt = strtotime($user['last_login_attempt']);
        $time_diff = time() - $last_attempt;
        
        if ($time_diff < LOGIN_TIMEOUT) {
            $remaining_time = ceil((LOGIN_TIMEOUT - $time_diff) / 60);
            $_SESSION['login_error'] = "Too many login attempts. Please try again in {$remaining_time} minutes.";
            header('Location: ../login.php');
            exit();
        } else {
            // Reset login attempts after timeout
            $stmt = $pdo->prepare("UPDATE users SET login_attempts = 0 WHERE id = ?");
            $stmt->execute([$user['id']]);
        }
    }
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        // Increment login attempts
        $stmt = $pdo->prepare("UPDATE users SET login_attempts = login_attempts + 1, last_login_attempt = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        $_SESSION['login_error'] = 'Invalid email or password.';
        header('Location: ../login.php');
        exit();
    }
    
    // Reset login attempts on successful login
    $stmt = $pdo->prepare("UPDATE users SET login_attempts = 0, last_login = NOW() WHERE id = ?");
    $stmt->execute([$user['id']]);
    
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
    $_SESSION['login_time'] = time();
    
    // Set remember me cookie if requested
    if ($remember_me) {
        $token = bin2hex(random_bytes(32));
        $expires = time() + (30 * 24 * 60 * 60); // 30 days
        
        // Store remember me token in database
        $stmt = $pdo->prepare("UPDATE users SET remember_token = ?, remember_token_expires = ? WHERE id = ?");
        $stmt->execute([$token, date('Y-m-d H:i:s', $expires), $user['id']]);
        
        // Set cookie
        setcookie('remember_token', $token, $expires, '/', '', true, true);
    }
    
    // Log successful login
    logActivity('user_login', 'User logged in successfully', $user['id']);
    
    // Redirect to welcome dashboard
    header('Location: ../welcome_dashboard.php');
    exit();
    
} catch (PDOException $e) {
    if (DEBUG_MODE) {
        $_SESSION['login_error'] = 'Database error: ' . $e->getMessage();
    } else {
        $_SESSION['login_error'] = 'An error occurred. Please try again later.';
    }
    
    logActivity('login_error', 'Database error during login: ' . $e->getMessage());
    header('Location: ../login.php');
    exit();
} catch (Exception $e) {
    if (DEBUG_MODE) {
        $_SESSION['login_error'] = 'System error: ' . $e->getMessage();
    } else {
        $_SESSION['login_error'] = 'An error occurred. Please try again later.';
    }
    
    logActivity('login_error', 'System error during login: ' . $e->getMessage());
    header('Location: ../login.php');
    exit();
}
?>
