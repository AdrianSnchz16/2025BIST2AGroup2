<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get current time for greeting
$hour = date('H');
$greeting = '';

if ($hour >= 5 && $hour < 12) {
    $greeting = 'Good morning';
} elseif ($hour >= 12 && $hour < 17) {
    $greeting = 'Good afternoon';
} elseif ($hour >= 17 && $hour < 21) {
    $greeting = 'Good evening';
} else {
    $greeting = 'Good night';
}

// Get user's first name
$firstName = explode(' ', $_SESSION['user_name'])[0];

// Get user's profile picture
$profile_picture = null;
try {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("
        SELECT up.profile_picture 
        FROM user_profiles up 
        WHERE up.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $profile_data = $stmt->fetch();
    
    if ($profile_data && $profile_data['profile_picture']) {
        $profile_picture = $profile_data['profile_picture'];
    }
} catch (Exception $e) {
    // If there's an error, just continue without profile picture
    error_log("Error fetching profile picture: " . $e->getMessage());
}

// Set redirect timer (5 seconds)
$redirectTime = 5;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - CityZipp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/welcome-dashboard.css">
</head>
<body>
    <div class="welcome-card">
            <div class="welcome-icon">
                <?php if ($profile_picture): ?>
                    <img src="<?php echo htmlspecialchars($profile_picture); ?>" alt="Profile Picture">
                <?php else: ?>
                    <i class="fas fa-scooter"></i>
                <?php endif; ?>
            </div>
            
            <h1 class="greeting-text"><?php echo $greeting; ?></h1>
            <h2 class="user-name"><?php echo htmlspecialchars($firstName); ?></h2>
            
            <p class="welcome-message">
                Welcome to CityZipp! Your adventure through Bacolod starts now. 
                Ready to zip through the city in style?
            </p>
            
            <div class="redirect-info">
                <p class="redirect-text">Redirecting you to the main page in:</p>
                <div class="countdown" id="countdown"><?php echo $redirectTime; ?></div>
            </div>
            
            <div class="action-buttons">
                <a href="index.php" class="btn-welcome btn-primary">
                    <i class="fas fa-rocket"></i>
                    Start Exploring
                </a>
                <a href="dashboard.php" class="btn-welcome btn-secondary">
                    <i class="fas fa-user"></i>
                    My Dashboard
                </a>
            </div>
        </div>

    <script src="assets/js/welcome-dashboard.js"></script>
    <script>
        // Initialize the welcome dashboard with redirect time
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof window.initWelcomeDashboard === 'function') {
                window.initWelcomeDashboard(<?php echo $redirectTime; ?>);
            }
        });
    </script>
</body>
</html>
