// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Header background change on scroll
window.addEventListener('scroll', () => {
    const header = document.querySelector('.header');
    if (!header) return;
    if (window.scrollY > 100) {
        header.style.background = 'rgba(30, 60, 114, 0.95)';
    } else {
        header.style.background = 'linear-gradient(135deg, #1e3c72 0%, #2a5298 100%)';
    }
});

// Mobile menu functionality
const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
const mobileMenuDropdown = document.querySelector('.mobile-menu-dropdown');

// Toggle mobile menu
if (mobileMenuToggle) {
    mobileMenuToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        this.classList.toggle('active');
        if (mobileMenuDropdown) {
            mobileMenuDropdown.classList.toggle('active');
            const isOpen = mobileMenuDropdown.classList.contains('active');
            document.body.style.overflow = isOpen ? 'hidden' : '';
            document.body.classList.toggle('menu-open', isOpen);
        }
    });
}

// Close mobile menu when clicking on a nav link
document.querySelectorAll('.mobile-menu-dropdown .mobile-nav-menu a').forEach(link => {
    link.addEventListener('click', function() {
        if (mobileMenuToggle && mobileMenuDropdown) {
            mobileMenuToggle.classList.remove('active');
            mobileMenuDropdown.classList.remove('active');
            document.body.style.overflow = '';
            document.body.classList.remove('menu-open');
        }
    });
});

// Close mobile menu when clicking on auth buttons
document.querySelectorAll('.mobile-menu-dropdown .mobile-auth-buttons a').forEach(link => {
    link.addEventListener('click', function() {
        if (mobileMenuToggle && mobileMenuDropdown) {
            mobileMenuToggle.classList.remove('active');
            mobileMenuDropdown.classList.remove('active');
            document.body.style.overflow = '';
            document.body.classList.remove('menu-open');
        }
    });
});

// Close mobile menu when clicking on user dropdown links
document.querySelectorAll('.mobile-menu-dropdown .mobile-user-dropdown a').forEach(link => {
    link.addEventListener('click', function() {
        if (mobileMenuToggle && mobileMenuDropdown) {
            mobileMenuToggle.classList.remove('active');
            mobileMenuDropdown.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
});

// Close mobile menu when clicking outside
document.addEventListener('click', function(e) {
    if (!mobileMenuToggle || !mobileMenuDropdown) return;
    if (!mobileMenuToggle.contains(e.target) && 
        !mobileMenuDropdown.contains(e.target)) {
        mobileMenuToggle.classList.remove('active');
        mobileMenuDropdown.classList.remove('active');
        document.body.style.overflow = '';
        document.body.classList.remove('menu-open');
    }
});

// Close mobile menu on escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (mobileMenuToggle && mobileMenuDropdown) {
            mobileMenuToggle.classList.remove('active');
            mobileMenuDropdown.classList.remove('active');
            document.body.style.overflow = '';
            document.body.classList.remove('menu-open');
        }
    }
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observe elements for animation
document.querySelectorAll('.fade-in, .slide-up').forEach(el => {
    observer.observe(el);
});

// FAQ Accordion functionality
document.querySelectorAll('.faq-question').forEach(question => {
    question.addEventListener('click', () => {
        const faqItem = question.parentElement;
        const isActive = faqItem.classList.contains('active');
        
        // Close all FAQ items
        document.querySelectorAll('.faq-item').forEach(item => {
            item.classList.remove('active');
        });
        
        // Open clicked item if it wasn't active
        if (!isActive) {
            faqItem.classList.add('active');
        }
    });
});

// Contact form submission
const contactForm = document.querySelector('.contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.textContent : '';
        
        if (submitBtn) {
            submitBtn.textContent = 'Sending...';
            submitBtn.disabled = true;
        }
        
        // Simulate form submission
        setTimeout(() => {
            alert('Thank you for your message! We\'ll get back to you soon.');
            this.reset();
            if (submitBtn) {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        }, 2000);
    });
}

// Add active class to navigation based on current section
window.addEventListener('scroll', () => {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-menu a[href^="#"]');
    
    let current = '';
    sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (window.scrollY >= (sectionTop - 200)) {
            current = section.getAttribute('id');
        }
    });
    
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}`) {
            link.classList.add('active');
        }
    });
});

// Initialize animations when page loads
document.addEventListener('DOMContentLoaded', () => {
    // Add initial animation classes
    document.querySelectorAll('.fade-in, .slide-up').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
    });
    
    // Trigger animations after a short delay
    setTimeout(() => {
        document.querySelectorAll('.fade-in, .slide-up').forEach(el => {
            el.style.transition = 'opacity 1s ease-in, transform 0.8s ease-out';
        });
    }, 100);
});
