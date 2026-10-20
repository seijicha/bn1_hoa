/**
 * Home Hero Fullscreen Video Intro Transition
 *
 * Provides a cinematic entrance for first-time visitors during a browser session:
 * 1. The landing navbar is pre-hidden in HTML, eliminating any flash or closing-in animation on load.
 * 2. Initial screen displays the video and hero typography centered in 100vh fullscreen.
 * 3. Once the video starts playing, it runs fullscreen for 5 seconds (or early click/scroll).
 * 4. Smoothly zooms down into the settled hero section while the navbar slides down into place.
 * 5. Persists state via sessionStorage so returning visits during the session load instantly.
 */

// Immediate execution prior to DOM ready: if already seen, restore navbar immediately before first paint
if (typeof window !== 'undefined' && window.sessionStorage) {
    try {
        const isSeen = sessionStorage.getItem('bn1_hero_intro_seen') === 'true';
        const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (isSeen || prefersReducedMotion) {
            const nav = document.querySelector('[data-landing-nav]');
            if (nav) {
                nav.classList.remove('-translate-y-full', 'opacity-0', 'pointer-events-none');
            }
        }
    } catch (e) {}
}

export function initHomeIntroTransition() {
    const $heroSection = $('[data-hero-section]');
    const $nav = $('[data-landing-nav]');
    if (!$heroSection.length) {
        return;
    }

    const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let isSeen = false;
    try {
        isSeen = sessionStorage.getItem('bn1_hero_intro_seen') === 'true';
    } catch (e) {
        isSeen = false;
    }

    // Returning visit or reduced motion preference: reveal navbar and maintain natural layout
    if (isSeen || prefersReducedMotion) {
        $nav.removeClass('-translate-y-full opacity-0 pointer-events-none');
        return;
    }

    // Set initial 100vh fullscreen dimensions
    $heroSection.css({
        height: '100vh',
        minHeight: '100vh',
    });

    let isTransitioning = false;
    let autoTimer = null;

    function runTransition(immediate = false) {
        if (isTransitioning) {
            return;
        }
        isTransitioning = true;
        clearTimeout(autoTimer);

        try {
            sessionStorage.setItem('bn1_hero_intro_seen', 'true');
        } catch (e) {}

        if (immediate) {
            $heroSection.css({
                transition: '',
                height: '',
                minHeight: '',
            });
            $nav.removeClass('-translate-y-full opacity-0 pointer-events-none').addClass('translate-y-0 opacity-100');
            return;
        }

        // Measure natural settled height of hero section
        $heroSection.css({ height: 'auto', minHeight: '' });
        const naturalHeight = $heroSection.outerHeight();
        $heroSection.css({ height: '100vh', minHeight: '100vh' });
        $heroSection[0].offsetHeight; // force reflow

        // Animate hero height shrinking/zooming out to its respective position
        $heroSection.css({
            transition: 'height 1100ms cubic-bezier(0.16, 1, 0.3, 1), min-height 1100ms cubic-bezier(0.16, 1, 0.3, 1)',
            height: `${naturalHeight}px`,
            minHeight: `${naturalHeight}px`,
        });

        // Slide down navigation
        $nav.removeClass('-translate-y-full opacity-0 pointer-events-none').addClass('translate-y-0 opacity-100');

        // Once transition completes, reset inline styles so layout remains 100% responsive
        setTimeout(() => {
            $heroSection.css({
                transition: '',
                height: '',
                minHeight: '',
            });
        }, 1100);
    }

    function startTimer() {
        if (autoTimer || isTransitioning) {
            return;
        }
        autoTimer = setTimeout(() => {
            runTransition(false);
        }, 5000);
    }

    // Wait until video is playing before starting the 5-second showcase countdown
    const video = $('[data-hero-video]')[0];
    if (video) {
        video.play().catch(() => {});
        if (video.readyState >= 2) {
            startTimer();
        } else {
            video.addEventListener('playing', startTimer, { once: true });
            setTimeout(startTimer, 1200); // safety fallback
        }
    } else {
        startTimer();
    }

    // Clicking anywhere on the hero section triggers transition early
    $heroSection.on('click', function() {
        runTransition(false);
    });

    // User interaction (scroll, touch, keydown) triggers transition early
    function handleEarlyInteraction() {
        if (!isTransitioning) {
            runTransition(false);
        }
    }

    $(window).one('wheel.heroIntro touchmove.heroIntro', handleEarlyInteraction);
    $(document).one('keydown.heroIntro', function(e) {
        if (['Escape', ' ', 'ArrowDown', 'PageDown'].includes(e.key)) {
            runTransition(e.key === 'Escape');
        }
    });
}
