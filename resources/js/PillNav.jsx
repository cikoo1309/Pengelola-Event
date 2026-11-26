import { useEffect, useRef, useState } from 'react';
import { gsap } from 'gsap';

export function PillNav({
    items,
    homeHref,
    ease = 'power3.out',
    baseColor = '#1a0505',
    pillColor = '#09090b',
    pillTextColor = '#d4d4d8',
    hoveredPillTextColor = '#ffffff',
    initialLoadAnimation = true,
}) {
    const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);
    const [isNavGlowActive, setIsNavGlowActive] = useState(false);
    const [currentHref, setCurrentHref] = useState(() => window.location.href);
    const circleRefs = useRef([]);
    const timelineRefs = useRef([]);
    const activeTweenRefs = useRef([]);
    const logoRef = useRef(null);
    const logoTweenRef = useRef(null);
    const mobileMenuRef = useRef(null);
    const navItemsRef = useRef(null);

    const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    useEffect(() => {
        const layout = () => {
            circleRefs.current.forEach((circle, index) => {
                if (!circle?.parentElement) {
                    return;
                }

                const pill = circle.parentElement;
                const { width, height } = pill.getBoundingClientRect();

                timelineRefs.current[index]?.kill();
                activeTweenRefs.current[index]?.kill();

                if (!width || !height) {
                    timelineRefs.current[index] = null;
                    activeTweenRefs.current[index] = null;

                    return;
                }

                const radius = ((width * width) / 4 + height * height) / (2 * height);
                const diameter = Math.ceil(2 * radius) + 2;
                const offset = Math.ceil(radius - Math.sqrt(Math.max(0, radius * radius - (width * width) / 4))) + 1;
                const originY = diameter - offset;

                circle.style.width = `${diameter}px`;
                circle.style.height = `${diameter}px`;
                circle.style.bottom = `-${offset}px`;

                gsap.set(circle, {
                    xPercent: -50,
                    scale: 0,
                    transformOrigin: `50% ${originY}px`,
                });

                const label = pill.querySelector('.pill-label');
                const hoverLabel = pill.querySelector('.pill-label-hover');

                if (label) {
                    gsap.set(label, { y: 0 });
                }

                if (hoverLabel) {
                    gsap.set(hoverLabel, { y: Math.ceil(height + 20), opacity: 0 });
                }

                const timeline = gsap.timeline({ paused: true });

                timeline.to(circle, {
                    scale: 1.2,
                    xPercent: -50,
                    duration: 0.35,
                    ease,
                    overwrite: 'auto',
                }, 0);

                if (label) {
                    timeline.to(label, {
                        y: -(height + 8),
                        duration: 0.3,
                        ease,
                        overwrite: 'auto',
                    }, 0);
                }

                if (hoverLabel) {
                    timeline.to(hoverLabel, {
                        y: 0,
                        opacity: 1,
                        duration: 0.3,
                        ease,
                        overwrite: 'auto',
                    }, 0);
                }

                timelineRefs.current[index] = timeline;
            });
        };

        const handleResize = () => layout();
        const initialTweens = [];

        layout();
        window.addEventListener('resize', handleResize);
        document.fonts?.addEventListener('loadingdone', handleResize);

        if (initialLoadAnimation && !prefersReducedMotion()) {
            if (logoRef.current) {
                gsap.set(logoRef.current, { scale: 0, opacity: 0 });
                initialTweens.push(gsap.to(logoRef.current, {
                    scale: 1,
                    opacity: 1,
                    duration: 0.45,
                    ease: 'power2.out',
                }));
            }

            if (navItemsRef.current) {
                const listItems = navItemsRef.current.querySelectorAll('li');
                gsap.set(listItems, { opacity: 0, x: -20 });
                initialTweens.push(gsap.to(listItems, {
                    opacity: 1,
                    x: 0,
                    duration: 0.35,
                    stagger: 0.04,
                    ease: 'power2.out',
                    delay: 0.08,
                }));
            }
        }

        return () => {
            window.removeEventListener('resize', handleResize);
            document.fonts?.removeEventListener('loadingdone', handleResize);
            initialTweens.forEach((tween) => tween.kill());
            timelineRefs.current.forEach((timeline) => timeline?.kill());
            activeTweenRefs.current.forEach((tween) => tween?.kill());
            logoTweenRef.current?.kill();

            if (mobileMenuRef.current) {
                gsap.killTweensOf(mobileMenuRef.current);
            }
        };
    }, [ease, initialLoadAnimation, items]);

    useEffect(() => {
        const updateCurrentHref = () => setCurrentHref(window.location.href);

        window.addEventListener('hashchange', updateCurrentHref);
        window.addEventListener('popstate', updateCurrentHref);

        return () => {
            window.removeEventListener('hashchange', updateCurrentHref);
            window.removeEventListener('popstate', updateCurrentHref);
        };
    }, []);

    const handleEnter = (index) => {
        if (prefersReducedMotion()) {
            return;
        }

        const timeline = timelineRefs.current[index];

        if (!timeline) {
            return;
        }

        activeTweenRefs.current[index]?.kill();
        activeTweenRefs.current[index] = timeline.tweenTo(timeline.duration(), {
            duration: 0.3,
            ease,
            overwrite: 'auto',
        });
    };

    const handleLeave = (index) => {
        if (prefersReducedMotion()) {
            return;
        }

        const timeline = timelineRefs.current[index];

        if (!timeline) {
            return;
        }

        activeTweenRefs.current[index]?.kill();
        activeTweenRefs.current[index] = timeline.tweenTo(0, {
            duration: 0.24,
            ease,
            overwrite: 'auto',
        });
    };

    const handleLogoEnter = () => {
        if (!logoRef.current || prefersReducedMotion()) {
            return;
        }

        logoTweenRef.current?.kill();
        logoTweenRef.current = gsap.to(logoRef.current, {
            rotate: 360,
            duration: 0.55,
            ease: 'power2.inOut',
            overwrite: 'auto',
            onComplete: () => gsap.set(logoRef.current, { rotate: 0 }),
        });
    };

    const toggleMobileMenu = () => {
        const menu = mobileMenuRef.current;

        if (!menu) {
            return;
        }

        const shouldOpen = !isMobileMenuOpen;
        setIsMobileMenuOpen(shouldOpen);

        if (shouldOpen) {
            gsap.set(menu, { display: 'block', autoAlpha: 0, y: -16 });
            gsap.to(menu, {
                autoAlpha: 1,
                y: 0,
                duration: prefersReducedMotion() ? 0 : 0.25,
                ease,
            });

            return;
        }

        closeMobileMenu();
    };

    const closeMobileMenu = () => {
        const menu = mobileMenuRef.current;
        setIsMobileMenuOpen(false);

        if (!menu) {
            return;
        }

        if (prefersReducedMotion()) {
            gsap.set(menu, { display: 'none', autoAlpha: 0, y: 0 });

            return;
        }

        gsap.to(menu, {
            autoAlpha: 0,
            y: -16,
            duration: 0.2,
            ease: 'power2.inOut',
            onComplete: () => gsap.set(menu, { display: 'none' }),
        });
    };

    const handleNavPointerMove = (event) => {
        const container = navItemsRef.current;

        if (!container) {
            return;
        }

        const rect = container.getBoundingClientRect();
        const x = event.clientX - rect.left;
        const y = event.clientY - rect.top;

        container.style.setProperty('--mouse-x', `${x.toFixed(1)}px`);
        container.style.setProperty('--mouse-y', `${y.toFixed(1)}px`);

        if (!isNavGlowActive) {
            setIsNavGlowActive(true);
        }
    };

    const handleNavPointerLeave = () => {
        setIsNavGlowActive(false);
    };

    const isActive = (href) => new URL(href, currentHref).href === currentHref;
    const cssVars = {
        '--base': baseColor,
        '--pill-bg': pillColor,
        '--hover-text': hoveredPillTextColor,
        '--pill-text': pillTextColor,
        '--nav-h': '40px',
        '--pill-pad-x': '12px',
        '--pill-gap': '4px',
    };

    return (
        <div
            className="relative z-[60] flex min-w-0 items-center justify-between gap-3 md:static"
            style={cssVars}
        >
            <a
                href={homeHref}
                className="group flex shrink-0 items-center gap-2.5 text-sm font-bold text-white"
                onMouseEnter={handleLogoEnter}
            >
                <span
                    ref={logoRef}
                    className="flex h-8 w-8 items-center justify-center rounded-full bg-[#1a0505]"
                    aria-hidden="true"
                >
                    <span className="h-3.5 w-3.5 rotate-45 rounded-sm bg-[#ef233c]" />
                </span>
                <span>
                    Nexus<span className="text-[#ef233c]">AI</span>
                    <span className="ml-1.5 text-zinc-400">Event</span>
                </span>
            </a>

            <nav className="hidden min-w-0 justify-center md:absolute md:left-1/2 md:top-1/2 md:z-[60] md:flex md:-translate-x-1/2 md:-translate-y-1/2" aria-label="Navigasi utama">
                <div
                    ref={navItemsRef}
                    onPointerMove={handleNavPointerMove}
                    onPointerLeave={handleNavPointerLeave}
                    className={`group/nav pill-nav-shell relative flex h-[var(--nav-h)] items-center overflow-hidden rounded-full px-[5px]${isNavGlowActive ? ' is-glow-active' : ''}`}
                >
                    <span
                        className="animate-border-spin pointer-events-none absolute inset-0 z-0 rounded-full"
                        style={{
                            '--gradient-angle': '0deg',
                            background: 'conic-gradient(from var(--gradient-angle), transparent 0%, #ef233c 38%, #ff8fa3 50%, #ef233c 58%, transparent 66%, transparent 100%)',
                        }}
                        aria-hidden="true"
                    />
                    <span
                        className="pointer-events-none absolute inset-[1.5px] z-[1] rounded-full"
                        style={{ background: 'var(--base)' }}
                        aria-hidden="true"
                    />
                    <span className="pill-nav-cursor-glow inset-[1.5px]" aria-hidden="true" />
                    <span
                        className="pointer-events-none absolute inset-[1.5px] z-[2] rounded-full bg-[radial-gradient(circle_at_50%_0%,rgba(255,143,163,0.22)_0%,transparent_65%)] opacity-0 transition-opacity duration-500 group-hover/nav:opacity-100"
                        aria-hidden="true"
                    />
                    <span className="pill-nav-cursor-border" aria-hidden="true" />
                    <ul className="relative z-[4] m-0 flex h-full list-none items-stretch p-0" style={{ gap: 'var(--pill-gap)' }}>
                        {items.map((item, index) => {
                            const active = isActive(item.href);

                            return (
                                <li key={item.href} className="flex items-center">
                                    <a
                                        href={item.href}
                                        aria-label={item.ariaLabel || item.label}
                                        aria-current={active ? 'page' : undefined}
                                        className="group relative box-border inline-flex h-[calc(var(--nav-h)-10px)] cursor-pointer items-center justify-center self-center overflow-hidden rounded-full font-medium uppercase tracking-wide no-underline transition-colors duration-200 hover:z-10 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#ef233c]"
                                        style={{
                                            background: 'var(--pill-bg)',
                                            color: 'var(--pill-text)',
                                            paddingLeft: 'var(--pill-pad-x)',
                                            paddingRight: 'var(--pill-pad-x)',
                                        }}
                                        onMouseEnter={() => handleEnter(index)}
                                        onMouseLeave={() => handleLeave(index)}
                                        onFocus={() => handleEnter(index)}
                                        onBlur={() => handleLeave(index)}
                                    >
                                        <span
                                            ref={(element) => {
                                                circleRefs.current[index] = element;
                                            }}
                                            className="absolute bottom-0 left-1/2 z-[1] block rounded-full"
                                            style={{ background: 'var(--base)', willChange: 'transform' }}
                                            aria-hidden="true"
                                        />
                                        <span className="relative z-[2] inline-block overflow-hidden py-0.5 text-xs leading-none">
                                            <span className="pill-label relative z-[2] inline-block" style={{ willChange: 'transform' }}>
                                                {item.label}
                                            </span>
                                            <span
                                                className="pill-label-hover absolute left-0 top-0 z-[3] inline-block w-full text-center"
                                                style={{ color: 'var(--hover-text)', willChange: 'transform, opacity' }}
                                                aria-hidden="true"
                                            >
                                                {item.label}
                                            </span>
                                        </span>
                                        {active && (
                                            <span
                                                className="absolute bottom-0.5 left-1/2 z-[4] h-1 w-1 -translate-x-1/2 rounded-full"
                                                style={{ background: 'var(--base)' }}
                                                aria-hidden="true"
                                            />
                                        )}
                                    </a>
                                </li>
                            );
                        })}
                    </ul>
                </div>
            </nav>

            <button
                type="button"
                onClick={toggleMobileMenu}
                aria-label={isMobileMenuOpen ? 'Tutup menu' : 'Buka menu'}
                aria-expanded={isMobileMenuOpen}
                aria-controls="participant-mobile-menu"
                className="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-white transition-transform active:scale-90 md:hidden"
                style={{ background: 'var(--base)' }}
            >
                <svg
                    width="20"
                    height="20"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    strokeWidth="2"
                    strokeLinecap="round"
                    aria-hidden="true"
                >
                    {isMobileMenuOpen
                        ? <path d="M18 6 6 18M6 6l12 12" />
                        : <path d="M4 6h16M4 12h16M4 18h16" />}
                </svg>
            </button>

            <div
                id="participant-mobile-menu"
                ref={mobileMenuRef}
                className="absolute left-0 right-0 top-full z-[999] mt-2 hidden overflow-hidden rounded-2xl border border-white/10 shadow-2xl md:hidden"
                style={{ background: 'var(--base)' }}
            >
                <ul className="m-0 flex list-none flex-col gap-1 p-2">
                    {items.map((item) => {
                        const active = isActive(item.href);

                        return (
                            <li key={item.href}>
                                <a
                                    href={item.href}
                                    aria-current={active ? 'page' : undefined}
                                    className={`block rounded-xl px-5 py-3 text-sm font-semibold uppercase tracking-widest transition-colors ${
                                        active
                                            ? 'bg-white text-zinc-950'
                                            : 'text-white/75 hover:bg-white/10 hover:text-white'
                                    }`}
                                    onClick={closeMobileMenu}
                                >
                                    {item.label}
                                </a>
                            </li>
                        );
                    })}
                </ul>
            </div>
        </div>
    );
}
