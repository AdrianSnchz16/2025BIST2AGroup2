<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CityZipp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="dashboard-container">
        <div class="welcome-banner">
            <div class="profile-section">
                <div class="profile-picture">
                    <?php if ($profile_picture): ?>
                        <img src="<?php echo htmlspecialchars($profile_picture); ?>" alt="Profile Picture">
                    <?php else: ?>
                        <i class="fas fa-user"></i>
                    <?php endif; ?>
                </div>
            </div>
            <div class="welcome-text">
                <h2>Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h2>
                <p>Manage your CityZipp account and scooter rentals</p>
            </div>
        </div>

        <div class="dashboard-header">
            <h1>Your Dashboard</h1>
            <p>Everything you need to manage your CityZipp experience</p>
        </div>

        <div class="dashboard-grid">
            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon primary">
                        <i class="fas fa-motorcycle"></i>
                    </div>
                    <h3 class="card-title">Book a Ride</h3>
                </div>
                <div class="card-content">
                    <p>Ready to explore Bacolod? Book your scooter rental now and start your adventure!</p>
                </div>
                <div class="card-actions">
                    <a href="book_ride.php" class="btn-dashboard">
                        <i class="fas fa-arrow-right"></i>
                        Book Now
                    </a>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon success">
                        <i class="fas fa-history"></i>
                    </div>
                    <h3 class="card-title">Rental History</h3>
                </div>
                <div class="card-content">
                    <p>View your past scooter rentals, routes taken, and rental history.</p>
                </div>
                <div class="card-actions">
                    <a href="#" class="btn-dashboard">
                        <i class="fas fa-arrow-right"></i>
                        View History
                    </a>
                </div>
            </div>

                            <div class="dashboard-card">
                    <div class="card-header">
                        <div class="card-icon warning">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h3 class="card-title">Profile Settings</h3>
                    </div>
                    <div class="card-content">
                        <p>Update your personal information, contact details, and account preferences.</p>
                    </div>
                    <div class="card-actions">
                        <a href="profile.php" class="btn-dashboard">
                            <i class="fas fa-arrow-right"></i>
                            Edit Profile
                        </a>
                    </div>
                </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon info">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3 class="card-title">Support</h3>
                </div>
                <div class="card-content">
                    <p>Need help? Contact our support team or check our FAQ section.</p>
                </div>
                <div class="card-actions">
                    <a href="#contact" class="btn-dashboard">
                        <i class="fas fa-arrow-right"></i>
                        Get Help
                    </a>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon success">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h3 class="card-title">Favorite Locations</h3>
                </div>
                <div class="card-content">
                    <p>Save your favorite pickup and drop-off locations for quick access.</p>
                </div>
                <div class="card-actions">
                    <a href="#" class="btn-dashboard">
                        <i class="fas fa-arrow-right"></i>
                        Manage Locations
                    </a>
                </div>
            </div>

            <div class="dashboard-card">
                <div class="card-header">
                    <div class="card-icon primary">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h3 class="card-title">Payment Methods</h3>
                </div>
                <div class="card-content">
                    <p>Manage your payment methods and view billing history.</p>
                </div>
                <div class="card-actions">
                    <a href="#" class="btn-dashboard">
                        <i class="fas fa-arrow-right"></i>
                        Manage Payments
                    </a>
                </div>
            </div>
        </div>
    </main>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
