// Chatbot and Live Activity Popups
document.addEventListener('DOMContentLoaded', function() {
    // Live Activity Messages
    const activities = [
        {
            user: "Azer J.",
            action: "book a ride at",
            location: "SM Bacolod",
            avatar: "AJ",
            status: "completed",
            icon: "fas fa-motorcycle"
        },
        {
            user: "Leanne H.",
            action: "Just departed from",
            location: "Silay Airport",
            avatar: "LH",
            status: "in-progress",
            icon: "fas fa-plane-departure"
        },
        {
            user: "Adrian P.",
            action: "Just parked his scooter at",
            location: "The Ruins",
            avatar: "AP",
            status: "completed",
            icon: "fas fa-parking"
        },
        {
            user: "Maria S.",
            action: "started a ride from",
            location: "University of St. La Salle",
            avatar: "MS",
            status: "in-progress",
            icon: "fas fa-play-circle"
        },
        {
            user: "John D.",
            action: "completed a trip to",
            location: "Capitol Park & Lagoon",
            avatar: "JD",
            status: "completed",
            icon: "fas fa-flag-checkered"
        },
        {
            user: "Sarah K.",
            action: "booked a scooter at",
            location: "Government Center",
            avatar: "SK",
            status: "completed",
            icon: "fas fa-calendar-check"
        },
        {
            user: "Mike R.",
            action: "is riding to",
            location: "Robinsons Place Bacolod",
            avatar: "MR",
            status: "in-progress",
            icon: "fas fa-bicycle"
        },
        {
            user: "Lisa T.",
            action: "returned scooter at",
            location: "Ayala North Point",
            avatar: "LT",
            status: "completed",
            icon: "fas fa-undo"
        },
        {
            user: "Carlos M.",
            action: "picked up scooter from",
            location: "Bacolod Public Plaza",
            avatar: "CM",
            status: "in-progress",
            icon: "fas fa-hand-holding"
        }
    ];

    let activityIndex = 0;
    let chatbotOpen = false;

    // Chatbot Elements
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotWindow = document.getElementById('chatbot-window');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotInput = document.getElementById('chatbot-input-field');
    const chatbotSend = document.getElementById('chatbot-send');
    const chatbotMessages = document.querySelector('.chatbot-messages');
    const chatbotBadge = document.querySelector('.chatbot-badge');

    // Activity Popups
    const activityPopups = document.getElementById('activity-popups');

    // Get current time
    function getCurrentTime() {
        const now = new Date();
        return now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
    }

    // Get status text and color
    function getStatusInfo(status) {
        switch(status) {
            case 'completed':
                return { text: 'Completed', color: '#48bb78' };
            case 'in-progress':
                return { text: 'In Progress', color: '#ed8936' };
            default:
                return { text: 'Active', color: '#4299e1' };
        }
    }

    // Show activity popup
    function showActivityPopup(activity, isSimultaneous = false) {
        const popup = document.createElement('div');
        popup.className = `activity-popup ${isSimultaneous ? 'simultaneous' : ''}`;
        
        const statusInfo = getStatusInfo(activity.status);
        const currentTime = getCurrentTime();
        
        popup.innerHTML = `
            <div class="activity-header">
                <div class="activity-avatar">${activity.avatar}</div>
                <div class="activity-user">${activity.user}</div>
                <div class="activity-time">${currentTime}</div>
            </div>
            
            <div class="activity-content">
                <div class="activity-action">${activity.action}</div>
                <div class="activity-location">${activity.location}</div>
            </div>
            
            <div class="activity-footer">
                <div class="activity-status" style="color: ${statusInfo.color}">
                    <i class="fas fa-circle"></i>
                    ${statusInfo.text}
                </div>
                <div class="activity-icon">
                    <i class="${activity.icon}"></i>
                </div>
            </div>
        `;
        
        activityPopups.appendChild(popup);
        
        // Trigger animation
        setTimeout(() => {
            popup.classList.add('show');
            
            // Add highlight effect for important activities
            if (activity.status === 'completed' && Math.random() > 0.7) {
                popup.classList.add('highlight');
            }
        }, 100);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            popup.classList.add('hide');
            setTimeout(() => {
                if (popup.parentNode) {
                    popup.parentNode.removeChild(popup);
                }
            }, 600);
        }, 5000);
    }

    // Show multiple popups simultaneously
    function showSimultaneousPopups(count = 2) {
        const shuffledActivities = [...activities].sort(() => Math.random() - 0.5);
        const selectedActivities = shuffledActivities.slice(0, count);
        
        selectedActivities.forEach((activity, index) => {
            setTimeout(() => {
                showActivityPopup(activity, true);
            }, index * 200); // Stagger by 200ms
        });
    }

    // Start activity popups
    function startActivityPopups() {
        // Show first popup after 3 seconds
        setTimeout(() => {
            showActivityPopup(activities[activityIndex]);
            activityIndex = (activityIndex + 1) % activities.length;
        }, 3000);
        
        // Then show every 6-10 seconds with random intervals
        function scheduleNextPopup() {
            const randomDelay = Math.random() * 4000 + 6000; // 6-10 seconds
            
            setTimeout(() => {
                // 30% chance of simultaneous popups
                if (Math.random() < 0.3) {
                    const popupCount = Math.random() < 0.5 ? 2 : 3;
                    showSimultaneousPopups(popupCount);
                    activityIndex = (activityIndex + popupCount) % activities.length;
                } else {
                    showActivityPopup(activities[activityIndex]);
                    activityIndex = (activityIndex + 1) % activities.length;
                }
                
                scheduleNextPopup(); // Schedule the next one
            }, randomDelay);
        }
        
        scheduleNextPopup();
    }

    // Chatbot functionality
    chatbotToggle.addEventListener('click', function() {
        if (!chatbotOpen) {
            chatbotWindow.classList.add('show');
            chatbotOpen = true;
            chatbotBadge.style.display = 'none';
        }
    });

    chatbotClose.addEventListener('click', function() {
        chatbotWindow.classList.remove('show');
        chatbotOpen = false;
    });

    // Send message
    function sendMessage(message, isUser = true) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${isUser ? 'user-message' : 'bot-message'}`;
        
        const now = new Date();
        const timeString = now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        
        messageDiv.innerHTML = `
            <div class="message-content">
                <p>${message}</p>
            </div>
            <div class="message-time">${timeString}</div>
        `;
        
        chatbotMessages.appendChild(messageDiv);
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }

    // Bot responses
    const botResponses = {
        'hello': 'Hello! 👋 How can I help you with your CityZipp experience?',
        'hi': 'Hi there! 😊 What would you like to know about our scooter rental service?',
        'book': 'Great! You can book a ride by clicking the "Book a ride" button on our homepage or visiting our locations page to choose a specific hub.',
        'location': 'We have 9 strategic hubs across Bacolod City! Check out our locations page to see all available pickup points.',
        'price': 'Our pricing is very competitive! You can see detailed rates when you book a ride. We offer hourly, half-day, and full-day options.',
        'help': 'I\'m here to help! You can ask me about booking, locations, pricing, or any other questions about CityZipp.',
        'contact': 'You can reach our support team 24/7 via phone (+63 917 123 4567), email (support@cityzipp.com), or live chat.',
        'safety': 'Safety is our priority! All scooters come with helmets, and we provide safety guidelines. Always follow traffic rules and wear protective gear.',
        'app': 'Yes! Download our CityZipp app for easy booking, real-time scooter tracking, and quick support assistance.',
        'hours': 'All our locations are open 24/7! You can pick up and return scooters anytime, day or night.',
        'payment': 'We accept various payment methods including credit cards, digital wallets, and cash. Payment is processed securely when you book.',
        'default': 'I understand you\'re interested in CityZipp! For specific questions about booking, locations, or pricing, feel free to ask me directly.'
    };

    // Get bot response
    function getBotResponse(userMessage) {
        const message = userMessage.toLowerCase();
        
        for (const [keyword, response] of Object.entries(botResponses)) {
            if (message.includes(keyword)) {
                return response;
            }
        }
        
        return botResponses.default;
    }

    // Handle send button click
    chatbotSend.addEventListener('click', function() {
        const message = chatbotInput.value.trim();
        if (message) {
            sendMessage(message, true);
            chatbotInput.value = '';
            
            // Simulate typing delay
            setTimeout(() => {
                const response = getBotResponse(message);
                sendMessage(response, false);
            }, 1000);
        }
    });

    // Handle Enter key
    chatbotInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            chatbotSend.click();
        }
    });

    // Initialize
    startActivityPopups();
    
    // Show chatbot badge after 10 seconds
    setTimeout(() => {
        if (!chatbotOpen) {
            chatbotBadge.style.display = 'flex';
        }
    }, 10000);
});
