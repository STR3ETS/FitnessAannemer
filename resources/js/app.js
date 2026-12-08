import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';
import { UTM_VELDEN, bepaalHerkomst } from './herkomst';

gsap.registerPlugin(ScrollTrigger);

// ===== UTM Tracking (sitebreed) =====
(function () {
    const utmParams = UTM_VELDEN;
    const dertigDagen = 60 * 60 * 24 * 30;
    const zetCookie = (naam, waarde) => {
        document.cookie = `${naam}=${encodeURIComponent(waarde)};path=/;max-age=${waarde ? dertigDagen : 0};SameSite=Lax`;
    };

    const herkomst = bepaalHerkomst(window.location.href, document.referrer);

    if (herkomst) {
        utmParams.forEach(p => zetCookie(p, herkomst[p]));
    } else if (!document.referrer) {
        const hasExisting = utmParams.some(p => document.cookie.match(new RegExp('(?:^|; )' + p + '=')));
        if (!hasExisting) {
            zetCookie('utm_source', 'direct');
            zetCookie('utm_medium', 'none');
        }
    }

    // Fill hidden UTM fields if present on page
    function fillUtmFields() {
        utmParams.forEach(p => {
            const field = document.querySelector(`input[name="${p}"]`);
            if (field) {
                const match = document.cookie.match(new RegExp('(?:^|; )' + p + '=([^;]*)'));
                if (match) field.value = decodeURIComponent(match[1]);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', fillUtmFields);
    } else {
        fillUtmFields();
    }
})();

// ===== Lenis smooth scroll =====
const lenis = new Lenis({
    duration: 1.2,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    smoothWheel: true,
});

lenis.on('scroll', ScrollTrigger.update);

gsap.ticker.add((time) => {
    lenis.raf(time * 1000);
});
gsap.ticker.lagSmoothing(0);

// ===== Loading screen =====
const loadingScreen = document.getElementById('loading-screen');
if (loadingScreen) {
    const dismiss = () => {
        loadingScreen.style.opacity = '0';
        setTimeout(() => {
            loadingScreen.remove();
            ScrollTrigger.refresh();
        }, 500);
    };
    window.addEventListener('load', dismiss);
    setTimeout(dismiss, 3000);
}

// ===== Lazy-load videos =====
function loadVideo(video) {
    if (!video || !video.dataset.src) return;
    video.preload = 'auto';
    video.src = video.dataset.src;
    delete video.dataset.src;
    video.classList.remove('lazy-video');
}

const standaloneVideos = document.querySelectorAll('video.lazy-video');
if (standaloneVideos.length) {
    const skipSelectors = '.video-card video, .project-arc-card video, .horizontal-panel video';
    const videoObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const video = entry.target;
                loadVideo(video);
                video.play().catch(() => {});
                videoObserver.unobserve(video);
            }
        });
    }, { rootMargin: '1500px 0px' });

    standaloneVideos.forEach(video => {
        if (!video.matches('.video-card video, .project-arc-card video, .horizontal-panel video')) {
            videoObserver.observe(video);
        }
    });
}

// ===== Klantcitaten: om de zes seconden het volgende citaat =====
document.querySelectorAll('.review-rotator').forEach((rotator) => {
    const citaten = rotator.querySelectorAll('.review-quote');
    if (citaten.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let huidig = 0;
    setInterval(() => {
        citaten[huidig].classList.replace('opacity-100', 'opacity-0');
        citaten[huidig].setAttribute('aria-hidden', 'true');
        huidig = (huidig + 1) % citaten.length;
        citaten[huidig].classList.replace('opacity-0', 'opacity-100');
        citaten[huidig].removeAttribute('aria-hidden');
    }, 6000);
});

// ===== TikTok-video's: de speler laadt pas na een klik op de still =====
document.querySelectorAll('.tiktok-facade').forEach((button) => {
    button.addEventListener('click', () => {
        const iframe = document.createElement('iframe');
        iframe.src = `https://www.tiktok.com/player/v1/${button.dataset.tiktokId}?autoplay=1&music_info=0&description=0&rel=0`;
        iframe.allow = 'autoplay; fullscreen; encrypted-media; picture-in-picture';
        iframe.allowFullscreen = true;
        iframe.title = button.getAttribute('aria-label');
        iframe.className = 'absolute inset-0 w-full h-full border-0';
        button.replaceWith(iframe);
    }, { once: true });
});

// ===== YouTube-video's: de speler (zonder cookies) laadt pas na een klik op de still =====
document.querySelectorAll('.yt-facade').forEach((button) => {
    button.addEventListener('click', () => {
        const iframe = document.createElement('iframe');
        iframe.src = `https://www.youtube-nocookie.com/embed/${button.dataset.youtubeId}?autoplay=1&rel=0&modestbranding=1&playsinline=1`;
        iframe.allow = 'autoplay; fullscreen; encrypted-media; picture-in-picture';
        iframe.allowFullscreen = true;
        iframe.title = button.getAttribute('aria-label');
        iframe.className = 'absolute inset-0 w-full h-full border-0';
        button.replaceWith(iframe);
    }, { once: true });
});

// ===== Landingspagina strategiesessie =====
// Knoppen naar #aanvragen scrollen soepel mee met Lenis.
document.querySelectorAll('.lp-strategie a[href^="#"], #main-footer a[href^="#"], a[href="#aanvragen"]').forEach((link) => {
    const doel = document.querySelector(link.getAttribute('href'));
    if (!doel) return;
    link.addEventListener('click', (e) => {
        e.preventDefault();
        lenis.scrollTo(doel, { offset: -16 });
    });
});

// Stap 1 is ons formulier (lead naar Odoo), stap 2 de Google Agenda-afsprakenplanner.
document.querySelectorAll('.strategiesessie-form').forEach((form) => {
    const kaart = form.parentElement;
    const fout = form.querySelector('.ss-fout');
    const knop = form.querySelector('button[type="submit"]');
    const knopTekst = knop.innerHTML;

    const toonFout = (tekst, veld) => {
        fout.textContent = tekst;
        fout.classList.remove('hidden');
        if (veld) veld.focus();
    };

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        fout.classList.add('hidden');

        const leeg = [...form.querySelectorAll('[required]')].find((veld) => !veld.value.trim());
        if (leeg) {
            const naam = leeg.closest('label')?.firstChild?.textContent.replace('*', '').trim().toLowerCase();
            return toonFout(`Vul je ${naam} in.`, leeg);
        }
        const email = form.querySelector('[name="email"]');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            return toonFout('Vul een geldig e-mailadres in.', email);
        }

        knop.disabled = true;
        knop.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-sm"></i> Even geduld...';

        let antwoord;
        try {
            const res = await fetch('/api/strategiesessie', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify(Object.fromEntries(new FormData(form))),
            });
            antwoord = await res.json().catch(() => ({}));
            if (!res.ok) {
                const eersteFout = antwoord.errors ? Object.values(antwoord.errors)[0][0] : null;
                throw new Error(eersteFout || 'Er ging iets mis bij het versturen.');
            }
        } catch (err) {
            knop.disabled = false;
            knop.innerHTML = knopTekst;
            return toonFout(`${err.message} Probeer het opnieuw of bel ons op (085) 060 - 9981.`);
        }

        const waarde = Number(form.dataset.waarde) || 0;
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({ event: 'generate_lead', conversion_value: waarde, conversion_currency: 'EUR', dienst: 'strategiesessie' });
        if (typeof window.fbq === 'function') window.fbq('track', 'Lead', { value: waarde, currency: 'EUR' });

        const stap2 = kaart.querySelector('.ss-stap2');
        if (antwoord.agenda_url) {
            const iframe = document.createElement('iframe');
            iframe.src = antwoord.agenda_url;
            iframe.title = 'Kies een moment voor je strategiesessie';
            iframe.className = 'w-full h-[900px] border-0 rounded-lg';
            kaart.querySelector('.ss-agenda-plek').appendChild(iframe);
            kaart.querySelector('.ss-agenda').classList.remove('hidden');
            kaart.querySelectorAll('.ss-stap').forEach((stap) => stap.classList.toggle('is-actief', stap.dataset.stap === '2'));
        } else {
            kaart.querySelector('.ss-bellen').classList.remove('hidden');
            kaart.querySelector('.ss-stappen').classList.add('hidden');
        }
        form.remove();
        stap2.classList.remove('hidden');
        stap2.focus({ preventScroll: true });
        lenis.scrollTo(kaart, { offset: -16 });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    // ===== Fixed header: glass on scroll, hide down / show up =====
    const header = document.getElementById('main-header');
    if (header) {
        let lastScrollY = 0;
        let lastDirection = 0;
        let scrollAccum = 0;
        let ticking = false;
        const scrollThreshold = 8;

        // Collect light-background sections for header color swap
        const lightSections = document.querySelectorAll('.horizontal-section, [data-header-light]');

        function updateHeader() {
            const scrollY = window.scrollY;
            const delta = scrollY - lastScrollY;
            const direction = delta > 0 ? 1 : -1;

            // Glass effect after scrolling past 50px
            if (scrollY > 50) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }

            // Detect if header overlaps a light section
            const headerBottom = header.getBoundingClientRect().bottom;
            let onLight = false;
            lightSections.forEach(sec => {
                const rect = sec.getBoundingClientRect();
                if (rect.top < headerBottom && rect.bottom > 0) {
                    onLight = true;
                }
            });
            if (onLight) {
                header.classList.add('is-light');
            } else {
                header.classList.remove('is-light');
            }

            // Hide on scroll down, show on scroll up (only after 200px, with threshold)
            if (direction !== lastDirection) {
                scrollAccum = 0;
                lastDirection = direction;
            }
            scrollAccum += Math.abs(delta);

            if (!header.classList.contains('menu-open')) {
                const heroSection = document.getElementById('hero-scroll');
                const pastHero = !heroSection || scrollY > heroSection.offsetHeight;

                if (pastHero && scrollY > 200 && scrollAccum > scrollThreshold) {
                    if (direction > 0) {
                        header.classList.add('is-hidden');
                    } else {
                        header.classList.remove('is-hidden');
                    }
                } else if (!pastHero || scrollY <= 200) {
                    header.classList.remove('is-hidden');
                }
            }

            lastScrollY = scrollY;
            ticking = false;
        }

        window.addEventListener('scroll', () => {
            if (!ticking) {
                requestAnimationFrame(updateHeader);
                ticking = true;
            }
        }, { passive: true });
    }

    // (reviews marquee removed - now using cinematic testimonial carousel)

    // ===== Fullscreen mobile menu =====
    const mobileToggle = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const iconOpen = document.getElementById('menu-icon-open');
    const iconClose = document.getElementById('menu-icon-close');
    let menuOpen = false;

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', () => {
            menuOpen = !menuOpen;
            if (menuOpen) {
                header.classList.remove('is-hidden');
                header.classList.add('menu-open');
                mobileMenu.classList.remove('invisible', 'pointer-events-none');
                mobileMenu.classList.add('opacity-100');
                document.body.style.overflow = 'hidden';
                iconOpen.classList.add('opacity-0', 'scale-75');
                iconClose.classList.remove('opacity-0', 'scale-75');
                iconClose.classList.add('opacity-100', 'scale-100');
                mobileMenu.querySelectorAll('.mobile-nav-link').forEach((el, i) => {
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                        el.style.opacity = '1';
                        el.style.transform = 'translateY(0)';
                    }, 80 + i * 50);
                });
            } else {
                header.classList.remove('menu-open');
                mobileMenu.classList.remove('opacity-100');
                mobileMenu.classList.add('invisible', 'pointer-events-none');
                document.body.style.overflow = '';
                iconOpen.classList.remove('opacity-0', 'scale-75');
                iconClose.classList.add('opacity-0', 'scale-75');
                iconClose.classList.remove('opacity-100', 'scale-100');
            }
        });

        // Close menu on link click
        mobileMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (menuOpen) mobileToggle.click();
            });
        });
    }

    // ===== Scroll Video Hero =====
    const heroVideo = document.getElementById('hero-video');
    const heroScroll = document.getElementById('hero-scroll');
    const isDesktop = window.innerWidth >= 1024;

    if (heroVideo && heroScroll && isDesktop) {
        heroVideo.preload = 'auto';
        heroVideo.pause();
        heroVideo.currentTime = 0;

        let targetTime = 0;
        let rafId = null;

        function doSeek() {
            rafId = null;
            if (heroVideo.readyState >= 2) {
                heroVideo.currentTime = targetTime;
            }
        }

        ScrollTrigger.create({
            trigger: heroScroll,
            start: 'top top',
            end: 'bottom bottom',
            pin: '#hero-pinned',
            onUpdate: (self) => {
                if (!heroVideo.duration) return;
                const maxTime = heroVideo.duration - 0.3;
                targetTime = Math.min(self.progress * heroVideo.duration, maxTime);
                if (!rafId) {
                    rafId = requestAnimationFrame(doSeek);
                }
            },
        });

        gsap.to('.hero-content', {
            opacity: 0,
            y: -60,
            ease: 'power2.in',
            scrollTrigger: {
                trigger: heroScroll,
                start: '50% top',
                end: 'bottom top',
                scrub: true,
            },
        });
    } else if (heroScroll && !isDesktop) {
        heroScroll.style.height = 'auto';
        const pinned = document.getElementById('hero-pinned');
        if (pinned) pinned.style.position = 'relative';
    }

    // ===== Hero fade-in (subtitle, buttons, stats) =====
    const heroFades = document.querySelectorAll('.hero-fade');
    if (heroFades.length) {
        gsap.set(heroFades, { y: 25, opacity: 0 });
        gsap.to(heroFades, {
            y: 0,
            opacity: 1,
            stagger: 0.15,
            duration: 0.8,
            ease: 'power3.out',
            delay: 1.8, // after typewriter finishes
        });
    }

    const heading = document.getElementById('hero-heading');
    if (heading) {
        const segments = [
            { text: 'De specialist die jouw', primary: false },
            { text: '\n', primary: false },
            { text: 'gym ', primary: false },
            { text: 'ontwerpt', primary: true },
            { text: ' en ', primary: false },
            { text: 'turn key ', primary: true },
            { text: 'inricht.', primary: false },
        ];

        let segmentIndex = 0;
        let charIndex = 0;
        let currentSpan = null;

        function type() {
            if (segmentIndex >= segments.length) return;

            const segment = segments[segmentIndex];

            if (segment.text === '\n') {
                heading.appendChild(document.createElement('br'));
                segmentIndex++;
                setTimeout(type, 80);
                return;
            }

            if (charIndex === 0) {
                currentSpan = document.createElement('span');
                if (segment.primary) {
                    currentSpan.className = 'text-primary';
                }
                heading.appendChild(currentSpan);
            }

            currentSpan.textContent += segment.text[charIndex];
            charIndex++;

            if (charIndex >= segment.text.length) {
                segmentIndex++;
                charIndex = 0;
            }

            setTimeout(type, 45);
        }

        setTimeout(type, 400);
    }

    // Video carousel auto-slide (infinite loop, 9 cards)
    const videoCards = document.querySelectorAll('.video-card');
    if (videoCards.length) {
        const total = videoCards.length;
        let activeIndex = 0;
        const half = Math.floor(total / 2);

        function getCardStep() {
            const w = window.innerWidth;
            if (w < 400) return 105;
            if (w < 640) return 120;
            if (w < 1024) return 155;
            return 190;
        }

        const overlayOpacities = [0, 0.25, 0.50, 0.75, 1];
        const zIndexes = [10, 9, 8, 7, 0];
        const prevOffsets = [];

        function getOffset(i) {
            let offset = ((i - activeIndex) % total + total) % total;
            if (offset > half) offset -= total;
            return offset;
        }

        function applyCard(card, offset) {
            const absOffset = Math.abs(offset);
            const overlay = card.querySelector('.video-overlay');
            const video = card.querySelector('video');
            const step = getCardStep();

            card.style.transform = `translate(calc(-50% + ${offset * step}px), -50%)`;

            if (absOffset <= 2) loadVideo(video);

            if (absOffset === 0) {
                card.classList.add('is-active');
                if (video.src) {
                    video.currentTime = 0;
                    video.play().catch(() => {});
                }
            } else {
                card.classList.remove('is-active');
                if (video.src) video.pause();
            }

            overlay.style.opacity = absOffset < overlayOpacities.length
                ? overlayOpacities[absOffset]
                : 1;

            card.style.zIndex = absOffset < zIndexes.length
                ? zIndexes[absOffset]
                : 0;
        }

        function updateCarousel() {
            const wrapping = [];
            videoCards.forEach((card, i) => {
                const offset = getOffset(i);
                const prev = prevOffsets[i];

                if (prev !== undefined && Math.abs(offset - prev) > half) {
                    card.style.transition = 'none';
                    applyCard(card, offset);
                    wrapping.push(card);
                } else {
                    applyCard(card, offset);
                }

                prevOffsets[i] = offset;
            });

            if (wrapping.length) {
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => {
                        wrapping.forEach(card => card.style.transition = '');
                    });
                });
            }
        }

        videoCards.forEach((card, i) => {
            card.style.transition = 'none';
            const offset = getOffset(i);
            applyCard(card, offset);
            prevOffsets[i] = offset;
        });
        videoCards[0].offsetHeight;
        videoCards.forEach(card => card.style.transition = '');

        setInterval(() => {
            activeIndex = (activeIndex + 1) % total;
            updateCarousel();
        }, 5000);

        window.addEventListener('resize', () => {
            videoCards.forEach((card, i) => {
                card.style.transition = 'none';
                applyCard(card, getOffset(i));
            });
            videoCards[0].offsetHeight;
            videoCards.forEach(card => card.style.transition = '');
        });
    }

    // ===== Social/video section fade-in =====
    const socialFades = document.querySelectorAll('.social-fade');
    if (socialFades.length) {
        gsap.set(socialFades, { y: 40, opacity: 0 });
        ScrollTrigger.create({
            trigger: '#social-section',
            start: 'top 75%',
            onEnter: () => {
                gsap.to(socialFades, {
                    y: 0,
                    opacity: 1,
                    stagger: 0.12,
                    duration: 0.8,
                    ease: 'power3.out',
                });
            },
            once: true,
        });
    }

    // Horizontal scroll section
    const track = document.querySelector('.horizontal-track');
    if (track && window.innerWidth >= 1024) {
        // Desktop: GSAP horizontal pinned scroll
        const getScrollDistance = () => track.scrollWidth - window.innerWidth;

        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: '.horizontal-section',
                pin: true,
                scrub: 1,
                end: () => '+=' + getScrollDistance(),
                invalidateOnRefresh: true,
            },
        });

        tl.to(track, {
            x: () => -getScrollDistance(),
            ease: 'none',
        }, 0);

        // "Black hole" reveal: content gets pulled into place from the right
        const panels = gsap.utils.toArray('.horizontal-panel');
        panels.forEach((panel, i) => {
            const panelVideos = panel.querySelectorAll('video[data-src]');
            if (i === 0) {
                panelVideos.forEach(v => { loadVideo(v); v.play().catch(() => {}); });
                return;
            }

            const inner = panel.querySelector('.max-w-7xl');
            if (!inner) return;

            // Main content blocks (text side + video side)
            gsap.from(gsap.utils.toArray(inner.children), {
                x: 400,
                opacity: 0,
                scale: 0.7,
                rotation: 4,
                stagger: 0.15,
                scrollTrigger: {
                    trigger: panel,
                    containerAnimation: tl,
                    start: 'left 85%',
                    end: 'left 25%',
                    scrub: 1,
                    onEnter: () => panelVideos.forEach(v => { loadVideo(v); v.play().catch(() => {}); }),
                },
            });

            // Background step number - parallax, slides in faster
            const bgNumber = panel.querySelector(':scope > span');
            if (bgNumber) {
                gsap.from(bgNumber, {
                    x: 600,
                    opacity: 0,
                    scrollTrigger: {
                        trigger: panel,
                        containerAnimation: tl,
                        start: 'left 95%',
                        end: 'left 40%',
                        scrub: 1,
                    },
                });
            }
        });

        // SVG sketch progressive draw - per panel
        panels.forEach((panel, i) => {
            const drawLines = gsap.utils.toArray(panel.querySelectorAll('.draw-line'));
            if (!drawLines.length) return;

            drawLines.forEach(el => {
                const len = el.getTotalLength();
                gsap.set(el, { strokeDasharray: len, strokeDashoffset: len });
            });

            gsap.to(drawLines, {
                strokeDashoffset: 0,
                stagger: 0.015,
                scrollTrigger: {
                    trigger: panel,
                    containerAnimation: tl,
                    start: i === 0 ? 'center 60%' : 'left 75%',
                    end: i === 0 ? 'center -20%' : 'left 10%',
                    scrub: 1,
                },
            });
        });
    } else if (track) {
        // Mobile: simple fade-in for each panel as it scrolls into view
        const panels = gsap.utils.toArray('.horizontal-panel');
        panels.forEach((panel) => {
            const inner = panel.querySelector('.max-w-7xl');
            if (!inner) return;
            const panelVideos = panel.querySelectorAll('video[data-src]');

            gsap.from(gsap.utils.toArray(inner.children), {
                y: 40,
                opacity: 0,
                stagger: 0.1,
                duration: 0.8,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: panel,
                    start: 'top 80%',
                    once: true,
                    onEnter: () => panelVideos.forEach(v => { loadVideo(v); v.play().catch(() => {}); }),
                },
            });
        });
    }

    // ===== Brands Section =====
    const brandsSection = document.querySelector('.brands-section');
    if (brandsSection) {
        // Heading + misc fade-ups
        const brandsFades = document.querySelectorAll('.brands-fade');
        gsap.set(brandsFades, { y: 60, opacity: 0 });
        ScrollTrigger.create({
            trigger: '.brands-section',
            start: 'top 75%',
            onEnter: () => {
                gsap.to(brandsFades, {
                    y: 0,
                    opacity: 1,
                    stagger: 0.12,
                    duration: 1,
                    ease: 'power3.out',
                });
            },
            once: true,
        });

        // Stats counter animation
        document.querySelectorAll('.brand-counter').forEach(counter => {
            const target = parseInt(counter.dataset.target, 10);

            gsap.to(counter, {
                innerText: target,
                duration: 2,
                ease: 'power2.out',
                snap: { innerText: 1 },
                scrollTrigger: {
                    trigger: counter,
                    start: 'top 85%',
                },
                modifiers: {
                    innerText: v => {
                        const n = Math.round(parseFloat(v));
                        return n >= 1000 ? n.toLocaleString('nl-NL') : n;
                    },
                },
            });
        });

    }

    // ===== Complete Club Section =====
    const clubSection = document.querySelector('.complete-club-section');
    if (clubSection) {
        const clubFades = document.querySelectorAll('.club-fade');
        gsap.set(clubFades, { y: 40, opacity: 0 });
        ScrollTrigger.create({
            trigger: '.complete-club-section',
            start: 'top 75%',
            onEnter: () => {
                gsap.to(clubFades, {
                    y: 0,
                    opacity: 1,
                    stagger: 0.08,
                    duration: 0.7,
                    ease: 'power3.out',
                });
            },
            once: true,
        });
    }

    // ===== Diensten Section =====
    const dienstCards = document.querySelectorAll('.dienst-card');
    if (dienstCards.length) {
        const dienstenFades = document.querySelectorAll('.diensten-fade');

        ScrollTrigger.create({
            trigger: '.diensten-section',
            start: 'top 75%',
            onEnter: () => {
                gsap.to(dienstenFades, {
                    y: 0,
                    opacity: 1,
                    stagger: 0.12,
                    duration: 0.8,
                    ease: 'power3.out',
                });
                gsap.to(dienstCards, {
                    y: 0,
                    opacity: 1,
                    stagger: 0.12,
                    duration: 0.8,
                    ease: 'power3.out',
                    delay: 0.25,
                });
            },
            once: true,
        });
    }

    // ===== Projects Section - Sticky Scroll Showcase =====
    const projectsSection = document.querySelector('.projects-section');
    if (projectsSection) {
        const items = document.querySelectorAll('.project-item');

        // Heading entrance (both mobile & desktop)
        const projectHeadings = document.querySelectorAll('.project-heading');
        gsap.set(projectHeadings, { y: 40, opacity: 0 });
        ScrollTrigger.create({
            trigger: '.projects-section',
            start: 'top 80%',
            onEnter: () => {
                gsap.to(projectHeadings, {
                    y: 0,
                    opacity: 1,
                    stagger: 0.12,
                    duration: 1,
                    ease: 'power3.out',
                });
            },
            once: true,
        });

        if (window.innerWidth >= 1024) {
            // Desktop: Sticky video showcase with crossfade
            const projectShowcase = document.querySelector('.project-showcase');
            const vids = document.querySelectorAll('.project-vid');
            const dots = document.querySelectorAll('.project-dot');
            const counter = document.querySelector('.project-counter');
            let activeProject = -1;

            // Showcase fade-in (no scale/transform - that breaks sticky)
            gsap.set('.project-showcase', { opacity: 0 });
            ScrollTrigger.create({
                trigger: '.project-showcase',
                start: 'top 85%',
                onEnter: () => {
                    gsap.to('.project-showcase', {
                        opacity: 1,
                        duration: 1,
                        ease: 'power2.out',
                    });
                },
                once: true,
            });

            function switchProject(idx) {
                if (idx === activeProject) return;

                vids.forEach((vid, v) => {
                    if (v === idx) {
                        gsap.to(vid, { opacity: 1, duration: 0.7, ease: 'power2.inOut' });
                        vid.currentTime = 0;
                        vid.play();
                    } else {
                        gsap.to(vid, { opacity: 0, duration: 0.7, ease: 'power2.inOut' });
                    }
                });

                dots.forEach((dot, d) => {
                    if (d === idx) {
                        gsap.to(dot, { height: 32, duration: 0.4, ease: 'power2.out' });
                        dot.classList.add('bg-primary');
                        dot.classList.remove('bg-white/20');
                    } else {
                        gsap.to(dot, { height: 8, duration: 0.4, ease: 'power2.out' });
                        dot.classList.remove('bg-primary');
                        dot.classList.add('bg-white/20');
                    }
                });

                if (counter) {
                    gsap.to(counter, {
                        opacity: 0, y: -20, duration: 0.2, ease: 'power2.in',
                        onComplete: () => {
                            counter.textContent = String(idx + 1).padStart(2, '0');
                            gsap.fromTo(counter,
                                { opacity: 0, y: 20 },
                                { opacity: 0.2, y: 0, duration: 0.3, ease: 'power2.out' }
                            );
                        },
                    });
                }

                activeProject = idx;
            }

            items.forEach((item, i) => {
                ScrollTrigger.create({
                    trigger: item,
                    start: 'top 60%',
                    end: 'bottom 40%',
                    onToggle: ({ isActive }) => {
                        if (isActive) switchProject(i);
                    },
                });
            });

            if (vids.length) {
                vids[0].play();
                switchProject(0);
            }
        } else {
            // Mobile: simple fade-in for each project item
            items.forEach((item) => {
                gsap.from(item, {
                    y: 40,
                    opacity: 0,
                    duration: 0.8,
                    ease: 'power2.out',
                    scrollTrigger: {
                        trigger: item,
                        start: 'top 85%',
                        once: true,
                    },
                });
            });
        }
    }


    // ===== Project arc carousel =====
    const arcCards = document.querySelectorAll('.project-arc-card');
    if (arcCards.length) {
        const arcTotal = arcCards.length; // 9
        const arcStep = 12; // degrees between each card
        const arcHalf = Math.floor(arcTotal / 2); // 4
        let arcActive = 0;
        const arcPrevOffsets = [];

        function getArcOffset(i) {
            let offset = ((i - arcActive) % arcTotal + arcTotal) % arcTotal;
            if (offset > arcHalf) offset -= arcTotal;
            return offset;
        }

        function applyArcCard(card, offset) {
            const absOffset = Math.abs(offset);
            const overlay = card.querySelector('.project-arc-overlay');
            const video = card.querySelector('video');

            card.style.transform = `rotate(${offset * arcStep}deg)`;
            card.style.zIndex = arcTotal - absOffset;

            // Laad alle kaarten die in beeld (kunnen) zijn: ±3 is nog deels zichtbaar, ±4 valt buiten de arc
            if (absOffset <= 3) loadVideo(video);

            if (absOffset === 0) {
                card.classList.add('is-active');
                overlay.style.opacity = 0;
                if (video.src) {
                    video.currentTime = 0;
                    video.play().catch(() => {});
                }
            } else {
                card.classList.remove('is-active');
                overlay.style.opacity = Math.min(0.15 + absOffset * 0.18, 0.85);
                if (video.src) video.pause();
            }
        }

        function updateArc() {
            arcCards.forEach((card, i) => {
                const offset = getArcOffset(i);
                const prev = arcPrevOffsets[i];

                // Wrap: card jumps from ±4 to ∓4 (both far edges, hidden)
                if (prev !== undefined && Math.abs(offset - prev) > arcHalf) {
                    card.style.transition = 'none';
                    applyArcCard(card, offset);
                    card.offsetHeight;
                    card.style.transition = '';
                } else {
                    applyArcCard(card, offset);
                }

                arcPrevOffsets[i] = offset;
            });
        }

        // Initial position without transition
        arcCards.forEach((card, i) => {
            card.style.transition = 'none';
            const offset = getArcOffset(i);
            applyArcCard(card, offset);
            arcPrevOffsets[i] = offset;
        });
        arcCards[0].offsetHeight;
        arcCards.forEach(card => card.style.transition = '');

        setInterval(() => {
            arcActive = (arcActive + 1) % arcTotal;
            updateArc();
        }, 4000);
    }

    // ===== Scroll-velocity marquee boost =====
    const marqueeTweens = [];

    // Breaking news ticker (2 copies → translate -50%)
    const newsTicker = document.querySelector('.marquee');
    if (newsTicker) {
        newsTicker.style.animation = 'none';
        const dist = newsTicker.scrollWidth / 2;
        marqueeTweens.push(gsap.to(newsTicker, {
            x: -dist,
            duration: 20,
            ease: 'none',
            repeat: -1,
        }));
    }

    // Brand logo marquees (3 copies → translate -33.33%)
    document.querySelectorAll('.brands-marquee').forEach(el => {
        const isReverse = el.classList.contains('brands-marquee--reverse');
        el.style.animation = 'none';
        const dist = el.scrollWidth / 3;

        if (isReverse) {
            gsap.set(el, { x: -dist });
            marqueeTweens.push(gsap.to(el, {
                x: 0,
                duration: 40,
                ease: 'none',
                repeat: -1,
            }));
        } else {
            marqueeTweens.push(gsap.to(el, {
                x: -dist,
                duration: 35,
                ease: 'none',
                repeat: -1,
            }));
        }
    });

    // ===== E-book form validation + download =====
    document.querySelectorAll('.ebook-download-form').forEach(form => {
        const naamInput = form.querySelector('input[name="naam"]');
        const emailInput = form.querySelector('input[name="email"]');
        const telefoonInput = form.querySelector('input[name="telefoon"]');
        const errorEl = form.querySelector('.ebook-error');
        const btn = form.querySelector('.ebook-btn');
        const successEl = form.parentElement.querySelector('.ebook-success');
        const ebookSlug = form.dataset.ebookSlug;
        const pdfUrl = form.dataset.pdf;

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            errorEl.classList.add('hidden');

            const naam = naamInput.value.trim();
            const email = emailInput.value.trim();
            const telefoon = telefoonInput.value.trim();

            if (!naam) {
                errorEl.textContent = 'Vul je naam in om het e-book te ontvangen.';
                errorEl.classList.remove('hidden');
                naamInput.focus();
                return;
            }

            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errorEl.textContent = 'Vul een geldig e-mailadres in.';
                errorEl.classList.remove('hidden');
                emailInput.focus();
                return;
            }

            if (!telefoon) {
                errorEl.textContent = 'Vul je telefoonnummer in.';
                errorEl.classList.remove('hidden');
                telefoonInput.focus();
                return;
            }

            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin text-xs"></i> Even geduld...';
            btn.disabled = true;

            // De bedankpagina weet via ?ebook= om welk e-book het gaat (reserve-download, meting per e-book).
            const bedanktUrl = '/bedankt-ebook?ebook=' + encodeURIComponent(ebookSlug);

            const triggerDownload = () => {
                const link = document.createElement('a');
                link.href = pdfUrl;
                link.download = '';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                setTimeout(() => { window.location.href = bedanktUrl + '&via=download'; }, 500);
            };

            // E-books met een mailflow in Odoo komen per mail: dan volgt alleen de bedankpagina.
            // Bij elk ander antwoord (geen mailflow, lead niet in Odoo, fout) krijgt de bezoeker
            // het e-book direct, zodat niemand met lege handen staat.
            const rondAf = (levering) => {
                if (levering === 'mail') {
                    window.location.href = bedanktUrl;
                } else {
                    triggerDownload();
                }
            };

            const utmData = {};
            ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'].forEach(key => {
                const fromUrl = new URLSearchParams(window.location.search).get(key);
                if (fromUrl) { utmData[key] = fromUrl; return; }
                const match = document.cookie.match(new RegExp('(?:^|; )' + key + '=([^;]*)'));
                if (match) utmData[key] = decodeURIComponent(match[1]);
            });

            fetch('/api/ebook-download', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ naam, email, telefoon, ebook: ebookSlug, ...utmData }),
            })
            .then(response => (response.ok ? response.json() : {}))
            .then(data => rondAf(data.levering))
            .catch(() => rondAf('download'));
        });

        [naamInput, emailInput, telefoonInput].forEach(input => {
            input.addEventListener('input', () => {
                errorEl.classList.add('hidden');
                input.classList.remove('border-red-400');
            });
        });
    });

    // ===== Inrichting & Planning: hero =====
    const ipHeroEls = document.querySelectorAll('.ip-hero-el');
    if (ipHeroEls.length) {
        gsap.set(ipHeroEls, { y: 30, opacity: 0 });
        gsap.to(ipHeroEls, {
            y: 0,
            opacity: 1,
            stagger: 0.12,
            duration: 0.8,
            ease: 'power3.out',
            delay: 0.2,
        });
    }

    // ===== Diensten pages: content blocks =====
    document.querySelectorAll('#ip-zonering, #ip-apparatuur, #li-section1, #li-section2, #or-section1, #or-section2, #lf-section1, #lf-section2, #opl-section1, #opl-section2, #opl-section3, #app-section1, #app-section2, #app-section3, #fw-section1, #fw-section2, #fw-section3, #vm-section1, #vm-section2, #vm-section3, #ti-section1, #ti-section2, #ti-section3, #gr-section1, #gr-section2, #gr-section3, #om-section1, #om-section2, #om-section3, #pj-section1, #pj-section2, #pj-section3, #pd-section1, #pd-section2, #pd-section3, #vd-section1, #vd-section2, #vd-section3, #td-section1, #td-section2, #td-section3, #gd-section1, #gd-section2, #gd-section3, #oo-section1, #oo-section2, #oo-section3, #mk-section1, #mk-section2, #mk-section3').forEach((section) => {
        const text = section.querySelector('.ip-block-text');
        const media = section.querySelector('.ip-block-media');
        if (!text && !media) return;

        // Determine direction: text first in DOM = text-left, otherwise text-right
        const textFirst = text && media && text.compareDocumentPosition(media) & Node.DOCUMENT_POSITION_FOLLOWING;

        if (text) gsap.set(text, { x: textFirst ? -50 : 50, opacity: 0 });
        if (media) gsap.set(media, { x: textFirst ? 50 : -50, opacity: 0 });

        ScrollTrigger.create({
            trigger: section,
            start: 'top 75%',
            onEnter: () => {
                if (text) gsap.to(text, { x: 0, opacity: 1, duration: 0.8, ease: 'power3.out' });
                if (media) gsap.to(media, { x: 0, opacity: 1, duration: 0.8, ease: 'power3.out', delay: 0.15 });
            },
            once: true,
        });
    });

    // ===== Diensten pages: process timeline =====
    const ipSteps = document.querySelectorAll('.ip-step');
    if (ipSteps.length) {
        // Heading fade-in
        const ipFades = document.querySelectorAll('.ip-fade');
        const processSection = ipFades.length ? ipFades[0].closest('section') : null;
        gsap.set(ipFades, { y: 30, opacity: 0 });
        if (processSection) {
            ScrollTrigger.create({
                trigger: processSection,
                start: 'top 75%',
                onEnter: () => {
                    gsap.to(ipFades, {
                        y: 0,
                        opacity: 1,
                        stagger: 0.15,
                        duration: 0.8,
                        ease: 'power3.out',
                    });
                },
                once: true,
            });
        }

        // Timeline fill on scroll
        const timelineFill = document.querySelector('.ip-timeline-fill');
        if (timelineFill) {
            const fillSection = timelineFill.closest('section');
            gsap.to(timelineFill, {
                height: '100%',
                ease: 'none',
                scrollTrigger: {
                    trigger: fillSection,
                    start: 'top 60%',
                    end: 'bottom 40%',
                    scrub: 1,
                },
            });
        }

        // Each step: set initial hidden state, then animate on scroll
        ipSteps.forEach((step, i) => {
            const fromLeft = i % 2 === 0;
            const dot = step.querySelector('.ip-dot');
            const content = step.children[0];
            const media = step.querySelector('[class*="lg:pl-16"], [class*="lg:pr-16"]');

            // Set initial state immediately so elements are hidden from the start
            if (dot) gsap.set(dot, { scale: 0, opacity: 0 });
            if (content) gsap.set(content, { x: fromLeft ? -60 : 60, opacity: 0 });
            if (media) gsap.set(media, { x: fromLeft ? 60 : -60, opacity: 0 });

            ScrollTrigger.create({
                trigger: step,
                start: 'top 80%',
                onEnter: () => {
                    if (dot) {
                        gsap.to(dot, { scale: 1, opacity: 1, duration: 0.5, ease: 'back.out(2)' });
                    }
                    if (content) {
                        gsap.to(content, { x: 0, opacity: 1, duration: 0.7, ease: 'power3.out', delay: 0.15 });
                    }
                    if (media) {
                        gsap.to(media, { x: 0, opacity: 1, duration: 0.7, ease: 'power3.out', delay: 0.25 });
                    }
                },
                once: true,
            });
        });
    }

    // ===== Inrichting & Planning: USP cards =====
    const ipUspCards = document.querySelectorAll('.ip-usp-card');
    if (ipUspCards.length) {
        gsap.from('.ip-usp-fade', {
            y: 30,
            opacity: 0,
            stagger: 0.12,
            duration: 0.8,
            ease: 'power3.out',
            scrollTrigger: { trigger: '#ip-usps', start: 'top 75%' },
        });

        ipUspCards.forEach((card, i) => {
            ScrollTrigger.create({
                trigger: card,
                start: 'top 85%',
                onEnter: () => {
                    gsap.fromTo(card,
                        { opacity: 0, y: 50, scale: 0.95 },
                        { opacity: 1, y: 0, scale: 1, duration: 0.6, ease: 'power3.out', delay: (i % 3) * 0.1 }
                    );
                },
                once: true,
            });
        });
    }

    // Boost timeScale based on scroll velocity
    if (marqueeTweens.length) {
        let scrollVelocity = 0;

        ScrollTrigger.create({
            onUpdate: (self) => {
                scrollVelocity = Math.abs(self.getVelocity());
            },
        });

        gsap.ticker.add(() => {
            const target = gsap.utils.clamp(1, 8, 1 + scrollVelocity / 400);
            marqueeTweens.forEach(tw => {
                const cur = tw.timeScale();
                tw.timeScale(cur + (target - cur) * 0.018);
            });
            scrollVelocity *= 0.97;
        });
    }
});
