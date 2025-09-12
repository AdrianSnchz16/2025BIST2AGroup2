// Scooter Selection
document.querySelectorAll('.scooter-card').forEach(card => {
    card.addEventListener('click', function() {
        // Remove selection from all cards
        document.querySelectorAll('.scooter-card').forEach(c => c.classList.remove('selected'));
        // Select clicked card
        this.classList.add('selected');
        
        // Enable next button
        document.getElementById('scooterNext').disabled = false;
        
        // Store selection in hidden input
        const scooterType = this.dataset.type;
        document.getElementById('scooter_type_input').value = scooterType;
    });
});

// Location Selection
let selectedPickup = '';
let selectedReturn = '';

document.querySelectorAll('.location-group:first-child .location-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.location-group:first-child .location-option').forEach(o => o.classList.remove('selected'));
        this.classList.add('selected');
        selectedPickup = this.dataset.location;
        
        // Store selection in hidden input
        document.getElementById('pickup_location_input').value = selectedPickup;
        
        checkLocationSelection();
    });
});

document.querySelectorAll('.location-group:last-child .location-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.location-group:last-child .location-option').forEach(o => o.classList.remove('selected'));
        this.classList.add('selected');
        selectedReturn = this.dataset.location;
        
        // Store selection in hidden input
        document.getElementById('return_location_input').value = selectedReturn;
        
        checkLocationSelection();
    });
});

function checkLocationSelection() {
    if (selectedPickup && selectedReturn) {
        document.getElementById('locationNext').disabled = false;
    }
}

// Duration Selection
document.querySelectorAll('.duration-option').forEach(option => {
    option.addEventListener('click', function() {
        document.querySelectorAll('.duration-option').forEach(o => o.classList.remove('selected'));
        this.classList.add('selected');
        
        // Enable next button
        document.getElementById('timeNext').disabled = false;
        
        // Store selection in hidden input
        const duration = this.dataset.duration;
        document.getElementById('duration_input').value = duration;

        // Live price update
        const scooterType = document.getElementById('scooter_type_input').value;
        if (scooterType) {
            const price = calculatePrice(scooterType, parseInt(duration));
            const priceElement = document.getElementById('confirm-price');
            if (priceElement) {
                priceElement.textContent = '₱' + price.toFixed(2);
            }
        }
    });
});

// Form validation
document.getElementById('timeForm').addEventListener('submit', function(e) {
    const date = document.getElementById('pickup_date').value;
    const time = document.getElementById('pickup_time').value;
    const duration = document.querySelector('.duration-option.selected');
    
    if (!date || !time || !duration) {
        e.preventDefault();
        alert('Please fill in all required fields');
    }
});

// Navigation
function previousStep() {
    // Determine current step by counting active steps (server marks all up-to-current as active)
    const activeSteps = document.querySelectorAll('.progress-step.active');
    const currentStep = activeSteps ? activeSteps.length : 1;
    if (currentStep > 1) {
        // Send AJAX request to go back
        fetch('book_ride.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'step=back&current=' + currentStep
        }).then(() => {
            window.location.reload();
        });
    }
}

// Auto-advance progress bar
document.addEventListener('DOMContentLoaded', function() {
    const currentStep = parseInt(document.querySelector('.progress-step.active').textContent);
    for (let i = 1; i <= currentStep; i++) {
        const step = document.querySelector(`.progress-step:nth-child(${i})`);
        if (step) {
            step.classList.add('completed');
            if (i === currentStep) {
                step.classList.add('active');
            }
        }
    }
});

// Add smooth transitions between steps
function showStep(stepNumber) {
    // Hide all steps
    document.querySelectorAll('.booking-step').forEach(step => {
        step.classList.remove('active');
    });
    
    // Show selected step
    const targetStep = document.querySelector(`.booking-step:nth-child(${stepNumber + 1})`);
    if (targetStep) {
        targetStep.classList.add('active');
    }
}

// Enhanced form validation
function validateScooterSelection() {
    const selectedScooter = document.querySelector('.scooter-card.selected');
    if (!selectedScooter) {
        alert('Please select a scooter type');
        return false;
    }
    return true;
}

function validateLocationSelection() {
    if (!selectedPickup || !selectedReturn) {
        alert('Please select both pickup and return locations');
        return false;
    }
    return true;
}

function validateTimeSelection() {
    const date = document.getElementById('pickup_date').value;
    const time = document.getElementById('pickup_time').value;
    const duration = document.querySelector('.duration-option.selected');
    
    clearErrors();
    if (!date || !time || !duration) {
        if (!date) showFieldError('pickup_date', 'Please select a pickup date');
        if (!time) showFieldError('pickup_time', 'Please select a pickup time');
        if (!duration) showGroupError('.duration-options', 'Please choose a rental duration');
        scrollToFirstError();
        return false;
    }
    
    // Check if selected date is not in the past
    const selectedDate = new Date(date + ' ' + time);
    const now = new Date();
    
    if (selectedDate <= now) {
        showFieldError('pickup_date', 'Please select a future date and time');
        showFieldError('pickup_time');
        scrollToFirstError();
        return false;
    }
    
    return true;
}

// Inline validation helpers
function showFieldError(inputId, message) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.classList.add('field-error');
    if (message) {
        let hint = input.parentElement.querySelector('.error-text');
        if (!hint) {
            hint = document.createElement('div');
            hint.className = 'error-text';
            input.parentElement.appendChild(hint);
        }
        hint.textContent = message;
    }
}

function showGroupError(selector, message) {
    const group = document.querySelector(selector);
    if (!group) return;
    let hint = group.parentElement.querySelector('.error-text');
    if (!hint) {
        hint = document.createElement('div');
        hint.className = 'error-text';
        group.parentElement.appendChild(hint);
    }
    hint.textContent = message || 'This field is required';
}

function clearErrors() {
    document.querySelectorAll('.field-error').forEach(el => el.classList.remove('field-error'));
    document.querySelectorAll('.error-text').forEach(el => el.remove());
}

function scrollToFirstError() {
    const first = document.querySelector('.field-error, .error-text');
    if (first) first.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

// Add form submission handlers
document.getElementById('scooterForm').addEventListener('submit', function(e) {
    if (!validateScooterSelection()) {
        e.preventDefault();
    }
});

document.getElementById('locationForm').addEventListener('submit', function(e) {
    if (!validateLocationSelection()) {
        e.preventDefault();
    }
});

document.getElementById('timeForm').addEventListener('submit', function(e) {
    if (!validateTimeSelection()) {
        e.preventDefault();
    }
});

// Add keyboard navigation support
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        const activeStep = document.querySelector('.booking-step.active');
        if (activeStep) {
            const submitButton = activeStep.querySelector('button[type="submit"]:not([disabled])');
            if (submitButton) {
                submitButton.click();
            }
        }
    }
});

// Add loading states for better UX
function setLoadingState(formId, isLoading) {
    const form = document.getElementById(formId);
    const submitButton = form.querySelector('button[type="submit"]');
    
    if (isLoading) {
        submitButton.disabled = true;
        submitButton.textContent = 'Processing...';
    } else {
        submitButton.disabled = false;
        submitButton.textContent = submitButton.dataset.originalText || 'Continue';
    }
}

// Store original button text
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('button[type="submit"]').forEach(button => {
        button.dataset.originalText = button.textContent;
    });

    // Rehydrate selections when returning to a step
    const storedScooter = document.getElementById('scooter_type_input')?.value;
    if (storedScooter) {
        const selectedCard = document.querySelector(`.scooter-card[data-type="${storedScooter}"]`);
        if (selectedCard) {
            selectedCard.classList.add('selected');
            const nextBtn = document.getElementById('scooterNext');
            if (nextBtn) nextBtn.disabled = false;
        }
    }

    const storedPickup = document.getElementById('pickup_location_input')?.value;
    if (storedPickup) {
        const el = document.querySelector(`.location-group:first-child .location-option[data-location="${storedPickup}"]`);
        if (el) el.classList.add('selected');
    }
    const storedReturn = document.getElementById('return_location_input')?.value;
    if (storedReturn) {
        const el = document.querySelector(`.location-group:last-child .location-option[data-location="${storedReturn}"]`);
        if (el) el.classList.add('selected');
    }

    const storedDuration = document.getElementById('duration_input')?.value;
    if (storedDuration) {
        const el = document.querySelector(`.duration-option[data-duration="${storedDuration}"]`);
        if (el) {
            el.classList.add('selected');
            const nextBtn = document.getElementById('timeNext');
            if (nextBtn) nextBtn.disabled = false;
        }
    }
});

// Update confirmation display when form data changes
function updateConfirmationDisplay() {
    const scooterType = document.getElementById('scooter_type_input').value;
    const pickupLocation = document.getElementById('pickup_location_input').value;
    const returnLocation = document.getElementById('return_location_input').value;
    const duration = document.getElementById('duration_input').value;
    
    if (scooterType) {
        document.getElementById('confirm-scooter').textContent = scooterType.charAt(0).toUpperCase() + scooterType.slice(1);
    }
    
    if (pickupLocation) {
        document.getElementById('confirm-pickup').textContent = pickupLocation;
    }
    
    if (returnLocation) {
        document.getElementById('confirm-return').textContent = returnLocation;
    }
    
    if (duration) {
        document.getElementById('confirm-duration').textContent = duration + ' hours';
    }
    
    // Calculate and update price
    if (scooterType && duration) {
        const price = calculatePrice(scooterType, parseInt(duration));
        const priceElement = document.getElementById('confirm-price');
        if (priceElement) {
            priceElement.textContent = '₱' + price.toFixed(2);
        }
    }
}

// Price calculation function
function calculatePrice(scooterType, duration) {
    const basePrices = {
        'standard': 150,
        'premium': 250,
        'electric': 300
    };
    
    const hourlyRates = {
        'standard': 50,
        'premium': 75,
        'electric': 100
    };
    
    const basePrice = basePrices[scooterType] || 150;
    const hourlyRate = hourlyRates[scooterType] || 50;
    
    return basePrice + (hourlyRate * duration);
}

// Listen for form data changes
document.addEventListener('DOMContentLoaded', function() {
    // Update confirmation display when any form data changes
    const inputs = document.querySelectorAll('input[type="hidden"]');
    inputs.forEach(input => {
        input.addEventListener('change', updateConfirmationDisplay);
    });
    
    // Also update when duration options are clicked
    document.querySelectorAll('.duration-option').forEach(option => {
        option.addEventListener('click', function() {
            setTimeout(updateConfirmationDisplay, 100); // Small delay to ensure value is set
        });
    });
    
    // Update when scooter is selected
    document.querySelectorAll('.scooter-card').forEach(card => {
        card.addEventListener('click', function() {
            setTimeout(updateConfirmationDisplay, 100);
        });
    });
    
    // Update when locations are selected
    document.querySelectorAll('.location-option').forEach(option => {
        option.addEventListener('click', function() {
            setTimeout(updateConfirmationDisplay, 100);
        });
    });
});
