<section id="contact" class="contact">
    <div class="container">
        <div class="section-header">
            <h2 class="fade-in">Get In Touch</h2>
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
    </div>
</section>

