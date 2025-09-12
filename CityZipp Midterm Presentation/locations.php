<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Locations - CityZipp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="locations">
        <div class="container">
            <div class="section-header">
                <h2 class="fade-in" style="padding-top: 3rem;">CityZipp Locations</h2>
                <p class="slide-up">Choose a convenient CityZipp hub around Bacolod City. Each location offers quick pickup, full-charge swap, and friendly staff to get you rolling in minutes.</p>
                <div class="cta-buttons" style="margin-top: 2rem;">
                    <a href="locations.php" class="btn btn-primary">See All Locations</a>
                    <a href="book_ride.php" class="btn btn-secondary">Book Now</a>
                </div>
            </div>

            <!-- Fleet Overview Section -->
            <div class="fleet-overview">
                <div class="overview-cards">
                    <div class="overview-card fade-in">
                        <div class="overview-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>9 Strategic Hubs</h3>
                        <p>Conveniently located across Bacolod City and surrounding areas</p>
                    </div>
                    
                    <div class="overview-card fade-in">
                        <div class="overview-icon">
                            <i class="fas fa-motorcycle"></i>
                        </div>
                        <h3>136 Scooters</h3>
                        <p>Total fleet available across all locations</p>
                    </div>
                    
                    <div class="overview-card fade-in">
                        <div class="overview-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3>24/7 Service</h3>
                        <p>Round-the-clock availability at every location</p>
                    </div>
                    
                    <div class="overview-card fade-in">
                        <div class="overview-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Secure Parking</h3>
                        <p>Safe and monitored parking areas at all hubs</p>
                    </div>
                </div>
            </div>
            
            <div class="locations-grid">
                <!-- Location 1 -->
                <div class="location-card fade-in">
                    <div class="location-header">
                        <div class="location-badge">Government Hub</div>
                        <div class="location-icon">
                            <i class="fas fa-landmark"></i>
                        </div>
                    </div>
                    <h3>Government Center</h3>
                    <p>Circumferential Rd, Brgy. Villamonte, Bacolod City</p>
                    
                    <div class="location-details">
                        <span><i class="fas fa-clock"></i> 24/7 Available</span>
                        <span><i class="fas fa-motorcycle"></i> 15 scooters available</span>
                    </div>
                    
                    <div class="location-features">
                        <span class="feature-tag">Government Access</span>
                        <span class="feature-tag">24/7 Service</span>
                        <span class="feature-tag">Secure Parking</span>
                    </div>
                    
                    <div class="location-actions">
                        <a href="book_ride.php" class="btn btn-primary">Book at this hub</a>
                        <a href="https://maps.google.com/?q=Bacolod%20City%20Government%20Center" target="_blank" class="btn btn-secondary">View on Maps</a>
                    </div>
                </div>

                <!-- Location 2 -->
                <div class="location-card fade-in">
                    <div class="location-header">
                        <div class="location-badge">Shopping Hub</div>
                        <div class="location-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                    <h3>SM City Bacolod</h3>
                    <p>Rizal St, Reclamation Area, Bacolod City</p>
                    
                    <div class="location-details">
                        <span><i class="fas fa-clock"></i> 24/7 Available</span>
                        <span><i class="fas fa-motorcycle"></i> 25 scooters available</span>
                    </div>
                    
                    <div class="location-features">
                        <span class="feature-tag">Shopping Mall</span>
                        <span class="feature-tag">24/7 Service</span>
                        <span class="feature-tag">Covered Parking</span>
                    </div>
                    
                    <div class="location-actions">
                        <a href="book_ride.php" class="btn btn-primary">Book at this hub</a>
                        <a href="https://maps.google.com/?q=SM%20City%20Bacolod" target="_blank" class="btn btn-secondary">View on Maps</a>
                    </div>
                </div>

                <!-- Location 3 -->
                <div class="location-card fade-in">
                    <div class="location-header">
                        <div class="location-badge">Education Hub</div>
                        <div class="location-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                    </div>
                    <h3>University of St. La Salle</h3>
                    <p>La Salle Avenue, Bacolod City</p>
                    
                    <div class="location-details">
                        <span><i class="fas fa-clock"></i> 24/7 Available</span>
                        <span><i class="fas fa-motorcycle"></i> 20 scooters available</span>
                    </div>
                    
                    <div class="location-features">
                        <span class="feature-tag">Student Friendly</span>
                        <span class="feature-tag">24/7 Service</span>
                        <span class="feature-tag">Campus Access</span>
                    </div>
                    
                    <div class="location-actions">
                        <a href="book_ride.php" class="btn btn-primary">Book at this hub</a>
                        <a href="https://maps.google.com/?q=University%20of%20St.%20La%20Salle%20Bacolod" target="_blank" class="btn btn-secondary">View on Maps</a>
                    </div>
                </div>

                <!-- Location 4 -->
                <div class="location-card fade-in">
                    <div class="location-header">
                        <div class="location-badge">Airport Hub</div>
                        <div class="location-icon">
                            <i class="fas fa-plane"></i>
                        </div>
                    </div>
                    <h3>International Airport</h3>
                    <p>Airport Road, Silay City, Negros Occidental</p>
                    
                    <div class="location-details">
                        <span><i class="fas fa-clock"></i> 24/7 Available</span>
                        <span><i class="fas fa-motorcycle"></i> 30 scooters available</span>
                    </div>
                    
                    <div class="location-features">
                        <span class="feature-tag">Airport Access</span>
                        <span class="feature-tag">24/7 Service</span>
                        <span class="feature-tag">Tourist Friendly</span>
                    </div>
                    
                    <div class="location-actions">
                        <a href="book_ride.php" class="btn btn-primary">Book at this hub</a>
                        <a href="https://maps.google.com/?q=Bacolod%20Silay%20International%20Airport" target="_blank" class="btn btn-secondary">View on Maps</a>
                    </div>
                </div>

                <!-- Location 5 -->
                <div class="location-card fade-in">
                    <div class="location-header">
                        <div class="location-badge">Tourist Hub</div>
                        <div class="location-icon">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <h3>The Ruins</h3>
                    <p>Talisay City, Negros Occidental</p>
                    
                    <div class="location-details">
                        <span><i class="fas fa-clock"></i> 24/7 Available</span>
                        <span><i class="fas fa-motorcycle"></i> 12 scooters available</span>
                    </div>
                    
                    <div class="location-features">
                        <span class="feature-tag">Tourist Attraction</span>
                        <span class="feature-tag">24/7 Service</span>
                        <span class="feature-tag">Photo Spots</span>
                    </div>
                    
                    <div class="location-actions">
                        <a href="book_ride.php" class="btn btn-primary">Book at this hub</a>
                        <a href="https://maps.google.com/?q=The%20Ruins%20Talisay" target="_blank" class="btn btn-secondary">View on Maps</a>
                    </div>
                </div>

                <!-- Location 6 -->
                <div class="location-card fade-in">
                    <div class="location-header">
                        <div class="location-badge">Park Hub</div>
                        <div class="location-icon">
                            <i class="fas fa-tree"></i>
                        </div>
                    </div>
                    <h3>Capitol Park & Lagoon</h3>
                    <p>Lacson Street, Bacolod City</p>
                    
                    <div class="location-details">
                        <span><i class="fas fa-clock"></i> 24/7 Available</span>
                        <span><i class="fas fa-motorcycle"></i> 18 scooters available</span>
                    </div>
                    
                    <div class="location-features">
                        <span class="feature-tag">Park Access</span>
                        <span class="feature-tag">24/7 Service</span>
                        <span class="feature-tag">Scenic Route</span>
                    </div>
                    
                    <div class="location-actions">
                        <a href="book_ride.php" class="btn btn-primary">Book at this hub</a>
                        <a href="https://maps.google.com/?q=Capitol%20Park%20Lagoon%20Bacolod" target="_blank" class="btn btn-secondary">View on Maps</a>
                    </div>
                </div>

                
            
            <div class="map-section slide-up">
                <h3>Interactive Map of Bacolod City</h3>
                <p>Find our pickup and return locations around the city</p>
                <div class="map-container">
                    <div id="cityzipp-map" style="height: 450px; width: 100%; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);"></div>
                </div>
                
                <div class="map-legend">
                    <div class="legend-item">
                        <span class="legend-icon pickup">🏛️</span>
                        <span>City Hall</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-icon return">🛍️</span>
                        <span>Shopping Mall</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-icon both">🎓</span>
                        <span>University</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-icon airport">✈️</span>
                        <span>Airport</span>
                    </div>
                </div>
            </div>
            
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
            <script src="assets/js/locations.js"></script>

            <!-- Helpful Tips Section -->
            <div class="helpful-tips">
                <div class="section-header">
                    <h2 class="fade-in">Helpful Tips</h2>
                    <p class="slide-up">Make the most of your CityZipp experience with these useful tips</p>
                </div>
                
                <div class="tips-grid">
                    <div class="tip-card fade-in">
                        <div class="tip-icon">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <h4>Plan Your Route</h4>
                        <p>Check our locations map to find the nearest hub to your destination. All locations are strategically placed for easy access.</p>
                    </div>
                    
                    <div class="tip-card fade-in">
                        <div class="tip-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4>Book in Advance</h4>
                        <p>Reserve your scooter ahead of time, especially during peak hours and weekends, to ensure availability.</p>
                    </div>
                    
                    <div class="tip-card fade-in">
                        <div class="tip-icon">
                            <i class="fas fa-helmet-safety"></i>
                        </div>
                        <h4>Safety First</h4>
                        <p>Always wear the provided helmet and follow traffic rules. Safety gear is included with every rental.</p>
                    </div>
                    
                    <div class="tip-card fade-in">
                        <div class="tip-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4>Use Our App</h4>
                        <p>Download the CityZipp app for easy booking, real-time scooter tracking, and quick support assistance.</p>
                    </div>
                    
                    <div class="tip-card fade-in">
                        <div class="tip-icon">
                            <i class="fas fa-battery-full"></i>
                        </div>
                        <h4>Check Battery Level</h4>
                        <p>All scooters are fully charged before pickup. Monitor battery levels during your ride for optimal performance.</p>
                    </div>
                    
                    <div class="tip-card fade-in">
                        <div class="tip-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>24/7 Support</h4>
                        <p>Need help? Our support team is available 24/7. Contact us via phone, email, or live chat for immediate assistance.</p>
                    </div>
                </div>
            </div>

            <!-- Contact Information Section -->
            <div class="contact-info-section">
                <div class="section-header">
                    <h2 class="fade-in">Need Help Finding a Location?</h2>
                    <p class="slide-up">Our friendly support team is here to help you find the perfect CityZipp hub</p>
                </div>
                
                <div class="contact-options">
                    <div class="contact-option fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Call Us</h4>
                        <p>+63 917 123 4567</p>
                        <span>Available 24/7</span>
                    </div>
                    
                    <div class="contact-option fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email Support</h4>
                        <p>support@cityzipp.com</p>
                        <span>Response within 2 hours</span>
                    </div>
                    
                    <div class="contact-option fade-in">
                        <div class="contact-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h4>Live Chat</h4>
                        <p>Available on our website</p>
                        <span>Instant support</span>
                    </div>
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


