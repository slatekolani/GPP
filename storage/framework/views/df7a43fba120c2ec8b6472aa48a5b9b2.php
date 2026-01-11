<?php $__env->startSection('title', 'Gallery - Green Planet Plan'); ?>

<?php $__env->startSection('content'); ?>

<!-- Hero Section -->
<section class="gallery-hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content" data-aos="fade-up">
            <span class="hero-tag">
                <i class="fas fa-images"></i> Our Gallery
            </span>
            <h1 class="hero-title">Capturing Moments of Change</h1>
            <p class="hero-description">
                Witness our journey through images - from community engagement to environmental conservation, every photo tells a story of hope, action, and transformation.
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

<!-- Gallery Filter Section -->
<section class="gallery-section">
    <div class="container">
        <div class="filter-section" data-aos="fade-up">
            <h2 class="filter-title">Filter by Category</h2>
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">
                    <i class="fas fa-th"></i> All Photos
                </button>
                <button class="filter-btn" data-filter="projects">
                    <i class="fas fa-project-diagram"></i> Projects
                </button>
                <button class="filter-btn" data-filter="community">
                    <i class="fas fa-users"></i> Community
                </button>
                <button class="filter-btn" data-filter="youth">
                    <i class="fas fa-child"></i> Youth
                </button>
                <button class="filter-btn" data-filter="education">
                    <i class="fas fa-graduation-cap"></i> Education
                </button>
                <button class="filter-btn" data-filter="team">
                    <i class="fas fa-user-friends"></i> Team
                </button>
            </div>
        </div>

        <!-- Gallery Grid -->
        <div class="gallery-grid">
            <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="gallery-item" data-category="<?php echo e($image['category']); ?>" data-aos="fade-up" data-aos-delay="<?php echo e(($index % 6) * 100); ?>">
                <div class="gallery-image-wrapper">
                    <img src="<?php echo e(asset($image['path'])); ?>" alt="<?php echo e($image['title']); ?>" class="gallery-image" loading="lazy">
                    <div class="gallery-overlay">
                        <div class="gallery-content">
                            <span class="gallery-category"><?php echo e(ucfirst($image['category'])); ?></span>
                            <h3 class="gallery-title"><?php echo e($image['title']); ?></h3>
                            <p class="gallery-description"><?php echo e($image['description']); ?></p>
                            <button class="view-btn" data-index="<?php echo e($index); ?>">
                                <i class="fas fa-search-plus"></i> View Full
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- No Results Message -->
        <div class="no-results" style="display: none;">
            <i class="fas fa-images"></i>
            <h3>No images found</h3>
            <p>Try selecting a different category</p>
        </div>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="lightbox" id="lightbox">
    <button class="lightbox-close" aria-label="Close lightbox">
        <i class="fas fa-times"></i>
    </button>
    <button class="lightbox-prev" aria-label="Previous image">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="lightbox-next" aria-label="Next image">
        <i class="fas fa-chevron-right"></i>
    </button>
    <div class="lightbox-content">
        <img src="" alt="" class="lightbox-image">
        <div class="lightbox-info">
            <span class="lightbox-category"></span>
            <h3 class="lightbox-title"></h3>
            <p class="lightbox-description"></p>
            <div class="lightbox-counter">
                <span class="current-image">1</span> / <span class="total-images"><?php echo e(count($images)); ?></span>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action -->
<section class="gallery-cta">
    <div class="container">
        <div class="cta-content" data-aos="zoom-in">
            <h2>Be Part of Our Story</h2>
            <p>Join us in creating more moments worth capturing. Together, we can make a lasting impact on Tanzania's environment and communities.</p>
            <div class="cta-buttons">
                <a href="<?php echo e(route('donate')); ?>" class="btn-cta primary">
                    <i class="fas fa-heart"></i> Support Our Work
                </a>
                <a href="<?php echo e(route('contact')); ?>" class="btn-cta secondary">
                    <i class="fas fa-envelope"></i> Get Involved
                </a>
            </div>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('styles'); ?>
<link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
<style>
    /* Gallery Hero Section */
    .gallery-hero {
        position: relative;
        height: 70vh;
        min-height: 600px;
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                    url('/images/5Z7D2651.jpg');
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
        line-height: 1.6;
        color: #E8F5E9;
    }

    .scroll-indicator {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        text-align: center;
        color: white;
        opacity: 0.8;
    }

    .mouse {
        width: 30px;
        height: 50px;
        border: 2px solid white;
        border-radius: 20px;
        position: relative;
        margin: 0 auto 10px;
    }

    .wheel {
        width: 4px;
        height: 10px;
        background: white;
        border-radius: 2px;
        position: absolute;
        top: 10px;
        left: 50%;
        transform: translateX(-50%);
        animation: scroll 2s infinite;
    }

    @keyframes scroll {
        0% { top: 10px; opacity: 1; }
        100% { top: 30px; opacity: 0; }
    }

    /* Gallery Section */
    .gallery-section {
        padding: 80px 0;
        background: #F5F5F5;
    }

    /* Filter Section */
    .filter-section {
        text-align: center;
        margin-bottom: 60px;
    }

    .filter-title {
        font-size: 2rem;
        color: #1B5E20;
        margin-bottom: 30px;
        font-weight: 700;
    }

    .filter-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 12px 24px;
        background: white;
        border: 2px solid #E0E0E0;
        border-radius: 50px;
        color: #424242;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        font-family: 'Poppins', sans-serif;
    }

    .filter-btn:hover {
        border-color: #4CAF50;
        color: #2E7D32;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .filter-btn.active {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 20px rgba(46, 125, 50, 0.3);
    }

    /* Gallery Grid */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 30px;
        margin-bottom: 40px;
    }

    .gallery-item {
        position: relative;
        border-radius: 20px;
        overflow: hidden;
        background: white;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        transition: all 0.4s ease;
    }

    .gallery-item.hidden {
        display: none;
    }

    .gallery-item:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 50px rgba(0,0,0,0.2);
    }

    .gallery-image-wrapper {
        position: relative;
        width: 100%;
        padding-bottom: 75%; /* 4:3 Aspect Ratio */
        overflow: hidden;
    }

    .gallery-image {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .gallery-item:hover .gallery-image {
        transform: scale(1.1);
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.85), transparent);
        opacity: 0;
        transition: opacity 0.4s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px;
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-content {
        text-align: center;
        color: white;
        transform: translateY(20px);
        transition: transform 0.4s ease;
    }

    .gallery-item:hover .gallery-content {
        transform: translateY(0);
    }

    .gallery-category {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .gallery-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 10px;
        line-height: 1.2;
    }

    .gallery-description {
        font-size: 0.95rem;
        opacity: 0.9;
        margin-bottom: 20px;
        line-height: 1.5;
    }

    .view-btn {
        background: white;
        color: #2E7D32;
        border: none;
        padding: 12px 24px;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .view-btn:hover {
        background: #8BC34A;
        color: white;
        transform: scale(1.05);
    }

    /* No Results */
    .no-results {
        text-align: center;
        padding: 60px 20px;
        color: #666;
    }

    .no-results i {
        font-size: 4rem;
        color: #BDBDBD;
        margin-bottom: 20px;
    }

    .no-results h3 {
        font-size: 1.5rem;
        margin-bottom: 10px;
        color: #424242;
    }

    /* Lightbox */
    .lightbox {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.95);
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(10px);
        animation: fadeIn 0.3s ease;
    }

    .lightbox.active {
        display: flex;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .lightbox-content {
        position: relative;
        max-width: 90%;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        animation: scaleIn 0.3s ease;
    }

    @keyframes scaleIn {
        from { transform: scale(0.9); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    .lightbox-image {
        max-width: 100%;
        max-height: 70vh;
        border-radius: 12px;
        box-shadow: 0 20px 60px rgba(0,0,0,0.5);
    }

    .lightbox-info {
        background: white;
        padding: 30px;
        border-radius: 12px;
        margin-top: 20px;
        max-width: 600px;
        text-align: center;
    }

    .lightbox-category {
        display: inline-block;
        background: #E8F5E9;
        color: #2E7D32;
        padding: 6px 16px;
        border-radius: 50px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 12px;
    }

    .lightbox-title {
        font-size: 1.8rem;
        color: #1B5E20;
        margin-bottom: 10px;
        font-weight: 700;
    }

    .lightbox-description {
        font-size: 1rem;
        color: #666;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .lightbox-counter {
        font-size: 0.9rem;
        color: #888;
        font-weight: 600;
    }

    .lightbox-close,
    .lightbox-prev,
    .lightbox-next {
        position: absolute;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        border: none;
        color: white;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .lightbox-close {
        top: 30px;
        right: 30px;
    }

    .lightbox-prev {
        left: 30px;
        top: 50%;
        transform: translateY(-50%);
    }

    .lightbox-next {
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
    }

    .lightbox-close:hover,
    .lightbox-prev:hover,
    .lightbox-next:hover {
        background: rgba(255, 255, 255, 0.4);
        transform: translateY(-50%) scale(1.1);
    }

    .lightbox-close:hover {
        transform: scale(1.1) rotate(90deg);
    }

    /* Gallery CTA */
    .gallery-cta {
        padding: 100px 0;
        background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                    url('/images/Planting tree.jpg');
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        color: white;
    }

    .cta-content {
        text-align: center;
        max-width: 800px;
        margin: 0 auto;
    }

    .cta-content h2 {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 900;
        margin-bottom: 20px;
    }

    .cta-content p {
        font-size: clamp(1rem, 2vw, 1.2rem);
        margin-bottom: 40px;
        opacity: 0.95;
        line-height: 1.6;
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
        gap: 10px;
        padding: 16px 32px;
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

    .btn-cta:hover {
        transform: translateY(-5px);
    }

    .btn-cta.primary:hover {
        box-shadow: 0 15px 40px rgba(139, 195, 74, 0.5);
    }

    .btn-cta.secondary:hover {
        box-shadow: 0 15px 40px rgba(255, 255, 255, 0.4);
    }

    /* Responsive Design */
    @media (max-width: 1024px) {
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
    }

    @media (max-width: 768px) {
        .gallery-hero {
            height: 60vh;
            min-height: 500px;
            background-attachment: scroll;
        }

        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .filter-buttons {
            gap: 10px;
        }

        .filter-btn {
            padding: 10px 18px;
            font-size: 0.9rem;
        }

        .lightbox-prev,
        .lightbox-next {
            width: 40px;
            height: 40px;
        }

        .lightbox-prev {
            left: 10px;
        }

        .lightbox-next {
            right: 10px;
        }

        .lightbox-close {
            top: 10px;
            right: 10px;
        }

        .gallery-cta {
            background-attachment: scroll;
        }

        .cta-buttons {
            flex-direction: column;
        }

        .btn-cta {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .gallery-grid {
            grid-template-columns: 1fr;
        }

        .filter-btn {
            padding: 8px 16px;
            font-size: 0.85rem;
        }

        .gallery-title {
            font-size: 1.2rem;
        }

        .lightbox-info {
            padding: 20px;
        }

        .lightbox-title {
            font-size: 1.3rem;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });

    // Gallery images data
    const galleryImages = <?php echo json_encode($images, 15, 512) ?>;

    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item');
    const noResults = document.querySelector('.no-results');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');

            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');

            // Filter items
            let visibleCount = 0;
            galleryItems.forEach(item => {
                const category = item.getAttribute('data-category');

                if (filter === 'all' || category === filter) {
                    item.classList.remove('hidden');
                    visibleCount++;
                } else {
                    item.classList.add('hidden');
                }
            });

            // Show/hide no results message
            if (visibleCount === 0) {
                noResults.style.display = 'block';
            } else {
                noResults.style.display = 'none';
            }
        });
    });

    // Lightbox functionality
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.querySelector('.lightbox-image');
    const lightboxCategory = document.querySelector('.lightbox-category');
    const lightboxTitle = document.querySelector('.lightbox-title');
    const lightboxDescription = document.querySelector('.lightbox-description');
    const currentImageSpan = document.querySelector('.current-image');
    const closeBtn = document.querySelector('.lightbox-close');
    const prevBtn = document.querySelector('.lightbox-prev');
    const nextBtn = document.querySelector('.lightbox-next');

    let currentIndex = 0;

    // Open lightbox
    document.querySelectorAll('.view-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentIndex = parseInt(this.getAttribute('data-index'));
            showLightbox(currentIndex);
        });
    });

    function showLightbox(index) {
        const image = galleryImages[index];
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';

        lightboxImage.src = image.path;
        lightboxImage.alt = image.title;
        lightboxCategory.textContent = image.category.charAt(0).toUpperCase() + image.category.slice(1);
        lightboxTitle.textContent = image.title;
        lightboxDescription.textContent = image.description;
        currentImageSpan.textContent = index + 1;
    }

    // Close lightbox
    closeBtn.addEventListener('click', closeLightbox);
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) {
            closeLightbox();
        }
    });

    function closeLightbox() {
        lightbox.classList.remove('active');
        document.body.style.overflow = 'auto';
    }

    // Navigation
    prevBtn.addEventListener('click', function() {
        currentIndex = (currentIndex - 1 + galleryImages.length) % galleryImages.length;
        showLightbox(currentIndex);
    });

    nextBtn.addEventListener('click', function() {
        currentIndex = (currentIndex + 1) % galleryImages.length;
        showLightbox(currentIndex);
    });

    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (!lightbox.classList.contains('active')) return;

        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            prevBtn.click();
        } else if (e.key === 'ArrowRight') {
            nextBtn.click();
        }
    });

    // Lazy loading images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });

        document.querySelectorAll('.gallery-image').forEach(img => {
            imageObserver.observe(img);
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('welcome', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/GreenPlanetPlan/resources/views/Pages/gallery.blade.php ENDPATH**/ ?>