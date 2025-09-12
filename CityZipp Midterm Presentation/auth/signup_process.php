<?php
session_start();
require_once '../config/database.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../signup.php');
    exit();
}

// Validate CSRF token
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
    $_SESSION['signup_error'] = 'Invalid request. Please try again.';
    header('Location: ../signup.php');
    exit();
}

// Sanitize input
$first_name = sanitizeInput($_POST['first_name'] ?? '');
$last_name = sanitizeInput($_POST['last_name'] ?? '');
$email = sanitizeInput($_POST['email'] ?? '');
$phone = sanitizeInput($_POST['phone'] ?? '');
$birth_date = $_POST['birth_date'] ?? '';
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$license_number = sanitizeInput($_POST['license_number'] ?? '');
$newsletter = isset($_POST['newsletter']);

// Validate input
if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || 
    empty($birth_date) || empty($password) || empty($confirm_password) || empty($license_number)) {
    $_SESSION['signup_error'] = 'Please fill in all required fields.';
    header('Location: ../signup.php');
    exit();
}

if (!validateEmail($email)) {
    $_SESSION['signup_error'] = 'Please enter a valid email address.';
    header('Location: ../signup.php');
    exit();
}

// Validate password
if (strlen($password) < 8) {
    $_SESSION['signup_error'] = 'Password must be at least 8 characters long.';
    header('Location: ../signup.php');
    exit();
}

if ($password !== $confirm_password) {
    $_SESSION['signup_error'] = 'Passwords do not match.';
    header('Location: ../signup.php');
    exit();
}

// Validate age (must be 18+)
$birth_timestamp = strtotime($birth_date);
$age = date('Y') - date('Y', $birth_timestamp);
if (date('md', $birth_timestamp) > date('md')) {
    $age--;
}

if ($age < 18) {
    $_SESSION['signup_error'] = 'You must be at least 18 years old to create an account.';
    header('Location: ../signup.php');
    exit();
}

// Validate phone number (basic Philippine format)
if (!preg_match('/^(\+63|0)[0-9]{9,10}$/', $phone)) {
    $_SESSION['signup_error'] = 'Please enter a valid Philippine phone number.';
    header('Location: ../signup.php');
    exit();
}

// Handle profile picture upload
$profile_picture_path = null;
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
    // Debug: Log upload attempt
    error_log("Profile picture upload attempt - File: " . $_FILES['profile_picture']['name'] . ", Size: " . $_FILES['profile_picture']['size']);
    $upload_dir = dirname(__DIR__) . '/uploads/profile_pictures/';
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    $file = $_FILES['profile_picture'];
    $file_type = $file['type'];
    $file_size = $file['size'];
    
    // Validate file type
    if (!in_array($file_type, $allowed_types)) {
        $_SESSION['signup_error'] = 'Invalid file type. Please upload JPG, PNG, or GIF images only.';
        header('Location: ../signup.php');
        exit();
    }
    
    // Additional security: Check file extension
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($file_extension, $allowed_extensions)) {
        $_SESSION['signup_error'] = 'Invalid file extension. Please upload JPG, PNG, or GIF images only.';
        header('Location: ../signup.php');
        exit();
    }
    
    // Additional security: Check if file is actually an image
    $image_info = getimagesize($file['tmp_name']);
    if ($image_info === false) {
        $_SESSION['signup_error'] = 'Invalid image file. Please upload a valid image.';
        header('Location: ../signup.php');
        exit();
    }
    
    // Validate file size
    if ($file_size > $max_size) {
        $_SESSION['signup_error'] = 'File size too large. Please upload images smaller than 5MB.';
        header('Location: ../signup.php');
        exit();
    }
    
    // Generate unique filename
    $unique_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $upload_path = $upload_dir . $unique_filename;
    
    // Debug: Check if upload directory exists and is writable
    error_log("Upload directory path: " . $upload_dir);
    error_log("Directory exists: " . (is_dir($upload_dir) ? 'Yes' : 'No'));
    error_log("Directory writable: " . (is_writable($upload_dir) ? 'Yes' : 'No'));
    
    if (!is_dir($upload_dir)) {
        $_SESSION['signup_error'] = 'Upload directory does not exist: ' . $upload_dir;
        header('Location: ../signup.php');
        exit();
    }
    
    if (!is_writable($upload_dir)) {
        $_SESSION['signup_error'] = 'Upload directory is not writable: ' . $upload_dir;
        header('Location: ../signup.php');
        exit();
    }
    
    // Move uploaded file
    error_log("Attempting to move file from: " . $file['tmp_name'] . " to: " . $upload_path);
    error_log("Source file exists: " . (file_exists($file['tmp_name']) ? 'Yes' : 'No'));
    error_log("Target directory writable: " . (is_writable(dirname($upload_path)) ? 'Yes' : 'No'));
    
    if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
        $error = error_get_last();
        error_log("Upload failed: " . ($error['message'] ?? 'Unknown error'));
        $_SESSION['signup_error'] = 'Failed to upload profile picture: ' . ($error['message'] ?? 'Unknown error');
        header('Location: ../signup.php');
        exit();
    }
    
    error_log("File uploaded successfully to: " . $upload_path);
    
    $profile_picture_path = 'uploads/profile_pictures/' . $unique_filename;
}

try {
    $pdo = getDBConnection();
    
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $_SESSION['signup_error'] = 'An account with this email address already exists.';
        header('Location: ../signup.php');
        exit();
    }
    
    // Check if phone already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE phone = ?");
    $stmt->execute([$phone]);
    if ($stmt->fetch()) {
        $_SESSION['signup_error'] = 'An account with this phone number already exists.';
        header('Location: ../signup.php');
        exit();
    }
    
    // Check if license number already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE license_number = ?");
    $stmt->execute([$license_number]);
    if ($stmt->fetch()) {
        $_SESSION['signup_error'] = 'This driver\'s license number is already registered.';
        header('Location: ../signup.php');
        exit();
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Generate verification token
    $verification_token = bin2hex(random_bytes(32));
    
    // Insert new user
    $stmt = $pdo->prepare("
        INSERT INTO users (
            first_name, last_name, email, phone, birth_date, password, 
            license_number, newsletter_subscribed, verification_token, 
            status, created_at, updated_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW(), NOW())
    ");
    
    $stmt->execute([
        $first_name, $last_name, $email, $phone, $birth_date, 
        $hashed_password, $license_number, $newsletter ? 1 : 0, $verification_token
    ]);
    
    $user_id = $pdo->lastInsertId();
    
    // Insert profile picture into user_profiles table if provided
    if ($profile_picture_path) {
        $stmt = $pdo->prepare("
            INSERT INTO user_profiles (user_id, profile_picture, created_at, updated_at) 
            VALUES (?, ?, NOW(), NOW())
        ");
        $stmt->execute([$user_id, $profile_picture_path]);
    }
    
    // Send verification email (placeholder - implement actual email sending)
    // sendVerificationEmail($email, $verification_token, $first_name);
    
    // Log successful signup
    logActivity('user_signup', 'New user registered successfully', $user_id);
    
    // Set success message
    $_SESSION['success_message'] = 'Account created successfully! You can now log in with your new account.';
    
    // Redirect to login page with success message
    header('Location: ../login.php');
    exit();
    
} catch (PDOException $e) {
    if (DEBUG_MODE) {
        $_SESSION['signup_error'] = 'Database error: ' . $e->getMessage();
    } else {
        $_SESSION['signup_error'] = 'An error occurred during registration. Please try again later.';
    }
    
    logActivity('signup_error', 'Database error during signup: ' . $e->getMessage());
    header('Location: ../signup.php');
    exit();
} catch (Exception $e) {
    if (DEBUG_MODE) {
        $_SESSION['signup_error'] = 'System error: ' . $e->getMessage();
    } else {
        $_SESSION['signup_error'] = 'An error occurred during registration. Please try again later.';
    }
    
    logActivity('signup_error', 'System error during signup: ' . $e->getMessage());
    header('Location: ../signup.php');
    exit();
}

// Function to send verification email (placeholder)
function sendVerificationEmail($email, $token, $name) {
    // Implement actual email sending logic here
    // You can use PHPMailer, SendGrid, or other email services
    
    $verification_link = SITE_URL . '/auth/verify.php?token=' . $token;
    
    $subject = 'Verify your CityZipp account';
    $message = "
    Hello {$name},
    
    Thank you for creating your CityZipp account! Please click the link below to verify your email address:
    
    {$verification_link}
    
    If you didn't create this account, please ignore this email.
    
    Best regards,
    The CityZipp Team
    ";
    
    // For now, just log the email (implement actual sending later)
    logActivity('verification_email_sent', "Verification email sent to {$email}");
}
?>
