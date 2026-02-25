document.addEventListener('DOMContentLoaded', function() {
    // Preloader
    const preloader = document.querySelector('.preloader');
    if (preloader) {
        setTimeout(() => {
            preloader.classList.add('hidden');
        }, 2000);
    }

    // Custom Cursor
    const cursor = document.querySelector('.custom-cursor');
    const cursorFollower = document.querySelector('.custom-cursor-follower');
    
    if (cursor && cursorFollower) {
        document.addEventListener('mousemove', (e) => {
            cursor.style.left = e.clientX + 'px';
            cursor.style.top = e.clientY + 'px';
            
            cursorFollower.style.left = e.clientX + 'px';
            cursorFollower.style.top = e.clientY + 'px';
        });

        // Hover effect on clickable elements
        document.querySelectorAll('a, button, .puzzle-item, .masonry-item').forEach(el => {
            el.addEventListener('mouseenter', () => {
                cursor.style.width = '12px';
                cursor.style.height = '12px';
                cursorFollower.style.width = '60px';
                cursorFollower.style.height = '60px';
            });
            
            el.addEventListener('mouseleave', () => {
                cursor.style.width = '8px';
                cursor.style.height = '8px';
                cursorFollower.style.width = '40px';
                cursorFollower.style.height = '40px';
            });
        });
    }

    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Mobile menu toggle
    const navToggle = document.querySelector('.nav-toggle');
    const navMenu = document.querySelector('.nav-menu');
    
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }

    // Scroll animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                
                // Animate stats numbers
                if (entry.target.classList.contains('stat-item')) {
                    animateNumber(entry.target);
                }
            }
        });
    }, observerOptions);

    // Observe elements
    document.querySelectorAll('.section-title, .puzzle-item, .stat-item, .masonry-item, .timeline-item').forEach(el => {
        observer.observe(el);
    });

    // Animate numbers
    function animateNumber(statItem) {
        const numberEl = statItem.querySelector('.stat-number');
        const target = parseInt(statItem.dataset.count);
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                numberEl.textContent = target;
                clearInterval(timer);
            } else {
                numberEl.textContent = Math.floor(current);
            }
        }, 30);
    }

    // Parallax effect on hero
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const heroContent = document.querySelector('.hero-content');
        if (heroContent) {
            heroContent.style.transform = `translate(-50%, calc(-50% + ${scrolled * 0.3}px))`;
        }
    });

    // Puzzle grid 3D tilt effect
    document.querySelectorAll('.puzzle-item').forEach(item => {
        item.addEventListener('mousemove', (e) => {
            const rect = item.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const angleX = (y - centerY) / 20;
            const angleY = (centerX - x) / 20;
            
            const image = item.querySelector('.puzzle-image');
            if (image) {
                image.style.transform = `scale(1.1) rotateX(${angleX}deg) rotateY(${angleY}deg)`;
            }
        });
        
        item.addEventListener('mouseleave', () => {
            const image = item.querySelector('.puzzle-image');
            if (image) {
                image.style.transform = '';
            }
        });
    });

    // Gallery filters
    const filterBtns = document.querySelectorAll('.filter-btn');
    const masonryItems = document.querySelectorAll('.masonry-item');
    
    if (filterBtns.length) {
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Update active button
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                // Filter items
                const filter = btn.dataset.filter;
                masonryItems.forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.style.display = 'block';
                        setTimeout(() => {
                            item.classList.add('visible');
                        }, 50);
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('visible');
                    }
                });
            });
        });
    }

    // Lightbox functionality
    const lightbox = document.querySelector('.lightbox');
    const lightboxImage = document.querySelector('.lightbox-image');
    const lightboxTitle = document.querySelector('.lightbox-title');
    const lightboxDesc = document.querySelector('.lightbox-description');
    const lightboxClose = document.querySelector('.lightbox-close');
    const lightboxPrev = document.querySelector('.lightbox-nav.prev');
    const lightboxNext = document.querySelector('.lightbox-nav.next');
    let currentImageIndex = 0;
    let galleryImages = [];

    // Open lightbox on masonry item click
    document.querySelectorAll('.masonry-item').forEach((item, index) => {
        item.addEventListener('click', () => {
            const imgSrc = item.querySelector('img').src;
            const imgAlt = item.querySelector('img').alt;
            
            galleryImages = Array.from(document.querySelectorAll('.masonry-image')).map(img => img.src);
            currentImageIndex = index;
            
            lightboxImage.src = imgSrc;
            lightboxImage.alt = imgAlt;
            lightboxTitle.textContent = `Mercy Wambui - ${String(index + 1).padStart(2, '0')}`;
            lightboxDesc.textContent = 'Contemporary Art Collection';
            lightbox.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    // Close lightbox
    if (lightboxClose) {
        lightboxClose.addEventListener('click', () => {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        });
    }

    // Navigate lightbox
    if (lightboxPrev) {
        lightboxPrev.addEventListener('click', () => {
            currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
            lightboxImage.src = galleryImages[currentImageIndex];
            lightboxTitle.textContent = `Mercy Wambui - ${String(currentImageIndex + 1).padStart(2, '0')}`;
        });
    }

    if (lightboxNext) {
        lightboxNext.addEventListener('click', () => {
            currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
            lightboxImage.src = galleryImages[currentImageIndex];
            lightboxTitle.textContent = `Mercy Wambui - ${String(currentImageIndex + 1).padStart(2, '0')}`;
        });
    }

    // Close lightbox with keyboard
    document.addEventListener('keydown', (e) => {
        if (!lightbox?.classList.contains('active')) return;
        
        if (e.key === 'Escape') {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        }
        
        if (e.key === 'ArrowLeft') {
            currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
            lightboxImage.src = galleryImages[currentImageIndex];
            lightboxTitle.textContent = `Mercy Wambui - ${String(currentImageIndex + 1).padStart(2, '0')}`;
        }
        
        if (e.key === 'ArrowRight') {
            currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
            lightboxImage.src = galleryImages[currentImageIndex];
            lightboxTitle.textContent = `Mercy Wambui - ${String(currentImageIndex + 1).padStart(2, '0')}`;
        }
    });

    // Image lazy loading optimization
    const images = document.querySelectorAll('img[loading="lazy"]');
    images.forEach(img => {
        img.classList.add('loading');
        
        if (img.complete) {
            img.classList.remove('loading');
            img.classList.add('loaded');
        } else {
            img.addEventListener('load', () => {
                img.classList.remove('loading');
                img.classList.add('loaded');
            });
        }
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Handle page transitions
window.addEventListener('beforeunload', function() {
    window.scrollTo(0, 0);
});
