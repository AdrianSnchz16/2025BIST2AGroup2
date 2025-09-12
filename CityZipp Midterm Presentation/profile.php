<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user data
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header('Location: auth/logout.php');
        exit();
    }
} catch (Exception $e) {
    $_SESSION['error'] = 'Error loading profile data.';
    header('Location: dashboard.php');
    exit();
}

// Handle profile update
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = sanitizeInput($_POST['first_name'] ?? '');
    $last_name = sanitizeInput($_POST['last_name'] ?? '');
    $phone = sanitizeInput($_POST['phone'] ?? '');
    $newsletter = isset($_POST['newsletter']);
    
    if (empty($first_name) || empty($last_name) || empty($phone)) {
        $error_message = 'Please fill in all required fields.';
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ?, newsletter_subscribed = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$first_name, $last_name, $phone, $newsletter ? 1 : 0, $_SESSION['user_id']]);
            
            // Update session data
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            
            $success_message = 'Profile updated successfully!';
            
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $user = $stmt->fetch();
            
        } catch (Exception $e) {
            $error_message = 'Error updating profile. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - CityZipp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/profile.css">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="profile-container">
        <div class="profile-header fade-in">
            <h1>My Profile</h1>
            <p>Manage your personal information and preferences</p>
            
            <!-- Profile Statistics -->
                    <div class="profile-stats slide-up responsive-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo date('M Y', strtotime($user['created_at'])); ?></div>
                <div class="stat-label">Member Since</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo ucfirst($user['status']); ?></div>
                <div class="stat-label">Account Status</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $user['newsletter_subscribed'] ? 'Yes' : 'No'; ?></div>
                <div class="stat-label">Newsletter</div>
            </div>
        </div>
        </div>

        <!-- Profile Navigation -->
        <div class="profile-navigation slide-up flex-mobile-wrap">
            <a href="#personal" class="nav-tab active">Personal Info</a>
            <a href="#account" class="nav-tab">Account Details</a>
            <a href="#preferences" class="nav-tab">Preferences</a>
        </div>

        <div class="profile-card">
            <?php if ($success_message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo htmlspecialchars($success_message); ?>
                </div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="profile-section" id="personal">
                    <h3><i class="fas fa-user"></i> Personal Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" 
                                   value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" 
                                   value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                        <small style="color: #718096; font-size: 0.9rem;">Email cannot be changed</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                    </div>
                </div>

                <div class="profile-section" id="account">
                    <h3><i class="fas fa-calendar"></i> Account Details</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="birth_date">Date of Birth</label>
                            <input type="date" id="birth_date" 
                                   value="<?php echo htmlspecialchars($user['birth_date']); ?>" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label for="license_number">Driver's License</label>
                            <input type="text" id="license_number" 
                                   value="<?php echo htmlspecialchars($user['license_number']); ?>" readonly>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="status">Account Status</label>
                        <select id="status" readonly>
                            <option value="<?php echo htmlspecialchars($user['status']); ?>" selected>
                                <?php echo ucfirst(htmlspecialchars($user['status'])); ?>
                            </option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="created_at">Member Since</label>
                        <input type="text" id="created_at" 
                               value="<?php echo date('F j, Y', strtotime($user['created_at'])); ?>" readonly>
                    </div>
                </div>

                <div class="profile-section" id="preferences">
                    <h3><i class="fas fa-bell"></i> Preferences</h3>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" id="newsletter" name="newsletter" 
                               <?php echo $user['newsletter_subscribed'] ? 'checked' : ''; ?>>
                        <label for="newsletter">Subscribe to our newsletter for updates and promotions</label>
                    </div>
                </div>

                <div class="profile-actions">
                    <div class="action-left">
                        <button type="submit" class="btn-profile btn-primary">
                            <i class="fas fa-save"></i>
                            Save Changes
                        </button>
                        <a href="dashboard.php" class="btn-profile btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Back to Dashboard
                        </a>
                    </div>
                    
                    <div class="action-right">
                        <a href="change_password.php" class="btn-profile btn-secondary">
                            <i class="fas fa-key"></i>
                            Change Password
                        </a>
                        <a href="delete_account.php" class="btn-profile btn-danger" onclick="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
                            <i class="fas fa-trash"></i>
                            Delete Account
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/profile.js"></script>
</body>
</html>
