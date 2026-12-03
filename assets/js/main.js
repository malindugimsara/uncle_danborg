/**
 * Uncle Danborg Tailoring - Interactive Behaviors
 * - Mobile Navigation Drawer
 * - Hero 3-Slide Auto-Rotating Banner
 * - Gallery Category Filtering
 * - Image Lightbox Modal
 * - Scroll Reveal Animations
 */

document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initHeroSlider();
    initGalleryFilter();
    initLightbox();
    initRevealAnimations();
    initCountUp();
    initReviewsCarousel();
    initGalleryCarousel();
    initFaqAccordion();
    initProcessTimeline();
    initPurposeTabs();
});

function initMobileNav() {
    const toggle = document.getElementById('navToggle');
    const drawer = document.getElementById('mobileDrawer');
    if (!toggle || !drawer) return;

    toggle.addEventListener('click', () => {
        const isOpen = drawer.classList.toggle('is-open');
        toggle.classList.toggle('is-open', isOpen);
        toggle.setAttribute('aria-expanded', String(isOpen));
        drawer.setAttribute('aria-hidden', String(!isOpen));
    });
}

function initHeroSlider() {
    const slider = document.getElementById('heroSlider');
    if (!slider) return;

    const slides = Array.from(slider.querySelectorAll('.hero-slide'));
    const dots   = Array.from(slider.querySelectorAll('.hero-dot'));
    const prevBtn = slider.querySelector('[data-hero-prev]');
    const nextBtn = slider.querySelector('[data-hero-next]');

    if (slides.length <= 1) return;

    let current = 0;
    let timer = null;
    const INTERVAL_MS = 5500;

    function goTo(index) {
        current = (index + slides.length) % slides.length;
        slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
        dots.forEach((dot, i) => dot.classList.toggle('is-active', i === current));
    }

    function startAuto() {
        stopAuto();
        timer = setInterval(() => goTo(current + 1), INTERVAL_MS);
    }

    function stopAuto() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    dots.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            goTo(i);
            startAuto();
        });
    });

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            goTo(current - 1);
            startAuto();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            goTo(current + 1);
            startAuto();
        });
    }

    slider.addEventListener('mouseenter', stopAuto);
    slider.addEventListener('mouseleave', startAuto);

    startAuto();
}

function initGalleryFilter() {
    const filterButtons = Array.from(document.querySelectorAll('[data-filter]'));
    const cards = Array.from(document.querySelectorAll('[data-category]'));
    if (!filterButtons.length || !cards.length) return;

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.getAttribute('data-filter');
            filterButtons.forEach((b) => b.classList.toggle('is-active', b === btn));

            cards.forEach((card) => {
                const match = category === 'all' || card.getAttribute('data-category') === category;
                card.classList.toggle('is-hidden', !match);
            });
        });
    });
}

function initLightbox() {
    const lightbox = document.getElementById('lightbox');
    const lbStage = document.getElementById('lightboxStage');
    const lbImg = document.getElementById('lightboxImg');
    const lbBadge = document.getElementById('lightboxBadge');
    const lbTitle = document.getElementById('lightboxTitle');
    const lbCaption = document.getElementById('lightboxCaption');
    const lbClose = document.getElementById('lightboxClose');
    const lbPrev = document.getElementById('lightboxPrev');
    const lbNext = document.getElementById('lightboxNext');
    const lbCounter = document.getElementById('lightboxCounter');
    const lbThumbs = document.getElementById('lightboxThumbs');

    if (!lightbox || !lbImg) return;

    const triggers = Array.from(document.querySelectorAll('[data-lightbox]'));
    if (!triggers.length) return;

    let currentImages = [];
    let currentTitle = '';
    let currentIndex = 0;

    function renderLightboxSlide(index) {
        if (!currentImages.length) return;
        currentIndex = (index + currentImages.length) % currentImages.length;
        lbImg.src = currentImages[currentIndex];
        lbImg.alt = currentTitle + (currentImages.length > 1 ? ` (${currentIndex + 1} of ${currentImages.length})` : '');

        if (lbCounter) {
            lbCounter.textContent = `${currentIndex + 1} / ${currentImages.length}`;
            lbCounter.hidden = currentImages.length <= 1;
        }

        const hasMultiple = currentImages.length > 1;
        if (lbPrev) lbPrev.hidden = !hasMultiple;
        if (lbNext) lbNext.hidden = !hasMultiple;

        if (lbThumbs) {
            lbThumbs.hidden = !hasMultiple;
            const btns = lbThumbs.querySelectorAll('.lightbox-thumb-btn');
            btns.forEach((btn, i) => {
                btn.classList.toggle('is-active', i === currentIndex);
            });
        }
    }

    function openLightbox(trigger) {
        const fallbackSrc = trigger.getAttribute('data-src') || '';
        currentTitle = trigger.getAttribute('data-title') || '';
        currentImages = [];

        const rawImages = trigger.getAttribute('data-images');
        if (rawImages) {
            try {
                const parsed = JSON.parse(rawImages);
                if (Array.isArray(parsed)) {
                    currentImages = parsed.filter((src) => typeof src === 'string' && src.trim() !== '');
                }
            } catch (err) {
                currentImages = [];
            }
        }
        if (!currentImages.length && fallbackSrc) {
            currentImages = [fallbackSrc];
        }

        if (lbBadge) lbBadge.textContent = trigger.getAttribute('data-label') || '';
        if (lbTitle) lbTitle.textContent = currentTitle;
        if (lbCaption) lbCaption.textContent = trigger.getAttribute('data-caption') || '';

        if (lbThumbs) {
            lbThumbs.innerHTML = '';
            if (currentImages.length > 1) {
                currentImages.forEach((src, i) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'lightbox-thumb-btn' + (i === 0 ? ' is-active' : '');
                    btn.setAttribute('aria-label', `View photo ${i + 1}`);
                    const thumbImg = document.createElement('img');
                    thumbImg.src = src;
                    thumbImg.alt = `${currentTitle} thumbnail ${i + 1}`;
                    btn.appendChild(thumbImg);
                    btn.addEventListener('click', () => renderLightboxSlide(i));
                    lbThumbs.appendChild(btn);
                });
            }
        }

        renderLightboxSlide(0);
        lightbox.classList.add('is-open');
        lightbox.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightbox.classList.remove('is-open');
        lightbox.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-lightbox]');
        if (trigger) {
            openLightbox(trigger);
        }
    });

    if (lbPrev) lbPrev.addEventListener('click', () => renderLightboxSlide(currentIndex - 1));
    if (lbNext) lbNext.addEventListener('click', () => renderLightboxSlide(currentIndex + 1));
    if (lbClose) lbClose.addEventListener('click', closeLightbox);

    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) closeLightbox();
    });

    if (lbStage) {
        let touchStartX = 0;
        lbStage.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        lbStage.addEventListener('touchend', (e) => {
            if (currentImages.length <= 1) return;
            const deltaX = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(deltaX) > 40) {
                renderLightboxSlide(deltaX < 0 ? currentIndex + 1 : currentIndex - 1);
            }
        }, { passive: true });
    }

    document.addEventListener('keydown', (e) => {
        if (!lightbox.classList.contains('is-open')) return;
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft' && currentImages.length > 1) {
            renderLightboxSlide(currentIndex - 1);
        } else if (e.key === 'ArrowRight' && currentImages.length > 1) {
            renderLightboxSlide(currentIndex + 1);
        }
    });
}

function initRevealAnimations() {
    const items = Array.from(document.querySelectorAll('.reveal'));
    if (!items.length || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 }
    );

    items.forEach((el) => observer.observe(el));
}

function initCountUp() {
    const counters = Array.from(document.querySelectorAll('.stat-number[data-count]'));
    if (!counters.length) return;

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animateCounter(el) {
        if (el.dataset.animated === 'true') return;
        el.dataset.animated = 'true';

        const target = parseInt(el.dataset.count || '0', 10);
        if (prefersReducedMotion || target <= 0) {
            el.textContent = target.toLocaleString();
            return;
        }

        const duration = 1400;
        const startTime = performance.now();

        function step(now) {
            const elapsed = now - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(eased * target);
            el.textContent = current.toLocaleString();

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target.toLocaleString();
            }
        }

        requestAnimationFrame(step);
    }

    if (!('IntersectionObserver' in window)) {
        counters.forEach(animateCounter);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.35 }
    );

    counters.forEach((el) => observer.observe(el));
}

function initReviewsCarousel() {
    initTrackCarousel({
        containerId: 'reviewsCarousel',
        trackSelector: '.reviews-track',
        slideSelector: '.review-slide',
        dotsSelector: '.reviews-dots',
        dotClass: 'reviews-dot',
        prevSelector: '[data-reviews-prev]',
        nextSelector: '[data-reviews-next]',
        breakpoints: [
            { minWidth: 1080, perView: 3 },
            { minWidth: 700, perView: 2 },
            { minWidth: 0, perView: 1 },
        ],
        intervalMs: 5500,
        labelPrefix: 'Review group',
    });
}

function initGalleryCarousel() {
    initTrackCarousel({
        containerId: 'galleryCarousel',
        trackSelector: '.gp-track',
        slideSelector: '.gp-slide',
        dotsSelector: '.gp-dots',
        dotClass: 'gp-dot',
        prevSelector: '[data-gp-prev]',
        nextSelector: '[data-gp-next]',
        breakpoints: [
            { minWidth: 960, perView: 2 },
            { minWidth: 0, perView: 1 },
        ],
        intervalMs: 6000,
        labelPrefix: 'Lookbook group',
    });
}

function initTrackCarousel(config) {
    const root = document.getElementById(config.containerId);
    if (!root) return;

    const section = root.closest('section') || root;
    const track = root.querySelector(config.trackSelector);
    const origSlides = Array.from(root.querySelectorAll(config.slideSelector));
    const dotsWrap = root.querySelector(config.dotsSelector);
    const prevBtn = section.querySelector(config.prevSelector);
    const nextBtn = section.querySelector(config.nextSelector);

    const total = origSlides.length;
    if (!track || !total) return;

    let perView = 1;
    let cloneCount = 1;
    let trackIndex = 1;
    let timer = null;
    let touchStartX = 0;

    function getPerView() {
        const width = window.innerWidth;
        const match = config.breakpoints.find((bp) => width >= bp.minWidth);
        return Math.min(total, match ? match.perView : 1);
    }

    function getLogicalIndex() {
        return (((trackIndex - cloneCount) % total) + total) % total;
    }

    function setTransform(index, animate) {
        track.style.transition = animate
            ? 'transform 0.55s cubic-bezier(0.22, 1, 0.36, 1)'
            : 'none';
        const shiftPercent = (index * 100) / perView;
        track.style.transform = `translateX(-${shiftPercent}%)`;
        if (!animate) {
            void track.offsetWidth;
        }
    }

    function updateDots() {
        if (!dotsWrap) return;
        const active = getLogicalIndex();
        Array.from(dotsWrap.children).forEach((dot, i) => {
            dot.classList.toggle('is-active', i === active);
        });
    }

    function buildDots() {
        if (!dotsWrap) return;
        dotsWrap.innerHTML = '';
        for (let i = 0; i < total; i++) {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.className = config.dotClass + (i === getLogicalIndex() ? ' is-active' : '');
            dot.setAttribute('aria-label', `${config.labelPrefix} ${i + 1}`);
            dot.addEventListener('click', () => {
                normalizeBounds();
                trackIndex = cloneCount + i;
                setTransform(trackIndex, true);
                updateDots();
                startAuto();
            });
            dotsWrap.appendChild(dot);
        }
    }

    function makeClone(slide) {
        const clone = slide.cloneNode(true);
        clone.classList.add('is-clone');
        clone.setAttribute('aria-hidden', 'true');
        if (clone.classList.contains('reveal')) {
            clone.classList.add('is-visible');
        }
        return clone;
    }

    function setupTrack(keepLogicalIndex = 0) {
        perView = getPerView();
        cloneCount = perView;

        Array.from(track.querySelectorAll('.is-clone')).forEach((el) => el.remove());

        const tailClones = origSlides.slice(-cloneCount).map(makeClone);
        const headClones = origSlides.slice(0, cloneCount).map(makeClone);

        tailClones.reverse().forEach((clone) => track.insertBefore(clone, track.firstChild));
        headClones.forEach((clone) => track.appendChild(clone));

        trackIndex = cloneCount + (keepLogicalIndex % total);
        setTransform(trackIndex, false);
        buildDots();
    }

    function normalizeBounds() {
        if (trackIndex >= cloneCount + total) {
            trackIndex -= total;
            setTransform(trackIndex, false);
        } else if (trackIndex < cloneCount) {
            trackIndex += total;
            setTransform(trackIndex, false);
        }
    }

    function stepBy(delta) {
        normalizeBounds();
        trackIndex += delta;
        setTransform(trackIndex, true);
        updateDots();
    }

    track.addEventListener('transitionend', (e) => {
        if (e.target !== track || e.propertyName !== 'transform') return;
        normalizeBounds();
    });

    function startAuto() {
        stopAuto();
        timer = setInterval(() => stepBy(1), config.intervalMs);
    }

    function stopAuto() {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    }

    if (prevBtn) {
        prevBtn.addEventListener('click', () => {
            stepBy(-1);
            startAuto();
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', () => {
            stepBy(1);
            startAuto();
        });
    }

    root.addEventListener('mouseenter', stopAuto);
    root.addEventListener('mouseleave', startAuto);

    root.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    }, { passive: true });

    root.addEventListener('touchend', (e) => {
        const delta = e.changedTouches[0].screenX - touchStartX;
        if (Math.abs(delta) > 45) {
            stepBy(delta < 0 ? 1 : -1);
            startAuto();
        }
    }, { passive: true });

    window.addEventListener('resize', () => {
        const nextPerView = getPerView();
        if (nextPerView !== perView) {
            setupTrack(getLogicalIndex());
        } else {
            normalizeBounds();
            setTransform(trackIndex, false);
        }
    });

    setupTrack(0);
    startAuto();
}

function initFaqAccordion() {
    const accordion = document.getElementById('faqAccordion');
    if (!accordion) return;

    const items = Array.from(accordion.querySelectorAll('.faq-item'));
    items.forEach((item) => {
        const trigger = item.querySelector('.faq-trigger');
        if (!trigger) return;

        trigger.addEventListener('click', () => {
            const willOpen = !item.classList.contains('is-open');
            items.forEach((el) => {
                el.classList.remove('is-open');
                const btn = el.querySelector('.faq-trigger');
                if (btn) btn.setAttribute('aria-expanded', 'false');
            });

            if (willOpen) {
                item.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });
}

function initProcessTimeline() {
    const timeline = document.getElementById('processTimeline');
    if (!timeline) return;

    const steps = Array.from(timeline.querySelectorAll('.process-step'));
    if (!('IntersectionObserver' in window)) {
        timeline.classList.add('is-active');
        steps.forEach((s) => s.classList.add('is-visible'));
        return;
    }

    if (window.innerWidth >= 1024) {
        const timelineObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        timeline.classList.add('is-active');
                        timelineObserver.unobserve(timeline);
                    }
                });
            },
            { threshold: 0.22 }
        );
        timelineObserver.observe(timeline);
    } else {
        const stepObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        stepObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.2 }
        );
        steps.forEach((step) => stepObserver.observe(step));
    }
}

function initPurposeTabs() {
    const root = document.getElementById('purposeTabs');
    if (!root) return;

    const tabs = Array.from(root.querySelectorAll('[data-purpose-tab]'));
    const panels = Array.from(root.querySelectorAll('.purpose-panel'));
    const images = Array.from(root.querySelectorAll('[data-purpose-img]'));

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const target = tab.getAttribute('data-purpose-tab');

            tabs.forEach((btn) => {
                const active = btn === tab;
                btn.classList.toggle('is-active', active);
                btn.setAttribute('aria-selected', String(active));
            });

            panels.forEach((panel) => {
                const match = panel.id === `panel-${target}`;
                panel.hidden = !match;
                panel.classList.toggle('is-active', match);
            });

            images.forEach((img) => {
                img.classList.toggle('is-active', img.getAttribute('data-purpose-img') === target);
            });
        });
    });
}
