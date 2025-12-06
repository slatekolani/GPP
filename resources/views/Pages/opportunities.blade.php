@extends('welcome')

@section('title', 'Opportunities - Green Planet Plan')

@section('content')

<!-- Hero Section -->
<section class="opportunities-hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-tag">
                <i class="fas fa-briefcase"></i> Join Our Mission
            </span>
            <h1 class="hero-title">Careers, Internships, Consultancies & Partnerships</h1>

            <div class="hero-quote" data-aos="fade-up" data-aos-delay="300">
                <i class="fas fa-quote-left"></i>
                <p>"Alone we can do so little; together we can do so much."</p>
                <span class="quote-author">Helen Keller</span>
            </div>

        </div>
    </div>
</section>

<!-- Opportunities Navigation -->
<section class="opportunities-nav-section">
    <div class="container">
        <div class="opportunities-nav" data-aos="fade-up">
            <a href="#jobs" class="opp-nav-link active">
                <div class="nav-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <span>Jobs & Vacancies</span>
            </a>
            <a href="#internships" class="opp-nav-link">
                <div class="nav-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span>Internships & Volunteering</span>
            </a>
            <a href="#consultancies" class="opp-nav-link">
                <div class="nav-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <span>Consultancies & Tenders</span>
            </a>
            <a href="#partnerships" class="opp-nav-link">
                <div class="nav-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <span>Partnerships</span>
            </a>
            <a href="#inquiries" class="opp-nav-link">
                <div class="nav-icon">
                    <i class="fas fa-question-circle"></i>
                </div>
                <span>Inquiries</span>
            </a>
        </div>
    </div>
</section>

<!-- Deadline Banner -->
<section class="deadline-banner">
    <div class="container">
        <div class="deadline-content" data-aos="fade-up">
            <i class="fas fa-clock"></i>

            <div class="deadline-note">
                All applications must be submitted via the official form below
            </div>
        </div>
    </div>
</section>

<!-- Jobs & Vacancies Section -->
<section id="jobs" class="jobs-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Join Our Team</span>
            <h2 class="section-title">Jobs & Vacancies</h2>
            <p class="section-subtitle">Join our team of passionate environmental practitioners committed to climate action and sustainable restoration</p>
        </div>

        <div class="job-card" data-aos="fade-up" data-aos-delay="100">
            <div class="job-header">
                <div class="job-badge">
                    <span class="badge-text">Immediate Hiring</span>
                </div>
                <h3>Project Officer – Environmental & Community Projects</h3>
                <div class="job-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <span>Multiple Locations Across Tanzania</span>
                </div>
            </div>

            <div class="job-content">
                <div class="job-description">
                    <h4>Description:</h4>
                    <p>We are seeking <strong>Project Officers</strong> to support the <strong>planning, implementation, monitoring, and documentation of field projects</strong>. Work closely with communities, partners, and local leaders to deliver <strong>impactful conservation outcomes</strong>.</p>
                </div>

                <div class="job-details">
                    <div class="detail-column">
                        <h4>Key Responsibilities:</h4>
                        <ul class="responsibilities">
                            <li><i class="fas fa-check-circle"></i> Coordinate and implement environmental and community-based projects</li>
                            <li><i class="fas fa-check-circle"></i> Engage with communities and local leaders</li>
                            <li><i class="fas fa-check-circle"></i> Monitor project progress and document outcomes</li>
                            <li><i class="fas fa-check-circle"></i> Contribute to reporting and knowledge-sharing</li>
                            <li><i class="fas fa-check-circle"></i> Support budget management and resource allocation</li>
                        </ul>
                    </div>

                    <div class="detail-column">
                        <h4>Eligibility Requirements:</h4>
                        <ul class="requirements">
                            <li><i class="fas fa-user"></i> Tanzanian citizen</li>
                            <li><i class="fas fa-graduation-cap"></i> Relevant academic qualifications in <strong>environmental science, conservation, or community development</strong></li>
                            <li><i class="fas fa-tools"></i> Field experience in environmental projects</li>
                            <li><i class="fas fa-comments"></i> Excellent communication, organizational, and teamwork skills</li>
                            <li><i class="fas fa-language"></i> Proficiency in Swahili and English</li>
                        </ul>
                    </div>
                </div>

                <div class="job-footer">
                    <div class="apply-instructions">
                        <h4>How to Apply:</h4>
                        <ol>
                            <li>Click <strong>"Apply for Project Officer"</strong> button below</li>
                            <li>Complete all fields in the application form</li>
                        </ol>
                    </div>
                    <a href="#application-form" class="btn-job-apply" data-position="Project Officer">
                        <i class="fas fa-paper-plane"></i> Apply for Project Officer →
                    </a>
                </div>
            </div>
        </div>

        <div class="coming-soon" data-aos="fade-up">
            <h3><i class="fas fa-clock"></i> More Opportunities Coming Soon</h3>
            <p>We regularly post new positions. Check back frequently </p>
        </div>
    </div>
</section>

<!-- Internships & Volunteering Section -->
<section id="internships" class="internships-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Gain Experience</span>
            <h2 class="section-title">Internships & Volunteering</h2>
            <p class="section-subtitle">Hands-on opportunities for students, graduates, and community members to gain practical experience in environmental projects</p>
        </div>

        <div class="internship-grid">
            <!-- Green Ambassador Internship -->
            <div class="internship-card" data-aos="fade-up" data-aos-delay="100">
                <div class="internship-icon">
                    <i class="fas fa-tree"></i>
                </div>
                <h3>Green Ambassador Internship</h3>
                <div class="internship-duration">
                    <i class="fas fa-calendar-alt"></i>
                    <span>3-6 Months</span>
                </div>
                <p>Participate in tree planting, mangrove restoration, and ecosystem campaigns. Field-based learning experience.</p>
                <div class="internship-features">
                    <span class="feature-tag">Field Work</span>
                    <span class="feature-tag">Ecosystem Restoration</span>
                    <span class="feature-tag">Community Engagement</span>
                </div>
                <div class="eligibility">
                    <h4>Eligibility:</h4>
                    <ul>
                        <li>Age 18-35</li>
                        <li>Students or recent graduates</li>
                        <li>Interest in environmental conservation</li>
                    </ul>
                </div>
                <a href="#application-form" class="btn-internship-apply" data-position="Green Ambassador Internship">
                    Apply for this Internship
                </a>
            </div>

            <!-- Community Outreach -->
            <div class="internship-card" data-aos="fade-up" data-aos-delay="150">
                <div class="internship-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Community Outreach & Environmental Education</h3>
                <div class="internship-duration">
                    <i class="fas fa-calendar-alt"></i>
                    <span>2-4 Months</span>
                </div>
                <p>Engage schools and communities in climate awareness, environmental education, and behavior change programs.</p>
                <div class="internship-features">
                    <span class="feature-tag">Education</span>
                    <span class="feature-tag">Outreach</span>
                    <span class="feature-tag">Public Awareness</span>
                </div>
                <div class="eligibility">
                    <h4>Eligibility:</h4>
                    <ul>
                        <li>Age 18-35</li>
                        <li>Strong communication skills</li>
                        <li>Teaching/education background preferred</li>
                    </ul>
                </div>
                <a href="#application-form" class="btn-internship-apply" data-position="Community Outreach Internship">
                    Apply for this Internship
                </a>
            </div>

            <!-- Digital Volunteering -->
            <div class="internship-card" data-aos="fade-up" data-aos-delay="200">
                <div class="internship-icon">
                    <i class="fas fa-laptop"></i>
                </div>
                <h3>Digital/Online Volunteering</h3>
                <div class="internship-duration">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Flexible</span>
                </div>
                <p>Support virtual campaigns, research, data management, and communications from anywhere.</p>
                <div class="internship-features">
                    <span class="feature-tag">Remote Work</span>
                    <span class="feature-tag">Digital Skills</span>
                    <span class="feature-tag">Flexible Hours</span>
                </div>
                <div class="eligibility">
                    <h4>Eligibility:</h4>
                    <ul>
                        <li>Age 18+</li>
                        <li>Digital literacy skills</li>
                        <li>Self-motivated and reliable</li>
                    </ul>
                </div>
                <a href="#application-form" class="btn-internship-apply" data-position="Digital Volunteering">
                    Apply for Volunteering
                </a>
            </div>
        </div>

        <div class="volunteering-info" data-aos="fade-up">
            <h3>General Eligibility for Internships & Volunteering:</h3>
            <div class="eligibility-grid">
                <div class="eligibility-item">
                    <i class="fas fa-passport"></i>
                    <span>Tanzanian citizen or resident</span>
                </div>
                <div class="eligibility-item">
                    <i class="fas fa-birthday-cake"></i>
                    <span>Age 18-35 for internships</span>
                </div>
                <div class="eligibility-item">
                    <i class="fas fa-heart"></i>
                    <span>Interest in sustainability and climate action</span>
                </div>
                <div class="eligibility-item">
                    <i class="fas fa-handshake"></i>
                    <span>Commitment to community engagement</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Consultancies & Tenders Section -->
<section id="consultancies" class="consultancies-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Professional Services</span>
            <h2 class="section-title">Consultancies & Tenders</h2>
            <p class="section-subtitle">We invite consultants and service providers to provide professional services supporting high-impact environmental projects</p>
        </div>

        <div class="consultancy-categories">
            <div class="category-card" data-aos="fade-up" data-aos-delay="100">
                <div class="category-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3>Environmental Assessments</h3>
                <p>Environmental impact assessments, feasibility studies, and baseline surveys.</p>
                <div class="category-tags">
                    <span>EIA</span>
                    <span>Feasibility Studies</span>
                    <span>Baseline Surveys</span>
                </div>
            </div>

            <div class="category-card" data-aos="fade-up" data-aos-delay="150">
                <div class="category-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <h3>Landscape Restoration Planning</h3>
                <p>Design and planning of ecosystem restoration and conservation projects.</p>
                <div class="category-tags">
                    <span>Restoration</span>
                    <span>Planning</span>
                    <span>Design</span>
                </div>
            </div>

            <div class="category-card" data-aos="fade-up" data-aos-delay="200">
                <div class="category-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Monitoring & Evaluation</h3>
                <p>Project monitoring, impact assessment, and evaluation services.</p>
                <div class="category-tags">
                    <span>M&E</span>
                    <span>Impact Assessment</span>
                    <span>Evaluation</span>
                </div>
            </div>

            <div class="category-card" data-aos="fade-up" data-aos-delay="250">
                <div class="category-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Training Services</h3>
                <p>Capacity building, workshops, and training programs for communities and staff.</p>
                <div class="category-tags">
                    <span>Training</span>
                    <span>Capacity Building</span>
                    <span>Workshops</span>
                </div>
            </div>

            <div class="category-card" data-aos="fade-up" data-aos-delay="300">
                <div class="category-icon">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                <h3>Fundraising & Proposal Writing</h3>
                <p>Grant writing, proposal development, and fundraising strategy.</p>
                <div class="category-tags">
                    <span>Proposals</span>
                    <span>Grant Writing</span>
                    <span>Fundraising</span>
                </div>
            </div>

            <div class="category-card" data-aos="fade-up" data-aos-delay="350">
                <div class="category-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <h3>Procurement & Supply</h3>
                <p>Supply of seedlings, tools, and environmental conservation equipment.</p>
                <div class="category-tags">
                    <span>Procurement</span>
                    <span>Supply</span>
                    <span>Equipment</span>
                </div>
            </div>
        </div>

        <div class="consultancy-info" data-aos="fade-up">
            <div class="info-card">
                <h3><i class="fas fa-clipboard-check"></i> Eligibility Requirements:</h3>
                <ul>
                    <li>Tanzanian registered individuals or companies</li>
                    <li>Proven experience in relevant areas</li>
                    <li>Ability to deliver high-quality outputs on time</li>
                    <li>Valid business registration and tax clearance</li>
                </ul>
            </div>

            <div class="info-card">
                <h3><i class="fas fa-file-alt"></i> Application Requirements:</h3>
                <ul>
                    <li>Detailed technical proposal</li>
                    <li>Financial proposal or rate card</li>
                    <li>Evidence of past similar work</li>
                    <li>References from previous clients</li>
                </ul>
            </div>
        </div>

        <div class="consultancy-cta" data-aos="fade-up">
            <a href="#application-form" class="btn-consultancy-apply" data-position="Consultancy/Tender">
                <i class="fas fa-file-contract"></i> Apply for Consultancies & Tenders
            </a>
        </div>
    </div>
</section>

<!-- Partnerships Section -->
<section id="partnerships" class="partnerships-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Collaborate With Us</span>
            <h2 class="section-title">Partnerships</h2>
            <p class="section-subtitle">We welcome collaborations with organizations committed to climate action, environmental sustainability, and community empowerment</p>
        </div>

        <div class="partnership-types">
            <div class="partnership-type" data-aos="fade-up" data-aos-delay="100">
                <div class="type-icon">
                    <i class="fas fa-building"></i>
                </div>
                <h3>Corporate CSR Partners</h3>
                <p>Corporate Social Responsibility partnerships for environmental projects and community development.</p>
            </div>

            <div class="partnership-type" data-aos="fade-up" data-aos-delay="150">
                <div class="type-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <h3>Government Agencies</h3>
                <p>Collaboration with local and national government bodies for policy implementation and program delivery.</p>
            </div>

            <div class="partnership-type" data-aos="fade-up" data-aos-delay="200">
                <div class="type-icon">
                    <i class="fas fa-university"></i>
                </div>
                <h3>Schools & Universities</h3>
                <p>Academic partnerships for research, student engagement, and environmental education programs.</p>
            </div>

            <div class="partnership-type" data-aos="fade-up" data-aos-delay="250">
                <div class="type-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h3>NGOs & Civil Society</h3>
                <p>Collaboration with like-minded organizations for program implementation and advocacy.</p>
            </div>

            <div class="partnership-type" data-aos="fade-up" data-aos-delay="300">
                <div class="type-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <h3>International Donors & Foundations</h3>
                <p>Partnerships with international organizations for funding and technical support.</p>
            </div>
        </div>

        <div class="partnership-process" data-aos="fade-up">
            <h3><i class="fas fa-sitemap"></i> Partnership Process:</h3>
            <div class="process-steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Initial Inquiry</h4>
                        <p>Contact us with your partnership proposal or area of interest</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>Proposal Review</h4>
                        <p>Our team reviews the proposal and identifies synergies</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Partnership Agreement</h4>
                        <p>Develop memorandum of understanding and work plan</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Implementation</h4>
                        <p>Joint implementation with regular monitoring and evaluation</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="partnership-cta" data-aos="fade-up">
            <a href="mailto:partnership@gpp.org?subject=Partnership Inquiry&body=Organization Name:%0D%0AInterested in:%0D%0ABrief Description:" class="btn-partnership">
                <i class="fas fa-envelope"></i> Contact for Partnership
            </a>
            <p class="cta-note">Clicking this button will open your email client pre-addressed to partnership@gpp.org</p>
        </div>
    </div>
</section>

<!-- Inquiries Section -->
<section id="inquiries" class="inquiries-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Need Help?</span>
            <h2 class="section-title">Inquiries & Questions</h2>
            <p class="section-subtitle">If you have questions about any opportunity, application requirements, or partnerships, contact us directly</p>
        </div>

        <div class="inquiry-info" data-aos="fade-up">
            <div class="inquiry-card">
                <div class="inquiry-icon">
                    <i class="fas fa-envelope-open-text"></i>
                </div>
                <h3>Email Inquiries</h3>
                <p>For general questions about opportunities or application process:</p>
                <a href="mailto:info@greenplanetplan.org" class="inquiry-email">
                    <i class="fas fa-envelope"></i> info@greenplanetplan.org
                </a>
            </div>

            <div class="inquiry-card">
                <div class="inquiry-icon">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3>Phone Inquiries</h3>
                <p>For urgent matters or clarification on application requirements:</p>
                <div class="inquiry-phone">
                    <i class="fas fa-phone"></i> +255 677 462 771
                </div>
                <div class="inquiry-phone">
                    <i class="fas fa-phone"></i> +255 745 654 722
                </div>
            </div>

            <div class="inquiry-card">
                <div class="inquiry-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Response Time</h3>
                <p>We aim to respond to all inquiries within <strong>2-3 business days</strong>.</p>
                <p>For urgent matters regarding application deadlines, please call directly.</p>
            </div>
        </div>

        <div class="inquiry-cta" data-aos="fade-up">
            <a href="mailto:info@greenplanetplan.org" class="btn-inquiry">
                <i class="fas fa-envelope"></i> Send an Inquiry
            </a>
            <p class="cta-note">Include your name, contact details, and specify which opportunity you're inquiring about</p>
        </div>
    </div>
</section>

<!-- Application Form Section -->
<section id="application-form" class="form-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Apply Now</span>
            <h2 class="section-title">Application Form</h2>
            <p class="section-subtitle">Complete all fields below to submit your application. All applications must be submitted through this form.</p>
        </div>

        <div class="form-container" data-aos="fade-up">
            <form id="opportunity-form" class="application-form">
                <div class="form-header">
                    <h3><i class="fas fa-file-alt"></i> Application Details</h3>
                    <p>Fields marked with <span class="required">*</span> are required</p>
                </div>

                <div class="form-grid">
                    <!-- Personal Information -->
                    <div class="form-group full-width">
                        <h4><i class="fas fa-user"></i> Personal Information</h4>
                    </div>

                    <div class="form-group">
                        <label for="full-name">Full Name <span class="required">*</span></label>
                        <input type="text" id="full-name" name="full_name" required placeholder="Your Full Name">
                    </div>

                    <div class="form-group">
                        <label for="age">Age <span class="required">*</span></label>
                        <input type="number" id="age" name="age" min="18" max="70" required placeholder="Your Age">
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender <span class="required">*</span></label>
                        <select id="gender" name="gender" required>
                            <option value="">Select Gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                            <option value="prefer-not-to-say">Prefer not to say</option>
                        </select>
                    </div>

                    <!-- Contact Information -->
                    <div class="form-group full-width">
                        <h4><i class="fas fa-address-book"></i> Contact Information</h4>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span class="required">*</span></label>
                        <input type="email" id="email" name="email" required placeholder="your.email@example.com">
                    </div>

                    <div class="form-group">
                        <label for="phone">WhatsApp Phone Number <span class="required">*</span></label>
                        <input type="tel" id="phone" name="phone" required placeholder="+255 XXX XXX XXX">
                    </div>

                    <div class="form-group">
                        <label for="region">Region of Residence <span class="required">*</span></label>
                        <select id="region" name="region" required>
                            <option value="">Select Region</option>
                            <option value="dar-es-salaam">Dar es Salaam</option>
                            <option value="arusha">Arusha</option>
                            <option value="kilimanjaro">Kilimanjaro</option>
                            <option value="mwanza">Mwanza</option>
                            <option value="dodoma">Dodoma</option>
                            <option value="mbeya">Mbeya</option>
                            <option value="morogoro">Morogoro</option>
                            <option value="tanga">Tanga</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <!-- Application Details -->
                    <div class="form-group full-width">
                        <h4><i class="fas fa-briefcase"></i> Application Details</h4>
                    </div>

                    <div class="form-group full-width">
                        <label for="position">Position Applying For <span class="required">*</span></label>
                        <select id="position" name="position" required>
                            <option value="">Select Position</option>
                            <option value="project-officer">Project Officer</option>
                            <option value="green-ambassador-internship">Green Ambassador Internship</option>
                            <option value="community-outreach-internship">Community Outreach Internship</option>
                            <option value="digital-volunteering">Digital Volunteering</option>
                            <option value="consultancy-tender">Consultancy/Tender</option>
                            <option value="other">Other (Specify in motivation)</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label for="motivation">Motivation / Statement <span class="required">*</span></label>
                        <textarea id="motivation" name="motivation" required rows="4" placeholder="Why are you interested in this opportunity? What relevant experience do you have? (Minimum 200 characters)"></textarea>
                        <div class="char-count">Characters: <span id="char-count">0</span>/200</div>
                    </div>
                    <div class="form-group full-width">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Persistent CTA -->
<div class="persistent-cta">
    <a href="#application-form" class="persistent-btn">
        <i class="fas fa-paper-plane"></i> Apply Now →
    </a>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<style>
    /* Opportunities Page Styles */

    /* Hero Section */
    .opportunities-hero {
        position: relative;
        height: 70vh;
        min-height: 600px;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                    url('https://images.unsplash.com/photo-1558021211-6d1403321394?w=1920');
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
        background: linear-gradient(135deg, rgba(46, 125, 50, 0.5), rgba(27, 94, 32, 0.6));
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

    .btn-apply {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #8BC34A;
        color: white;
        padding: 16px 40px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(139, 195, 74, 0.4);
    }

    .btn-apply:hover {
        background: #7CB342;
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(139, 195, 74, 0.6);
    }

    /* Opportunities Navigation */
    .opportunities-nav-section {
        background: white;
        padding: 20px 0;
        position: sticky;
        top: 70px;
        z-index: 100;
        box-shadow: 0 2px 20px rgba(0,0,0,0.1);
    }

    .opportunities-nav {
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .opp-nav-link {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        color: #666;
        transition: all 0.3s ease;
        padding: 10px 20px;
        border-radius: 10px;
        min-width: 120px;
    }

    .opp-nav-link.active, .opp-nav-link:hover {
        color: #2E7D32;
        background: #E8F5E9;
    }

    .nav-icon {
        width: 50px;
        height: 50px;
        background: #F5F5F5;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        transition: all 0.3s ease;
    }

    .opp-nav-link.active .nav-icon, .opp-nav-link:hover .nav-icon {
        background: #2E7D32;
        color: white;
        transform: translateY(-5px);
    }

    .opp-nav-link span {
        font-weight: 600;
        font-size: 0.85rem;
        text-align: center;
    }

    /* Deadline Banner */
    .deadline-banner {
        background: linear-gradient(135deg, #E65100, #FF9800);
        color: white;
        padding: 15px 0;
    }

    .deadline-content {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .deadline-content i {
        font-size: 1.5rem;
    }

    .deadline-text {
        font-size: 1.2rem;
        font-weight: 700;
    }

    .deadline-note {
        font-size: 0.9rem;
        opacity: 0.9;
        background: rgba(255,255,255,0.2);
        padding: 5px 15px;
        border-radius: 20px;
    }

    /* Section Base Styles */
    .section-header {
        text-align: center;
        margin-bottom: 60px;
    }

    .section-tag {
        display: inline-block;
        color: #2E7D32;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 12px;
        padding: 8px 20px;
        background: rgba(46, 125, 50, 0.1);
        border-radius: 50px;
        border: 1px solid rgba(46, 125, 50, 0.2);
    }

    .section-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        color: #1B5E20;
        margin-bottom: 16px;
    }

    .section-subtitle {
        font-size: clamp(1rem, 2vw, 1.2rem);
        color: #424242;
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Jobs Section */
    .jobs-section {
        padding: 100px 0;
        background: white;
    }

    .job-card {
        background: white;
        border-radius: 20px;
        border: 2px solid #E8F5E9;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 40px;
    }

    .job-header {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 30px;
        position: relative;
    }

    .job-badge {
        position: absolute;
        top: 20px;
        right: 20px;
    }

    .badge-text {
        background: #FFC107;
        color: #212121;
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.8rem;
    }

    .job-header h3 {
        font-size: 1.8rem;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .job-location {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
        opacity: 0.9;
    }

    .job-content {
        padding: 30px;
    }

    .job-description {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #F5F5F5;
    }

    .job-description h4 {
        color: #1B5E20;
        margin-bottom: 10px;
        font-size: 1.2rem;
    }

    .job-details {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 40px;
        margin-bottom: 30px;
    }

    .detail-column h4 {
        color: #1B5E20;
        margin-bottom: 15px;
        font-size: 1.1rem;
    }

    .responsibilities, .requirements {
        list-style: none;
    }

    .responsibilities li, .requirements li {
        padding: 8px 0;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #424242;
    }

    .responsibilities i {
        color: #4CAF50;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .requirements i {
        color: #2196F3;
        margin-top: 2px;
        flex-shrink: 0;
    }

    .job-footer {
        background: #F8F9FA;
        padding: 25px;
        border-radius: 15px;
        margin-top: 30px;
    }

    .apply-instructions {
        margin-bottom: 20px;
    }

    .apply-instructions h4 {
        color: #1B5E20;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    .apply-instructions ol {
        padding-left: 20px;
        color: #424242;
    }

    .apply-instructions li {
        margin-bottom: 8px;
    }

    .btn-job-apply {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn-job-apply:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(46, 125, 50, 0.3);
    }

    .coming-soon {
        background: #FFF3E0;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        border: 2px dashed #FFC107;
    }

    .coming-soon h3 {
        color: #E65100;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    /* Internships Section */
    .internships-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #F5F5F5 0%, #E8F5E9 100%);
    }

    .internship-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }

    .internship-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .internship-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .internship-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #2196F3, #03A9F4);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 28px;
        margin-bottom: 20px;
    }

    .internship-card h3 {
        font-size: 1.3rem;
        color: #1B5E20;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .internship-duration {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }

    .internship-card p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
        flex-grow: 1;
    }

    .internship-features {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 20px;
    }

    .feature-tag {
        background: #E3F2FD;
        color: #1565C0;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .eligibility {
        margin-bottom: 20px;
    }

    .eligibility h4 {
        color: #1B5E20;
        margin-bottom: 8px;
        font-size: 1rem;
    }

    .eligibility ul {
        list-style: none;
        padding-left: 0;
    }

    .eligibility li {
        padding: 4px 0;
        color: #424242;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .eligibility li:before {
        content: "•";
        color: #2196F3;
        font-weight: bold;
    }

    .btn-internship-apply {
        display: block;
        text-align: center;
        background: linear-gradient(135deg, #2196F3, #03A9F4);
        color: white;
        padding: 12px 20px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        margin-top: auto;
    }

    .btn-internship-apply:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(33, 150, 243, 0.3);
    }

    .volunteering-info {
        background: white;
        padding: 30px;
        border-radius: 15px;
        margin-top: 40px;
    }

    .volunteering-info h3 {
        color: #1B5E20;
        margin-bottom: 20px;
        text-align: center;
    }

    .eligibility-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .eligibility-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 10px;
    }

    .eligibility-item i {
        width: 60px;
        height: 60px;
        background: #E8F5E9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2E7D32;
        font-size: 24px;
    }

    .eligibility-item span {
        color: #424242;
        font-weight: 500;
        font-size: 0.9rem;
    }

    /* Consultancies Section */
    .consultancies-section {
        padding: 100px 0;
        background: white;
    }

    .consultancy-categories {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .category-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        border: 2px solid #E8F5E9;
        transition: all 0.3s ease;
        text-align: center;
    }

    .category-card:hover {
        transform: translateY(-5px);
        border-color: #4CAF50;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .category-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #E8F5E9, #C8E6C9);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2E7D32;
        font-size: 24px;
        margin: 0 auto 20px;
    }

    .category-card h3 {
        font-size: 1.1rem;
        color: #1B5E20;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .category-card p {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
        margin-bottom: 15px;
    }

    .category-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        justify-content: center;
    }

    .category-tags span {
        background: #F5F5F5;
        color: #666;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 0.75rem;
    }

    .consultancy-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }

    .info-card {
        background: #F8F9FA;
        padding: 25px;
        border-radius: 15px;
        border-left: 4px solid #4CAF50;
    }

    .info-card h3 {
        color: #1B5E20;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.1rem;
    }

    .info-card ul {
        list-style: none;
        padding-left: 0;
    }

    .info-card li {
        padding: 8px 0;
        color: #424242;
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .info-card li:before {
        content: "✓";
        color: #4CAF50;
        font-weight: bold;
    }

    .btn-consultancy-apply {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #FF9800, #FFB74D);
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn-consultancy-apply:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(255, 152, 0, 0.3);
    }

    .consultancy-cta {
        text-align: center;
        margin-top: 40px;
    }

    /* Partnerships Section */
    .partnerships-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
    }

    .partnership-types {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 25px;
        margin-bottom: 40px;
    }

    .partnership-type {
        background: white;
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .partnership-type:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }

    .type-icon {
        width: 60px;
        height: 60px;
        background: #E8F5E9;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2E7D32;
        font-size: 24px;
        margin: 0 auto 20px;
    }

    .partnership-type h3 {
        font-size: 1.1rem;
        color: #1B5E20;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .partnership-type p {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .partnership-process {
        background: white;
        padding: 30px;
        border-radius: 15px;
        margin: 40px 0;
    }

    .partnership-process h3 {
        color: #1B5E20;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.3rem;
    }

    .process-steps {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .step {
        display: flex;
        gap: 20px;
        align-items: flex-start;
    }

    .step-number {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .step-content h4 {
        color: #1B5E20;
        margin-bottom: 5px;
        font-size: 1rem;
    }

    .step-content p {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    .btn-partnership {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn-partnership:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(46, 125, 50, 0.3);
    }

    .partnership-cta {
        text-align: center;
        margin-top: 40px;
    }

    .cta-note {
        font-size: 0.85rem;
        color: #666;
        margin-top: 10px;
        font-style: italic;
    }

    /* Inquiries Section */
    .inquiries-section {
        padding: 100px 0;
        background: white;
    }

    .inquiry-info {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }

    .inquiry-card {
        background: #F8F9FA;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        border: 2px solid #E8F5E9;
        transition: all 0.3s ease;
    }

    .inquiry-card:hover {
        transform: translateY(-5px);
        border-color: #4CAF50;
    }

    .inquiry-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #673AB7, #9575CD);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 28px;
        margin: 0 auto 20px;
    }

    .inquiry-card h3 {
        font-size: 1.3rem;
        color: #1B5E20;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .inquiry-card p {
        color: #666;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .inquiry-email, .inquiry-phone {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        color: #2E7D32;
        font-weight: 600;
        text-decoration: none;
        padding: 10px;
        background: white;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .inquiry-email:hover {
        color: #1B5E20;
        background: #E8F5E9;
    }

    .btn-inquiry {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #673AB7, #9575CD);
        color: white;
        padding: 15px 30px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 1rem;
    }

    .btn-inquiry:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(103, 58, 183, 0.3);
    }

    .inquiry-cta {
        text-align: center;
        margin-top: 40px;
    }

    /* Application Form Section */
    .form-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #F5F5F5 0%, #E8F5E9 100%);
    }

    .form-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        overflow: hidden;
        max-width: 1000px;
        margin: 0 auto;
    }

    .form-header {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 30px;
        text-align: center;
    }

    .form-header h3 {
        font-size: 1.8rem;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .form-header p {
        opacity: 0.9;
    }

    .application-form {
        padding: 40px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 25px;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-group h4 {
        color: #1B5E20;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #E8F5E9;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #424242;
        font-weight: 600;
        font-size: 0.95rem;
    }

    .required {
        color: #F44336;
    }

    input, select, textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #E0E0E0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white;
    }

    input:focus, select:focus, textarea:focus {
        outline: none;
        border-color: #4CAF50;
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .char-count {
        text-align: right;
        font-size: 0.85rem;
        color: #666;
        margin-top: 5px;
    }

    .file-upload {
        position: relative;
    }

    .file-upload input[type="file"] {
        position: absolute;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 2;
    }

    .file-label {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #F5F5F5;
        padding: 12px 20px;
        border-radius: 10px;
        border: 2px dashed #BDBDBD;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .file-label:hover {
        background: #E8F5E9;
        border-color: #4CAF50;
    }

    .file-name {
        margin-top: 8px;
        font-size: 0.9rem;
        color: #666;
        padding-left: 10px;
    }

    .file-note {
        font-size: 0.85rem;
        color: #666;
        margin-top: 8px;
        font-style: italic;
    }

    .terms-agreement {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        padding: 15px;
        background: #F8F9FA;
        border-radius: 10px;
        margin-bottom: 10px;
    }

    .terms-agreement input[type="checkbox"] {
        width: auto;
        margin-top: 4px;
    }

    .terms-agreement label {
        font-weight: normal;
        margin: 0;
        font-size: 0.9rem;
        color: #424242;
    }

    .btn-submit {
        width: 100%;
        padding: 18px;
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

    .form-note {
        text-align: center;
        color: #666;
        font-size: 0.9rem;
        margin-top: 15px;
        font-style: italic;
    }

    /* Persistent CTA */
    .persistent-cta {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
    }

    .persistent-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 15px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(46, 125, 50, 0.4);
        transition: all 0.3s ease;
    }

    .persistent-btn:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 40px rgba(46, 125, 50, 0.6);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .hero-title {
            font-size: 2.8rem;
        }

        .opportunities-nav {
            gap: 15px;
        }

        .opp-nav-link {
            min-width: 100px;
            padding: 10px 15px;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .opportunities-hero {
            height: 60vh;
            min-height: 500px;
            background-attachment: scroll;
        }

        .hero-title {
            font-size: 2.2rem;
        }

        .opportunities-nav {
            flex-wrap: wrap;
        }

        .deadline-content {
            flex-direction: column;
            text-align: center;
            gap: 10px;
        }

        .job-details {
            grid-template-columns: 1fr;
        }

        .internship-grid, .consultancy-categories, .partnership-types, .inquiry-info {
            grid-template-columns: 1fr;
        }

        .process-steps {
            grid-template-columns: 1fr;
        }

        .application-form {
            padding: 20px;
        }

        .persistent-cta {
            bottom: 20px;
            right: 20px;
        }

        .persistent-btn {
            padding: 12px 20px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 1.8rem;
        }

        .section-title {
            font-size: 1.8rem;
        }

        .job-header h3 {
            font-size: 1.4rem;
        }

        .job-content, .internship-card, .category-card, .partnership-type, .inquiry-card {
            padding: 20px;
        }

        .form-header, .form-group h4 {
            font-size: 1.1rem;
        }

        .persistent-cta {
            bottom: 15px;
            right: 15px;
            left: 15px;
        }

        .persistent-btn {
            justify-content: center;
            width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });

    // Opportunities Navigation Scroll
    const oppNavLinks = document.querySelectorAll('.opp-nav-link');
    const oppSections = document.querySelectorAll('section[id]');

    function updateOppActiveNav() {
        let scrollPos = window.scrollY + 200;

        oppSections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            const sectionId = section.getAttribute('id');

            if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                oppNavLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active');
                    }
                });
            }
        });
    }

    window.addEventListener('scroll', updateOppActiveNav);
    window.addEventListener('load', updateOppActiveNav);

    // Smooth scroll for navigation links
    oppNavLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);

            if (targetSection) {
                window.scrollTo({
                    top: targetSection.offsetTop - 100,
                    behavior: 'smooth'
                });

                // Update active nav
                oppNavLinks.forEach(l => l.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });

    // Handle position-specific apply buttons
    document.querySelectorAll('.btn-job-apply, .btn-internship-apply, .btn-consultancy-apply').forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.getAttribute('href') === '#application-form') {
                e.preventDefault();
                const position = this.getAttribute('data-position');
                const formSection = document.querySelector('#application-form');

                // Scroll to form
                window.scrollTo({
                    top: formSection.offsetTop - 100,
                    behavior: 'smooth'
                });

                // Update position field
                setTimeout(() => {
                    const positionSelect = document.querySelector('#position');
                    const options = positionSelect.options;

                    for (let i = 0; i < options.length; i++) {
                        if (options[i].text.toLowerCase().includes(position.toLowerCase()) ||
                            position.toLowerCase().includes(options[i].value.toLowerCase())) {
                            positionSelect.value = options[i].value;
                            break;
                        }
                    }

                    // If not found in options, set to "other"
                    if (!positionSelect.value) {
                        positionSelect.value = 'other';
                    }

                    // Focus on form
                    positionSelect.focus();
                }, 500);
            }
        });
    });

    // Character counter for motivation textarea
    const motivationTextarea = document.querySelector('#motivation');
    const charCount = document.querySelector('#char-count');

    if (motivationTextarea && charCount) {
        motivationTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;

            if (this.value.length < 200) {
                charCount.style.color = '#F44336';
            } else {
                charCount.style.color = '#4CAF50';
            }
        });

        // Initialize count
        charCount.textContent = motivationTextarea.value.length;
    }

    // File upload handling
    const cvInput = document.querySelector('#cv');
    const additionalFilesInput = document.querySelector('#additional-files');
    const cvName = document.querySelector('#cv-name');
    const additionalFilesName = document.querySelector('#additional-files-name');

    if (cvInput && cvName) {
        cvInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                cvName.textContent = this.files[0].name;
                cvName.style.color = '#4CAF50';
            } else {
                cvName.textContent = 'No file chosen';
                cvName.style.color = '#666';
            }
        });
    }

    if (additionalFilesInput && additionalFilesName) {
        additionalFilesInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                if (this.files.length === 1) {
                    additionalFilesName.textContent = this.files[0].name;
                } else {
                    additionalFilesName.textContent = `${this.files.length} files selected`;
                }
                additionalFilesName.style.color = '#4CAF50';
            } else {
                additionalFilesName.textContent = 'No files chosen';
                additionalFilesName.style.color = '#666';
            }
        });
    }

    // Form validation and submission
    const applicationForm = document.querySelector('#opportunity-form');

    if (applicationForm) {
        applicationForm.addEventListener('submit', function(e) {
            e.preventDefault();

            // Basic validation
            let isValid = true;
            const requiredFields = this.querySelectorAll('[required]');

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#F44336';
                    field.style.boxShadow = '0 0 0 3px rgba(244, 67, 54, 0.1)';
                } else {
                    field.style.borderColor = '#4CAF50';
                    field.style.boxShadow = '0 0 0 3px rgba(76, 175, 80, 0.1)';
                }
            });

            // Check motivation length
            const motivation = document.querySelector('#motivation');
            if (motivation && motivation.value.length < 200) {
                isValid = false;
                motivation.style.borderColor = '#F44336';
                motivation.style.boxShadow = '0 0 0 3px rgba(244, 67, 54, 0.1)';
                alert('Please provide a motivation statement of at least 200 characters.');
            }

            // Check file upload
            const cvFile = document.querySelector('#cv');
            if (cvFile && !cvFile.files.length) {
                isValid = false;
                alert('Please upload your CV/resume.');
            }

            if (isValid) {
                // Here you would typically submit to Google Forms or your backend
                // For now, show success message
                const submitBtn = this.querySelector('.btn-submit');
                const originalText = submitBtn.innerHTML;

                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
                submitBtn.disabled = true;

                // Simulate form submission
                setTimeout(() => {
                    submitBtn.innerHTML = '<i class="fas fa-check"></i> Submitted Successfully!';
                    submitBtn.style.background = 'linear-gradient(135deg, #4CAF50, #66BB6A)';

                    // Show success message
                    alert('Thank you for your application! We will review your submission and contact you if you are shortlisted.');

                    // Reset form after 3 seconds
                    setTimeout(() => {
                        this.reset();
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        submitBtn.style.background = 'linear-gradient(135deg, #2E7D32, #4CAF50)';

                        // Reset file names
                        if (cvName) cvName.textContent = 'No file chosen';
                        if (additionalFilesName) additionalFilesName.textContent = 'No files chosen';
                        if (charCount) charCount.textContent = '0';

                        // Reset field borders
                        requiredFields.forEach(field => {
                            field.style.borderColor = '#E0E0E0';
                            field.style.boxShadow = 'none';
                        });
                    }, 3000);
                }, 2000);
            } else {
                alert('Please fill in all required fields correctly.');
            }
        });
    }

    // Handle hash in URL when landing on page
    window.addEventListener('load', function() {
        if (window.location.hash) {
            const targetId = window.location.hash.substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                setTimeout(() => {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });

                    // Update navigation
                    oppNavLinks.forEach(navLink => {
                        navLink.classList.remove('active');
                        if (navLink.getAttribute('href') === `#${targetId}`) {
                            navLink.classList.add('active');
                        }
                    });
                }, 300);
            }
        }
    });
</script>
@endpush
