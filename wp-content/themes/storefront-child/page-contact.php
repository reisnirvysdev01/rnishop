<?php
/**
 * Template Name: Contact Page
 * Custom premium contact page for Reis & Irvy's.
 *
 * @package storefront-child
 */

get_header(); ?>

<div id="primary" class="content-area contact-page-area">
    <main id="main" class="site-main" role="main">


        <!-- ===== CONTACT MAIN SECTION ===== -->
        <section class="contact-main-section">
            <div class="contact-container">

                <!-- Left Column: Info & Socials -->
                <div class="contact-left-col">
                    <div class="contact-intro">
                        <h1>Let's Connect</h1>
                        <p class="intro-description">Have questions or want to partner with us? Reach out through any of
                            the channels below and our team will be happy to assist you.</p>

                        <div class="contact-details-list">
                            <div class="contact-detail-item">
                                <div class="detail-icon"><i class="fas fa-phone-alt"></i></div>
                                <div class="detail-content">
                                    <h3>Call Us</h3>
                                    <p><a href="tel:+16468791136">646-879-1136</a></p>
                                </div>
                            </div>

                            <div class="contact-detail-item">
                                <div class="detail-icon"><i class="fas fa-envelope"></i></div>
                                <div class="detail-content">
                                    <h3>Email Us</h3>
                                    <p><a href="mailto:info@reisandirvys.com">info@reisandirvys.com</a></p>
                                </div>
                            </div>

                            <div class="contact-detail-item">
                                <div class="detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="detail-content">
                                    <h3>Our Office</h3>
                                    <p>Headquarters, NYC<br>United States</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-social-section">
                            <h2>Follow us on social media</h2>
                            <div class="contact-social-links">
                                <a href="#" class="social-link-item fb"><i class="fab fa-facebook-f"></i></a>
                                <a href="#" class="social-link-item ig"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="social-link-item li"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link-item yt"><i class="fab fa-youtube"></i></a>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Right Column: Form Card -->
                <div class="contact-right-col">
                    <div class="contact-form-card">
                        <form action="#" method="POST" class="custom-contact-form">
                            <div class="form-group">
                                <label>Name <span class="required">*</span></label>
                                <input type="text" name="full_name" placeholder="Your Name" required>
                            </div>

                            <div class="form-group">
                                <label>Email <span class="required">*</span></label>
                                <input type="email" name="email" placeholder="email@example.com" required>
                            </div>

                            <div class="form-group">
                                <label>Phone <span class="required">*</span></label>
                                <input type="tel" name="phone" placeholder="Phone Number" required>
                            </div>

                            <div class="form-group">
                                <label>Message</label>
                                <textarea name="message" rows="6" placeholder="How can we help?"></textarea>
                            </div>

                            <p class="form-disclaimer">
                                By submitting this form, you agree to receive marketing and information from Reis &
                                Irvy's.
                            </p>

                            <button type="submit" class="submit-btn">Submit</button>
                        </form>
                    </div>
                </div>

            </div>
        </section>


    </main>
</div>

<?php get_footer(); ?>