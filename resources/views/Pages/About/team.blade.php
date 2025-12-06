@extends('welcome')

@section('title', 'Our Team - Green Planet Plan')

@section('content')

<!-- Hero Section -->
<section class="team-hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-tag">
                <i class="fas fa-users"></i> Meet Our Team
            </span>
            <h1 class="hero-title">Driving Transformative Climate Action</h1>

            <div class="team-stats" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-item">
                    <div class="stat-number" data-count="20">0</div>
                    <div class="stat-label">Team Members</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="8">0</div>
                    <div class="stat-label">Zones Covered</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number" data-count="50">0</div>
                    <div class="stat-label">Projects</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Executive Director's Message -->
<section class="director-message">
    <div class="container">
        <div class="director-grid">
            <div class="director-content" data-aos="fade-right">
                <span class="section-tag">Message From Leadership</span>
                <h2 class="section-title">"We are not responding to the climate crisis — we are shaping solutions."</h2>
                <div class="message-text">
                    <p>"We are at a defining moment, a crossroads where the choices we make today will shape ecosystems, livelihoods, and economic resilience for decades. The environmental crisis is urgent: Tanzania is experiencing rising temperatures, shifting rainfall patterns, extreme floods, droughts, and significant biodiversity loss."</p>

                    <p>"At GPP, we are not standing at this crossroads passively; we are stepping forward decisively. Our mission is to restore ecosystems, advance renewable energy, strengthen climate resilience, and empower communities to lead sustainable development."</p>

                    <blockquote class="team-quote">
                        <i class="fas fa-quote-left"></i>
                        <p>"The climate crisis is not a standalone issue; it is a threat multiplier that touches health, security, food, water, and peace. Solving it unlocks progress on all fronts."</p>
                        <cite>- António Guterres</cite>
                    </blockquote>

                    <div class="signature">
                        <strong>Philemon Moses Mwakanyamale</strong>
                        <span>Executive Director, Green Planet Plan</span>
                    </div>
                </div>
            </div>
            <div class="director-image" data-aos="fade-left">
                <div class="image-wrapper">
                    <img src="{{asset('/Team/Philemon mwakanyamale-01.png')}}" alt="Philemon Moses Mwakanyamale">
                    <div class="image-badge">
                        <i class="fas fa-award"></i>
                        <span>Executive Director</span>
                    </div>
                </div>
                <div class="director-contact">
                    <a href="mailto:info@greenplanetplan.or.tz" class="contact-link">
                        <i class="fas fa-envelope"></i>
                        <span>Email Executive Director</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Leadership Team -->
<section class="team-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Core Leadership</span>
            <h2 class="section-title">Our Executive Team</h2>
            <p class="section-subtitle">Visionary leaders combining scientific excellence, operational efficiency, and strategic innovation</p>
        </div>

        <div class="team-grid">
            <!-- Executive Director -->
            <div class="team-card" data-aos="flip-left" data-aos-delay="100">
                <div class="team-card-image">
                    <img src="{{asset('/Team/Philemon mwakanyamale-01.png')}}" alt="Philemon Moses Mwakanyamale">
                </div>
                <div class="team-card-content">
                    <h3>Philemon Moses Mwakanyamale</h3>
                    <span class="team-role">Executive Director</span>
                    <p>A visionary leader driving data-informed, community-centered solutions that restore ecosystems and empower communities.</p>

                </div>
            </div>

            <!-- Head of Programs -->
            <div class="team-card" data-aos="flip-left" data-aos-delay="200">
                <div class="team-card-image">
                    <img src="{{asset('/Team/Mathew mwalongo-01.png')}}" alt="Mathew Augustino Mwalongo">
                </div>
                <div class="team-card-content">
                    <h3>Mathew Augustino Mwalongo</h3>
                    <span class="team-role">Head of Programs & Projects</span>
                    <p>A strategic innovator turning ideas into impactful programs that deliver measurable climate and social outcomes.</p>


                </div>
            </div>

            <!-- Head of Communications -->
            <div class="team-card" data-aos="flip-left" data-aos-delay="300">
                <div class="team-card-image">
                    <img src="{{asset('/Team/Agness Willium-01.png')}}" alt="Agness Willium Banja">
                </div>
                <div class="team-card-content">
                    <h3>Agness Willium Banja</h3>
                    <span class="team-role">Head of Communications and Advocacy</span>
                    <p>A dynamic communicator who inspires action, builds awareness, and amplifies GPP's impact nationwide.</p>

                </div>
            </div>

            <!-- Head of Finance -->
            <div class="team-card" data-aos="flip-left" data-aos-delay="400">
                <div class="team-card-image">
                    <img src="{{asset('/Team/Edson Mwakanyamale-01.png')}}" alt="Edson Moses Mwakanyamale">
                </div>
                <div class="team-card-content">
                    <h3>Edson Moses Mwakanyamale</h3>
                    <span class="team-role">Head of Finance and Administration</span>
                    <p>A trusted steward of resources, ensuring transparency, accountability, and operational excellence across all initiatives.</p>

                </div>
            </div>

            <!-- Head of Partnerships -->
            <div class="team-card" data-aos="flip-left" data-aos-delay="500">
                <div class="team-card-image">
                    <img src="{{asset('/Team/Herman Mosha-01.png')}}" alt="Herman Mosha">
                </div>
                <div class="team-card-content">
                    <h3>Herman Mosha</h3>
                    <span class="team-role">Head of Partnerships & Fundraising</span>
                    <p>A connector and strategist leveraging collaborations that enhance impact and mobilize resources for sustainable solutions.</p>

                </div>
            </div>
        </div>
    </div>
</section>

<!-- Zonal Coordinators -->
<section class="zonal-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Local Leadership</span>
            <h2 class="section-title">Zonal Coordinators</h2>
            <p class="section-subtitle">Community champions serving as the link between programs and communities across all eight administrative zones</p>
        </div>

        <div class="zones-grid">
            <div class="zone-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="zone-icon">
                    <i class="fas fa-mountain"></i>
                </div>
                <h3>Northern Zone</h3>
                <p class="zone-regions">Arusha, Kilimanjaro, Manyara, Tanga</p>
                <div class="zone-team">
                    <span class="team-count">3 Coordinators</span>
                    <span class="team-projects">15 Active Projects</span>
                </div>
            </div>

            <div class="zone-card" data-aos="zoom-in" data-aos-delay="150">
                <div class="zone-icon">
                    <i class="fas fa-landmark"></i>
                </div>
                <h3>Central Zone</h3>
                <p class="zone-regions">Dodoma, Singida, Tabora</p>
                <div class="zone-team">
                    <span class="team-count">2 Coordinators</span>
                    <span class="team-projects">8 Active Projects</span>
                </div>
            </div>

            <div class="zone-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="zone-icon">
                    <i class="fas fa-map"></i>
                </div>
                <h3>Western Zone</h3>
                <p class="zone-regions">Kigoma, Katavi, Rukwa</p>
                <div class="zone-team">
                    <span class="team-count">3 Coordinators</span>
                    <span class="team-projects">12 Active Projects</span>
                </div>
            </div>

            <div class="zone-card" data-aos="zoom-in" data-aos-delay="250">
                <div class="zone-icon">
                    <i class="fas fa-water"></i>
                </div>
                <h3>Lake Zone</h3>
                <p class="zone-regions">Mwanza, Geita, Simiyu, Mara, Kagera</p>
                <div class="zone-team">
                    <span class="team-count">4 Coordinators</span>
                    <span class="team-projects">18 Active Projects</span>
                </div>
            </div>

            <div class="zone-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="zone-icon">
                    <i class="fas fa-seedling"></i>
                </div>
                <h3>Southern Highlands</h3>
                <p class="zone-regions">Mbeya, Songwe, Njombe, Iringa, Ruvuma</p>
                <div class="zone-team">
                    <span class="team-count">3 Coordinators</span>
                    <span class="team-projects">14 Active Projects</span>
                </div>
            </div>

            <div class="zone-card" data-aos="zoom-in" data-aos-delay="350">
                <div class="zone-icon">
                    <i class="fas fa-sun"></i>
                </div>
                <h3>Southern Zone</h3>
                <p class="zone-regions">Mtwara, Lindi</p>
                <div class="zone-team">
                    <span class="team-count">2 Coordinators</span>
                    <span class="team-projects">10 Active Projects</span>
                </div>
            </div>

            <div class="zone-card" data-aos="zoom-in" data-aos-delay="400">
                <div class="zone-icon">
                    <i class="fas fa-city"></i>
                </div>
                <h3>Eastern (Coastal)</h3>
                <p class="zone-regions">Dar es Salaam, Pwani, Morogoro</p>
                <div class="zone-team">
                    <span class="team-count">4 Coordinators</span>
                    <span class="team-projects">20 Active Projects</span>
                </div>
            </div>

            <div class="zone-card" data-aos="zoom-in" data-aos-delay="450">
                <div class="zone-icon">
                    <i class="fas fa-umbrella-beach"></i>
                </div>
                <h3>Zanzibar</h3>
                <p class="zone-regions">Unguja & Pemba Islands</p>
                <div class="zone-team">
                    <span class="team-count">2 Coordinators</span>
                    <span class="team-projects">9 Active Projects</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Technical Team -->
<section class="technical-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Our Experts</span>
            <h2 class="section-title">Technical & Field Team</h2>
            <p class="section-subtitle">Specialists bringing scientific expertise and innovative solutions to every project</p>
        </div>

        <div class="technical-grid">
            <div class="tech-card" data-aos="fade-up" data-aos-delay="100">
                <div class="tech-icon">
                    <i class="fas fa-tree"></i>
                </div>
                <h3>Forestry & Conservation</h3>
                <p class="tech-count">5 Specialists</p>
                <p class="tech-desc">Experts in ecosystem restoration, forest management, and biodiversity conservation.</p>
            </div>

            <div class="tech-card" data-aos="fade-up" data-aos-delay="150">
                <div class="tech-icon">
                    <i class="fas fa-solar-panel"></i>
                </div>
                <h3>Renewable Energy</h3>
                <p class="tech-count">4 Specialists</p>
                <p class="tech-desc">Experts in solar systems, clean cooking solutions, and energy access programs.</p>
            </div>

            <div class="tech-card" data-aos="fade-up" data-aos-delay="200">
                <div class="tech-icon">
                    <i class="fas fa-tractor"></i>
                </div>
                <h3>Climate-Smart Agriculture</h3>
                <p class="tech-count">6 Specialists</p>
                <p class="tech-desc">Experts in sustainable farming, water management, and food security.</p>
            </div>

            <div class="tech-card" data-aos="fade-up" data-aos-delay="250">
                <div class="tech-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <h3>Environmental Health</h3>
                <p class="tech-count">3 Specialists</p>
                <p class="tech-desc">Experts in public health, disease prevention, and clean water access.</p>
            </div>

            <div class="tech-card" data-aos="fade-up" data-aos-delay="300">
                <div class="tech-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Monitoring & Evaluation</h3>
                <p class="tech-count">4 Specialists</p>
                <p class="tech-desc">Experts in data collection, impact assessment, and program evaluation.</p>
            </div>

            <div class="tech-card" data-aos="fade-up" data-aos-delay="350">
                <div class="tech-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Education & Training</h3>
                <p class="tech-count">5 Specialists</p>
                <p class="tech-desc">Experts in environmental education, capacity building, and community training.</p>
            </div>
        </div>
    </div>
</section>

<!-- Join Our Team -->
<section class="join-team-section">
    <div class="container">
        <div class="section-header" data-aos="fade-up">
            <span class="section-tag">Join Us</span>
            <h2 class="section-title">Become Part of Our Mission</h2>
            <p class="section-subtitle">We're always looking for passionate individuals to join our movement for environmental sustainability and community empowerment.</p>
        </div>

        <div class="join-grid">
            <div class="join-card" data-aos="fade-up" data-aos-delay="100">
                <div class="join-icon">
                    <i class="fas fa-briefcase"></i>
                </div>
                <h3>Full-time Positions</h3>
                <p>Join our core team in various technical and administrative roles</p>
                <a href="{{ route('opportunities') }}" class="btn-join">
                    <span>View Openings</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="join-card" data-aos="fade-up" data-aos-delay="200">
                <div class="join-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Internships</h3>
                <p>Hands-on experience for students and recent graduates</p>
                <a href="{{ route('opportunities') }}" class="btn-join">
                    <span>Apply Now</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="join-card" data-aos="fade-up" data-aos-delay="300">
                <div class="join-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h3>Volunteering</h3>
                <p>Join our community programs and field projects</p>
                <a href="{{ route('opportunities') }}" class="btn-join">
                    <span>Get Involved</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<style>
    /* Team Page Styles - Updated with Photos and Counting Stats */

    /* Hero Section - Updated for counting stats */
    .team-hero {
        position: relative;
        height: 70vh;
        min-height: 600px;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                    url('/images/5Z7D2902.jpg');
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
        background: linear-gradient(135deg, rgba(27, 94, 32, 0.5), rgba(46, 125, 50, 0.6));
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
        font-size: clamp(2.5rem, 5vw, 4rem);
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

    .team-stats {
        display: flex;
        justify-content: center;
        gap: 60px;
        margin-top: 40px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        color: #8BC34A;
        margin-bottom: 5px;
        font-family: 'Inter', monospace;
    }

    .stat-label {
        font-size: 0.9rem;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Team Cards with Photos - FIXED to show full images */
    .team-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 15px 50px rgba(0,0,0,0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid #E8F5E9;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .team-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 25px 70px rgba(46, 125, 50, 0.15);
        border-color: #4CAF50;
    }

    .team-card:before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(to right, #2E7D32, #4CAF50);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .team-card:hover:before {
        opacity: 1;
    }

    .team-card-image {
        height: 280px;
        position: relative;
        overflow: hidden;
    }

    .team-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center 25%; /* This shows the faces better */
        transition: transform 0.5s ease;
    }

    .team-card:hover .team-card-image img {
        transform: scale(1.05);
    }

    .team-card-content {
        padding: 25px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .team-card h3 {
        font-size: 1.3rem;
        color: #1B5E20;
        margin-bottom: 5px;
        font-weight: 700;
    }

    .team-role {
        color: #4CAF50;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 15px;
        display: block;
    }

    .team-card-content > p {
        color: #616161;
        line-height: 1.6;
        margin-bottom: 15px;
        font-size: 0.95rem;
        flex: 1;
    }

    .team-skills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 15px;
    }

    .skill-tag {
        background: #E8F5E9;
        color: #2E7D32;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .team-contact {
        margin: 15px 0;
        padding: 15px 0;
        border-top: 1px solid #eee;
        border-bottom: 1px solid #eee;
    }

    .contact-item {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #616161;
        text-decoration: none;
        font-size: 0.85rem;
        margin-bottom: 8px;
        transition: color 0.3s ease;
    }

    .contact-item:hover {
        color: #2E7D32;
    }

    .contact-item i {
        color: #4CAF50;
        width: 16px;
    }

    .team-experience {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 15px;
    }

    .exp-item {
        background: #FFF3E0;
        color: #E65100;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 500;
    }

    /* Director Message */
    .director-message {
        padding: 100px 0;
        background: linear-gradient(135deg, #FFFFFF 0%, #F8F9FA 100%);
    }

    .director-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 80px;
        align-items: start;
    }

    .director-content {
        padding-right: 40px;
    }

    .section-tag {
        display: inline-block;
        font-size: 0.85rem;
        font-weight: 700;
        color: #2E7D32;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 20px;
        padding: 8px 20px;
        background: rgba(46, 125, 50, 0.1);
        border-radius: 50px;
        border: 1px solid rgba(46, 125, 50, 0.2);
    }

    .section-title {
        font-size: clamp(2rem, 4vw, 3rem);
        font-weight: 800;
        color: #1B5E20;
        margin-bottom: 24px;
        line-height: 1.2;
    }

    .section-subtitle {
        font-size: 1.1rem;
        color: #424242;
        line-height: 1.7;
        margin-top: 15px;
    }

    .message-text {
        font-size: 1.1rem;
        color: #424242;
        line-height: 1.8;
    }

    .message-text p {
        margin-bottom: 20px;
    }

    .team-quote {
        background: #E8F5E9;
        border-left: 4px solid #4CAF50;
        padding: 30px;
        margin: 30px 0;
        border-radius: 10px;
        position: relative;
    }

    .team-quote i {
        color: #4CAF50;
        font-size: 2rem;
        margin-bottom: 10px;
        display: block;
    }

    .team-quote p {
        font-size: 1.2rem;
        font-style: italic;
        margin-bottom: 10px;
        color: #333;
    }

    .team-quote cite {
        color: #666;
        font-size: 0.9rem;
    }

    .signature {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 2px solid #E8F5E9;
    }

    .signature strong {
        display: block;
        font-size: 1.2rem;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .signature span {
        color: #666;
        font-size: 0.9rem;
    }

    .director-image {
        position: sticky;
        top: 100px;
    }

    .image-wrapper {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }

    .image-wrapper img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        object-position: center 25%; /* Show face better */
    }

    .image-badge {
        position: absolute;
        bottom: 20px;
        left: 20px;
        background: white;
        padding: 10px 20px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
        color: #2E7D32;
    }

    .director-contact {
        margin-top: 20px;
        text-align: center;
    }

    .contact-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #2E7D32;
        color: white;
        padding: 12px 24px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .contact-link:hover {
        background: #1B5E20;
        transform: translateY(-2px);
    }

    /* Team Section */
    .team-section {
        padding: 100px 0;
        background: white;
    }

    .section-header {
        text-align: center;
        max-width: 800px;
        margin: 0 auto 60px;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }

    /* Zonal Coordinators */
    .zonal-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #F5F5F5 0%, #E8F5E9 100%);
    }

    .zones-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    .zone-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
    }

    .zone-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        border-color: #4CAF50;
    }

    .zone-icon {
        width: 60px;
        height: 60px;
        background: #E8F5E9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: #2E7D32;
        font-size: 1.5rem;
    }

    .zone-card h3 {
        font-size: 1.2rem;
        margin-bottom: 10px;
        color: #1a1a1a;
    }

    .zone-regions {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .zone-team {
        display: flex;
        justify-content: space-between;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #eee;
    }

    .team-count, .team-projects {
        font-size: 0.8rem;
        color: #666;
    }

    .team-count {
        color: #2E7D32;
        font-weight: 600;
    }

    /* Technical Team */
    .technical-section {
        padding: 100px 0;
        background: white;
    }

    .technical-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 25px;
    }

    .tech-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid #e0e0e0;
    }

    .tech-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        border-color: #2196F3;
    }

    .tech-icon {
        width: 60px;
        height: 60px;
        background: #E3F2FD;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        color: #2196F3;
        font-size: 1.5rem;
    }

    .tech-card h3 {
        font-size: 1.2rem;
        margin-bottom: 10px;
        color: #1a1a1a;
    }

    .tech-count {
        color: #2196F3;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 10px;
    }

    .tech-desc {
        color: #666;
        font-size: 0.9rem;
        line-height: 1.5;
    }

    /* Join Team Section */
    .join-team-section {
        padding: 100px 0;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
    }

    .join-team-section .section-tag {
        background: rgba(255, 255, 255, 0.2);
        border-color: rgba(255, 255, 255, 0.3);
        color: white;
    }

    .join-team-section .section-title {
        color: white;
    }

    .join-team-section .section-subtitle {
        color: rgba(255, 255, 255, 0.9);
    }

    .join-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 50px;
    }

    .join-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        padding: 40px 30px;
        border-radius: 20px;
        text-align: center;
        border: 2px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .join-card:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateY(-10px);
        border-color: white;
    }

    .join-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 25px;
        color: white;
        font-size: 28px;
        transition: all 0.3s ease;
    }

    .join-card:hover .join-icon {
        background: white;
        color: #2E7D32;
        transform: scale(1.1);
    }

    .join-card h3 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .join-card p {
        color: rgba(255, 255, 255, 0.9);
        line-height: 1.7;
        margin-bottom: 25px;
        font-size: 0.95rem;
    }

    .btn-join {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: white;
        color: #2E7D32;
        padding: 12px 25px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-join:hover {
        background: #f8f9fa;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .hero-title {
            font-size: 2.8rem;
        }

        .director-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .director-content {
            padding-right: 0;
        }

        .team-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .team-hero {
            height: 60vh;
            min-height: 500px;
            background-attachment: scroll;
        }

        .hero-title {
            font-size: 2.2rem;
        }

        .team-stats {
            flex-direction: column;
            gap: 20px;
        }

        .team-grid {
            grid-template-columns: 1fr;
        }

        .join-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 480px) {
        .hero-title {
            font-size: 1.8rem;
        }

        .section-title {
            font-size: 1.8rem;
        }

        .team-card, .zone-card, .tech-card, .join-card {
            padding: 20px;
        }

        .zones-grid, .technical-grid {
            grid-template-columns: 1fr;
        }

        .team-card-image {
            height: 220px;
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

    // Counting Stats Animation
    function animateCounter(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            const currentValue = Math.floor(progress * (end - start) + start);
            element.textContent = currentValue + "+";
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    // Intersection Observer for stats counter
    const statNumbers = document.querySelectorAll('.stat-number');
    const statObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                const target = parseInt(element.getAttribute('data-count'));
                animateCounter(element, 0, target, 2000);
                statObserver.unobserve(element);
            }
        });
    }, { threshold: 0.5 });

    statNumbers.forEach(stat => statObserver.observe(stat));

    // Card hover effects
    document.querySelectorAll('.team-card, .zone-card, .tech-card, .join-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.zIndex = '10';
        });

        card.addEventListener('mouseleave', function() {
            this.style.zIndex = '1';
        });
    });
</script>
@endpush
