<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<header class="header">
    <nav class="nav-container">
        <a href="index.php" class="logo" aria-label="Go to Home">
            <span class="city">City</span><span class="zipp">Zipp</span>
        </a>
        
        <ul class="nav-menu">
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            $nav_items = [
                'index.php' => 'Home',
                'book_ride.php' => 'Book Now',
                'how-it-works.php' => 'How It Works',
                'locations.php' => 'Locations',
                'faq.php' => 'FAQ',
                'contact.php' => 'Contact Us'
            ];
            
            foreach ($nav_items as $page => $label) {
                $active_class = ($current_page === $page) ? 'active' : '';
                echo "<li><a href=\"$page\" class=\"$active_class\">$label</a></li>";
            }
            ?>
        </ul>

        <div class="auth-buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="user-menu">
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <div class="user-dropdown">
                        <a href="dashboard.php">Dashboard</a>
                        <a href="profile.php">Profile</a>
                        <a href="auth/logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-login">Login</a>
                <a href="signup.php" class="btn btn-signup">
                    <i class="fas fa-user-plus"></i> Sign up
                </a>
            <?php endif; ?>
        </div>

        <!-- Mobile Menu Toggle -->
        <button class="mobile-menu-toggle" aria-label="Toggle mobile menu">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
    </nav>

    <!-- Mobile Menu Dropdown -->
    <div class="mobile-menu-dropdown">
        <div class="mobile-menu-header">
            <a href="index.php" class="logo" aria-label="Go to Home">
                <span class="city">City</span><span class="zipp">Zipp</span>
            </a>
        </div>
        
        <ul class="mobile-nav-menu">
            <?php
            foreach ($nav_items as $page => $label) {
                $active_class = ($current_page === $page) ? 'active' : '';
                echo "<li><a href=\"$page\" class=\"$active_class\">$label</a></li>";
            }
            ?>
        </ul>

        <div class="mobile-auth-buttons">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="mobile-user-menu">
                    <span class="mobile-user-name"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <div class="mobile-user-dropdown">
                        <a href="dashboard.php">Dashboard</a>
                        <a href="profile.php">Profile</a>
                        <a href="auth/logout.php">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn btn-login">Login</a>
                <a href="signup.php" class="btn btn-signup">
                    <i class="fas fa-user-plus"></i> Sign up
                </a>
            <?php endif; ?>
        </div>
    </div>
</header>
