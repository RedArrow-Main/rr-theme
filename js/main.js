/**
 * R&R Personalized Gifts - Main JavaScript
 */

(function($) {
    'use strict';

    // ============================================
    // MOBILE MENU TOGGLE
    // ============================================
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mainNav = document.querySelector('.main-nav');

    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            mainNav.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });
    }

    // ============================================
    // HEADER SCROLL EFFECT
    // ============================================
    const header = document.querySelector('.site-header');
    let lastScroll = 0;

    window.addEventListener('scroll', function() {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 100) {
            header.style.background = 'rgba(10, 10, 10, 0.98)';
            header.style.boxShadow = '0 4px 20px rgba(0,0,0,0.3)';
        } else {
            header.style.background = 'rgba(10, 10, 10, 0.95)';
            header.style.boxShadow = 'none';
        }

        lastScroll = currentScroll;
    });

    // ============================================
    // ANIMATED COUNTERS
    // ============================================
    const counters = document.querySelectorAll('.counter');

    function animateCounter(counter) {
        const target = parseInt(counter.getAttribute('data-target'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;

        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                counter.textContent = target.toLocaleString() + '+';
                clearInterval(timer);
            } else {
                counter.textContent = Math.floor(current).toLocaleString() + '+';
            }
        }, 16);
    }

    // Intersection Observer for counters
    if (counters.length > 0) {
        const counterObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        counters.forEach(counter => counterObserver.observe(counter));
    }

    // ============================================
    // FAQ ACCORDION
    // ============================================
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        if (question) {
            question.addEventListener('click', () => {
                const isActive = item.classList.contains('active');

                // Close all others
                faqItems.forEach(other => other.classList.remove('active'));

                // Toggle current
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        }
    });

    // ============================================
    // LIVE PREVIEW FOR PRODUCT CUSTOMIZATION
    // ============================================
    const customName = document.getElementById('custom-name');
    const customMessage = document.getElementById('custom-message');
    const fontStyle = document.getElementById('font-style');
    const livePreview = document.getElementById('live-preview');
    const colorOptions = document.querySelectorAll('.color-option');

    let selectedColor = 'gold';

    if (colorOptions.length > 0) {
        colorOptions.forEach(option => {
            option.addEventListener('click', function() {
                colorOptions.forEach(o => o.classList.remove('active'));
                this.classList.add('active');
                selectedColor = this.getAttribute('data-color');
                updatePreview();
            });
        });
    }

    function updatePreview() {
        if (!livePreview) return;

        const name = customName ? customName.value : '';
        const message = customMessage ? customMessage.value : '';
        const font = fontStyle ? fontStyle.value : 'elegant';

        const colorMap = {
            'gold': '#d4af37',
            'black': '#1a1a1a',
            'maroon': '#8B0000',
            'green': '#2E5C4F',
            'olive': '#4A6741'
        };

        const fontMap = {
            'elegant': "'Playfair Display', serif",
            'modern': "'Poppins', sans-serif",
            'classic': "Georgia, serif",
            'playful': "cursive"
        };

        let html = '';
        if (name || message) {
            html = `
                <div style="text-align: center;">
                    ${name ? `<h4 style="font-family: ${fontMap[font]}; color: ${colorMap[selectedColor]}; font-size: 1.5rem; margin-bottom: 10px;">${name}</h4>` : ''}
                    ${message ? `<p style="font-family: ${fontMap[font]}; color: #6b6b6b; font-size: 1rem; font-style: italic;">"${message}"</p>` : ''}
                </div>
            `;
        } else {
            html = '<p style="color: var(--rr-gray); font-style: italic;">Your personalization will appear here...</p>';
        }

        livePreview.innerHTML = html;
    }

    if (customName) customName.addEventListener('input', updatePreview);
    if (customMessage) customMessage.addEventListener('input', updatePreview);
    if (fontStyle) fontStyle.addEventListener('change', updatePreview);

    // ============================================
    // BUNDLE SELECTION
    // ============================================
    const bundleItems = document.querySelectorAll('.bundle-item');

    bundleItems.forEach(item => {
        item.addEventListener('click', function() {
            this.classList.toggle('selected');
        });
    });

    // ============================================
    // SMOOTH SCROLL FOR ANCHOR LINKS
    // ============================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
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

    // ============================================
    // SCROLL REVEAL ANIMATION
    // ============================================
    const revealElements = document.querySelectorAll('.category-card, .product-card, .testimonial-card, .blog-card, .step-card, .value-card');

    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                revealObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    revealElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        revealObserver.observe(el);
    });

    // ============================================
    // CONTACT FORM AJAX
    // ============================================
    const contactForm = document.getElementById('contact-form');
    const formResponse = document.getElementById('form-response');

    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            formData.append('action', 'rr_contact_form');
            formData.append('nonce', rr_ajax.nonce);

            fetch(rr_ajax.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (formResponse) {
                    formResponse.style.display = 'block';
                    formResponse.innerHTML = '<div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px;"><i class="fas fa-check-circle"></i> ' + data.data.message + '</div>';
                }
                contactForm.reset();
            })
            .catch(error => {
                if (formResponse) {
                    formResponse.style.display = 'block';
                    formResponse.innerHTML = '<div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px;"><i class="fas fa-exclamation-circle"></i> Something went wrong. Please try again or contact us on WhatsApp.</div>';
                }
            });
        });
    }

    // ============================================
    // ADD TO CART NOTIFICATION
    // ============================================
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();

            // Create notification
            const notification = document.createElement('div');
            notification.innerHTML = '<i class="fas fa-check-circle"></i> Added to cart!';
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 30px;
                background: var(--rr-gold);
                color: var(--rr-black);
                padding: 15px 25px;
                border-radius: 12px;
                font-weight: 600;
                z-index: 10000;
                box-shadow: 0 4px 20px rgba(0,0,0,0.2);
                animation: slideIn 0.3s ease;
            `;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        });
    });

    // ============================================
    // STICKY HEADER HIDE/SHOW ON SCROLL
    // ============================================
    let scrollTimeout;
    window.addEventListener('scroll', function() {
        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            const currentScroll = window.pageYOffset;
            if (currentScroll > lastScroll && currentScroll > 200) {
                header.style.transform = 'translateY(-100%)';
            } else {
                header.style.transform = 'translateY(0)';
            }
            lastScroll = currentScroll;
        }, 50);
    });

    // ============================================
    // PARALLAX EFFECT FOR HERO
    // ============================================
    const heroSection = document.querySelector('.hero-section');
    if (heroSection) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            heroSection.style.backgroundPositionY = (scrolled * 0.5) + 'px';
        });
    }

    // ============================================
    // LAZY LOAD IMAGES
    // ============================================
    const lazyImages = document.querySelectorAll('img[data-src]');

    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        });
    });

    lazyImages.forEach(img => imageObserver.observe(img));

    // ============================================
    // SEARCH TOGGLE
    // ============================================
    const searchToggle = document.querySelector('.search-toggle');
    const searchOverlay = document.querySelector('.search-overlay');

    if (searchToggle && searchOverlay) {
        searchToggle.addEventListener('click', () => {
            searchOverlay.classList.toggle('active');
            if (searchOverlay.classList.contains('active')) {
                searchOverlay.querySelector('input').focus();
            }
        });

        searchOverlay.addEventListener('click', (e) => {
            if (e.target === searchOverlay) {
                searchOverlay.classList.remove('active');
            }
        });
    }

})(jQuery);
