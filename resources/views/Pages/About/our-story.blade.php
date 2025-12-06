@extends('welcome')

@section('title', 'Our Story - Green Planet Plan')

@section('content')

<!-- Hero Section -->
<section class="story-hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-tag">
                <i class="fas fa-leaf"></i> Our Journey
            </span>
            <h1 class="hero-title">There Is No Planet B —<br>But There Is a Plan</h1>
            <p class="hero-description">
                Join Us in Building a Resilient, Regenerative, Healthy, and Sustainable Future for Tanzania and Beyond
            </p>
        </div>
    </div>
    <div class="scroll-indicator">
        <div class="mouse">
            <div class="wheel"></div>
        </div>
        <span>Scroll to explore</span>
    </div>
</section>

<!-- Our Origin Story -->
<section class="origin-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <span class="section-tag">Our Story</span>
            <h2 class="section-title">Our Origin Story</h2>
            <p class="section-subtitle">Confronting Tanzania's most pressing environmental challenges with urgency, integrity, and community-centered action</p>
        </div>

        <div class="origin-content">
            <div class="origin-grid">
                <div class="origin-image" data-aos="fade-right">
                    <img src="{{asset('/images/Brand GPP.jpg')}}" alt="Tanzanian Landscape">
                    <div class="image-badge">
                        <i class="fas fa-file-contract"></i>
                        <span>Reg. NGO Act No. 24 of 2002</span>
                    </div>
                </div>

                <div class="origin-text" data-aos="fade-left">
                    <div class="story-card">
                        <div class="card-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h3>The Birth of Green Planet Plan</h3>
                        <p>
                            Green Planet Plan (GPP) was founded to confront Tanzania's most pressing environmental challenges: climate change, biodiversity loss, ecosystem degradation, and public health threats. Guided by <strong>scientific rigor, collaborative partnerships, and a commitment to justice</strong>, we work tirelessly to secure a sustainable and thriving future for all Tanzanians.
                        </p>
                        <p>
                            Legally registered under the <strong>Non-Governmental Organizations Act No. 24 of 2002</strong>, GPP operates across all eight administrative zones, including Zanzibar. Our programs are designed to <strong>deliver tangible, measurable impact</strong>, empowering communities while protecting ecosystems and fostering climate resilience.
                        </p>
                        <div class="quote-box">
                            <i class="fas fa-quote-left"></i>
                            <p>"There Is No Planet B — But There Is a Plan: Green Planet Plan. We work at the intersection of local action and global frameworks to ensure a sustainable future for Tanzania."</p>
                            <span class="quote-author">- GPP Founding Statement</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- The Urgency Section -->
<section class="urgency-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <span class="section-tag">The Urgency We Face</span>
            <h2 class="section-title">Tanzania at a Critical Environmental Crossroads</h2>
            <p class="section-subtitle">Rising temperatures, repeated droughts, devastating floods, and widespread land degradation threaten livelihoods, food security, and national development</p>
        </div>

        <div class="urgency-grid">
            <div class="urgency-card" data-aos="fade-up" data-aos-delay="100">
                <div class="urgency-icon">
                    <i class="fas fa-tree"></i>
                </div>
                <h3>Forest Loss Crisis</h3>
                <div class="urgency-stats">
                    <div class="stat-number counter" data-target="400000" data-duration="2000">0</div>
                    <div class="stat-label">Hectares of forest lost annually</div>
                </div>
                <p>One of Africa's highest deforestation rates</p>
            </div>

            <div class="urgency-card" data-aos="fade-up" data-aos-delay="200">
                <div class="urgency-icon">
                    <i class="fas fa-fire"></i>
                </div>
                <h3>Forest Cover Destruction</h3>
                <div class="urgency-stats">
                    <div class="stat-number counter" data-target="38" data-duration="1500">0</div>
                    <div class="stat-label">% of forest cover destroyed</div>
                </div>
                <p>Over recent decades</p>
            </div>

            <div class="urgency-card" data-aos="fade-up" data-aos-delay="300">
                <div class="urgency-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Economic Impact</h3>
                <div class="urgency-stats">
                    <div class="stat-number counter" data-target="4" data-duration="1500">0</div>
                    <div class="stat-label">% GDP reduction by 2050</div>
                </div>
                <p>Climate change could push 2.6 million Tanzanians into poverty</p>
            </div>

            <div class="urgency-card" data-aos="fade-up" data-aos-delay="400">
                <div class="urgency-icon">
                    <i class="fas fa-hospital"></i>
                </div>
                <h3>Public Health Threat</h3>
                <div class="urgency-stats">
                    <div class="stat-number counter" data-target="1200000" data-duration="2000">0</div>
                    <div class="stat-label">Deaths annually from air pollution</div>
                </div>
                <p>Driving respiratory illnesses, waterborne diseases, and heat stress</p>
            </div>
        </div>

        <div class="urgency-note" data-aos="fade-up">
            <p><strong>Sustainability is no longer a choice, it is essential for economic stability, social wellbeing, and long-term national security.</strong></p>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="stats-overlay"></div>
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <span class="section-tag">By The Numbers</span>
            <h2 class="section-title">Our Impact in Numbers</h2>
            <p class="section-subtitle">The measurable difference we've made across Tanzania</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card" data-aos="zoom-in" data-aos-delay="100">
                <i class="fas fa-tree"></i>
                <div class="stat-number counter" data-target="1000000" data-duration="2000">0</div>
                <div class="stat-label">Hectares to Restore</div>
                <p class="stat-description">Target for ecosystem restoration</p>
            </div>

            <div class="stat-card" data-aos="zoom-in" data-aos-delay="200">
                <i class="fas fa-users"></i>
                <div class="stat-number counter" data-target="50000" data-duration="2000">0</div>
                <div class="stat-label">Households Impacted</div>
                <p class="stat-description">Through our community programs</p>
            </div>

            <div class="stat-card" data-aos="zoom-in" data-aos-delay="300">
                <i class="fas fa-graduation-cap"></i>
                <div class="stat-number counter" data-target="200" data-duration="1500">0</div>
                <div class="stat-label">Climate Clubs</div>
                <p class="stat-description">In schools and universities</p>
            </div>

            <div class="stat-card" data-aos="zoom-in" data-aos-delay="400">
                <i class="fas fa-solar-panel"></i>
                <div class="stat-number counter" data-target="50000" data-duration="2000">0</div>
                <div class="stat-label">Households with Clean Energy</div>
                <p class="stat-description">Using renewable energy solutions</p>
            </div>

            <div class="stat-card" data-aos="zoom-in" data-aos-delay="500">
                <i class="fas fa-seedling"></i>
                <div class="stat-number counter" data-target="2000000000" data-duration="2500">0</div>
                <div class="stat-label">Tonnes of Carbon Stored</div>
                <p class="stat-description">In Tanzania's protected forests</p>
            </div>

            <div class="stat-card" data-aos="zoom-in" data-aos-delay="600">
                <i class="fas fa-fire"></i>
                <div class="stat-number counter" data-target="92" data-duration="1500">0</div>
                <div class="stat-label">% Rely on Biomass</div>
                <p class="stat-description">Tanzanians using biomass fuels</p>
            </div>
        </div>
    </div>
</section>

<!-- Mission, Vision, Values -->
<section class="mvv-section">
    <div class="container">
        <div class="mvv-grid">
            <!-- Mission -->
            <div class="mvv-card" data-aos="zoom-in" data-aos-delay="100">
                <div class="mvv-icon mission-icon">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h3>Our Mission</h3>
                <p>
                    Promoting environmental conservation, empowering communities through education, and advocating for sustainable policies to foster a greener and more resilient planet.
                </p>
                <ul class="mission-points">
                    <li><i class="fas fa-check"></i> Restore ecosystems and biodiversity</li>
                    <li><i class="fas fa-check"></i> Scale up renewable energy</li>
                    <li><i class="fas fa-check"></i> Empower communities to thrive</li>
                    <li><i class="fas fa-check"></i> Advocate for sustainable policies</li>
                </ul>
            </div>

            <!-- Vision -->
            <div class="mvv-card" data-aos="zoom-in" data-aos-delay="200">
                <div class="mvv-icon vision-icon">
                    <i class="fas fa-eye"></i>
                </div>
                <h3>Our Vision</h3>
                <p>
                    A sustainable and eco-friendly future for all generations. A Tanzania where ecosystems thrive, communities prosper, and people live in harmony with nature.
                </p>
                <div class="vision-points">
                    <div class="vision-point">
                        <span class="point-number counter" data-target="100" data-duration="1500">0</span>
                        <span class="point-text">% Clean energy access</span>
                    </div>
                    <div class="vision-point">
                        <span class="point-number counter" data-target="50000" data-duration="2000">0</span>
                        <span class="point-text">+ Households impacted</span>
                    </div>
                    <div class="vision-point">
                        <span class="point-number">8</span>
                        <span class="point-text">Nationwide zones</span>
                    </div>
                </div>
            </div>

            <!-- Values -->
            <div class="mvv-card" data-aos="zoom-in" data-aos-delay="300">
                <div class="mvv-icon values-icon">
                    <i class="fas fa-star"></i>
                </div>
                <h3>Our Core Values</h3>
                <p>
                    The principles that guide every decision we make and every action we take in our journey toward environmental sustainability.
                </p>
                <div class="values-list">
                    <div class="value-item">
                        <i class="fas fa-shield-alt"></i>
                        <span>Environmental Integrity</span>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-users"></i>
                        <span>Community-Centered</span>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-balance-scale"></i>
                        <span>Transparency & Accountability</span>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-flask"></i>
                        <span>Scientific Excellence</span>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-handshake"></i>
                        <span>Collaboration & Inclusivity</span>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-gavel"></i>
                        <span>Commitment to Justice</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Strategic Frameworks -->
<section class="frameworks-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <span class="section-tag">Our Strategic Alignment</span>
            <h2 class="section-title">Working Within Global Frameworks</h2>
            <p class="section-subtitle">GPP operates at the intersection of local action and global sustainability frameworks</p>
        </div>

        <div class="frameworks-grid">
            <div class="framework-card" data-aos="fade-up" data-aos-delay="100">
                <div class="framework-icon">
                    <i class="fas fa-flag-tanzania"></i>
                </div>
                <h3>Tanzania's DIRA 2050</h3>
                <p>Driving a green economy, clean energy, resilient agriculture, and sustainable urban development.</p>
            </div>

            <div class="framework-card" data-aos="fade-up" data-aos-delay="200">
                <div class="framework-icon">
                    <i class="fas fa-globe-africa"></i>
                </div>
                <h3>African Union Agenda 2063</h3>
                <p>Advancing a prosperous, healthy, people-driven, and environmentally sustainable Africa.</p>
            </div>

            <div class="framework-card" data-aos="fade-up" data-aos-delay="300">
                <div class="framework-icon">
                    <i class="fas fa-university"></i>
                </div>
                <h3>UN Sustainable Development Goals</h3>
                <p>Focused on SDG 3, 6, 7, 11, 13, and 15 - from health and clean energy to climate action and life on land.</p>
            </div>

            <div class="framework-card" data-aos="fade-up" data-aos-delay="400">
                <div class="framework-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>Paris Agreement & COP30</h3>
                <p>Supporting emissions reduction, nature-based solutions, youth inclusion, forest protection, and climate resilience.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Work Areas -->
<section class="work-areas-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <span class="section-tag">Our Strategic Focus</span>
            <h2 class="section-title">Our Areas of Work</h2>
            <p class="section-subtitle">Seven interconnected pillars for high-impact, scalable change</p>
        </div>

        <div class="work-areas-grid">
            <div class="work-area-card" data-aos="fade-up" data-aos-delay="100">
                <div class="area-number">01</div>
                <div class="area-icon">
                    <i class="fas fa-cloud-sun"></i>
                </div>
                <h3>Climate Resilience</h3>
                <p>Early warning systems, climate-smart agriculture, resilient infrastructure, water security, and local adaptation planning.</p>
            </div>

            <div class="work-area-card" data-aos="fade-up" data-aos-delay="150">
                <div class="area-number">02</div>
                <div class="area-icon">
                    <i class="fas fa-tree"></i>
                </div>
                <h3>Forest Management & Restoration</h3>
                <p>Protecting Tanzania's forests storing over <strong>2 billion tonnes of carbon</strong>, mangrove restoration, and combating illegal logging.</p>
            </div>

            <div class="work-area-card" data-aos="fade-up" data-aos-delay="200">
                <div class="area-number">03</div>
                <div class="area-icon">
                    <i class="fas fa-solar-panel"></i>
                </div>
                <h3>Renewable Energy Transition</h3>
                <p>Solar systems, clean cooking solutions for <strong>92% biomass-dependent Tanzanians</strong>, biogas, and policy advocacy.</p>
            </div>

            <div class="work-area-card" data-aos="fade-up" data-aos-delay="250">
                <div class="area-number">04</div>
                <div class="area-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>Environmental Education</h3>
                <p><strong>200+ school climate clubs</strong>, community learning programs, public awareness campaigns, and youth leadership workshops.</p>
            </div>

            <div class="work-area-card" data-aos="fade-up" data-aos-delay="300">
                <div class="area-number">05</div>
                <div class="area-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3>Youth Leadership & Green Entrepreneurship</h3>
                <p>Green skills training, startup incubation, micro-grants for youth-led enterprises, and climate innovation labs.</p>
            </div>

            <div class="work-area-card" data-aos="fade-up" data-aos-delay="350">
                <div class="area-number">06</div>
                <div class="area-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h3>Community Conservation</h3>
                <p>Community-managed conservation areas, sustainable livelihoods, indigenous knowledge integration, and local governance.</p>
            </div>

            <div class="work-area-card" data-aos="fade-up" data-aos-delay="400">
                <div class="area-number">07</div>
                <div class="area-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <h3>Planetary Health</h3>
                <p>Reducing respiratory illnesses, addressing climate-linked diseases, ensuring clean water, and preventing zoonotic risks.</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Presence -->
<section class="presence-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <span class="section-tag">Nationwide Reach</span>
            <h2 class="section-title">Our Presence Across Tanzania</h2>
            <p class="section-subtitle">Operating through a decentralized model across all eight administrative zones</p>
        </div>

        <div class="presence-grid">
            <div class="zone-card" data-aos="fade-up" data-aos-delay="100">
                <h3><i class="fas fa-mountain"></i> Northern Zone</h3>
                <p>Arusha, Kilimanjaro, Manyara, Tanga</p>
            </div>
            <div class="zone-card" data-aos="fade-up" data-aos-delay="150">
                <h3><i class="fas fa-compass"></i> Central Zone</h3>
                <p>Dodoma, Singida, Tabora</p>
            </div>
            <div class="zone-card" data-aos="fade-up" data-aos-delay="200">
                <h3><i class="fas fa-sun"></i> Western Zone</h3>
                <p>Kigoma, Katavi, Rukwa</p>
            </div>
            <div class="zone-card" data-aos="fade-up" data-aos-delay="250">
                <h3><i class="fas fa-water"></i> Lake Zone</h3>
                <p>Mwanza, Geita, Simiyu, Mara, Kagera</p>
            </div>
            <div class="zone-card" data-aos="fade-up" data-aos-delay="300">
                <h3><i class="fas fa-hills"></i> Southern Highlands</h3>
                <p>Mbeya, Songwe, Njombe, Iringa, Ruvuma</p>
            </div>
            <div class="zone-card" data-aos="fade-up" data-aos-delay="350">
                <h3><i class="fas fa-map-marker-alt"></i> Southern Zone</h3>
                <p>Mtwara, Lindi</p>
            </div>
            <div class="zone-card" data-aos="fade-up" data-aos-delay="400">
                <h3><i class="fas fa-umbrella-beach"></i> Eastern (Coastal)</h3>
                <p>Dar es Salaam, Pwani, Morogoro</p>
            </div>
            <div class="zone-card" data-aos="fade-up" data-aos-delay="450">
                <h3><i class="fas fa-island-tropical"></i> Zanzibar</h3>
                <p>Unguja North, Unguja South, Unguja Urban/West, Pemba North, Pemba South</p>
            </div>
        </div>
    </div>
</section>

<!-- Leadership Team -->
<section class="team-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <span class="section-tag">Our Team</span>
            <h2 class="section-title">Our Core Leadership Team</h2>
            <p class="section-subtitle">Visionary leaders driving transformative climate action across Tanzania</p>
        </div>

        <div class="team-grid">
            <!-- Executive Director -->
            <div class="team-card" data-aos="fade-up" data-aos-delay="100">
                <div class="team-image">
                    <img src="{{asset('/Team/Philemon mwakanyamale-01.png')}}" alt="Philemon Moses Mwakanyamale">
                    <div class="team-overlay">
                        <div class="social-links">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Philemon Moses Mwakanyamale</h3>
                    <span class="team-role">Executive Director</span>
                    <p>A visionary leader driving data-informed, community-centered solutions that restore ecosystems and empower communities.</p>
                </div>
            </div>

            <!-- Head of Programs -->
            <div class="team-card" data-aos="fade-up" data-aos-delay="200">
                <div class="team-image">
                    <img src="{{asset('/Team/Mathew mwalongo-01.png')}}" alt="Mathew Augustino Mwalongo">
                    <div class="team-overlay">
                        <div class="social-links">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Mathew Augustino Mwalongo</h3>
                    <span class="team-role">Head of Programs & Projects</span>
                    <p>A strategic innovator turning ideas into impactful programs that deliver measurable climate and social outcomes.</p>
                </div>
            </div>

            <!-- Head of Communications -->
            <div class="team-card" data-aos="fade-up" data-aos-delay="300">
                <div class="team-image">
                    <img src="{{asset('/Team/Agness Willium-01.png')}}" alt="Agness Willium Banja">
                    <div class="team-overlay">
                        <div class="social-links">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Agness Willium Banja</h3>
                    <span class="team-role">Head of Communications and Advocacy</span>
                    <p>A dynamic communicator who inspires action, builds awareness, and amplifies GPP's impact nationwide.</p>
                </div>
            </div>

            <!-- Head of Finance -->
            <div class="team-card" data-aos="fade-up" data-aos-delay="400">
                <div class="team-image">
                    <img src="{{asset('/Team/Edson Mwakanyamale-01.png')}}" alt="Edson Moses Mwakanyamale">
                    <div class="team-overlay">
                        <div class="social-links">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Edson Moses Mwakanyamale</h3>
                    <span class="team-role">Head of Finance and Administration</span>
                    <p>A trusted steward of resources, ensuring transparency, accountability, and operational excellence across all initiatives.</p>
                </div>
            </div>

            <div class="team-card" data-aos="fade-up" data-aos-delay="400">
                <div class="team-image">
                    <img src="{{asset('/Team/Herman Mosha-01.png')}}" alt="Herman Mosha">
                    <div class="team-overlay">
                        <div class="social-links">
                            <a href="#"><i class="fas fa-envelope"></i></a>
                        </div>
                    </div>
                </div>
                <div class="team-info">
                    <h3>Herman Mosha</h3>
                    <span class="team-role">Head of Partnerships and Fundraising</span>
                    <p>A trusted individual for connecting environmental stakeholder, ensuring transparency, accountability, and operational excellence across all initiatives.</p>
                </div>
            </div>
        </div>

        <div class="join-team-cta" data-aos="fade-up">
            <h3>Why Partner With Us?</h3>
            <p>Transformative change requires collaboration. GPP brings legal accountability, technical expertise, deep community networks, scalable models, and robust monitoring aligned with global frameworks.</p>
            <a href="{{ route('contact') }}" class="btn-primary">
                <i class="fas fa-handshake"></i> Partner With Us
            </a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="story-cta-section">
    <div class="cta-overlay"></div>
    <div class="container">
        <div class="cta-content" data-aos="zoom-in">
            <h2>A Call to Action</h2>
            <p>We invite donors, investors, governments, NGOs, universities, innovators, and community organizations to join us. The window for action is closing. The stakes are rising. The need is urgent.</p>
            <div class="quote-box" style="background: rgba(255,255,255,0.1); border-left-color: #8BC34A; margin: 30px auto;">
                <i class="fas fa-quote-left"></i>
                <p style="color: white;">"Together, we can secure a just, sustainable future for Tanzania and beyond."</p>
                <span class="quote-author" style="color: #C8E6C9;">- Green Planet Plan</span>
            </div>
            <div class="cta-buttons">
                <a href="{{ route('donate') }}" class="btn-cta primary">
                    <i class="fas fa-hand-holding-heart"></i> Support Our Work
                </a>
                
                <a href="{{ route('contact') }}" class="btn-cta tertiary">
                    <i class="fas fa-envelope"></i> Get In Touch
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<style>
    /* Story Page Styles */

    /* Hero Section */
    .story-hero {
        position: relative;
        height: 70vh;
        min-height: 500px;
        background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)),
                    url('/images/5Z7D3051.jpg');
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
        background: linear-gradient(135deg, rgba(46, 125, 50, 0.4), rgba(27, 94, 32, 0.6));
    }

    .hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: white;
        max-width: 800px;
    }

    .hero-tag {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 10px 20px;
        border-radius: 50px;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 24px;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .hero-tag i {
        margin-right: 8px;
        color: #8BC34A;
    }

    .hero-title {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.2;
    }

    .hero-description {
        font-size: clamp(1rem, 2vw, 1.2rem);
        opacity: 0.95;
        max-width: 700px;
        margin: 0 auto;
    }

    /* Urgency Section */
    .urgency-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #FFF3E0 0%, #FFECB3 100%);
    }

    .urgency-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin: 40px 0;
    }

    .urgency-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .urgency-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .urgency-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #FF9800, #FFB74D);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        margin: 0 auto 20px;
    }

    .urgency-card h3 {
        font-size: 1.1rem;
        color: #E65100;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .urgency-stats {
        margin: 15px 0;
    }

    .urgency-stats .stat-number {
        font-size: 2.5rem;
        font-weight: 900;
        color: #E65100;
        line-height: 1;
    }

    .urgency-stats .stat-label {
        font-size: 0.9rem;
        color: #616161;
        font-weight: 600;
        margin-top: 5px;
    }

    .urgency-card p {
        font-size: 0.9rem;
        color: #757575;
        margin-top: 10px;
    }

    .urgency-note {
        background: #E65100;
        color: white;
        padding: 25px;
        border-radius: 15px;
        text-align: center;
        margin-top: 40px;
        font-size: 1.1rem;
    }

    /* Stats Section */
    .stats-section {
        position: relative;
        padding: 100px 0;
        background: linear-gradient(rgba(27, 94, 32, 0.95), rgba(46, 125, 50, 0.95)),
                    url('https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?w=1920');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: white;
    }

    .stats-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(27, 94, 32, 0.9), rgba(46, 125, 50, 0.8));
    }

    .stats-section .container {
        position: relative;
        z-index: 2;
    }

    .stats-section .section-tag,
    .stats-section .section-title {
        color: white;
    }

    .stats-section .section-subtitle {
        color: rgba(255, 255, 255, 0.9);
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
        margin-top: 60px;
    }

    .stat-card {
        text-align: center;
        padding: 40px 30px;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-10px);
    }

    .stat-card i {
        font-size: 3rem;
        color: #8BC34A;
        margin-bottom: 20px;
    }

    .stat-card .stat-number {
        font-size: 3.5rem;
        font-weight: 900;
        color: white;
        margin-bottom: 10px;
        line-height: 1;
    }

    .stat-card .stat-label {
        font-size: 1.2rem;
        font-weight: 700;
        color: white;
        margin-bottom: 10px;
    }

    .stat-card .stat-description {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.8);
    }

    /* Section Base Styles */
    .section-header {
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
    }

    .text-center {
        text-align: center;
    }

    /* Mission, Vision, Values */
    .mvv-section {
        padding: 100px 0;
        background: #FFFFFF;
    }

    .mvv-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
    }

    .mvv-card {
        background: white;
        padding: 50px 40px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        text-align: center;
    }

    .mvv-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .mvv-icon {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        margin: 0 auto 30px;
        color: white;
    }

    .mission-icon {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
    }

    .vision-icon {
        background: linear-gradient(135deg, #2196F3, #03A9F4);
    }

    .values-icon {
        background: linear-gradient(135deg, #FFC107, #FFB300);
    }

    .mvv-card h3 {
        font-size: 1.8rem;
        color: #1B5E20;
        margin-bottom: 20px;
    }

    .mvv-card > p {
        color: #424242;
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .mission-points {
        list-style: none;
        text-align: left;
    }

    .mission-points li {
        padding: 12px 0;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #424242;
        font-weight: 500;
    }

    .mission-points i {
        color: #2E7D32;
        font-size: 18px;
    }

    .vision-points {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .vision-point {
        background: #F5F5F5;
        padding: 20px;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .vision-point .point-number {
        font-size: 1.8rem;
        font-weight: 900;
        color: #2196F3;
    }

    .point-text {
        font-size: 0.9rem;
        color: #424242;
        font-weight: 600;
        text-align: center;
    }

    .values-list {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
        text-align: left;
    }

    .value-item {
        background: #F5F5F5;
        padding: 15px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
    }

    .value-item:hover {
        background: #FFC107;
        color: white;
        transform: translateX(5px);
    }

    .value-item i {
        color: #FFC107;
        font-size: 18px;
    }

    .value-item:hover i {
        color: white;
    }

    .value-item span {
        font-weight: 600;
    }

    /* Frameworks Section */
    .frameworks-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%);
    }

    .frameworks-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
    }

    .framework-card {
        background: white;
        padding: 30px 25px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .framework-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .framework-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 24px;
        margin: 0 auto 20px;
    }

    .framework-card h3 {
        font-size: 1.2rem;
        color: #1B5E20;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .framework-card p {
        font-size: 0.95rem;
        color: #616161;
        line-height: 1.6;
    }

    /* Work Areas Section */
    .work-areas-section {
        padding: 100px 0;
        background: white;
    }

    .work-areas-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
    }

    .work-area-card {
        background: white;
        padding: 30px 25px;
        border-radius: 15px;
        border: 2px solid #E8F5E9;
        position: relative;
        transition: all 0.3s ease;
    }

    .work-area-card:hover {
        transform: translateY(-5px);
        border-color: #4CAF50;
        box-shadow: 0 15px 40px rgba(76, 175, 80, 0.15);
    }

    .area-number {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 2rem;
        font-weight: 900;
        color: rgba(46, 125, 50, 0.1);
    }

    .area-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #E8F5E9, #C8E6C9);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2E7D32;
        font-size: 24px;
        margin-bottom: 20px;
    }

    .work-area-card h3 {
        font-size: 1.3rem;
        color: #1B5E20;
        margin-bottom: 15px;
        font-weight: 700;
    }

    .work-area-card p {
        font-size: 0.95rem;
        color: #616161;
        line-height: 1.6;
    }

    /* Presence Section */
    .presence-section {
        padding: 80px 0;
        background: linear-gradient(135deg, #F5F5F5 0%, #E8F5E9 100%);
    }

    .presence-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
    }

    .zone-card {
        background: white;
        padding: 25px 20px;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        transition: all 0.3s ease;
        border-left: 4px solid #2E7D32;
    }

    .zone-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.1);
    }

    .zone-card h3 {
        font-size: 1.1rem;
        color: #1B5E20;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .zone-card h3 i {
        color: #4CAF50;
    }

    .zone-card p {
        font-size: 0.9rem;
        color: #616161;
        line-height: 1.5;
    }

    /* Team Section */
    .team-section {
        padding: 100px 0;
        background: white;
    }

    .team-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 25px;
        margin-bottom: 60px;
    }

    .team-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .team-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .team-image {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .team-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .team-card:hover .team-image img {
        transform: scale(1.1);
    }

    .team-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, transparent, rgba(46, 125, 50, 0.95));
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 20px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .team-card:hover .team-overlay {
        opacity: 1;
    }

    .social-links {
        display: flex;
        gap: 10px;
    }

    .social-links a {
        width: 40px;
        height: 40px;
        background: white;
        color: #2E7D32;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .social-links a:hover {
        background: #8BC34A;
        color: white;
        transform: translateY(-5px);
    }

    .team-info {
        padding: 25px;
    }

    .team-info h3 {
        font-size: 1.3rem;
        color: #1B5E20;
        margin-bottom: 8px;
    }

    .team-role {
        display: block;
        color: #2E7D32;
        font-weight: 600;
        font-size: 0.9rem;
        margin-bottom: 15px;
    }

    .team-info p {
        color: #757575;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .join-team-cta {
        background: linear-gradient(135deg, #E8F5E9, #C8E6C9);
        padding: 50px;
        border-radius: 20px;
        text-align: center;
    }

    .join-team-cta h3 {
        font-size: 2rem;
        color: #1B5E20;
        margin-bottom: 15px;
    }

    .join-team-cta p {
        font-size: 1.1rem;
        color: #424242;
        margin-bottom: 30px;
        max-width: 800px;
        margin-left: auto;
        margin-right: auto;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 16px 40px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.05rem;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(46, 125, 50, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(46, 125, 50, 0.4);
    }

    /* CTA Section */
    .story-cta-section {
        position: relative;
        padding: 100px 0;
        background: linear-gradient(rgba(27, 94, 32, 0.95), rgba(46, 125, 50, 0.95)),
                    url('https://images.unsplash.com/photo-1466611653911-95081537e5b7?w=1920');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: white;
    }

    .cta-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(27, 94, 32, 0.9), rgba(46, 125, 50, 0.8));
    }

    .cta-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 900px;
        margin: 0 auto;
    }

    .cta-content h2 {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 900;
        margin-bottom: 20px;
    }

    .cta-content p {
        font-size: clamp(1rem, 2vw, 1.3rem);
        margin-bottom: 30px;
        opacity: 0.95;
    }

    .cta-buttons {
        display: flex;
        gap: 20px;
        justify-content: center;
        flex-wrap: wrap;
        margin-top: 40px;
    }

    .btn-cta {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 18px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 700;
        font-size: 1.05rem;
        transition: all 0.3s ease;
    }

    .btn-cta.primary {
        background: #8BC34A;
        color: white;
        box-shadow: 0 10px 30px rgba(139, 195, 74, 0.4);
    }

    .btn-cta.secondary {
        background: white;
        color: #2E7D32;
        box-shadow: 0 10px 30px rgba(255, 255, 255, 0.3);
    }

    .btn-cta.tertiary {
        background: transparent;
        color: white;
        border: 2px solid white;
    }

    .btn-cta:hover {
        transform: translateY(-5px);
    }

    .btn-cta.primary:hover {
        box-shadow: 0 15px 40px rgba(139, 195, 74, 0.5);
    }

    .btn-cta.secondary:hover {
        box-shadow: 0 15px 40px rgba(255, 255, 255, 0.4);
    }

    .btn-cta.tertiary:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    /* Origin Section */
    .origin-section {
        padding: 100px 0;
        background: #FFFFFF;
    }

    .origin-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 60px;
        align-items: center;
    }

    .origin-image {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    }

    .origin-image img {
        width: 100%;
        height: 500px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .origin-image:hover img {
        transform: scale(1.05);
    }

    .image-badge {
        position: absolute;
        bottom: 20px;
        left: 20px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        padding: 15px 25px;
        border-radius: 50px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        box-shadow: 0 10px 30px rgba(46, 125, 50, 0.4);
    }

    .story-card {
        background: #F5F5F5;
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    }

    .card-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 28px;
        margin-bottom: 24px;
    }

    .story-card h3 {
        font-size: 1.8rem;
        color: #1B5E20;
        margin-bottom: 20px;
    }

    .story-card p {
        font-size: 1.05rem;
        line-height: 1.8;
        color: #424242;
        margin-bottom: 20px;
    }

    .quote-box {
        background: white;
        padding: 30px;
        border-radius: 15px;
        border-left: 4px solid #2E7D32;
        margin-top: 30px;
        position: relative;
    }

    .quote-box i {
        color: #2E7D32;
        font-size: 24px;
        opacity: 0.3;
        margin-bottom: 15px;
    }

    .quote-box p {
        font-style: italic;
        font-size: 1.1rem;
        margin-bottom: 15px;
        color: #212121;
    }

    .quote-author {
        font-weight: 700;
        color: #2E7D32;
        font-size: 0.95rem;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .urgency-grid,
        .frameworks-grid,
        .work-areas-grid,
        .team-grid,
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .presence-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 992px) {
        .mvv-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .origin-grid {
            grid-template-columns: 1fr;
            gap: 40px;
        }

        .origin-image img {
            height: 400px;
        }
    }

    @media (max-width: 768px) {
        .story-hero {
            height: 60vh;
            min-height: 400px;
            background-attachment: scroll;
        }

        .urgency-grid,
        .frameworks-grid,
        .work-areas-grid,
        .team-grid,
        .presence-grid,
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .cta-buttons {
            flex-direction: column;
        }

        .btn-cta {
            width: 100%;
            justify-content: center;
        }

        .story-cta-section,
        .stats-section {
            background-attachment: scroll;
        }

        .work-area-card {
            padding: 25px 20px;
        }

        .zone-card {
            padding: 20px 15px;
        }

        .join-team-cta {
            padding: 30px 20px;
        }

        .stat-card {
            padding: 30px 20px;
        }

        .stat-card .stat-number {
            font-size: 2.5rem;
        }
    }

    @media (max-width: 480px) {
        .story-card,
        .mvv-card {
            padding: 30px 20px;
        }

        .urgency-card,
        .framework-card {
            padding: 25px 20px;
        }

        .urgency-stats .stat-number {
            font-size: 2rem;
        }

        .work-area-card h3 {
            font-size: 1.1rem;
        }

        .team-info {
            padding: 20px;
        }

        .vision-point .point-number {
            font-size: 1.5rem;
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

    // Counter Animation
    const counters = document.querySelectorAll('.counter');
    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-target'));
                const duration = parseInt(counter.getAttribute('data-duration'));
                animateCounter(counter, target, duration);
                observer.unobserve(counter);
            }
        });
    }, observerOptions);

    counters.forEach(counter => observer.observe(counter));

    function animateCounter(element, target, duration) {
        let start = 0;
        const increment = target / (duration / 16);

        const timer = setInterval(() => {
            start += increment;
            if (start >= target) {
                element.textContent = formatNumber(target);
                clearInterval(timer);
            } else {
                element.textContent = formatNumber(Math.floor(start));
            }
        }, 16);
    }

    function formatNumber(num) {
        if (num >= 1000000000) {
            return (num / 1000000000).toFixed(1) + 'B';
        } else if (num >= 1000000) {
            return (num / 1000000).toFixed(1) + 'M';
        } else if (num >= 1000) {
            return (num / 1000).toFixed(0) + 'K';
        }
        return num.toString();
    }
</script>
@endpush
