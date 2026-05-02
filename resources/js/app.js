import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ===== Alpine Components =====

// Project modal component
Alpine.data('projectModal', () => ({
    open: false,
    project: null,

    showProject(data) {
        this.project = data;
        this.open = true;
        document.body.style.overflow = 'hidden';
    },

    close() {
        this.open = false;
        this.project = null;
        document.body.style.overflow = '';
    }
}));

// Navbar scroll behavior
Alpine.data('navbar', () => ({
    scrolled: false,

    init() {
        this.onScroll();
        window.addEventListener('scroll', () => this.onScroll(), { passive: true });
    },

    onScroll() {
        this.scrolled = window.scrollY > 40;
    }
}));

// Start Alpine
Alpine.start();

// ===== Vanilla JS Enhancements =====

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
        e.preventDefault();
        const target = document.querySelector(anchor.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Scroll-triggered fade-in using IntersectionObserver
const fadeObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            fadeObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.fade-in').forEach(el => fadeObserver.observe(el));
});
