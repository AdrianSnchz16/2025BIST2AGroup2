<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>How It Works - CityZipp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php require_once 'includes/header.php' ?>

    <main class="how-it-works">
        <div class="container">
            <div class="section-header">                
                <h2 class="fade-in" style="padding-top: 4rem;">How CityZipp Works</h2>
                <p class="slide-up">Get your scooter in few simple steps</p>
            </div>

            <div class="cta-buttons slide-up">
                <a href="how-it-works.php" class="btn btn-primary">Click Here to See Guidelines</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-secondary">My Dashboard</a>
                    <a href="auth/logout.php" class="btn btn-secondary">Logout</a>
                <?php endif; ?>
            </div> 
            
            <div class="steps-container">
                <div class="step fade-in">
                    <div class="step-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="step-number">1</div>
                    <h3>Book Your Ride</h3>
                    <p>Open the CityZipp app, choose your preferred scooter model, and select your pickup location. Booking takes less than 2 minutes!</p>
                </div>
                
                <div class="step fade-in">
                    <div class="step-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="step-number">2</div>
                    <h3>Pick Up & Go</h3>
                    <p>Head to your selected pickup point, scan the QR code on your scooter, and you're ready to explore Bacolod!</p>
                </div>
                
                <div class="step fade-in">
                    <div class="step-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="step-number">3</div>
                    <h3>Return & Pay</h3>
                    <p>Drop off your scooter at any designated return point, and we'll automatically charge your account. No hidden fees!</p>
                </div>
            </div>
            
            <div class="features-grid">
                <div class="feature slide-up">
                    <i class="fas fa-clock"></i>
                    <h4>24/7 Availability</h4>
                    <p>Rent scooters anytime, day or night</p>
                </div>
                
                <div class="feature slide-up">
                    <i class="fas fa-leaf"></i>
                    <h4>Eco-Friendly</h4>
                    <p>Electric scooters for a greener Bacolod</p>
                </div>
                
                <div class="feature slide-up">
                    <i class="fas fa-shield-alt"></i>
                    <h4>Fully Insured</h4>
                    <p>Comprehensive coverage for your peace of mind</p>
                </div>
                
                <div class="feature slide-up">
                    <i class="fas fa-headset"></i>
                    <h4>24/7 Support</h4>
                    <p>Help whenever you need it</p>
                </div>
            </div>

            <div class="section-header" style="margin-top:3rem;">
                <h2 class="fade-in">Why CityZipp Works Better</h2>
                <p class="slide-up">Clarity at every step—fair pricing, safety-first, and quick support.</p>
            </div>

            <div class="features-grid features-row">
                <div class="feature fade-in">
                    <i class="fas fa-receipt"></i>
                    <h4>Transparent Pricing</h4>
                    <p>No hidden fees. See your estimate before you book and pay securely.</p>
                </div>
                <div class="feature fade-in">
                    <i class="fas fa-hard-hat"></i>
                    <h4>Safety Orientation</h4>
                    <p>Quick briefing, helmets included, and clearly posted guidelines.</p>
                </div>
                <div class="feature fade-in">
                    <i class="fas fa-headset"></i>
                    <h4>Rapid Support</h4>
                    <p>Get help via phone or message if anything comes up during your ride.</p>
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

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/chatbot.js"></script>
</body>
</html>


