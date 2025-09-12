<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CityZipp - Scooter Rentals in Bacolod</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <!-- Hero Section -->
    <main class="hero">
        <div class="hero-content">
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php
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
                $firstName = explode(' ', $_SESSION['user_name'])[0];
                ?>
                <div class="welcome-banner fade-in">
                    <h2><?php echo $greeting; ?>, <?php echo htmlspecialchars($firstName); ?>! 👋</h2>
                    <p>Welcome back to CityZipp - ready for another adventure?</p>
                </div>
            <?php endif; ?>
            
            <h1 class="fade-in">
                Zip Through Bacolod in Style with <span class="cityzipp">CityZipp</span>
            </h1>
            
            <p class="slide-up">
                Explore the city your way — fast, fun, and eco-friendly scooter rentals that take you wherever Bacolod vibes lead you.
            </p>
            
            <div class="cta-buttons slide-up">
                <a href="book_ride.php" class="btn btn-primary">Book a ride</a>
                <a href="how-it-works.php" class="btn btn-secondary">Learn more</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-secondary">My Dashboard</a>
                    <a href="auth/logout.php" class="btn btn-secondary">Logout</a>
                <?php endif; ?>
            </div>
            
            <div class="social-proof slide-up">
                <div class="user-avatars">
                    <div class="avatar">J</div>
                    <div class="avatar">M</div>
                    <div class="avatar">S</div>
                    <div class="avatar">A</div>
                    <div class="avatar">K</div>
                </div>
                
                <div class="rating">
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="rating-text">| Rated by 100+ Users</span>
                </div>
            </div>
        </div>
    </main>

    <!-- Live Activity Popups -->
    <div id="activity-popups"></div>

    <!-- Chatbot -->
    <div id="chatbot-container" class="chatbot-container">
        <div id="chatbot-toggle" class="chatbot-toggle">
            <i class="fas fa-comments"></i>
            <span class="chatbot-badge">1</span>
        </div>
        
        <div id="chatbot-window" class="chatbot-window">
            <div class="chatbot-header">
                <div class="chatbot-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="chatbot-info">
                    <h4>CityZipp Assistant</h4>
                    <span class="status">Online</span>
                </div>
                <button id="chatbot-close" class="chatbot-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="chatbot-messages">
                <div class="message bot-message">
                    <div class="message-content">
                        <p>Hi! 👋 I'm your CityZipp assistant. How can I help you today?</p>
                    </div>
                    <div class="message-time">Just now</div>
                </div>
            </div>
            
            <div class="chatbot-input">
                <input type="text" id="chatbot-input-field" placeholder="Type your message...">
                <button id="chatbot-send" class="chatbot-send">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <?php require_once 'includes/how-it-works.php'; ?>
    <?php require_once 'includes/locations.php'; ?>
    <?php require_once 'includes/faq.php'; ?>
    <?php require_once 'includes/contact.php'; ?>
    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/chatbot.js"></script>
</body>
</html>
