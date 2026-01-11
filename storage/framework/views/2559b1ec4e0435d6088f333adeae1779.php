<!-- Footer -->
<style>
    /* ===== FOOTER STYLES ONLY ===== */
    .footer {
        background: linear-gradient(135deg, #1B5E20, #2E8B57);
        color: #FFFFFF;
        margin-top: 80px;
        width: 100%;
        overflow: hidden;
    }

    .footer-main {
        padding: 80px 0;
        width: 100%;
        max-width: 100%;
    }

    .footer-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 40px;
        width: 100%;
    }

    .footer-col {
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
    }

    .footer-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .footer-logo-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        font-size: 20px;
        flex-shrink: 0;
    }

    .footer-logo-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
        flex-shrink: 0;
    }

    .footer-logo-text .green {
        color: #8BC34A;
        font-weight: 700;
        font-size: 14px;
        letter-spacing: 0.5px;
    }

    .footer-logo-text .planet {
        color: #FFFFFF;
        font-weight: 600;
        font-size: 18px;
        letter-spacing: 0.5px;
    }

    .footer-logo-text .plan {
        color: #E8F5E9;
        font-weight: 500;
        font-size: 12px;
        letter-spacing: 1px;
    }

    .footer-description {
        opacity: 0.8;
        margin-bottom: 20px;
        line-height: 1.6;
        word-wrap: break-word;
        max-width: 100%;
        font-family: 'Poppins', sans-serif;
    }

    .footer-social {
        display: flex;
        gap: 10px;
        margin-top: auto;
        flex-wrap: wrap;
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
    .social-icon.twitter { background: #000000; }
    .social-icon.instagram { background: #e4405f; }
    .social-icon.linkedin { background: #0077b5; }
    .social-icon.tiktok { background: #000000; }

    .social-icon:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .footer-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 20px;
        color: #8BC34A;
        word-wrap: break-word;
        max-width: 100%;
        font-family: 'Montserrat', sans-serif;
    }

    .footer-links {
        list-style: none;
        width: 100%;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 10px;
        width: 100%;
    }

    .footer-links a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        word-wrap: break-word;
        max-width: 100%;
        font-family: 'Poppins', sans-serif;
        font-weight: 400;
    }

    .footer-links a:hover {
        color: #FFFFFF;
        padding-left: 5px;
    }

    .footer-links a::before {
        content: '→';
        opacity: 0;
        transition: all 0.3s ease;
    }

    .footer-links a:hover::before {
        opacity: 1;
    }

    .footer-contact {
        list-style: none;
        width: 100%;
        padding: 0;
        margin: 0;
    }

    .footer-contact li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 15px;
        color: rgba(255, 255, 255, 0.8);
        word-wrap: break-word;
        max-width: 100%;
        font-family: 'Poppins', sans-serif;
    }

    .footer-contact i {
        color: #8BC34A;
        margin-top: 4px;
        flex-shrink: 0;
        font-size: 16px;
    }

    .footer-bottom {
        padding: 20px 0;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        width: 100%;
        overflow: hidden;
    }

    .footer-bottom-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        width: 100%;
    }

    .copyright {
        color: rgba(255, 255, 255, 0.6);
        font-size: 14px;
        word-wrap: break-word;
        max-width: 100%;
        font-family: 'Poppins', sans-serif;
    }

    .copyright a {
        color: rgba(255, 255, 255, 0.8);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .copyright a:hover {
        color: #FFFFFF;
        text-decoration: underline;
    }

    .footer-actions {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .btn-footer-donate,
    .btn-footer-contact {
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        word-wrap: break-word;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
    }

    .btn-footer-donate {
        background: rgba(255, 255, 255, 0.1);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .btn-footer-contact {
        background: #8BC34A;
        color: #FFFFFF;
        border: none;
    }

    .btn-footer-donate:hover,
    .btn-footer-contact:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.2);
    }

    .btn-footer-donate:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    .btn-footer-contact:hover {
        background: #7CB342;
    }

    /* ===== RESPONSIVE STYLES ===== */
    @media (max-width: 1024px) {
        .footer-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .footer-main {
            padding: 60px 0;
        }
    }

    @media (max-width: 768px) {
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }

        .footer-bottom-content {
            flex-direction: column;
            text-align: center;
            width: 100%;
        }

        .footer-actions {
            justify-content: center;
            width: 100%;
        }

        .footer-main {
            padding: 50px 0;
        }
    }

    @media (max-width: 480px) {
        .footer-actions {
            flex-direction: column;
            width: 100%;
        }

        .btn-footer-donate,
        .btn-footer-contact {
            width: 100%;
            justify-content: center;
            box-sizing: border-box;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            font-size: 16px;
        }

        .footer-main {
            padding: 40px 0;
        }
    }

    @media (max-width: 360px) {
        .footer-logo-text {
            display: none;
        }

        .footer-logo-icon {
            width: 36px;
            height: 36px;
            font-size: 18px;
        }

        .social-icon {
            width: 36px;
            height: 36px;
            font-size: 14px;
        }

        .footer-title {
            font-size: 1.1rem;
        }

        .footer-links a,
        .footer-contact li,
        .footer-description {
            font-size: 14px;
        }
    }
</style>

<footer class="footer">
    <!-- Main Footer -->
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- About Column -->
                <div class="footer-col about-col">
                    <div class="footer-logo">
                        <div class="footer-logo-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <div class="footer-logo-text">
                            <span class="green">GREEN PLANET</span>
                            <span class="planet">PLAN</span>
                            <span class="plan">FOR A SUSTAINABLE FUTURE</span>
                        </div>
                    </div>

                    <p class="footer-description">
                        Building a resilient, regenerative, healthy, and sustainable
                        future for Tanzania and beyond through community-centered action.
                    </p>

                    <div class="footer-social">
                        <a href="https://www.facebook.com/profile.php?id=61582051835955" class="social-icon facebook" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://x.com/GREENPLANPLANET?t=v46JABABAolYb726o_GxTw&s=08" class="social-icon twitter" target="_blank" rel="noopener noreferrer">
                            <i class="fa-brands fa-x-twitter"></i>
                        </a>
                        <a href="https://www.instagram.com/green_planetplan?igsh=cW0zd3RucTZrb3c3&utm_source=qr" class="social-icon instagram" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/green-planet-plan-6a529a38a?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app" class="social-icon linkedin" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="https://vm.tiktok.com/ZMH7VXbUJTvdd-xP0dI/" class="social-icon tiktok" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="footer-col links-col">
                    <h4 class="footer-title">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="<?php echo e(route('home')); ?>">Home</a></li>
                        <li><a href="<?php echo e(route('ourStory')); ?>">Our Story</a></li>
                        <li><a href="<?php echo e(route('mission_vision')); ?>">Our Story</a></li>
                        <li><a href="<?php echo e(route('ourTeam')); ?>">Our Team</a></li>
                        <li><a href="<?php echo e(route('work')); ?>">Our Work</a></li>
                        <li><a href="<?php echo e(route('opportunities')); ?>">Opportunities</a></li>
                        <li><a href="<?php echo e(route('contact')); ?>">Join Movement</a></li>
                        <li><a href="<?php echo e(route('donate')); ?>">Donate</a></li>
                    </ul>
                </div>

                <!-- Programs -->
                <div class="footer-col programs-col">
                    <h4 class="footer-title">Our Programs</h4>
                    <ul class="footer-links">
                        <li><a href="#">Climate Resilience</a></li>
                        <li><a href="#">Ecosystem Restoration</a></li>
                        <li><a href="#">Renewable Energy</a></li>
                        <li><a href="#">Youth Engagement</a></li>
                        <li><a href="#">Environmental Health</a></li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div class="footer-col contact-col">
                    <h4 class="footer-title">Contact Us</h4>
                    <ul class="footer-contact">
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Mlimani City, Dar es Salaam Region, Tanzania</span>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <span>info@greenplanetplan.or.tz</span>
                        </li>
                        <li>
                            <i class="fas fa-phone"></i>
                            <span>+255 677 462 771</span>
                        </li>
                        <li>
                            <i class="fas fa-clock"></i>
                            <span>Mon - Fri: 8:00 AM - 5:00 PM</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    &copy; <span id="currentYear"><?php echo e(date('Y')); ?></span> Green Planet Plan. All rights reserved.
                </div>

                <div class="footer-actions">
                    <a href="<?php echo e(route('donate')); ?>" class="btn-footer-donate">
                        <i class="fas fa-heart"></i> Donate Now
                    </a>
                    <a href="<?php echo e(route('contact')); ?>" class="btn-footer-contact">
                        <i class="fas fa-envelope"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
    // Footer JavaScript - Inline
    (function() {
        'use strict';

        document.addEventListener('DOMContentLoaded', function() {
            // Update copyright year dynamically
            const yearElement = document.getElementById('currentYear');
            if (yearElement) {
                yearElement.textContent = new Date().getFullYear();
            }

            // Add smooth scrolling to footer links
            const footerLinks = document.querySelectorAll('.footer-links a[href^="#"], .footer-actions a[href^="#"]');
            footerLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');

                    if (href !== '#' && href.startsWith('#')) {
                        e.preventDefault();
                        const target = document.querySelector(href);

                        if (target) {
                            window.scrollTo({
                                top: target.offsetTop - 80,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });

            // Add animation to social icons on hover
            const socialIcons = document.querySelectorAll('.social-icon');
            socialIcons.forEach(icon => {
                icon.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px) scale(1.1)';
                });

                icon.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                });
            });

            // Add animation to footer buttons
            const footerButtons = document.querySelectorAll('.btn-footer-donate, .btn-footer-contact');
            footerButtons.forEach(button => {
                button.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-3px)';
                });

                button.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Animate footer on scroll into view
            const footer = document.querySelector('.footer');
            if (footer) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('footer-visible');

                            // Animate columns sequentially
                            const columns = entry.target.querySelectorAll('.footer-col');
                            columns.forEach((col, index) => {
                                setTimeout(() => {
                                    col.style.opacity = '1';
                                    col.style.transform = 'translateY(0)';
                                }, index * 100);
                            });
                        }
                    });
                }, {
                    threshold: 0.1
                });

                observer.observe(footer);

                // Set initial states for animation
                const columns = footer.querySelectorAll('.footer-col');
                columns.forEach(col => {
                    col.style.opacity = '0';
                    col.style.transform = 'translateY(20px)';
                    col.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                });
            }
        });

        // Handle external links (open in new tab)
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a');
            if (link && link.href && (
                link.classList.contains('social-icon') ||
                link.getAttribute('target') === '_blank'
            )) {
                // External links are already handled by target="_blank"
                // We can add analytics or tracking here if needed
                console.log('External link clicked:', link.href);
            }
        });

        // Newsletter form handling (if added later)
        const newsletterForm = document.querySelector('.newsletter-form');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const email = this.querySelector('input[type="email"]').value;

                if (email && email.includes('@')) {
                    // Simulate form submission
                    this.querySelector('button').textContent = 'Subscribing...';
                    this.querySelector('button').disabled = true;

                    setTimeout(() => {
                        alert('Thank you for subscribing to our newsletter!');
                        this.reset();
                        this.querySelector('button').textContent = 'Subscribe';
                        this.querySelector('button').disabled = false;
                    }, 1500);
                }
            });
        }

        // Add current year to any element with class .current-year
        const currentYearElements = document.querySelectorAll('.current-year');
        currentYearElements.forEach(element => {
            element.textContent = new Date().getFullYear();
        });
    })();
</script>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/GreenPlanetPlan/resources/views/layouts/footer.blade.php ENDPATH**/ ?>