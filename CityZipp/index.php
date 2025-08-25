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
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <main class="hero">
        <div class="hero-content">
            <h1 class="fade-in">
                Zip Through Bacolod in Style with <span class="cityzipp">CityZipp</span>
            </h1>
            
            <p class="slide-up">
                Explore the city your way — fast, fun, and eco-friendly scooter rentals that take you wherever Bacolod vibes lead you.
            </p>
            
            <div class="cta-buttons slide-up">
                <a href="book_ride.php" class="btn btn-primary">Book a ride</a>
                <a href="#learn-more" class="btn btn-secondary">Learn more</a>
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

    <?php include 'includes/how-it-works.php'; ?>
    <?php include 'includes/locations.php'; ?>
    <?php include 'includes/faq.php'; ?>
    <?php include 'includes/contact.php'; ?>
    <?php include 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
</body>
</html>
