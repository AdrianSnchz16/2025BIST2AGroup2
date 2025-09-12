<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - CityZipp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="faq">
        <div class="container">
            <div class="section-header">
                <h2 class="fade-in" style="padding-top: 4rem;">Frequently Asked Questions</h2>
                <p class="slide-up">Everything you need to know about CityZipp</p>
            </div>
            
            <div class="faq-container">
                <div class="faq-item fade-in">
                    <div class="faq-question">
                        <h3>How old do I need to be to rent a scooter?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>You must be at least 18 years old with a valid government-issued ID to rent a scooter from CityZipp.</p>
                    </div>
                </div>
                
                <div class="faq-item fade-in">
                    <div class="faq-question">
                        <h3>What happens if I damage the scooter?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>All our scooters are fully insured. Minor damages are covered, but you'll be responsible for any major damages due to negligence.</p>
                    </div>
                </div>
                
                <div class="faq-item fade-in">
                    <div class="faq-question">
                        <h3>Can I extend my rental time?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! You can extend your rental through the CityZipp app up to 2 hours before your scheduled return time.</p>
                    </div>
                </div>
                
                <div class="faq-item fade-in">
                    <div class="faq-question">
                        <h3>What payment methods do you accept?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We accept all major credit cards, debit cards, GCash, PayMaya, and cash payments at our service centers.</p>
                    </div>
                </div>
            </div>

            <div class="section-header" style="margin-top:3rem;">
                <h2 class="fade-in">Rental Basics at a Glance</h2>
                <p class="slide-up">A quick summary of what matters before you book.</p>
            </div>

            <div class="features-grid features-row">
                <div class="feature fade-in">
                    <i class="fas fa-id-card"></i>
                    <h4>Requirements</h4>
                    <p>Valid ID, minimum age, and a working mobile number for contact.</p>
                </div>
                <div class="feature fade-in">
                    <i class="fas fa-wallet"></i>
                    <h4>Payment</h4>
                    <p>Pay at pickup or online; deposits may apply for longer trips.</p>
                </div>
                <div class="feature fade-in">
                    <i class="fas fa-undo"></i>
                    <h4>Returns</h4>
                    <p>Return at any listed spot during operating hours—no stress.</p>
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


