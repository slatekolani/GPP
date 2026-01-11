<!-- Preloader -->
<style>
    /* ===== PRELOADER STYLES ONLY ===== */
    .preloader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #1B5E20, #2E7D32);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: opacity 0.5s ease, visibility 0.5s ease;
    }

    .preloader-content {
        text-align: center;
        color: #FFFFFF;
    }

    .gpp-logo {
        width: 120px;
        height: 120px;
        margin: 0 auto 40px;
        position: relative;
        animation: preloaderFloat 3s ease-in-out infinite;
    }

    .leaf {
        position: absolute;
        width: 40px;
        height: 40px;
        background: #8BC34A;
        border-radius: 50% 0;
        transform-origin: center;
    }

    .leaf-1 {
        top: 10px;
        left: 40px;
        animation: preloaderLeafSpin 2s linear infinite;
    }

    .leaf-2 {
        top: 40px;
        left: 10px;
        animation: preloaderLeafSpin 2s linear infinite 0.66s;
    }

    .leaf-3 {
        top: 40px;
        left: 70px;
        animation: preloaderLeafSpin 2s linear infinite 1.33s;
    }

    .circle {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 60px;
        height: 60px;
        border: 4px solid #FFFFFF;
        border-radius: 50%;
        animation: preloaderPulse 2s ease-in-out infinite;
    }

    .loading-bar {
        width: 100%;
        max-width: 300px;
        height: 4px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 2px;
        margin: 20px auto;
        overflow: hidden;
    }

    .progress {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, #8BC34A, #FFC107);
        animation: preloaderLoading 2.5s ease-in-out forwards;
    }

    .loading-text {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
        font-size: 18px;
        font-weight: 500;
        margin-top: 20px;
        font-family: 'Poppins', sans-serif;
    }

    .dot {
        opacity: 0;
        animation: preloaderDots 1.5s infinite;
    }

    .dot-1 { animation-delay: 0s; }
    .dot-2 { animation-delay: 0.5s; }
    .dot-3 { animation-delay: 1s; }

    @keyframes preloaderFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    @keyframes preloaderLeafSpin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes preloaderPulse {
        0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
        50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.8; }
    }

    @keyframes preloaderLoading {
        0% { width: 0%; }
        100% { width: 100%; }
    }

    @keyframes preloaderDots {
        0%, 100% { opacity: 0; }
        50% { opacity: 1; }
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .gpp-logo {
            width: 100px;
            height: 100px;
            margin: 0 auto 30px;
        }

        .leaf {
            width: 30px;
            height: 30px;
        }

        .leaf-1 {
            top: 10px;
            left: 35px;
        }

        .leaf-2 {
            top: 35px;
            left: 10px;
        }

        .leaf-3 {
            top: 35px;
            left: 60px;
        }

        .circle {
            width: 50px;
            height: 50px;
            border-width: 3px;
        }

        .loading-text {
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        .gpp-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 25px;
        }

        .leaf {
            width: 25px;
            height: 25px;
        }

        .leaf-1 {
            top: 8px;
            left: 28px;
        }

        .leaf-2 {
            top: 28px;
            left: 8px;
        }

        .leaf-3 {
            top: 28px;
            left: 48px;
        }

        .circle {
            width: 40px;
            height: 40px;
            border-width: 2.5px;
        }

        .loading-text {
            font-size: 14px;
        }
    }
</style>

<div class="preloader">
    <div class="preloader-content">
        <div class="gpp-logo">
            <div class="leaf leaf-1"></div>
            <div class="leaf leaf-2"></div>
            <div class="leaf leaf-3"></div>
            <div class="circle"></div>
        </div>
        <div class="loading-bar">
            <div class="progress"></div>
        </div>
        <div class="loading-text">
            <span class="text">Loading Green Planet Plan</span>
            <div class="dots">
                <span class="dot dot-1">.</span>
                <span class="dot dot-2">.</span>
                <span class="dot dot-3">.</span>
            </div>
        </div>
    </div>
</div>

<script>
    // Preloader Logic - Inline
    (function() {
        'use strict';

        document.addEventListener('DOMContentLoaded', function() {
            const preloader = document.querySelector('.preloader');
            const progressBar = document.querySelector('.progress');
            const dots = document.querySelectorAll('.dot');

            // Ensure body doesn't scroll during preloader
            document.body.style.overflow = 'hidden';

            // Simulate loading progress
            let width = 0;
            const interval = setInterval(() => {
                if (width >= 100) {
                    clearInterval(interval);

                    // Animate dots out
                    dots.forEach(dot => {
                        dot.style.animation = 'none';
                        dot.style.opacity = '0';
                    });

                    // Hide preloader
                    setTimeout(() => {
                        if (preloader) {
                            preloader.style.opacity = '0';
                            preloader.style.visibility = 'hidden';

                            setTimeout(() => {
                                document.body.style.overflow = 'auto';

                                // Dispatch event for other scripts
                                window.dispatchEvent(new Event('preloaderComplete'));
                            }, 500);
                        }
                    }, 300);
                } else {
                    // Random progress increments for natural feel
                    width += Math.random() * 15 + 5;
                    if (progressBar) {
                        progressBar.style.width = Math.min(width, 100) + '%';
                    }

                    // Update dots animation speed
                    if (width > 70 && dots.length > 0) {
                        dots.forEach(dot => {
                            dot.style.animationDuration = '0.8s';
                        });
                    }
                }
            }, 150);

            // Emergency timeout (in case something goes wrong)
            setTimeout(() => {
                clearInterval(interval);
                if (progressBar) {
                    progressBar.style.width = '100%';
                }
                setTimeout(() => {
                    if (preloader) {
                        preloader.style.display = 'none';
                        document.body.style.overflow = 'auto';
                        window.dispatchEvent(new Event('preloaderComplete'));
                    }
                }, 1000);
            }, 5000);
        });

        // Handle page visibility changes
        document.addEventListener('visibilitychange', function() {
            const leaves = document.querySelectorAll('.leaf');
            const circle = document.querySelector('.circle');
            const progress = document.querySelector('.progress');
            const dots = document.querySelectorAll('.dot');

            if (document.hidden) {
                // Pause animations when tab is hidden
                [].forEach.call(leaves, function(el) {
                    el.style.animationPlayState = 'paused';
                });
                if (circle) circle.style.animationPlayState = 'paused';
                if (progress) progress.style.animationPlayState = 'paused';
                [].forEach.call(dots, function(el) {
                    el.style.animationPlayState = 'paused';
                });
            } else {
                // Resume animations when tab is visible
                [].forEach.call(leaves, function(el) {
                    el.style.animationPlayState = 'running';
                });
                if (circle) circle.style.animationPlayState = 'running';
                if (progress) progress.style.animationPlayState = 'running';
                [].forEach.call(dots, function(el) {
                    el.style.animationPlayState = 'running';
                });
            }
        });

        // Error handling
        window.addEventListener('error', function(e) {
            console.error('Preloader error:', e);
            // If there's an error, hide preloader after 2 seconds
            setTimeout(() => {
                const preloader = document.querySelector('.preloader');
                if (preloader) {
                    preloader.style.display = 'none';
                    document.body.style.overflow = 'auto';
                    window.dispatchEvent(new Event('preloaderComplete'));
                }
            }, 2000);
        });
    })();
</script>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/GreenPlanetPlan/resources/views/partials/preloader.blade.php ENDPATH**/ ?>