<?php
session_start();

// Initialize booking data
if (!isset($_SESSION['booking_data'])) {
    $_SESSION['booking_data'] = [
        'step' => 1,
        'scooter_type' => '',
        'pickup_location' => '',
        'return_location' => '',
        'pickup_date' => '',
        'pickup_time' => '',
        'duration' => '',
        'total_price' => 0
    ];
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['step'])) {
        switch ($_POST['step']) {
            case 'scooter_selection':
                $_SESSION['booking_data']['scooter_type'] = $_POST['scooter_type'];
                $_SESSION['booking_data']['step'] = 2;
                break;
            case 'location_selection':
                $_SESSION['booking_data']['pickup_location'] = $_POST['pickup_location'];
                $_SESSION['booking_data']['return_location'] = $_POST['return_location'];
                $_SESSION['booking_data']['step'] = 3;
                break;
            case 'time_selection':
                $_SESSION['booking_data']['pickup_date'] = $_POST['pickup_date'];
                $_SESSION['booking_data']['pickup_time'] = $_POST['pickup_time'];
                $_SESSION['booking_data']['duration'] = $_POST['duration'];
                $_SESSION['booking_data']['step'] = 4;
                break;
            case 'confirmation':
                $_SESSION['booking_data']['step'] = 5;
                break;
            case 'reset_booking':
                // Reset all booking data and go back to step 1
                $_SESSION['booking_data'] = [
                    'step' => 1,
                    'scooter_type' => '',
                    'pickup_location' => '',
                    'return_location' => '',
                    'pickup_date' => '',
                    'pickup_time' => '',
                    'duration' => '',
                    'total_price' => 0
                ];
                break;
        }
    }
}

// Calculate total price
function calculatePrice($scooter_type, $duration) {
    $base_prices = [
        'standard' => 150,
        'premium' => 250,
        'electric' => 300
    ];
    
    $hourly_rates = [
        'standard' => 50,
        'premium' => 75,
        'electric' => 100
    ];
    
    $base_price = $base_prices[$scooter_type] ?? 150;
    $hourly_rate = $hourly_rates[$scooter_type] ?? 50;
    
    return $base_price + ($hourly_rate * $duration);
}

if ($_SESSION['booking_data']['scooter_type'] && $_SESSION['booking_data']['duration']) {
    $_SESSION['booking_data']['total_price'] = calculatePrice(
        $_SESSION['booking_data']['scooter_type'],
        $_SESSION['booking_data']['duration']
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Ride - CityZipp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/booking.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <span class="city">City</span><span class="zipp">Zipp</span>
            </div>
            <h1>Book Your Ride</h1>
            <p>Choose your scooter and get ready to explore Bacolod!</p>
        </div>

        <!-- Progress Bar -->
        <div class="progress-bar">
            <div class="progress-step <?php echo $_SESSION['booking_data']['step'] >= 1 ? 'active' : ''; ?> <?php echo $_SESSION['booking_data']['step'] > 1 ? 'completed' : ''; ?>">
                1
            </div>
            <div class="progress-step <?php echo $_SESSION['booking_data']['step'] >= 2 ? 'active' : ''; ?> <?php echo $_SESSION['booking_data']['step'] > 2 ? 'completed' : ''; ?>">
                2
            </div>
            <div class="progress-step <?php echo $_SESSION['booking_data']['step'] >= 3 ? 'active' : ''; ?> <?php echo $_SESSION['booking_data']['step'] > 3 ? 'completed' : ''; ?>">
                3
            </div>
            <div class="progress-step <?php echo $_SESSION['booking_data']['step'] >= 4 ? 'active' : ''; ?> <?php echo $_SESSION['booking_data']['step'] > 4 ? 'completed' : ''; ?>">
                4
            </div>
        </div>

        <!-- Step 1: Scooter Selection -->
        <div class="booking-step <?php echo $_SESSION['booking_data']['step'] == 1 ? 'active' : ''; ?>">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #ff6b35;">Choose Your Scooter</h2>
            
            <form method="POST" id="scooterForm">
                <input type="hidden" name="step" value="scooter_selection">
                <input type="hidden" name="scooter_type" id="scooter_type_input" value="">
                
                <div class="scooter-grid">
                    <div class="scooter-card" data-type="standard">
                        <div class="scooter-icon">🛵</div>
                        <h3>Standard Scooter</h3>
                        <ul class="scooter-features">
                            <li>• 125cc Engine</li>
                            <li>• Up to 80 km/h</li>
                            <li>• 2-person capacity</li>
                            <li>• Basic safety features</li>
                        </ul>
                        <div class="scooter-price">₱150/day</div>
                    </div>
                    
                    <div class="scooter-card" data-type="premium">
                        <div class="scooter-icon">🏍️</div>
                        <h3>Premium Scooter</h3>
                        <ul class="scooter-features">
                            <li>• 150cc Engine</li>
                            <li>• Up to 100 km/h</li>
                            <li>• 2-person capacity</li>
                            <li>• Advanced safety features</li>
                        </ul>
                        <div class="scooter-price">₱250/day</div>
                    </div>
                    
                    <div class="scooter-card" data-type="electric">
                        <div class="scooter-icon">⚡</div>
                        <h3>Electric Scooter</h3>
                        <ul class="scooter-features">
                            <li>• Zero emissions</li>
                            <li>• Up to 60 km/h</li>
                            <li>• 2-person capacity</li>
                            <li>• Eco-friendly</li>
                        </ul>
                        <div class="scooter-price">₱300/day</div>
                    </div>
                </div>
                
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" id="scooterNext" disabled>
                        Continue to Location Selection
                    </button>
                </div>
            </form>
        </div>

        <!-- Step 2: Location Selection -->
        <div class="booking-step <?php echo $_SESSION['booking_data']['step'] == 2 ? 'active' : ''; ?>">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #ff6b35;">Choose Pickup & Return Locations</h2>
            
            <form method="POST" id="locationForm">
                <input type="hidden" name="step" value="location_selection">
                <input type="hidden" name="pickup_location" id="pickup_location_input" value="">
                <input type="hidden" name="return_location" id="return_location_input" value="">
                
                <div class="location-selection">
                    <div class="location-group">
                        <h3><i class="fas fa-map-marker-alt"></i> Pickup Location</h3>
                        <div class="location-option" data-location="city-hall">
                            <div class="location-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div>
                                <strong>Bacolod City Hall</strong><br>
                                <small>Government Center, Bacolod City</small>
                            </div>
                        </div>
                        <div class="location-option" data-location="sm-bacolod">
                            <div class="location-icon">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div>
                                <strong>SM City Bacolod</strong><br>
                                <small>Lacson Street, Bacolod City</small>
                            </div>
                        </div>
                        <div class="location-option" data-location="la-salle">
                            <div class="location-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <strong>University of St. La Salle</strong><br>
                                <small>La Salle Avenue, Bacolod City</small>
                            </div>
                        </div>
                        <div class="location-option" data-location="airport">
                            <div class="location-icon">
                                <i class="fas fa-plane"></i>
                            </div>
                            <div>
                                <strong>Bacolod Airport</strong><br>
                                <small>Silay City, Negros Occidental</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="location-group">
                        <h3><i class="fas fa-undo"></i> Return Location</h3>
                        <div class="location-option" data-location="city-hall">
                            <div class="location-icon">
                                <i class="fas fa-university"></i>
                            </div>
                            <div>
                                <strong>Bacolod City Hall</strong><br>
                                <small>Government Center, Bacolod City</small>
                            </div>
                        </div>
                        <div class="location-option" data-location="sm-bacolod">
                            <div class="location-icon">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <div>
                                <strong>SM City Bacolod</strong><br>
                                <small>Lacson Street, Bacolod City</small>
                            </div>
                        </div>
                        <div class="location-option" data-location="la-salle">
                            <div class="location-icon">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <strong>University of St. La Salle</strong><br>
                                <small>La Salle Avenue, Bacolod City</small>
                            </div>
                        </div>
                        <div class="location-option" data-location="airport">
                            <div class="location-icon">
                                <i class="fas fa-plane"></i>
                            </div>
                            <div>
                                <strong>Bacolod Airport</strong><br>
                                <small>Silay City, Negros Occidental</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="nav-buttons">
                    <button type="button" class="btn btn-secondary" onclick="previousStep()">Back</button>
                    <button type="submit" class="btn btn-primary" id="locationNext" disabled>
                        Continue to Time Selection
                    </button>
                </div>
            </form>
        </div>

        <!-- Step 3: Time Selection -->
        <div class="booking-step <?php echo $_SESSION['booking_data']['step'] == 3 ? 'active' : ''; ?>">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #ff6b35;">Choose Pickup Time & Duration</h2>
            
            <form method="POST" id="timeForm">
                <input type="hidden" name="step" value="time_selection">
                <input type="hidden" name="duration" id="duration_input" value="">
                
                <div class="time-selection">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="pickup_date">Pickup Date</label>
                            <input type="date" id="pickup_date" name="pickup_date" required min="<?php echo date('Y-m-d'); ?>">
                        </div>
                        <div class="form-group">
                            <label for="pickup_time">Pickup Time</label>
                            <select id="pickup_time" name="pickup_time" required>
                                <option value="">Select time</option>
                                <option value="06:00">6:00 AM</option>
                                <option value="07:00">7:00 AM</option>
                                <option value="08:00">8:00 AM</option>
                                <option value="09:00">9:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="12:00">12:00 PM</option>
                                <option value="13:00">1:00 PM</option>
                                <option value="14:00">2:00 PM</option>
                                <option value="15:00">3:00 PM</option>
                                <option value="16:00">4:00 PM</option>
                                <option value="17:00">5:00 PM</option>
                                <option value="18:00">6:00 PM</option>
                                <option value="19:00">7:00 PM</option>
                                <option value="20:00">8:00 PM</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Rental Duration</label>
                        <div class="duration-options">
                            <div class="duration-option" data-duration="1">1 Hour<br><small>₱50</small></div>
                            <div class="duration-option" data-duration="2">2 Hours<br><small>₱100</small></div>
                            <div class="duration-option" data-duration="4">4 Hours<br><small>₱200</small></div>
                            <div class="duration-option" data-duration="8">8 Hours<br><small>₱400</small></div>
                            <div class="duration-option" data-duration="24">1 Day<br><small>₱800</small></div>
                        </div>
                    </div>
                </div>
                
                <div class="nav-buttons">
                    <button type="button" class="btn btn-secondary" onclick="previousStep()">Back</button>
                    <button type="submit" class="btn btn-primary" id="timeNext" disabled>
                        Review & Confirm
                    </button>
                </div>
            </form>
        </div>

        <!-- Step 4: Confirmation -->
        <div class="booking-step <?php echo $_SESSION['booking_data']['step'] == 4 ? 'active' : ''; ?>">
            <h2 style="text-align: center; margin-bottom: 2rem; color: #ff6b35;">Review Your Booking</h2>
            
            <div class="confirmation-card">
                <div class="confirmation-row">
                    <span>Scooter Type:</span>
                    <span id="confirm-scooter"><?php echo ucfirst($_SESSION['booking_data']['scooter_type'] ?: 'Not selected'); ?></span>
                </div>
                <div class="confirmation-row">
                    <span>Pickup Location:</span>
                    <span id="confirm-pickup"><?php echo $_SESSION['booking_data']['pickup_location'] ?: 'Not selected'; ?></span>
                </div>
                <div class="confirmation-row">
                    <span>Return Location:</span>
                    <span id="confirm-return"><?php echo $_SESSION['booking_data']['return_location'] ?: 'Not selected'; ?></span>
                </div>
                <div class="confirmation-row">
                    <span>Pickup Date:</span>
                    <span id="confirm-date"><?php echo $_SESSION['booking_data']['pickup_date'] ?: 'Not selected'; ?></span>
                </div>
                <div class="confirmation-row">
                    <span>Pickup Time:</span>
                    <span id="confirm-time"><?php echo $_SESSION['booking_data']['pickup_time'] ?: 'Not selected'; ?></span>
                </div>
                <div class="confirmation-row">
                    <span>Duration:</span>
                    <span id="confirm-duration"><?php echo $_SESSION['booking_data']['duration'] ? $_SESSION['booking_data']['duration'] . ' hours' : 'Not selected'; ?></span>
                </div>
                <div class="confirmation-row">
                    <span>Total Price:</span>
                    <span id="confirm-price">₱<?php echo number_format($_SESSION['booking_data']['total_price'], 2); ?></span>
                </div>
            </div>
            
            <form method="POST" id="confirmationForm">
                <input type="hidden" name="step" value="confirmation">
                <div class="nav-buttons">
                    <button type="button" class="btn btn-secondary" onclick="previousStep()">Back</button>
                    <button type="submit" class="btn btn-primary">
                        Confirm & Book Now
                    </button>
                </div>
            </form>
        </div>

        <!-- Step 5: Success -->
        <div class="booking-step <?php echo $_SESSION['booking_data']['step'] == 5 ? 'active' : ''; ?>">
            <div class="success-message">
                <div class="success-icon">✅</div>
                <h2>Booking Confirmed!</h2>
                <p>Your scooter rental has been successfully booked. You'll receive a confirmation email shortly.</p>
                <div style="margin-top: 2rem;">
                    <strong>Booking Reference:</strong> CZ-<?php echo strtoupper(substr(md5(uniqid()), 0, 8)); ?>
                </div>
                <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="step" value="reset_booking">
                        <button type="submit" class="btn btn-primary">Book Another Ride</button>
                    </form>
                    <a href="index.php" class="btn btn-secondary">Back to Home</a>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/booking.js"></script>
</body>
</html>
