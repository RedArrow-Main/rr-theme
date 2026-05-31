<?php
/*
Template Name: Contact Us
*/
get_header();
?>

<section class="page-hero">
    <div class="container">
        <h1>Get In Touch</h1>
        <p>We'd Love to Hear From You</p>
    </div>
</section>

<section class="contact-section section-padding">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info">
                <h2>Let's Talk</h2>
                <p>Have a question about an order, customization, or corporate gifting? Reach out and our team will get back to you within 24 hours.</p>

                <div class="contact-item">
                    <i class="fab fa-whatsapp"></i>
                    <div>
                        <h4>WhatsApp</h4>
                        <a href="https://wa.me/923001234567" target="_blank">+92 300 123 4567</a>
                        <p style="font-size: 13px; margin-top: 5px;">Fastest response — usually within minutes!</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <div>
                        <h4>Email</h4>
                        <a href="mailto:hello@randrgifts.com">hello@randrgifts.com</a>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <div>
                        <h4>Location</h4>
                        <p>Lahore, Pakistan<br><em>Delivering across all major cities</em></p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-clock"></i>
                    <div>
                        <h4>Business Hours</h4>
                        <p>Monday - Saturday: 10:00 AM - 8:00 PM<br>Sunday: 11:00 AM - 5:00 PM</p>
                    </div>
                </div>

                <div class="contact-item">
                    <i class="fas fa-shipping-fast"></i>
                    <div>
                        <h4>Delivery Coverage</h4>
                        <p>All across Pakistan & International shipping available</p>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h3>Send Us a Message</h3>
                <form id="contact-form" method="post">
                    <div class="form-group">
                        <label>Your Name</label>
                        <input type="text" name="name" placeholder="Enter your full name" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="your@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" placeholder="+92 300 123 4567">
                    </div>
                    <div class="form-group">
                        <label>Subject</label>
                        <select name="subject">
                            <option>General Inquiry</option>
                            <option>Order Status</option>
                            <option>Customization Request</option>
                            <option>Corporate Gifting</option>
                            <option>Feedback</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Your Message</label>
                        <textarea name="message" rows="5" placeholder="Tell us how we can help..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
                <div id="form-response" style="margin-top: 20px; display: none;"></div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
