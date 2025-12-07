<nav class="navbar">
    <div class="container">
        <div class="nav-container">
            <!-- Logo - FIXED -->
            <a href="<?php echo e(route('home')); ?>" class="logo">
                <img src="<?php echo e(asset('/Logo/Green Plant Plan Logo.png')); ?>" alt="Green Planet Plan Logo" class="logo-image">

            </a>

            <!-- Desktop Navigation -->
            <div class="nav-menu">
                <ul class="nav-links">
                    <li><a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Home</a></li>

                    <li class="dropdown mega-dropdown">
                        <a href="#">
                            About Us <i class="fas fa-chevron-down"></i>
                        </a>
                        <div class="mega-menu">
                            <div class="container">
                                <div class="mega-grid">
                                    <div class="mega-column">
                                        <h4>About Us</h4>
                                         <a href="<?php echo e(route('ourStory')); ?>">Our Story</a>
                                        <a href="<?php echo e(route('mission_vision')); ?>">Mission & Vision</a>
                                        <a href="<?php echo e(route('ourTeam')); ?>">Our Team</a>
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
                                        <h4>Our Projects</h4>
                                        <a href="<?php echo e(route('work')); ?>#projects">All Projects</a>
                                        <a href="<?php echo e(route('work')); ?>#projects">Kilimanjaro Forest Renaissance</a>
                                        <a href="<?php echo e(route('work')); ?>#projects">Lead-Free Futures</a>
                                        <a href="<?php echo e(route('work')); ?>#projects">Clean Cooking Initiative</a>
                                        <a href="<?php echo e(route('work')); ?>#projects">Rivers of Renewal</a>
                                        <a href="<?php echo e(route('work')); ?>#projects">Solar Horizons</a>
                                        <a href="<?php echo e(route('work')); ?>#projects">Blue Horizons Initiative</a>
                                    </div>
                                    <div class="mega-column">
                                        <h4>Campaigns</h4>
                                        <a href="<?php echo e(route('work')); ?>#campaigns">All Campaigns</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns">#GreenKiliChallenge</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns">Lead-Free Homes</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns">Clean Cooking Revolution</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns">Youth Climate Vanguard</a>
                                        <a href="<?php echo e(route('work')); ?>#campaigns">EcoSchools Network</a>
                                    </div>
                                    <div class="mega-column">
                                        <h4>Thematic Areas</h4>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas">All Thematic Areas</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas">Climate Resilience</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas">Ecosystem Restoration</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas">Renewable Energy</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas">Environmental Health</a>
                                        <a href="<?php echo e(route('work')); ?>#thematic-areas">Youth & Women Engagement</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li><a href="<?php echo e(route('opportunities')); ?>" class="<?php echo e(request()->routeIs('opportunities') ? 'active' : ''); ?>">Opportunities</a></li>
                </ul>
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-toggle">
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
        <div class="logo">
            <a href="<?php echo e(route('home')); ?>" class="logo">
                <img src="<?php echo e(asset('/Logo/Green Plant Plan Logo.png')); ?>" alt="Green Planet Plan Logo" class="logo-image">

            </a>

        </div>
        <button class="close-menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="mobile-menu-content">
        <ul>
            <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
            <li class="mobile-dropdown">
                <a href="javascript:void(0)">About Us <i class="fas fa-chevron-down"></i></a>
                <div class="mobile-submenu">
                    <a href="<?php echo e(route('ourStory')); ?>">Our Story</a>
                    <a href="<?php echo e(route('mission_vision')); ?>">Mission & Vision</a>
                    <a href="<?php echo e(route('ourTeam')); ?>">Our Team</a>
                </div>
            </li>
            <li class="mobile-dropdown">
                <a href="<?php echo e(route('work')); ?>">Our Work <i class="fas fa-chevron-down"></i></a>
                <div class="mobile-submenu">
                    <a href="<?php echo e(route('work')); ?>#projects">Projects</a>
                    <a href="<?php echo e(route('work')); ?>#campaigns">Campaigns</a>
                    <a href="<?php echo e(route('work')); ?>#thematic-areas">Thematic Areas</a>
                    <a href="<?php echo e(route('work')); ?>#women-youth">Women & Youth</a>
                </div>
            </li>
            <li><a href="<?php echo e(route('opportunities')); ?>">Opportunities</a></li>
        </ul>
    </div>

    <div class="mobile-menu-footer">
        <div class="social-icons">
            <a href="#"><i class="fab fa-facebook"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin"></i></a>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    // Add JavaScript for smooth scrolling within the work page
    document.addEventListener('DOMContentLoaded', function() {
        // Handle work page anchor links
        const workLinks = document.querySelectorAll('a[href*="#projects"], a[href*="#campaigns"], a[href*="#thematic-areas"], a[href*="#women-youth"]');

        workLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                // Check if we're already on the work page
                if (window.location.pathname.includes('work')) {
                    // We're on the work page, handle smooth scroll
                    const targetId = this.getAttribute('href').split('#')[1];
                    const targetElement = document.getElementById(targetId);

                    if (targetElement) {
                        e.preventDefault();
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });

                        // Update navigation on work page if it exists
                        if (document.querySelector('.work-nav')) {
                            document.querySelectorAll('.nav-link').forEach(navLink => {
                                navLink.classList.remove('active');
                                if (navLink.getAttribute('href') === `#${targetId}`) {
                                    navLink.classList.add('active');
                                }
                            });
                        }
                    }
                } else {
                    // We're not on the work page, let the link navigate normally
                    // The route will take us to the work page with the hash
                    // The work page JavaScript will handle the scroll on load
                }
            });
        });

        // Close mega menu after clicking a link (for desktop)
        const megaMenuLinks = document.querySelectorAll('.mega-menu a');
        megaMenuLinks.forEach(link => {
            link.addEventListener('click', function() {
                const megaMenu = document.querySelector('.mega-menu');
                if (megaMenu) {
                    megaMenu.style.display = 'none';
                }
            });
        });

        // Mobile menu handling
        const mobileToggle = document.querySelector('.mobile-toggle');
        const mobileMenu = document.querySelector('.mobile-menu');
        const closeMenu = document.querySelector('.close-menu');
        const mobileDropdowns = document.querySelectorAll('.mobile-dropdown > a');

        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', function() {
                mobileMenu.classList.add('active');
                document.body.style.overflow = 'hidden';
            });

            closeMenu.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = 'auto';
            });

            // Handle mobile dropdowns
            mobileDropdowns.forEach(dropdown => {
                dropdown.addEventListener('click', function(e) {
                    e.preventDefault();
                    const parent = this.parentElement;
                    const submenu = parent.querySelector('.mobile-submenu');

                    // Close other open dropdowns
                    document.querySelectorAll('.mobile-dropdown').forEach(item => {
                        if (item !== parent) {
                            item.classList.remove('active');
                        }
                    });

                    // Toggle current dropdown
                    parent.classList.toggle('active');

                    // Toggle submenu display
                    if (submenu) {
                        if (parent.classList.contains('active')) {
                            submenu.style.maxHeight = submenu.scrollHeight + 'px';
                            submenu.style.opacity = '1';
                        } else {
                            submenu.style.maxHeight = '0';
                            submenu.style.opacity = '0';
                        }
                    }
                });
            });
        }
    });

    // Handle hash in URL when landing on work page
    window.addEventListener('load', function() {
        if (window.location.hash && window.location.pathname.includes('work')) {
            const targetId = window.location.hash.substring(1);
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                // Small delay to ensure page is fully loaded
                setTimeout(() => {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });

                    // Update navigation on work page
                    if (document.querySelector('.work-nav')) {
                        document.querySelectorAll('.nav-link').forEach(navLink => {
                            navLink.classList.remove('active');
                            if (navLink.getAttribute('href') === `#${targetId}`) {
                                navLink.classList.add('active');
                            }
                        });
                    }
                }, 300);
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>

<style>
    /* Logo Image Styles - ADD THIS */
    .logo-image {
        height: 100px;
        width: auto;
        max-width: 120px;
        object-fit: contain;
        flex-shrink: 0;
    }

    /* Update logo container */
    .logo {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        flex-shrink: 0;
        min-width: 0;
    }

    /* Logo text adjustments */
    .logo-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
        min-width: 0;
    }

    .logo-text .green {
        color: var(--primary-green);
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .logo-text .planet {
        color: var(--dark-green);
        font-weight: 600;
        font-size: 18px;
        letter-spacing: 0.5px;
    }

    .logo-text .plan {
        color: var(--forest-green);
        font-weight: 500;
        font-size: 12px;
        letter-spacing: 1px;
    }

    /* Update nav container to better handle space */
    .nav-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        width: 100%;
    }

    /* Logo section - takes only needed space */
    .logo-section {
        flex: 0 0 auto;
        min-width: 0;
    }

    /* Navigation menu - takes available space */
    .nav-menu {
        flex: 1;
        min-width: 0;
        margin: 0 20px;
    }

    /* Action buttons - fixed width */
    .nav-actions {
        flex: 0 0 auto;
        display: flex;
        gap: 12px;
    }

    /* Update dropdown styles for better visibility */
    .mega-menu {
        display: none;
        position: absolute;
        left: 0;
        right: 0;
        background: white;
        padding: 40px 0;
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        z-index: 2000;
        border-top: 3px solid #2E7D32;
    }


    .mega-dropdown:hover .mega-menu {
        display: block;
    }

    .mega-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 40px;
    }

    .mega-column h4 {
        color: #1B5E20;
        font-size: 1.1rem;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #E8F5E9;
    }

    .mega-column a {
        display: block;
        color: #424242;
        text-decoration: none;
        padding: 8px 0;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
        padding-left: 10px;
    }

    .mega-column a:hover {
        color: #2E7D32;
        border-left-color: #2E7D32;
        padding-left: 15px;
        background: #F8F9FA;
    }

    .mega-column a:first-of-type {
        color: #2E7D32;
        font-weight: 600;
        margin-bottom: 10px;
        border-left-color: #4CAF50;
    }

    /* Mobile menu updates */
    .mobile-menu {
        position: fixed;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100vh;
        background: white;
        z-index: 1100;
        transition: left 0.3s ease;
        overflow-y: auto;
    }

    .mobile-menu.active {
        left: 0;
    }

    .mobile-menu-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background: #2E7D32;
        color: white;
    }

    .mobile-menu-content {
        padding: 20px;
    }

    .mobile-menu-content ul {
        list-style: none;
    }

    .mobile-menu-content li {
        margin-bottom: 10px;
    }

    .mobile-menu-content li a {
        display: block;
        padding: 15px;
        color: #424242;
        text-decoration: none;
        border-bottom: 1px solid #eee;
        font-weight: 600;
    }

    .mobile-submenu {
        max-height: 0;
        opacity: 0;
        overflow: hidden;
        transition: all 0.3s ease;
        padding-left: 20px;
    }

    .mobile-dropdown.active .mobile-submenu {
        max-height: 500px;
        opacity: 1;
    }

    .mobile-submenu a {
        font-size: 0.9rem;
        font-weight: 400 !important;
        padding-left: 30px !important;
    }

    .mobile-dropdown > a {
        display: flex !important;
        justify-content: space-between;
        align-items: center;
    }

    .mobile-dropdown > a i {
        transition: transform 0.3s ease;
    }

    .mobile-dropdown.active > a i {
        transform: rotate(180deg);
    }

    .mobile-menu-footer {
        padding: 20px;
        text-align: center;
        border-top: 1px solid #eee;
    }

    .social-icons {
        display: flex;
        justify-content: center;
        gap: 20px;
    }

    .social-icons a {
        color: #2E7D32;
        font-size: 1.5rem;
        transition: color 0.3s ease;
    }

    .social-icons a:hover {
        color: #4CAF50;
    }

    /* Responsive adjustments */
    @media (max-width: 1024px) {
        .logo-image {
            max-width: 100px;
            height: 100px;
        }

        .logo-text .planet {
            font-size: 16px;
        }

        .logo-text .green {
            font-size: 12px;
        }

        .logo-text .plan {
            font-size: 10px;
        }
    }

    @media (max-width: 768px) {
        .logo-image {
            max-width: 100px;
            height: 100px;
        }

        .logo-text {
            display: none; /* Hide text on mobile if needed */
        }

        .nav-actions {
            display: none !important; /* Hide on mobile, show in mobile menu */
        }
    }

    @media (max-width: 480px) {
        .logo-image {
            max-width: 100px;
            height: 100px;
        }

        .logo-text {
            display: none;
        }
    }
</style>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/GreenPlanetPlan/resources/views/layouts/nav.blade.php ENDPATH**/ ?>