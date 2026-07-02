// Main JavaScript for Kind Massage Website
document.addEventListener('DOMContentLoaded', function() {
    initNavigation();
    initLazyLoading();
    initScrollAnimations();
    optimizeMobile();
});

// Navigation Toggle
function initNavigation() {
    const navToggle = document.getElementById('navToggle');
    const nav = document.getElementById('nav');
    
    if (!navToggle) return;
    
    navToggle.addEventListener('click', function() {
        nav.classList.toggle('active');
        navToggle.innerHTML = nav.classList.contains('active') 
            ? '<i class="fas fa-times"></i>' 
            : '<i class="fas fa-bars"></i>';
    });
    
    // Close nav when link clicked
    nav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function() {
            nav.classList.remove('active');
            if (navToggle) {
                navToggle.innerHTML = '<i class="fas fa-bars"></i>';
            }
        });
    });
}

// Lazy Loading Images
function initLazyLoading() {
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    if (img.dataset.srcset) {
                        img.srcset = img.dataset.srcset;
                    }
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        }, {
            rootMargin: '50px'
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
}

// Mobile Optimization
function optimizeMobile() {
    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    
    if (isMobile) {
        document.body.classList.add('is-mobile');
        
        // Prevent zoom on double tap
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function(event) {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
    }
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

// Format phone number for WhatsApp
function formatPhoneNumber(phone) {
    phone = phone.replace(/\D/g, '');
    if (phone.length === 10) {
        phone = '62' + phone.substring(1);
    } else if (!phone.startsWith('62') && phone.length < 12) {
        phone = '62' + phone;
    }
    return phone;
}

// Generate WhatsApp link with message
function generateWhatsAppLink(message = '', phone = null) {
    phone = phone || document.body.dataset.whatsappNumber || '6281234567890';
    phone = formatPhoneNumber(phone);
    message = message || document.body.dataset.whatsappMessage || 'Halo Kind Massage, saya ingin melakukan booking pijat.';
    return `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
}

// Add to cart-like booking (localStorage)
function addToBooking(service, price) {
    let booking = JSON.parse(localStorage.getItem('kindMassageBooking') || '{}');
    booking.service = service;
    booking.price = price;
    booking.timestamp = new Date().toISOString();
    localStorage.setItem('kindMassageBooking', JSON.stringify(booking));
    
    // Redirect to WhatsApp
    const message = `Halo Kind Massage, saya ingin booking ${service}. Berapa harganya dan kapan tersedia?`;
    window.location.href = generateWhatsAppLink(message);
}

// Analytics tracking
function trackEvent(category, action, label = '') {
    if (typeof gtag === 'function') {
        gtag('event', action, {
            'event_category': category,
            'event_label': label
        });
    }
}

// Track booking clicks
document.querySelectorAll('[data-track-booking]').forEach(btn => {
    btn.addEventListener('click', function() {
        const service = this.dataset.trackBooking;
        trackEvent('engagement', 'booking_click', service);
    });
});

// Normalize and track WhatsApp links
function normalizeWhatsAppLinks() {
    document.querySelectorAll('a[href*="wa.me"]').forEach(link => {
        try {
            // track clicks
            link.addEventListener('click', function() {
                trackEvent('engagement', 'whatsapp_click', 'booking');
            });
            // If link already has a text param, skip
            if (link.href.indexOf('?text=') !== -1) return;
            // extract phone from href if present
            const m = link.href.match(/wa\.me\/(\+?\d+)/);
            const phone = m ? m[1] : null;
            const newHref = generateWhatsAppLink('', phone);
            link.href = newHref;
        } catch(e) {
            console.error('WA normalize error', e);
        }
    });
}

// Run normalization on DOM ready
document.addEventListener('DOMContentLoaded', normalizeWhatsAppLinks);

// Scroll Animations - Intersection Observer
function initScrollAnimations() {
    if ('IntersectionObserver' in window) {
        const scrollObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    scrollObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        // Observe all sections and elements with animation classes
        document.querySelectorAll('section, [class*="animate-"]').forEach(el => {
            if (!el.classList.contains('hero-section')) {
                el.classList.add('animate-on-scroll');
                scrollObserver.observe(el);
            }
        });
    }
}

// Track WhatsApp clicks for any dynamically added links as well
document.addEventListener('click', function(e) {
    const a = e.target.closest && e.target.closest('a[href*="wa.me"]');
    if (a) trackEvent('engagement', 'whatsapp_click', 'booking');
});

// Performance: Preload critical resources
if ('link' in document) {
    const preloadLink = document.createElement('link');
    preloadLink.rel = 'preload';
    preloadLink.as = 'script';
    preloadLink.href = 'https://www.googletagmanager.com/gtag/js';
    document.head.appendChild(preloadLink);
}
