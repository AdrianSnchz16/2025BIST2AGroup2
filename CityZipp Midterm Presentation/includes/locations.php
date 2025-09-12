<!-- Quick Locations Snippet -->
<section id="locations-snippet" class="locations-snippet">
    <div class="container">
        <div class="section-header">
            <h2 class="fade-in">Quick Access Locations</h2>
            <p class="slide-up">Find CityZipp hubs near you across Bacolod City</p>
        </div>
        
        <!-- Location Categories Overview -->
        <div class="location-categories-overview">
            <div class="category-item fade-in">
                <div class="category-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <h4>Government & Business</h4>
                <p>2 locations</p>
                <span class="scooter-count">37 scooters</span>
            </div>
            
            <div class="category-item fade-in">
                <div class="category-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h4>Shopping & Entertainment</h4>
                <p>2 locations</p>
                <span class="scooter-count">47 scooters</span>
            </div>
            
            <div class="category-item fade-in">
                <div class="category-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h4>Education & Campus</h4>
                <p>1 location</p>
                <span class="scooter-count">20 scooters</span>
            </div>
            
            <div class="category-item fade-in">
                <div class="category-icon">
                    <i class="fas fa-plane"></i>
                </div>
                <h4>Transportation Hubs</h4>
                <p>2 locations</p>
                <span class="scooter-count">46 scooters</span>
            </div>
        </div>

        <!-- Featured Locations -->
        <div class="featured-locations">
            <h3 class="fade-in">Most Popular Hubs</h3>
            <div class="featured-grid">
                <div class="featured-location fade-in">
                    <div class="location-badge">Most Popular</div>
                    <div class="location-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h4>SM City Bacolod</h4>
                    <p>Rizal St, Reclamation Area</p>
                    <div class="location-stats">
                        <span><i class="fas fa-motorcycle"></i> 25 scooters</span>
                        <span><i class="fas fa-star"></i> 4.9 rating</span>
                    </div>
                    <a href="book_ride.php" class="btn btn-primary">Book Here</a>
                </div>
                
                <div class="featured-location fade-in">
                    <div class="location-badge">Student Favorite</div>
                    <div class="location-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>University of St. La Salle</h4>
                    <p>La Salle Avenue</p>
                    <div class="location-stats">
                        <span><i class="fas fa-motorcycle"></i> 20 scooters</span>
                        <span><i class="fas fa-star"></i> 4.8 rating</span>
                    </div>
                    <a href="book_ride.php" class="btn btn-primary">Book Here</a>
                </div>
                
                <div class="featured-location fade-in">
                    <div class="location-badge">Tourist Hub</div>
                    <div class="location-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h4>International Airport</h4>
                    <p>Silay City</p>
                    <div class="location-stats">
                        <span><i class="fas fa-motorcycle"></i> 30 scooters</span>
                        <span><i class="fas fa-star"></i> 4.7 rating</span>
                    </div>
                    <a href="book_ride.php" class="btn btn-primary">Book Here</a>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <div class="action-item fade-in">
                <div class="action-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h4>Find Nearest Hub</h4>
                <p>Get directions to the closest CityZipp location</p>
                <a href="locations.php" class="btn btn-secondary">View All Locations</a>
            </div>
            
            <div class="action-item fade-in">
                <div class="action-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h4>24/7 Availability</h4>
                <p>All locations open round the clock for your convenience</p>
                <a href="book_ride.php" class="btn btn-secondary">Book Now</a>
            </div>
            
            <div class="action-item fade-in">
                <div class="action-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Secure Parking</h4>
                <p>Safe and monitored parking areas at every hub</p>
                <a href="contact.php" class="btn btn-secondary">Learn More</a>
            </div>
        </div>

        <!-- Interactive Map Section -->
        <div class="map-section slide-up">
            <h3 class="fade-in">Interactive Map of Bacolod City</h3>
            <p class="slide-up">Find our pickup and return locations around the city</p>
            <div class="map-container">
                <div id="cityzipp-map" style="height: 450px; width: 100%; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.1);"></div>
            </div>
            
            <div class="map-legend">
                <div class="legend-item">
                    <span class="legend-icon pickup">🏛️</span>
                    <span>Government</span>
                </div>
                <div class="legend-item">
                    <span class="legend-icon return">🛍️</span>
                    <span>Shopping</span>
                </div>
                <div class="legend-item">
                    <span class="legend-icon both">🎓</span>
                    <span>Education</span>
                </div>
                <div class="legend-item">
                    <span class="legend-icon airport">✈️</span>
                    <span>Airport</span>
                </div>
                <div class="legend-item">
                    <span class="legend-icon tourist">📸</span>
                    <span>Tourist</span>
                </div>
                <div class="legend-item">
                    <span class="legend-icon park">🌳</span>
                    <span>Park</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Leaflet CSS and JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="assets/js/locations.js"></script>
