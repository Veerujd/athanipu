/**
 * Athani PU Institute - Univet Premium Script
 */

document.addEventListener('DOMContentLoaded', () => {
    
    // 1. Sticky Header Logic
    const header = document.querySelector('.main-header');
    const body = document.body;
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;

        if (currentScroll > 100) {
            header.classList.add('sticky');
            body.classList.add('sticky-active');
        } else {
            header.classList.remove('sticky');
            body.classList.remove('sticky-active');
        }

        lastScroll = currentScroll;
    });

    // 2. Intersection Observer for Scroll reveals
    const revealElements = document.querySelectorAll('.reveal');
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                revealObserver.unobserve(entry.target);
            }
        });
    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    });

    revealElements.forEach(el => revealObserver.observe(el));

    // 4. Counter Animation (Updated for Observer)
    const counters = document.querySelectorAll('.stat-count');
    const speed = 200;

    const runCounter = (el) => {
        const target = parseInt(el.innerText.replace(/\+/g, ''));
        let count = 0;
        const inc = target / speed;

        const updateCount = () => {
            if (count < target) {
                count += inc;
                el.innerText = Math.ceil(count) + (el.innerText.includes('+') ? '+' : '');
                setTimeout(updateCount, 1);
            } else {
                el.innerText = target + (el.innerText.includes('+') ? '+' : '');
            }
        };
        updateCount();
    };

    const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const statCounts = entry.target.querySelectorAll('.stat-count');
                statCounts.forEach(count => runCounter(count));
                statsObserver.unobserve(entry.target);
            }
        });
    });

    const statsSection = document.querySelector('.stats-grid');
    if (statsSection) statsObserver.observe(statsSection);

    // 5. Mobile Menu Toggle (Refined)
    const mobileBtn = document.querySelector('.mobile-menu-btn');
    const navList = document.querySelector('.nav-list');
    
    if (mobileBtn && navList) {
        mobileBtn.addEventListener('click', () => {
            navList.classList.toggle('mobile-active');
        });
    }

    // 6. Back to Top
    const backToTop = document.querySelector('.back-to-top');
    if (backToTop) {
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 500) {
                backToTop.classList.add('visible');
            } else {
                backToTop.classList.remove('visible');
            }
        });

        backToTop.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // 7. Parallax interaction for sections
    const parallaxSections = document.querySelectorAll('.stats-section, #about-section');
    
    parallaxSections.forEach(section => {
        const icons = section.querySelectorAll('.decoration-icon');
        if (icons.length > 0) {
            section.addEventListener('mousemove', (e) => {
                const rect = section.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width - 0.5) * 50;
                const y = ((e.clientY - rect.top) / rect.height - 0.5) * 50;
                
                icons.forEach((icon, index) => {
                    const multiplier = (index + 1) * 0.2;
                    icon.style.transform = `translate(${x * multiplier}px, ${y * multiplier}px) rotate(${index * 5}deg)`;
                });
            });
        }
    });

    // 8. Gallery Image Modal
    const modal = document.getElementById('imageModal');
    const modalImg = document.getElementById('modalImg');
    const closeBtn = document.querySelector('.close-modal');
    const galleryItems = document.querySelectorAll('.gallery-item');

    if (modal && modalImg && galleryItems.length > 0) {
        galleryItems.forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                if (img) {
                    modalImg.src = img.src;
                    modal.classList.add('show');
                    document.body.style.overflow = 'hidden'; // Prevent background scrolling
                }
            });
        });

        const closeModal = () => {
            modal.classList.remove('show');
            setTimeout(() => { modalImg.src = ''; }, 300); // Clear image after transition
            document.body.style.overflow = 'auto';
        };

        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(); // Close when clicking outside the image
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeModal();
            }
        });
    }
});
