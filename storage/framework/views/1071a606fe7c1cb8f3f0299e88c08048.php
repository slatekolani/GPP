<!-- Navigation -->
<style>
    /* ===== NAVIGATION STYLES ONLY ===== */
    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        z-index: 1000;
        transition: all 0.3s ease;
    }

    .nav-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 0;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
        overflow: hidden;
        padding: 0 20px;
    }

    .logo {
        display: flex;
        align-items: center;
        text-decoration: none;
        gap: 12px;
        z-index: 1001;
        flex-shrink: 0;
    }

    .logo-image {
        height: 60px;
        width: auto;
        max-width: 120px;
        object-fit: contain;
        transition: transform 0.3s ease;
    }

    .logo:hover .logo-image {
        transform: scale(1.05);
    }

    .logo-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
        flex-shrink: 0;
    }

    .logo-text .green {
        color: #2E7D32;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .logo-text .planet {
        color: #1B5E20;
        font-weight: 600;
        font-size: 18px;
        letter-spacing: 0.5px;
    }

    .logo-text .plan {
        color: #2E8B57;
        font-weight: 500;
        font-size: 12px;
        letter-spacing: 1px;
    }

    /* Desktop Navigation */
    .nav-menu {
        flex: 1;
        margin: 0 40px;
        display: flex;
        justify-content: center;
        max-width: 100%;
    }

    .nav-links {
        display: flex;
        list-style: none;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        max-width: 100%;
        padding: 0;
        margin: 0;
    }

    .nav-links > li {
        position: relative;
        flex-shrink: 0;
    }

    .nav-links > li > a {
        text-decoration: none;
        color: #424242;
        font-weight: 500;
        padding: 10px 16px;
        border-radius: 8px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
        font-family: 'Poppins', sans-serif;
    }

    .nav-links > li > a:hover,
    .nav-links > li > a.active {
        color: #2E7D32;
        background: rgba(46, 125, 50, 0.1);
    }

    /* Dropdown Menu */
    .dropdown {
        position: relative;
    }

    .dropdown-menu {
        position: absolute;
        top: calc(100% + 10px);
        left: 0;
        min-width: 220px;
        max-width: 90vw;
        background: #FFFFFF;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        padding: 10px 0;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 1001;
        overflow: hidden;
    }

    .dropdown:hover .dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .dropdown-menu a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 20px;
        color: #424242;
        text-decoration: none;
        transition: all 0.3s ease;
        white-space: normal;
        word-wrap: break-word;
    }

    .dropdown-menu a i {
        width: 16px;
        text-align: center;
        flex-shrink: 0;
    }

    .dropdown-menu a:hover {
        background: rgba(46, 125, 50, 0.1);
        color: #2E7D32;
    }

    /* Mega Dropdown */
    .mega-dropdown {
        position: static !important;
    }

    .mega-menu {
        position: absolute;
        left: 0;
        right: 0;
        background: #FFFFFF;
        box-shadow: 0 8px 32px rgba(0,0,0,0.2);
        border-radius: 12px;
        padding: 30px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 1001;
        margin-top: 10px;
        width: 100%;
        max-width: 100vw;
        overflow: hidden;
    }

    .mega-dropdown:hover .mega-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .mega-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
    }

    .mega-column h4 {
        color: #2E7D32;
        margin-bottom: 15px;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
        word-wrap: break-word;
        font-family: 'Montserrat', sans-serif;
    }

    .mega-column a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 0;
        color: #424242;
        text-decoration: none;
        transition: all 0.3s ease;
        word-wrap: break-word;
        max-width: 100%;
        font-family: 'Poppins', sans-serif;
    }

    .mega-column a i {
        width: 16px;
        text-align: center;
        flex-shrink: 0;
    }

    .mega-column a:hover {
        color: #2E7D32;
        padding-left: 10px;
    }

    /* Action Buttons */
    .nav-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-shrink: 0;
    }

    .btn-donate, .btn-join {
        padding: 10px 20px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
        flex-shrink: 0;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
    }

    .btn-donate {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: #FFFFFF;
    }

    .btn-donate:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
    }

    .btn-join {
        background: transparent;
        color: #2E7D32;
        border: 2px solid #2E7D32;
    }

    .btn-join:hover {
        background: rgba(46, 125, 50, 0.1);
        transform: translateY(-2px);
    }

    /* Mobile Toggle Button */
    .mobile-toggle {
        display: none;
        flex-direction: column;
        justify-content: space-between;
        width: 30px;
        height: 24px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 0;
        z-index: 1001;
        position: relative;
        flex-shrink: 0;
    }

    .mobile-toggle .bar {
        display: block;
        width: 100%;
        height: 3px;
        background: #2E7D32;
        border-radius: 2px;
        transition: all 0.3s ease;
    }

    .mobile-toggle.active .bar:nth-child(1) {
        transform: rotate(45deg) translate(8px, 8px);
    }

    .mobile-toggle.active .bar:nth-child(2) {
        opacity: 0;
    }

    .mobile-toggle.active .bar:nth-child(3) {
        transform: rotate(-45deg) translate(7px, -7px);
    }

    /* Mobile Menu */
    .mobile-menu {
        position: fixed;
        top: 0;
        left: -100%;
        width: 100%;
        max-width: 100vw;
        height: 100vh;
        background: #FFFFFF;
        z-index: 1000;
        transition: left 0.5s ease;
        overflow-y: auto;
        overflow-x: hidden;
        -webkit-overflow-scrolling: touch;
    }

    .mobile-menu.active {
        left: 0;
    }

    .mobile-menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        border-bottom: 1px solid #E0E0E0;
        max-width: 100%;
        overflow: hidden;
    }

    .close-menu {
        background: none;
        border: none;
        font-size: 28px;
        color: #424242;
        cursor: pointer;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .close-menu:hover {
        color: #2E7D32;
        transform: rotate(90deg);
    }

    .mobile-menu-content {
        padding: 20px;
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    .mobile-menu-content ul {
        list-style: none;
        width: 100%;
        padding: 0;
        margin: 0;
    }

    .mobile-menu-content > ul > li {
        margin-bottom: 10px;
        width: 100%;
    }

    .mobile-menu-content a {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 16px;
        color: #424242;
        text-decoration: none;
        font-weight: 500;
        border-radius: 8px;
        transition: all 0.3s ease;
        background: rgba(46, 125, 50, 0.03);
        border: 1px solid rgba(46, 125, 50, 0.1);
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        word-wrap: break-word;
        font-family: 'Poppins', sans-serif;
    }

    .mobile-menu-content a:hover,
    .mobile-menu-content a.active {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: #FFFFFF;
        border-color: transparent;
    }

    .mobile-dropdown-toggle {
        width: 100%;
        cursor: pointer;
    }

    .mobile-dropdown-toggle i {
        transition: transform 0.3s ease;
    }

    .mobile-submenu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.4s ease;
        margin-top: 8px;
        padding-left: 20px;
        width: 100%;
    }

    .mobile-submenu.active {
        max-height: 1000px;
    }

    .mobile-submenu a {
        padding: 12px 16px;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .mobile-menu-footer {
        padding: 20px;
        border-top: 1px solid #E0E0E0;
        width: 100%;
        max-width: 100%;
        overflow: hidden;
    }

    .mobile-actions {
        display: flex;
        gap: 12px;
        margin-bottom: 20px;
        width: 100%;
    }

    .btn-mobile-donate,
    .btn-mobile-contact {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 14px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        min-width: 0;
        word-wrap: break-word;
        font-family: 'Poppins', sans-serif;
    }

    .btn-mobile-donate {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: #FFFFFF;
    }

    .btn-mobile-contact {
        background: transparent;
        color: #2E7D32;
        border: 2px solid #2E7D32;
    }

    .social-icons {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 20px;
        flex-wrap: wrap;
        width: 100%;
    }

    .social-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        text-decoration: none;
        transition: all 0.3s ease;
        flex-shrink: 0;
        font-size: 18px;
    }

    .social-icon.facebook { background: #3b5998; }
    .social-icon.twitter { background: #1da1f2; }
    .social-icon.instagram { background: #e4405f; }
    .social-icon.linkedin { background: #0077b5; }

    .social-icon:hover {
        transform: translateY(-3px) scale(1.05);
    }

    /* ===== RESPONSIVE STYLES ===== */
    @media (max-width: 1200px) {
        .nav-container {
            max-width: 960px;
        }

        .nav-menu {
            margin: 0 20px;
        }

        .nav-links {
            gap: 8px;
        }

        .nav-links > li > a {
            padding: 10px 14px;
            font-size: 0.9rem;
        }
    }

    @media (max-width: 1024px) {
        .nav-container {
            max-width: 720px;
        }

        .mega-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }
    }

    @media (max-width: 768px) {
        /* Prevent horizontal overflow */
        body, html {
            overflow-x: hidden !important;
            width: 100% !important;
        }

        /* Hide desktop navigation */
        .nav-menu,
        .nav-actions {
            display: none !important;
        }

        /* Show mobile toggle */
        .mobile-toggle {
            display: flex !important;
        }

        .nav-container {
            padding: 12px 20px;
            max-width: 100%;
        }

        .logo-image {
            height: 50px;
        }
    }

    @media (max-width: 480px) {
        .nav-container {
            padding: 12px 15px;
        }

        .logo-image {
            height: 45px;
        }

        .mobile-menu-content a {
            padding: 12px 14px;
            font-size: 0.95rem;
        }

        .mobile-actions {
            flex-direction: column;
            gap: 10px;
        }

        .btn-mobile-donate,
        .btn-mobile-contact {
            width: 100%;
            box-sizing: border-box;
        }

        .mega-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
    }

    @media (max-width: 360px) {
        .logo-image {
            height: 40px;
        }

        .mobile-toggle {
            width: 26px;
            height: 20px;
        }

        /* Force all text to break properly */
        h1, h2, h3, h4, h5, h6, p, span, a, li {
            word-break: break-word;
            overflow-wrap: break-word;
        }
    }

    /* Landscape Mobile */
    @media (max-width: 768px) and (orientation: landscape) {
        .mobile-menu {
            overflow-y: auto;
        }
    }

    /* Fix for very wide screens */
    @media (min-width: 1400px) {
        .mega-menu {
            max-width: 1400px;
            left: 50%;
            transform: translateX(-50%) translateY(-10px);
        }

        .mega-dropdown:hover .mega-menu {
            transform: translateX(-50%) translateY(0);
        }
    }
</style>

<nav class="navbar">
    <div class="container">
        <div class="nav-container">
            <!-- Logo -->
            <a href="<?php echo e(route('home')); ?>" class="logo">
                <img src="<?php echo e(asset('/Logo/Green Plant Plan Logo.png')); ?>" alt="Green Planet Plan Logo" class="logo-image">
            </a>

            <!-- Desktop Navigation -->
            <div class="nav-menu">
                <ul class="nav-links">
                    <li><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a></li>

                    <li class="dropdown mega-dropdown">
                        <a href="javascript:void(0)">
                            About Us <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="mega-menu">
                            <div class="container">
                                <div class="mega-grid">
                                    <div class="mega-column">
                                        <h4><i class="fas fa-info-circle"></i>About Us</h4>
                                        <a href="<?php echo e(route('ourStory')); ?>"><i class="fas fa-book"></i>Our Story</a>
                                        <a href="<?php echo e(route('mission_vision')); ?>"><i class="fas fa-bullseye"></i>Mission & Vision</a>
                                        <a href="<?php echo e(route('ourTeam')); ?>"><i class="fas fa-users"></i>Our Team</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="dropdown mega-dropdown">
                        <a href="<?php echo e(route('work')); ?>" class="<?php echo e(request()->routeIs('work') ? 'active' : ''); ?>">
                            Our Work <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="mega-menu">
                            <div class="container">
                                <div class="mega-grid">
                                    <div class="mega-column">
                                        <h4><i class="fas fa-project-diagram"></i>Our Projects</h4>
                                        <a href="<?php echo e(route('work')); ?>#projects" class="work-anchor-link" data-section="projects"><i class="fas fa-list"></i>All Projects</a>
                                        <a href="<?php echo e(route('work')); ?>#projects" class="work-anchor-link" data-section="projects"><i class="fas fa-mountain"></i>Kilimanjaro Forest Renaissance</a>
                                        <a href="<?php echo e(route('work')); ?>#projects" class="work-anchor-link" data-section="projects"><i class="fas fa-shield-alt"></i>Lead-Free Futures</a>
                                        <a href="<?php echo e(route('work')); ?>#projects" class="work-anchor-link" data-section="projects"><i class="fas fa-fire"></i>Clean Cooking Initiative</a>
                                        <a href="<?php echo e(route('work')); ?>#projects" class="work-anchor-link" data-section="projects"><i class="fas fa-water"></i>Rivers of Renewal</a>
                                        <a href="<?php echo e(route('work')); ?>#projects" class="work-anchor-link" data-section="projects"><i class="fas fa-sun"></i>Solar Horizons</a>
                                        <a href="<?php echo e(route('work')); ?>#projects" class="work-anchor-link" data-section="projects"><i class="fas fa-fish"></i>Blue Horizons Initiative</a>
                                    </div>
                                    <div class="mega-column">
                                        <h4><i class="fas fa-bullhorn"></i>Campaigns</h4>
                                        <a href="<?php echo e(route('work')); ?>#campaigns" class="work-anchor-link" data-section="campaigns"><i class="fas fa-list"></i>All Campaigns</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns" class="work-anchor-link" data-section="campaigns"><i class="fas fa-hashtag"></i>#GreenKiliChallenge</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns" class="work-anchor-link" data-section="campaigns"><i class="fas fa-home"></i>Lead-Free Homes</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns" class="work-anchor-link" data-section="campaigns"><i class="fas fa-utensils"></i>Clean Cooking Revolution</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns" class="work-anchor-link" data-section="campaigns"><i class="fas fa-user-graduate"></i>Youth Climate Vanguard</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns" class="work-anchor-link" data-section="campaigns"><i class="fas fa-school"></i>EcoSchools Network</a>
                                    </div>
                                    <div class="mega-column">
                                        <h4><i class="fas fa-sitemap"></i>Thematic Areas</h4>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas" class="work-anchor-link" data-section="thematic-areas"><i class="fas fa-list"></i>All Thematic Areas</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas" class="work-anchor-link" data-section="thematic-areas"><i class="fas fa-cloud-sun"></i>Climate Resilience</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas" class="work-anchor-link" data-section="thematic-areas"><i class="fas fa-tree"></i>Ecosystem Restoration</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas" class="work-anchor-link" data-section="thematic-areas"><i class="fas fa-solar-panel"></i>Renewable Energy</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas" class="work-anchor-link" data-section="thematic-areas"><i class="fas fa-heartbeat"></i>Environmental Health</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas" class="work-anchor-link" data-section="thematic-areas"><i class="fas fa-hands-helping"></i>Youth & Women Engagement</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li><a href="<?php echo e(route('opportunities')); ?>" class="<?php echo e(request()->routeIs('opportunities') ? 'active' : ''); ?>">Opportunities</a></li>
                    <li><a href="<?php echo e(route('gallery')); ?>" class="<?php echo e(request()->routeIs('gallery') ? 'active' : ''); ?>">Gallery</a></li>
                </ul>
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-toggle" aria-label="Toggle mobile menu">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>

            <!-- Action Buttons -->
            <div class="nav-actions">
                <a href="<?php echo e(route('donate')); ?>" class="btn-donate">
                    <i class="fas fa-heart"></i> Donate
                </a>
                <a href="<?php echo e(route('contact')); ?>" class="btn-join">
                    <i class="fas fa-users"></i> Contact
                </a>
            </div>
        </div>
    </div>
</nav>

<!-- Mobile Navigation Menu -->
<div class="mobile-menu">
    <div class="mobile-menu-header">
        <a href="<?php echo e(route('home')); ?>" class="logo">
            <img src="<?php echo e(asset('/Logo/Green Plant Plan Logo.png')); ?>" alt="Green Planet Plan Logo" class="logo-image">
        </a>
        <button class="close-menu" aria-label="Close mobile menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="mobile-menu-content">
        <ul>
            <li><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a></li>
            <li class="dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">About Us <i class="fas fa-chevron-down"></i></a>
                <div class="mobile-submenu">
                    <a href="<?php echo e(route('ourStory')); ?>">Our Story</a>
                    <a href="<?php echo e(route('mission_vision')); ?>">Mission & Vision</a>
                    <a href="<?php echo e(route('ourTeam')); ?>">Our Team</a>
                </div>
            </li>
            <li class="dropdown">
                <a href="javascript:void(0)" class="mobile-dropdown-toggle">Our Work <i class="fas fa-chevron-down"></i></a>
                <div class="mobile-submenu">
                    <a href="<?php echo e(route('work')); ?>#projects" class="work-anchor-link mobile-work-link" data-section="projects">Projects</a>
                    <a href="<?php echo e(route('work')); ?>#campaigns" class="work-anchor-link mobile-work-link" data-section="campaigns">Campaigns</a>
                    <a href="<?php echo e(route('work')); ?>#thematic-areas" class="work-anchor-link mobile-work-link" data-section="thematic-areas">Thematic Areas</a>
                    <a href="<?php echo e(route('work')); ?>#women-youth" class="work-anchor-link mobile-work-link" data-section="women-youth">Women & Youth</a>
                </div>
            </li>
            <li><a href="<?php echo e(route('opportunities')); ?>" class="<?php echo e(request()->routeIs('opportunities') ? 'active' : ''); ?>">Opportunities</a></li>
            <li><a href="<?php echo e(route('gallery')); ?>" class="<?php echo e(request()->routeIs('gallery') ? 'active' : ''); ?>">Gallery</a></li>
        </ul>
    </div>

    <div class="mobile-menu-footer">
        <div class="mobile-actions">
            <a href="<?php echo e(route('donate')); ?>" class="btn-mobile-donate">
                <i class="fas fa-heart"></i> Donate Now
            </a>
            <a href="<?php echo e(route('contact')); ?>" class="btn-mobile-contact">
                <i class="fas fa-envelope"></i> Contact Us
            </a>
        </div>

        <div class="social-icons">
            <a href="https://www.facebook.com/profile.php?id=61582051835955" class="social-icon facebook" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                <i class="fab fa-facebook-f"></i>
            </a>
            <a href="https://x.com/GREENPLANPLANET?t=v46JABABAolYb726o_GxTw&s=08" class="social-icon twitter" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="https://www.instagram.com/green_planetplan?igsh=cW0zd3RucTZrb3c3&utm_source=qr" class="social-icon instagram" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.linkedin.com/in/green-planet-plan-6a529a38a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app" class="social-icon linkedin" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
            </a>
        </div>
    </div>
</div>

<script>
    // Navigation JavaScript - Completely Rebuilt
    (function() {
        'use strict';

        // Wait for DOM to be fully loaded
        document.addEventListener('DOMContentLoaded', function() {

            // ========== MOBILE MENU FUNCTIONALITY ==========
            const mobileToggle = document.querySelector('.mobile-toggle');
            const mobileMenu = document.querySelector('.mobile-menu');
            const closeMenu = document.querySelector('.close-menu');
            const mobileDropdowns = document.querySelectorAll('.mobile-dropdown-toggle');

            // Open mobile menu
            if (mobileToggle && mobileMenu) {
                mobileToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    mobileMenu.classList.add('active');
                    document.body.style.overflow = 'hidden';
                    this.classList.add('active');
                });

                // Close mobile menu
                if (closeMenu) {
                    closeMenu.addEventListener('click', function() {
                        closeMobileMenu();
                    });
                }

                // Close menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (mobileMenu.classList.contains('active') &&
                        !mobileMenu.contains(event.target) &&
                        !mobileToggle.contains(event.target)) {
                        closeMobileMenu();
                    }
                });
            }

            function closeMobileMenu() {
                if (mobileMenu) {
                    mobileMenu.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
                if (mobileToggle) {
                    mobileToggle.classList.remove('active');
                }
            }

            // ========== MOBILE DROPDOWN FUNCTIONALITY ==========
            if (mobileDropdowns.length > 0) {
                mobileDropdowns.forEach(dropdown => {
                    dropdown.addEventListener('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        const parent = this.parentElement;
                        const submenu = parent.querySelector('.mobile-submenu');
                        const icon = this.querySelector('i');
                        const isOpen = submenu && submenu.classList.contains('active');

                        // Close all other dropdowns
                        document.querySelectorAll('.mobile-submenu').forEach(sub => {
                            if (sub !== submenu) {
                                sub.classList.remove('active');
                            }
                        });
                        document.querySelectorAll('.mobile-dropdown-toggle i').forEach(i => {
                            if (i !== icon) {
                                i.classList.remove('fa-chevron-up');
                                i.classList.add('fa-chevron-down');
                            }
                        });

                        // Toggle current dropdown
                        if (submenu) {
                            if (isOpen) {
                                submenu.classList.remove('active');
                                if (icon) {
                                    icon.classList.remove('fa-chevron-up');
                                    icon.classList.add('fa-chevron-down');
                                }
                            } else {
                                submenu.classList.add('active');
                                if (icon) {
                                    icon.classList.remove('fa-chevron-down');
                                    icon.classList.add('fa-chevron-up');
                                }
                            }
                        }
                    });
                });
            }

            // ========== WORK PAGE ANCHOR LINK HANDLING ==========
            const workAnchorLinks = document.querySelectorAll('.work-anchor-link');

            workAnchorLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    const sectionId = this.getAttribute('data-section');

                    // Check if we're already on the work page
                    const isOnWorkPage = window.location.pathname.includes('/work') ||
                                       window.location.pathname.includes('/GPP/work');

                    if (isOnWorkPage && sectionId) {
                        // We're on work page - do smooth scroll
                        e.preventDefault();
                        const targetElement = document.getElementById(sectionId);

                        if (targetElement) {
                            // Close mobile menu if open
                            closeMobileMenu();

                            // Close mega menu
                            const megaMenus = document.querySelectorAll('.mega-menu');
                            megaMenus.forEach(menu => {
                                menu.style.opacity = '0';
                                menu.style.visibility = 'hidden';
                            });

                            // Smooth scroll with offset for navbar
                            setTimeout(() => {
                                const navbarHeight = document.querySelector('.navbar')?.offsetHeight || 70;
                                const workNavHeight = document.querySelector('.work-nav-section')?.offsetHeight || 0;
                                const totalOffset = navbarHeight + workNavHeight + 20;

                                const targetPosition = targetElement.offsetTop - totalOffset;

                                window.scrollTo({
                                    top: targetPosition,
                                    behavior: 'smooth'
                                });
                            }, 100);
                        }
                    } else {
                        // Not on work page - let it navigate normally
                        // The hash will be handled when the page loads
                        closeMobileMenu();
                    }
                });
            });

            // ========== HANDLE HASH ON PAGE LOAD ==========
            function handleHashOnLoad() {
                if (window.location.hash) {
                    const hash = window.location.hash.substring(1);
                    const targetElement = document.getElementById(hash);

                    if (targetElement) {
                        // Wait for page to fully load and render
                        setTimeout(() => {
                            const navbarHeight = document.querySelector('.navbar')?.offsetHeight || 70;
                            const workNavHeight = document.querySelector('.work-nav-section')?.offsetHeight || 0;
                            const totalOffset = navbarHeight + workNavHeight + 20;

                            const targetPosition = targetElement.offsetTop - totalOffset;

                            window.scrollTo({
                                top: targetPosition,
                                behavior: 'smooth'
                            });
                        }, 500);
                    }
                }
            }

            // Run hash handler on load
            handleHashOnLoad();

            // ========== NAVBAR SCROLL EFFECT ==========
            const navbar = document.querySelector('.navbar');

            function updateNavbarOnScroll() {
                if (window.scrollY > 50) {
                    navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                    navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.15)';
                } else {
                    navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                    navbar.style.boxShadow = '0 2px 8px rgba(0,0,0,0.1)';
                }
            }

            window.addEventListener('scroll', updateNavbarOnScroll);
            updateNavbarOnScroll(); // Initialize

            // ========== CLOSE MEGA MENU ON CLICK OUTSIDE ==========
            document.addEventListener('click', function(event) {
                const megaMenus = document.querySelectorAll('.mega-menu');
                const megaDropdowns = document.querySelectorAll('.mega-dropdown');

                let clickedInsideMega = false;
                megaDropdowns.forEach(dropdown => {
                    if (dropdown.contains(event.target)) {
                        clickedInsideMega = true;
                    }
                });

                if (!clickedInsideMega) {
                    megaMenus.forEach(menu => {
                        menu.style.opacity = '0';
                        menu.style.visibility = 'hidden';
                    });
                }
            });

            // ========== HANDLE WINDOW RESIZE ==========
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    // Close mobile menu on resize to desktop
                    if (window.innerWidth > 768 && mobileMenu && mobileMenu.classList.contains('active')) {
                        closeMobileMenu();
                    }
                }, 250);
            });

            // ========== PREVENT BODY SCROLL WHEN MOBILE MENU IS OPEN ==========
            if (mobileMenu) {
                mobileMenu.addEventListener('touchmove', function(e) {
                    e.stopPropagation();
                }, { passive: false });
            }

        });

    })();
</script>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/GreenPlanetPlan/resources/views/layouts/nav.blade.php ENDPATH**/ ?>