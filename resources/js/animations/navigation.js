import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initNavigation() {
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const overlay = document.getElementById('mobile-overlay');
    const line1 = document.getElementById('hamburger-line-1');
    const line2 = document.getElementById('hamburger-line-2');
    const links = document.querySelectorAll('.mobile-nav-item');

    const logoText = document.getElementById('header-logo-text');
    const navLinks = document.querySelectorAll('.nav-link');
    const navLines = document.querySelectorAll('.nav-line');
    const hamburgerLines = document.querySelectorAll('.nav-hamburger-line');
    
    if (toggleBtn && overlay) {
        let isOpen = false;
        overlay.inert = true;
        let tl = gsap.timeline({ paused: true });

        tl.to(overlay, {
            y: '0%',
            opacity: 1,
            pointerEvents: 'auto',
            duration: 0.5,
            ease: 'power3.inOut'
        })
        .to(line1, {
            y: 4,
            rotate: 45,
            transformOrigin: 'center',
            duration: 0.3,
            ease: 'power2.inOut'
        }, 0)
        .to(line2, {
            y: -4,
            width: '100%',
            rotate: -45,
            transformOrigin: 'center',
            duration: 0.3,
            ease: 'power2.inOut'
        }, 0)
        .fromTo(links, 
            { y: 30, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.4, stagger: 0.05, ease: 'power2.out' },
            '-=0.15'
        );

        toggleBtn.addEventListener('click', () => {
            isOpen = !isOpen;
            toggleBtn.setAttribute('aria-expanded', isOpen);
            overlay.setAttribute('aria-hidden', !isOpen);
            overlay.inert = !isOpen;
            if (isOpen) { window.__lenis?.stop(); } else { window.__lenis?.start(); }

            if (isOpen) {
                tl.play();
            } else {
                tl.reverse();
            }
        });

        links.forEach(linkContainer => {
            const link = linkContainer.querySelector('a');
            if (link) {
                link.addEventListener('click', () => {
                    isOpen = false;
                    toggleBtn.setAttribute('aria-expanded', 'false');
                    overlay.setAttribute('aria-hidden', 'true');
                overlay.inert = true;
                window.__lenis?.start();
                    tl.reverse();
                });
            }
        });

        window.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && isOpen) {
                isOpen = false;
                toggleBtn.setAttribute('aria-expanded', 'false');
                overlay.setAttribute('aria-hidden', 'true');
                overlay.inert = true;
                window.__lenis?.start();
                tl.reverse();
            }
        });
    }

    // ScrollTrigger dynamic color switching based on light vs dark section background
    // Escaped IDs avoid an invalid Tailwind arbitrary-value selector that stopped all later animation initialisers.
    const lightSections = document.querySelectorAll('#about-section, #collections-section, #projects-section, [data-header-theme="light"]');

    lightSections.forEach(section => {
        ScrollTrigger.create({
            trigger: section,
            start: 'top 80px',
            end: 'bottom 80px',
            onEnter: () => setHeaderTheme('dark'),
            onLeave: () => setHeaderTheme('light'),
            onEnterBack: () => setHeaderTheme('dark'),
            onLeaveBack: () => setHeaderTheme('light')
        });
    });

    const header = document.getElementById('main-header');
    const onScrollHeader = () => header && header.classList.toggle('is-scrolled', window.scrollY > 40);
    window.addEventListener('scroll', onScrollHeader, { passive: true });
    onScrollHeader();

    function setHeaderTheme(theme) {
        if (header) header.classList.toggle('is-light', theme === 'dark');
        if (theme === 'dark') {
            if (logoText) logoText.className = 'font-display font-black text-2xl md:text-3xl tracking-tighter transition-colors duration-500 text-stone-900';
            navLinks.forEach(l => {
                if (l.getAttribute('aria-current') === 'page') {
                    l.classList.remove('text-white', 'text-stone-400', 'text-stone-600');
                    l.classList.add('text-[#8c7b6d]', 'font-bold');
                } else {
                    l.classList.remove('text-white');
                    l.classList.add('text-stone-600', 'hover:text-stone-900');
                }
            });
            hamburgerLines.forEach(hb => {
                hb.classList.remove('bg-white');
                hb.classList.add('bg-stone-900');
            });
        } else {
            if (logoText) logoText.className = 'font-display font-black text-2xl md:text-3xl tracking-tighter transition-colors duration-500 text-white';
            navLinks.forEach(l => {
                if (l.getAttribute('aria-current') === 'page') {
                    l.classList.remove('text-stone-900', 'text-stone-600', 'text-stone-400');
                    l.classList.add('text-[#8c7b6d]', 'font-bold');
                } else {
                    l.classList.remove('text-stone-900', 'text-stone-600');
                    l.classList.add('text-stone-400', 'hover:text-white');
                }
            });
            hamburgerLines.forEach(hb => {
                hb.classList.remove('bg-stone-900');
                hb.classList.add('bg-white');
            });
        }
    }

    // Highlight nav links when their page sections are in view (for anchored home sections)
    const desktopNavLinks = Array.from(document.querySelectorAll('#desktop-nav a'));
    const anchoredSections = Array.from(document.querySelectorAll('section[id]'));

    anchoredSections.forEach(section => {
        ScrollTrigger.create({
            trigger: section,
            start: 'top 80px',
            end: 'bottom 80px',
            onEnter: () => setActiveForSection(section.id),
            onEnterBack: () => setActiveForSection(section.id),
        });
    });

    function setActiveForSection(sectionId) {
        desktopNavLinks.forEach(link => {
            const href = link.getAttribute('href') || '';
            if (href.includes('#' + sectionId)) {
                link.setAttribute('aria-current', 'page');
            } else {
                // preserve explicit page-level aria-current (routes)
                if (!link.href || !link.href.includes(window.location.pathname)) {
                    link.setAttribute('aria-current', 'false');
                }
            }
        });
    }
}
