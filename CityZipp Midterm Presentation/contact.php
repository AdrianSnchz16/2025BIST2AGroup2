<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - CityZipp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="contact">
        <div class="container">
            <div class="section-header">
                <h2 class="fade-in" style="padding-top: 4rem;">Get In Touch</h2>
                <p class="slide-up">We'd love to hear from you</p>
            </div>
            
            <div class="contact-content">
                <div class="contact-info fade-in">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h4>Call Us</h4>
                            <p>+63 912 345 6789</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email Us</h4>
                            <p>hello@cityzipp.ph</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Visit Us</h4>
                            <p>123 Lacson Street, Bacolod City, Negros Occidental</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h4>Business Hours</h4>
                            <p>Monday - Sunday: 6:00 AM - 10:00 PM</p>
                        </div>
                    </div>
                </div>
                
                <form class="contact-form slide-up" action="process_contact.php" method="POST">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Your Name" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Your Phone Number">
                    </div>
                    
                    <div class="form-group">
                        <select name="subject" required>
                            <option value="">Select Subject</option>
                            <option value="general">General Inquiry</option>
                            <option value="support">Technical Support</option>
                            <option value="billing">Billing Question</option>
                            <option value="partnership">Partnership</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Message" rows="5" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>

            <div class="section-header" style="margin-top:3rem;">
                <h2 class="fade-in">Visit or Reach Us</h2>
                <p class="slide-up">Multiple ways to get support or plan your pickup.</p>
            </div>

            <div class="features-grid features-row">
                <div class="feature fade-in">
                    <i class="fas fa-phone-alt"></i>
                    <h4>Hotline</h4>
                    <p>Call us during operating hours for quick assistance and bookings.</p>
                </div>
                <div class="feature fade-in">
                    <i class="fas fa-map-signs"></i>
                    <h4>On-site Help</h4>
                    <p>Drop by our kiosks at City Hall, SM City, or the airport desk.</p>
                </div>
                <div class="feature fade-in">
                    <i class="fas fa-bell"></i>
                    <h4>Notifications</h4>
                    <p>Opt in to receive pickup reminders and return notices via SMS.</p>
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


