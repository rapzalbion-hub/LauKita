import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initHomeAnimations() {
    const root = document.querySelector('[data-home-animations]');
    if (!root) {
        return;
    }

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    const heroBox = root.querySelector('[data-gsap-hero-box]');
    const heroItems = root.querySelectorAll('[data-gsap-hero]');

    if (heroBox) {
        gsap.fromTo(
            heroBox,
            { opacity: 0, y: 18 },
            {
                opacity: 1,
                y: 0,
                duration: 0.7,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            }
        );
    }

    if (heroItems.length > 0) {
        gsap.fromTo(
            heroItems,
            { opacity: 0, y: 22 },
            {
                opacity: 1,
                y: 0,
                duration: 0.65,
                stagger: 0.11,
                delay: 0.12,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            }
        );
    }

    root.querySelectorAll('[data-gsap-immediate]').forEach((el) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 26 },
            {
                opacity: 1,
                y: 0,
                duration: 0.7,
                delay: 0.2,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
            }
        );
    });

    root.querySelectorAll('[data-gsap-reveal]').forEach((el) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 26 },
            {
                opacity: 1,
                y: 0,
                duration: 0.7,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 88%',
                    once: true,
                },
            }
        );
    });

    root.querySelectorAll('[data-gsap-stagger-group]').forEach((group) => {
        const items = group.querySelectorAll('[data-gsap-stagger-item]');
        if (items.length === 0) {
            return;
        }

        gsap.fromTo(
            items,
            { opacity: 0, y: 34 },
            {
                opacity: 1,
                y: 0,
                duration: 0.72,
                stagger: 0.13,
                ease: 'power3.out',
                clearProps: 'transform,opacity',
                scrollTrigger: {
                    trigger: group,
                    start: 'top 86%',
                    once: true,
                },
            }
        );
    });

    const batchItems = root.querySelectorAll('[data-gsap-batch-item]');
    if (batchItems.length > 0) {
        gsap.set(batchItems, { opacity: 0, y: 34 });
        ScrollTrigger.batch(batchItems, {
            start: 'top 88%',
            once: true,
            onEnter: (batch) => {
                gsap.to(batch, {
                    opacity: 1,
                    y: 0,
                    duration: 0.72,
                    stagger: 0.13,
                    ease: 'power3.out',
                    overwrite: true,
                    clearProps: 'transform,opacity',
                });
            },
        });
    }

    const footer = document.querySelector('footer#kontak-kami');
    if (footer) {
        const footerCols = footer.querySelectorAll(':scope > div > div:first-child > div');
        if (footerCols.length > 0) {
            gsap.fromTo(
                footerCols,
                { opacity: 0, y: 24 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.65,
                    stagger: 0.12,
                    ease: 'power3.out',
                    clearProps: 'transform,opacity',
                    scrollTrigger: {
                        trigger: footer,
                        start: 'top 92%',
                        once: true,
                    },
                }
            );
        }
    }

    window.addEventListener('load', () => {
        ScrollTrigger.refresh();
    });
}
