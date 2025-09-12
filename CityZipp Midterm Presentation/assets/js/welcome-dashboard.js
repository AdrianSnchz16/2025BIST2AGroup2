
// Countdown timer
let timeLeft = 5; // Default value, will be overridden by PHP
const countdownElement = document.getElementById('countdown');

// Initialize countdown timer
function initCountdown(redirectTime) {
    timeLeft = redirectTime;
    
    const countdown = setInterval(() => {
        timeLeft--;
        if (countdownElement) {
            countdownElement.textContent = timeLeft;
        }
        
        if (timeLeft <= 0) {
            clearInterval(countdown);
            window.location.href = 'index.php';
        }
    }, 1000);
}

//interactive effects for buttons
document.addEventListener('DOMContentLoaded', function() {
    // Add click sound effect (optional)
    const buttons = document.querySelectorAll('.btn-welcome');
    buttons.forEach(button => {
        button.addEventListener('click', function() {
            // Add a subtle scale effect
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
});

// Export function for PHP to call
window.initWelcomeDashboard = function(redirectTime) {
    initCountdown(redirectTime);
};
