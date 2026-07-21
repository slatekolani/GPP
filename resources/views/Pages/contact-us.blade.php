@extends('welcome')

@section('title', 'Contact Us - Green Planet Plan')

@section('content')

<!-- Hero Section -->
<section class="contact-hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-tag">
                <i class="fas fa-envelope"></i> Get In Touch
            </span>
            <h1 class="hero-title">Connect With Us</h1>

            <div class="hero-quote" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-quote-left"></i>
                <p>"Alone we can do so little; together we can do so much."</p>
                <span class="quote-author">Helen Keller</span>
            </div>
        </div>
    </div>
</section>

<!-- Contact Grid -->
<section class="contact-grid-section">
    <div class="container">
        <div class="contact-grid">
            <!-- Contact Form -->
            <div class="contact-form-container" data-aos="fade-right">
                <div class="form-header">
                    <h2><i class="fas fa-paper-plane"></i> Send Us a Message</h2>
                    <p>We're here to listen, collaborate, and explore opportunities for impact. Fill out the form below and we'll get back to you promptly.</p>
                    <div class="form-tip">
                        <i class="fas fa-lightbulb"></i>
                        <span>Keep your message clear and concise — we love hearing from people who share our vision for a greener planet!</span>
                    </div>
                </div>

                <form id="contact-form" class="contact-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">
                                <i class="fas fa-user"></i> Your Full Name *
                            </label>
                            <input type="text" id="name" name="name" required placeholder="Enter your full name">
                        </div>
                        <div class="form-group">
                            <label for="email">
                                <i class="fas fa-envelope"></i> Email Address *
                            </label>
                            <input type="email" id="email" name="email" required placeholder="your.email@example.com">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="subject">
                            <i class="fas fa-tag"></i> Subject *
                        </label>
                        <select id="subject" name="subject" required>
                            <option value="">Select a subject</option>
                            <option value="partnership">Partnership Inquiry</option>
                            <option value="donation">Donation Information</option>
                            <option value="volunteer">Volunteer Opportunity</option>
                            <option value="internship">Internship Program</option>
                            <option value="media">Media Inquiry</option>
                            <option value="general">General Inquiry</option>
                            <option value="project">Project Collaboration</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="message">
                            <i class="fas fa-comment-alt"></i> Your Message *
                        </label>
                        <textarea id="message" name="message" required rows="6" placeholder="Write your message here... Please include relevant details such as organization name, area of interest, and how you'd like to collaborate."></textarea>
                        <div class="char-count">Characters: <span id="char-count">0</span></div>
                    </div>



                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>

            <!-- Contact Information -->
            <div class="contact-info-container" data-aos="fade-left">
                <div class="contact-info-header">
                    <h2><i class="fas fa-address-card"></i> Reach Out to Us Directly</h2>
                    <p>Prefer direct communication? You can reach us at our offices or via email and phone.</p>
                </div>

                <div class="contact-info-grid">
                    <!-- Location -->
                    <div class="contact-info-item">
                        <div class="contact-icon location">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Location</h3>
                            <p>Mlimani City, Dar es Salaam Region, Tanzania</p>
                            <button class="map-btn" id="open-map">
                                <i class="fas fa-map"></i> View on Map
                            </button>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-info-item">
                        <div class="contact-icon email">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Email</h3>
                            <x-protected-email email="info@greenplanetplan.org" text="info@greenplanetplan.or.tz" :link="true" class="contact-link" />
                            <div class="contact-sub">
                                <strong>For partnerships:</strong>
                                <x-protected-email email="partnerships@greenplanetplan.or.tz" :link="true" />
                            </div>

                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="contact-info-item">
                        <div class="contact-icon phone">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Phone</h3>
                            <a href="tel:+255677462771" class="contact-link">
                                +255 677 462 771
                            </a>
                            <a href="tel:+255745654722" class="contact-link">
                                +255 745 654 722
                            </a>
                            <div class="contact-hours">
                                <strong>Office Hours:</strong>
                                <span>Mon-Fri: 8:00 AM - 5:00 PM EAT</span>
                                <span>Sat: 9:00 AM - 1:00 PM EAT</span>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="contact-info-item">
                        <div class="contact-icon social">
                            <i class="fas fa-share-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h3>Follow Us</h3>
                            <p>Stay connected with GPP's latest updates, initiatives, and success stories.</p>
                            <div class="social-links">
                                <a href="https://www.facebook.com/profile.php?id=61582051835955" class="social-link facebook" title="Facebook">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://x.com/GREENPLANPLANET?t=v46JABABAolYb726o_GxTw&s=08" class="social-link twitter" title="Twitter/X">
                                    <i class="fab fa-x-twitter"></i>
                                </a>
                                <a href="https://www.instagram.com/green_planetplan?igsh=cW0zd3RucTZrb3c3&utm_source=qr" class="social-link instagram" title="Instagram">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://www.linkedin.com/in/green-planet-plan-6a529a38a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app" class="social-link linkedin" title="LinkedIn">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="https://vm.tiktok.com/ZMH7VXbUJTvdd-xP0dI/" class="social-link" title="TikTok">
                                    <i class="fab fa-tiktok"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-note">
                    <i class="fas fa-clock"></i>
                    <div>
                        <strong>Response Time:</strong>
                        <span>We aim to respond to all inquiries within 1-2 business days. For urgent matters, please call directly.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Modal -->
<div class="map-modal" id="map-modal">
    <div class="modal-overlay" onclick="closeMapModal()"></div>
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-map-marker-alt"></i> Our Location</h3>
            <button class="modal-close" onclick="closeMapModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="modal-body">
            <div class="map-container">
                <!-- Google Maps Embed -->
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3962.374455109434!2d39.2076151!3d-6.7783691!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwNDYnNDIuMSJTIDM5wrAxMiczOC4zIkU!5e0!3m2!1sen!2stz!4v1648571234567!5m2!1sen!2stz"
                    width="100%"
                    height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            <div class="location-details">
                <h4>Mlimani City, Dar es Salaam</h4>
                <p><i class="fas fa-map-pin"></i> Located in the Mlimani City area, easily accessible from the city center.</p>
                <p><i class="fas fa-bus"></i> Well-connected by public transport including Daladala buses and Bajaj.</p>
                <p><i class="fas fa-car"></i> Ample parking available on-site.</p>
            </div>
        </div>
    </div>
</div>



<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Quick Answers</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
            <p class="section-subtitle">Find quick answers to common questions about contacting GPP</p>
        </div>

        <div class="faq-grid">
            <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                <div class="faq-question">
                    <h3>What's the best way to reach GPP for partnership inquiries?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>For partnership inquiries, please email <strong><x-protected-email email="partnership@gpp.org" /></strong> with details about your organization and proposed collaboration. Include your organization's name, contact person, and area of interest. Our Partnerships Manager will respond within 2 business days.</p>
                </div>
            </div>

            <div class="faq-item" data-aos="fade-up" data-aos-delay="150">
                <div class="faq-question">
                    <h3>How can I volunteer with Green Planet Plan?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Visit our <a href="{{ route('opportunities') }}">Opportunities page</a> for current volunteer openings. You can also email <strong><x-protected-email email="volunteer@greenplanetplan.org" /></strong> with your area of interest, skills, and availability. We offer both field-based and digital volunteering opportunities.</p>
                </div>
            </div>

            <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                <div class="faq-question">
                    <h3>What information should I include when making a donation inquiry?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>When inquiring about donations, please specify whether you're interested in one-time donation, recurring giving, corporate CSR, or project-specific funding. Include your contact information and any specific projects you're interested in supporting. Email <strong><x-protected-email email="donations@greenplanetplan.org" /></strong> for personalized assistance.</p>
                </div>
            </div>

            <div class="faq-item" data-aos="fade-up" data-aos-delay="250">
                <div class="faq-question">
                    <h3>Can I visit your office in person?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Yes! Our head office at Mlimani City, Dar es Salaam is open for visits by appointment. Please email <strong><x-protected-email email="info@greenplanetplan.org" /></strong> or call +255 677 462 771 to schedule an appointment. Walk-ins are welcome during office hours, but appointments ensure the right team member is available to assist you.</p>
                </div>
            </div>

            <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <div class="faq-question">
                    <h3>How do I get updates about GPP's projects and campaigns?</h3>
                    <i class="fas fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>Subscribe to our newsletter through the contact form or follow us on social media (links above). We regularly share updates about our projects, campaigns, impact reports, and upcoming events. You can also check our <a href="{{ route('work') }}">Our Work page</a> for the latest project information.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="contact-cta">
    <div class="container">
        <div class="cta-content" data-aos="zoom-in">
            <h2>Let's Work Together for a Greener Future</h2>
            <p>Whether you want to partner with us, volunteer, donate, or simply learn more, we're here to connect and collaborate.</p>
            <div class="cta-buttons">
                <x-protected-email email="info@greenplanetplan.or.tz" :link="true" class="btn-cta primary">
                    <i class="fas fa-envelope"></i> Email Us Now
                </x-protected-email>
                <a href="tel:+255677462771" class="btn-cta secondary">
                    <i class="fas fa-phone-alt"></i> Call Us Today
                </a>
                <a href="{{ route('opportunities') }}" class="btn-cta tertiary">
                    <i class="fas fa-briefcase"></i> View Opportunities
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<style>
    /* Contact Page Styles */

    /* Hero Section */
    .contact-hero {
        position: relative;
        height: 60vh;
        min-height: 500px;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                    url('https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=1920');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 70px;
    }

    .hero-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.3);
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: white;
        max-width: 800px;
        padding: 0 20px;
    }

    .hero-tag {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 12px 24px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 30px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .hero-tag i {
        margin-right: 10px;
        color: #8BC34A;
    }

    .hero-title {
        font-size: clamp(2.5rem, 5vw, 3.5rem);
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.2;
        background: linear-gradient(135deg, #FFFFFF, #C8E6C9);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-description {
        font-size: clamp(1.1rem, 2vw, 1.3rem);
        opacity: 0.95;
        margin-bottom: 30px;
        line-height: 1.6;
        color: #E8F5E9;
    }

    .hero-description strong {
        color: #FFC107;
    }

    .hero-quote {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 10px;
        margin: 30px auto;
        max-width: 600px;
        border-left: 3px solid #8BC34A;
    }

    .hero-quote i {
        color: #8BC34A;
        font-size: 1.5rem;
        margin-bottom: 10px;
        display: block;
    }

    .hero-quote p {
        font-style: italic;
        font-size: 1.1rem;
        margin-bottom: 5px;
    }

    .quote-author {
        font-size: 0.9rem;
        opacity: 0.8;
    }

    /* Contact Grid Section */
    .contact-grid-section {
        padding: 100px 0;
        background: white;
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Contact Form Styles */
    .contact-form-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 30px;
    }

    .form-header h2 {
        font-size: 1.8rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .form-header p {
        opacity: 0.9;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .form-tip {
        background: rgba(255, 255, 255, 0.2);
        padding: 15px;
        border-radius: 10px;
        display: flex;
        gap: 10px;
        align-items: flex-start;
        font-size: 0.9rem;
    }

    .form-tip i {
        color: #FFC107;
        font-size: 1.2rem;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .contact-form {
        padding: 30px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 8px;
        color: #424242;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .form-group label i {
        color: #2E7D32;
        width: 16px;
    }

    input, select, textarea {
        width: 100%;
        padding: 14px 16px;
        border: 2px solid #E0E0E0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
        font-family: inherit;
    }

    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #4CAF50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    }

    textarea {
        resize: vertical;
        min-height: 120px;
    }

    .char-count {
        text-align: right;
        font-size: 0.85rem;
        color: #666;
        margin-top: 5px;
    }

    .checkbox-group {
        display: flex;
        gap: 10px;
        align-items: flex-start;
    }

    .checkbox-group input[type="checkbox"] {
        width: auto;
        margin-top: 4px;
    }

    .checkbox-group label {
        font-weight: normal;
        font-size: 0.9rem;
        color: #666;
        line-height: 1.5;
    }

    .btn-submit {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1.1rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(46, 125, 50, 0.3);
    }

    /* Contact Information Styles */
    .contact-info-container {
        background: #F8F9FA;
        border-radius: 20px;
        padding: 30px;
        border: 2px solid #E8F5E9;
    }

    .contact-info-header {
        margin-bottom: 30px;
    }

    .contact-info-header h2 {
        color: #1B5E20;
        font-size: 1.8rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .contact-info-header p {
        color: #666;
        line-height: 1.6;
    }

    .contact-info-grid {
        display: flex;
        flex-direction: column;
        gap: 25px;
        margin-bottom: 30px;
    }

    .contact-info-item {
        display: flex;
        gap: 20px;
        align-items: flex-start;
        padding: 20px;
        background: white;
        border-radius: 15px;
        border: 2px solid #E8F5E9;
        transition: all 0.3s ease;
    }

    .contact-info-item:hover {
        transform: translateY(-5px);
        border-color: #4CAF50;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .contact-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        flex-shrink: 0;
    }

    .contact-icon.location {
        background: linear-gradient(135deg, #FF9800, #FFB74D);
    }

    .contact-icon.email {
        background: linear-gradient(135deg, #2196F3, #03A9F4);
    }

    .contact-icon.phone {
        background: linear-gradient(135deg, #4CAF50, #66BB6A);
    }

    .contact-icon.social {
        background: linear-gradient(135deg, #673AB7, #9575CD);
    }

    .contact-details h3 {
        color: #1B5E20;
        font-size: 1.2rem;
        margin-bottom: 8px;
        font-weight: 700;
    }

    .contact-details p {
        color: #666;
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 12px;
    }

    .map-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #FF9800;
        color: white;
        border: none;
                padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .map-btn:hover {
        background: #F57C00;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(255, 152, 0, 0.3);
    }

    .contact-link {
        display: block;
        color: #2E7D32;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 8px;
        transition: color 0.3s ease;
    }

    .contact-link:hover {
        color: #1B5E20;
        text-decoration: underline;
    }

    .contact-sub {
        margin-top: 8px;
        padding-left: 15px;
        border-left: 2px solid #C8E6C9;
    }

    .contact-sub strong {
        display: block;
        color: #424242;
        font-size: 0.9rem;
        margin-bottom: 4px;
    }

    .contact-hours {
        margin-top: 12px;
        background: #F5F5F5;
        padding: 12px;
        border-radius: 8px;
    }

    .contact-hours strong {
        display: block;
        color: #424242;
        margin-bottom: 5px;
    }

    .contact-hours span {
        display: block;
        font-size: 0.9rem;
        color: #666;
        line-height: 1.4;
    }

    .social-links {
        display: flex;
        gap: 12px;
        margin-top: 15px;
        text-decoration: none;
    }

    .social-link {
        width: 40px;
        text-emphasis: none;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: black;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .social-link:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .social-link.facebook { background: #1877F2; }
    .social-link.twitter { background: #1DA1F2; }
    .social-link.instagram {
        background: linear-gradient(45deg, #405DE6, #5851DB, #833AB4, #C13584, #E1306C, #FD1D1D);
    }
    .social-link.linkedin { background: #0077B5; }
    .social-link.youtube { background: #FF0000; }

    .contact-note {
        background: #E8F5E9;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        gap: 15px;
        align-items: flex-start;
        border-left: 4px solid #2E7D32;
    }

    .contact-note i {
        color: #2E7D32;
        font-size: 1.2rem;
        margin-top: 2px;
    }

    .contact-note strong {
        display: block;
        color: #1B5E20;
        margin-bottom: 5px;
    }

    .contact-note span {
        color: #424242;
        font-size: 0.95rem;
        line-height: 1.5;
    }

    /* Map Modal */
    .map-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .map-modal.active {
        display: flex;
    }

    .modal-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.7);
        backdrop-filter: blur(5px);
        cursor: pointer;
    }

    .modal-content {
        position: relative;
        z-index: 2;
        background: white;
        border-radius: 20px;
        width: 100%;
        max-width: 800px;
        max-height: 90vh;
        overflow-y: auto;
        animation: modalSlideIn 0.3s ease;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 25px 30px;
        border-bottom: 2px solid #E8F5E9;
        background: #F8F9FA;
        border-radius: 20px 20px 0 0;
    }

    .modal-header h3 {
        color: #1B5E20;
        font-size: 1.5rem;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .modal-close {
        background: #FF4444;
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-close:hover {
        background: #CC0000;
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 0;
    }

    .map-container {
        position: relative;
        width: 100%;
    }

    .location-details {
        padding: 25px 30px;
        background: #F8F9FA;
    }

    .location-details h4 {
        color: #1B5E20;
        font-size: 1.3rem;
        margin-bottom: 15px;
    }

    .location-details p {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #666;
        margin-bottom: 12px;
        line-height: 1.5;
    }

    .location-details i {
        color: #2E7D32;
        width: 20px;
    }

    /* Departments Section */
    .departments-section {
        padding: 100px 0;
        background: #F8F9FA;
    }

    .section-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-tag {
        display: inline-block;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 10px 24px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 20px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .section-title {
        font-size: 2.5rem;
        color: #1B5E20;
        margin-bottom: 15px;
        font-weight: 800;
        line-height: 1.2;
    }

    .section-subtitle {
        color: #666;
        font-size: 1.1rem;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
    }

    .departments-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 30px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .department-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        border: 2px solid #E8F5E9;
        transition: all 0.3s ease;
        text-align: center;
    }

    .department-card:hover {
        transform: translateY(-10px);
        border-color: #4CAF50;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
    }

    .department-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        color: white;
        font-size: 30px;
    }

    .department-card h3 {
        color: #1B5E20;
        font-size: 1.4rem;
        margin-bottom: 20px;
        font-weight: 700;
    }

    .department-contact {
        margin: 20px 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .dept-email {
        color: #2196F3;
        text-decoration: none;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: color 0.3s ease;
    }

    .dept-email:hover {
        color: #0D47A1;
        text-decoration: underline;
    }

    .dept-contact {
        color: #666;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .department-card p {
        color: #666;
        line-height: 1.6;
        font-size: 0.95rem;
        margin-top: 15px;
    }

    /* Regional Section */
    .regional-section {
        padding: 100px 0;
        background: white;
    }

    .regional-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        max-width: 1200px;
        margin: 0 auto 40px;
    }

    .regional-card {
        background: #F8F9FA;
        border-radius: 15px;
        padding: 25px;
        border: 2px solid #E8F5E9;
        transition: all 0.3s ease;
        text-align: center;
    }

    .regional-card:hover {
        background: #E8F5E9;
        transform: translateY(-5px);
        border-color: #2E7D32;
    }

    .regional-card h3 {
        color: #1B5E20;
        font-size: 1.2rem;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .regional-card p {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .regional-contact {
        background: white;
        padding: 15px;
        border-radius: 10px;
        border: 1px solid #E0E0E0;
    }

    .contact-method {
        display: block;
        color: #2E7D32;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .contact-note {
        display: block;
        color: #666;
        font-size: 0.85rem;
        font-style: italic;
    }

    .regional-note {
        background: #E8F5E9;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
        border-left: 4px solid #2E7D32;
    }

    .regional-note p {
        color: #1B5E20;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin: 0;
        font-size: 0.95rem;
    }

    .regional-note a {
        color: #2196F3;
        font-weight: 600;
        text-decoration: none;
    }

    .regional-note a:hover {
        text-decoration: underline;
    }

    /* FAQ Section */
    .faq-section {
        padding: 100px 0;
        background: #F8F9FA;
    }

    .faq-grid {
        max-width: 800px;
        margin: 0 auto;
    }

    .faq-item {
        background: white;
        border-radius: 15px;
        margin-bottom: 20px;
        overflow: hidden;
        border: 2px solid #E8F5E9;
        transition: all 0.3s ease;
    }

    .faq-item.active {
        border-color: #4CAF50;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .faq-question {
        padding: 25px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .faq-question:hover {
        background: #F8F9FA;
    }

    .faq-question h3 {
        color: #1B5E20;
        font-size: 1.2rem;
        font-weight: 600;
        margin: 0;
        flex: 1;
    }

    .faq-question i {
        color: #2E7D32;
        font-size: 1.2rem;
        transition: transform 0.3s ease;
    }

    .faq-item.active .faq-question i {
        transform: rotate(180deg);
    }

    .faq-answer {
        padding: 0 30px;
        max-height: 0;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .faq-item.active .faq-answer {
        padding: 0 30px 30px;
        max-height: 500px;
    }

    .faq-answer p {
        color: #666;
        line-height: 1.6;
        margin: 0;
    }

    .faq-answer a {
        color: #2E7D32;
        font-weight: 600;
        text-decoration: none;
    }

    .faq-answer a:hover {
        text-decoration: underline;
    }

    /* CTA Section */
    .contact-cta {
        padding: 100px 0;
        background: linear-gradient(135deg, #1B5E20, #2E7D32);
        color: white;
        text-align: center;
    }

    .cta-content {
        max-width: 800px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .cta-content h2 {
        font-size: 2.5rem;
        margin-bottom: 20px;
        font-weight: 800;
        line-height: 1.2;
    }

    .cta-content p {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 40px;
        line-height: 1.6;
        color: #E8F5E9;
    }

    .cta-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
    }

    .btn-cta {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        padding: 18px 35px;
        border-radius: 15px;
        font-weight: 700;
        font-size: 1.1rem;
        text-decoration: none;
        transition: all 0.3s ease;
        min-width: 200px;
        justify-content: center;
    }

    .btn-cta.primary {
        background: #FF9800;
        color: white;
    }

    .btn-cta.primary:hover {
        background: #F57C00;
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(255, 152, 0, 0.3);
    }

    .btn-cta.secondary {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .btn-cta.secondary:hover {
        background: white;
        color: #1B5E20;
        transform: translateY(-5px);
    }

    .btn-cta.tertiary {
        background: #4CAF50;
        color: white;
    }

    .btn-cta.tertiary:hover {
        background: #388E3C;
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(76, 175, 80, 0.3);
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 50px;
        }

        .departments-grid {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }

        .regional-grid {
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        }

        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }

        .btn-cta {
            width: 100%;
            max-width: 300px;
        }
    }

    @media (max-width: 768px) {
        .contact-hero {
            height: auto;
            min-height: 400px;
            padding: 100px 0 60px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .section-title {
            font-size: 2rem;
        }

        .modal-content {
            max-height: 80vh;
        }

        .cta-content h2 {
            font-size: 2rem;
        }

        .hero-title {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 480px) {
        .contact-info-item {
            flex-direction: column;
            text-align: center;
        }

        .contact-icon {
            margin: 0 auto;
        }

        .social-links {
            justify-content: center;
        }

        .departments-grid {
            grid-template-columns: 1fr;
        }

        .regional-grid {
            grid-template-columns: 1fr;
        }

        .faq-question {
            padding: 20px;
        }

        .faq-question h3 {
            font-size: 1.1rem;
        }

        .department-card, .regional-card {
            padding: 20px;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS animations
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });

        // Character counter for message textarea
        const messageInput = document.getElementById('message');
        const charCount = document.getElementById('char-count');

        messageInput.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });

        // Map Modal functionality
        const mapModal = document.getElementById('map-modal');
        const openMapBtn = document.getElementById('open-map');

        openMapBtn.addEventListener('click', function() {
            mapModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        window.openMapModal = function() {
            mapModal.classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        window.closeMapModal = function() {
            mapModal.classList.remove('active');
            document.body.style.overflow = 'auto';
        };

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mapModal.classList.contains('active')) {
                closeMapModal();
            }
        });

        // FAQ accordion functionality
        const faqQuestions = document.querySelectorAll('.faq-question');
        faqQuestions.forEach(question => {
            question.addEventListener('click', function() {
                const faqItem = this.parentElement;
                faqItem.classList.toggle('active');
            });
        });

        // Form submission
        const contactForm = document.getElementById('contact-form');
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form data
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);

            // Simulate form submission
            const submitBtn = this.querySelector('.btn-submit');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;

            // Simulate API call
            setTimeout(() => {
                alert('Thank you for your message! We will get back to you within 1-2 business days.');
                contactForm.reset();
                charCount.textContent = '0';

                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 1500);
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animate elements on scroll
        const animateOnScroll = function() {
            const elements = document.querySelectorAll('.department-card, .regional-card, .faq-item');

            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;

                if (elementPosition < screenPosition) {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }
            });
        };

        // Initial styles for animation
        document.querySelectorAll('.department-card, .regional-card, .faq-item').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(30px)';
            el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        });

        window.addEventListener('scroll', animateOnScroll);
        animateOnScroll(); // Run once on load
    });
</script>
@endpush
