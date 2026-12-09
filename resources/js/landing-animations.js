import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

export function initLandingAnimations() {
    const landing = document.querySelector('.rs-landing');
    if (!landing || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    gsap.registerPlugin(ScrollTrigger);
    const hero = landing.querySelector('.rs-hero');
    const photo = hero?.querySelector('.ios-photo');
    const copy = hero?.querySelector('.ios-hero-copy');
    const headline = copy?.querySelector('h1');
    const eyebrow = copy?.querySelector('.ios-eyebrow');
    const description = copy?.querySelector('p:not(.ios-eyebrow)');
    const search = copy?.querySelector('.ios-search');
    const explore = copy?.querySelector('.ios-scroll');
    const listings = landing.querySelector('#available-spaces');
    const listingHeading = listings?.querySelector('.ios-section-head');
    const cards = gsap.utils.toArray(listings?.querySelectorAll('.ios-card') || []);
    const bentoCards = gsap.utils.toArray(landing.querySelectorAll('.ios-bento article'));
    const navigation = document.querySelector('[data-public-nav]');
    const progress = document.querySelector('[data-scroll-progress]');
    if (!hero || !copy || !headline || !listings) return;

    // Lenis smooths wheel input only; touch scrolling stays native.
    const lenis = new Lenis({ lerp: 0.09, smoothWheel: true, syncTouch: false });
    const update = () => ScrollTrigger.update();
    const tick = (time) => lenis.raf(time * 1000);
    lenis.on('scroll', update);
    gsap.ticker.add(tick);
    gsap.ticker.lagSmoothing(0);

    const context = gsap.context(() => {
        const intro = gsap.timeline({ defaults: { ease: 'power3.out' } });
        if (navigation) intro.from(navigation, { y: -18, autoAlpha: 0, duration: 0.38 });
        if (photo && window.matchMedia('(min-width: 768px)').matches) {
            intro.from(photo, { clipPath: 'inset(0 100% 0 0)', scale: 1.06, duration: 0.7 }, '-=0.12');
        }
        intro
            .from(eyebrow, { y: 12, autoAlpha: 0, duration: 0.28 }, '-=0.12')
            .from(headline, { clipPath: 'inset(0 0 100% 0)', yPercent: 42, duration: 0.58 }, '-=0.05')
            .from([description, search, explore].filter(Boolean), { y: 18, autoAlpha: 0, stagger: 0.08, duration: 0.34 }, '-=0.25');

        const media = gsap.matchMedia();
        media.add('(min-width: 768px)', () => {
            if (!photo) return;
            return gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: '+=90%', scrub: true, pin: true, pinSpacing: true, anticipatePin: 1, invalidateOnRefresh: true } })
                .to(photo, { scale: 1.05, duration: 0.2 }, 0)
                .to(copy, { yPercent: -110, duration: 0.42 }, 0.16)
                .to(hero, { yPercent: -100, duration: 0.38 }, 0.52);
        });
        media.add('(max-width: 767px)', () => {
            // No pin, opacity change, or mask exit here. The document owns the hero exit;
            // this timeline only adds restrained, reversible movement while it is visible.
            const heroTimeline = gsap.timeline({ scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: 0.5, invalidateOnRefresh: true } })
                .to(eyebrow, { y: -5, duration: 0.2 }, 0)
                .to(headline, { y: -12, scale: 0.99, transformOrigin: 'left top', duration: 0.5 }, 0.05)
                .to([description, search, explore].filter(Boolean), { y: -8, duration: 0.38 }, 0.18)
                .to(hero, { backgroundColor: '#eef1ed', duration: 0.5 }, 0.1);
            if (listingHeading) {
                gsap.from(listingHeading, { y: 26, clipPath: 'inset(0 0 100% 0)', duration: 0.55, ease: 'power3.out', scrollTrigger: { trigger: listings, start: 'top 88%', toggleActions: 'play none none reverse' } });
            }
            cards.forEach((card) => {
                const image = card.querySelector('.ios-card-image');
                const body = card.querySelector('.ios-card-body');
                const reveal = gsap.timeline({ scrollTrigger: { trigger: card, start: 'top 90%', end: 'top 55%', scrub: 0.35, invalidateOnRefresh: true } });
                if (image) reveal.from(image, { clipPath: 'inset(0 0 100% 0)', scale: 1.06, duration: 0.55 }, 0);
                if (body) reveal.from(body, { y: 20, autoAlpha: 0, duration: 0.38 }, 0.18);
                const cardImage = image?.querySelector('img');
                if (cardImage) gsap.to(cardImage, { scale: 1.045, ease: 'none', scrollTrigger: { trigger: card, start: 'top bottom', end: 'bottom top', scrub: true } });
            });
            bentoCards.forEach((card) => gsap.from(card, { y: 24, clipPath: 'inset(0 0 100% 0)', duration: 0.5, ease: 'power3.out', scrollTrigger: { trigger: card, start: 'top 88%', toggleActions: 'play none none reverse' } }));
            return heroTimeline;
        });
        if (progress) gsap.to(progress, { scaleX: 1, ease: 'none', scrollTrigger: { trigger: landing, start: 'top top', end: 'bottom bottom', scrub: true } });
    }, landing);

    const refresh = () => ScrollTrigger.refresh();
    window.addEventListener('load', refresh, { once: true });
    window.addEventListener('resize', refresh, { passive: true });
    return () => { context.revert(); lenis.off('scroll', update); gsap.ticker.remove(tick); lenis.destroy(); };
}
