<?php
/*
Template Name: Corporate Gifting
*/
get_header();
?>

<section class="corporate-hero">
    <div class="container">
        <h1>Impress Your Clients & Team</h1>
        <p>Premium corporate gifting solutions with custom branding, bulk pricing, and professional packaging. Make your business relationships memorable.</p>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-cream);">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose R&R for Corporate Gifting?</h2>
        </div>
        <div class="values-grid">
            <div class="value-card">
                <i class="fas fa-building"></i>
                <h3>Custom Branding</h3>
                <p>Add your company logo, colors, and message to every gift. Strengthen brand recall.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-users"></i>
                <h3>Bulk Orders</h3>
                <p>From 10 to 10,000 units. Special discounted pricing for large quantities.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-file-invoice"></i>
                <h3>Invoice & GST</h3>
                <p>Complete documentation for your accounting. Official invoices provided.</p>
            </div>
            <div class="value-card">
                <i class="fas fa-gift"></i>
                <h3>Premium Packaging</h3>
                <p>Elegant corporate packaging that reflects your brand's professionalism.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-white);">
    <div class="container">
        <div class="section-title">
            <h2>Request a Corporate Quote</h2>
            <p>Tell us about your requirements and we'll create a custom package for you.</p>
        </div>
        <div class="corporate-form">
            <form id="corporate-form" method="post">
                <div class="form-row">
                    <div class="form-group">
                        <label>Company Name *</label>
                        <input type="text" name="company" placeholder="Your company name" required>
                    </div>
                    <div class="form-group">
                        <label>Your Name *</label>
                        <input type="text" name="name" placeholder="Your full name" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" placeholder="company@email.com" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number *</label>
                        <input type="tel" name="phone" placeholder="+92 300 123 4567" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Number of Gifts Needed</label>
                        <select name="quantity">
                            <option>10 - 50</option>
                            <option>51 - 100</option>
                            <option>101 - 500</option>
                            <option>501 - 1000</option>
                            <option>1000+</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Budget Per Gift (PKR)</label>
                        <select name="budget">
                            <option>500 - 1000</option>
                            <option>1000 - 2500</option>
                            <option>2500 - 5000</option>
                            <option>5000+</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Occasion / Purpose</label>
                    <select name="occasion">
                        <option>Eid Gifts</option>
                        <option>Employee Appreciation</option>
                        <option>Client Onboarding</option>
                        <option>Year-End Celebrations</option>
                        <option>Product Launch</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Branding Requirements</label>
                    <input type="text" name="branding" placeholder="e.g., Company logo engraving, custom colors, branded packaging...">
                </div>
                <div class="form-group">
                    <label>Additional Requirements</label>
                    <textarea name="message" rows="4" placeholder="Any specific products, delivery timeline, or special requests..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%;">Request Quote</button>
            </form>
        </div>
    </div>
</section>

<section class="section-padding" style="background: var(--rr-black); color: var(--rr-white);">
    <div class="container">
        <div class="section-title">
            <h2 style="color: var(--rr-white);">Trusted By</h2>
        </div>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 40px; text-align: center; opacity: 0.7;">
            <div><i class="fas fa-building" style="font-size: 3rem; color: var(--rr-gold);"></i><p style="margin-top: 10px; font-weight: 600;">Company A</p></div>
            <div><i class="fas fa-industry" style="font-size: 3rem; color: var(--rr-gold);"></i><p style="margin-top: 10px; font-weight: 600;">Company B</p></div>
            <div><i class="fas fa-briefcase" style="font-size: 3rem; color: var(--rr-gold);"></i><p style="margin-top: 10px; font-weight: 600;">Company C</p></div>
            <div><i class="fas fa-store" style="font-size: 3rem; color: var(--rr-gold);"></i><p style="margin-top: 10px; font-weight: 600;">Company D</p></div>
            <div><i class="fas fa-hotel" style="font-size: 3rem; color: var(--rr-gold);"></i><p style="margin-top: 10px; font-weight: 600;">Company E</p></div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
