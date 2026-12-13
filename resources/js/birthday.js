import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Swal from 'sweetalert2';
import confetti from 'canvas-confetti';
import { createIcons, icons } from 'lucide';

gsap.registerPlugin(ScrollTrigger);

function launchHeartConfetti(burstCount = 2) {
    const colors = ['#EC4899', '#F472B6', '#A855F7', '#D4AF7A', '#FFF1F2'];
    let heartShape = null;

    if (typeof confetti.shapeFromText === 'function') {
        heartShape = confetti.shapeFromText({ text: '❤️', scalar: 2 });
    }

    for (let i = 0; i < burstCount; i++) {
        setTimeout(() => {
            confetti({
                particleCount: 55,
                spread: 80,
                origin: { y: 0.62, x: i % 2 === 0 ? 0.35 : 0.65 },
                colors,
                shapes: heartShape ? [heartShape, 'circle'] : ['circle'],
                scalar: heartShape ? 1.35 : 1,
            });
        }, i * 260);
    }
}

class RomanticMusicEngine {
    constructor(audioEl, musicUrl) {
        this.audioEl = audioEl;
        this.musicUrl = musicUrl;
        this.isPlaying = false;
        this.isMuted = sessionStorage.getItem('pallabi_music_muted') === '1';
        this.audioCtx = null;
        this.melodyTimer = null;
        this.step = 0;
        this.masterGain = null;
        // Gentle Cmaj7 -> Am7 -> Fmaj7 -> G6 romantic music-box arpeggio (Hz)
        this.notes = [
            261.63, 329.63, 392.0, 493.88,
            220.0, 261.63, 329.63, 392.0,
            174.61, 220.0, 261.63, 329.63,
            196.0, 246.94, 293.66, 392.0,
        ];

        if (this.audioEl) {
            this.audioEl.muted = this.isMuted;
            this.audioEl.volume = 0.45;
        }
    }

    async togglePlay() {
        if (this.isPlaying) {
            this.pause();
        } else {
            await this.play();
        }
        return this.isPlaying;
    }

    async play() {
        if (this.musicUrl && this.audioEl) {
            try {
                await this.audioEl.play();
                this.isPlaying = true;
            } catch {
                this.startSynth();
            }
        } else {
            this.startSynth();
        }
        this.syncUI();
    }

    pause() {
        if (this.audioEl && !this.audioEl.paused) {
            this.audioEl.pause();
        }
        this.stopSynth();
        this.isPlaying = false;
        this.syncUI();
    }

    toggleMute() {
        this.isMuted = !this.isMuted;
        sessionStorage.setItem('pallabi_music_muted', this.isMuted ? '1' : '0');
        if (this.audioEl) {
            this.audioEl.muted = this.isMuted;
        }
        if (this.masterGain && this.audioCtx) {
            this.masterGain.gain.setTargetAtTime(this.isMuted ? 0 : 0.08, this.audioCtx.currentTime, 0.05);
        }
        this.syncUI();
    }

    startSynth() {
        const AudioCtx = window.AudioContext || window.webkitAudioContext;
        if (!AudioCtx) return;

        if (!this.audioCtx) {
            this.audioCtx = new AudioCtx();
            this.masterGain = this.audioCtx.createGain();
            this.masterGain.gain.value = this.isMuted ? 0 : 0.08;
            this.masterGain.connect(this.audioCtx.destination);
        }

        if (this.audioCtx.state === 'suspended') {
            this.audioCtx.resume();
        }

        this.stopSynth();
        this.isPlaying = true;

        const playNote = () => {
            if (!this.isPlaying || !this.audioCtx || !this.masterGain) return;
            const now = this.audioCtx.currentTime;
            const osc = this.audioCtx.createOscillator();
            const env = this.audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(this.notes[this.step % this.notes.length], now);
            env.gain.setValueAtTime(0.0001, now);
            env.gain.exponentialRampToValueAtTime(0.65, now + 0.08);
            env.gain.exponentialRampToValueAtTime(0.0001, now + 1.35);
            osc.connect(env);
            env.connect(this.masterGain);
            osc.start(now);
            osc.stop(now + 1.4);
            this.step++;
        };

        playNote();
        this.melodyTimer = window.setInterval(playNote, 680);
    }

    stopSynth() {
        if (this.melodyTimer) {
            clearInterval(this.melodyTimer);
            this.melodyTimer = null;
        }
    }

    syncUI() {
        document.querySelectorAll('[data-music-play]').forEach((btn) => {
            const label = btn.querySelector('[data-music-label]');
            const playIcon = btn.querySelector('[data-icon-play]');
            const pauseIcon = btn.querySelector('[data-icon-pause]');
            if (label) {
                label.textContent = this.isPlaying ? 'Pause Music' : 'Play Music';
            }
            if (playIcon && pauseIcon) {
                playIcon.classList.toggle('hidden', this.isPlaying);
                pauseIcon.classList.toggle('hidden', !this.isPlaying);
            }
            btn.setAttribute('aria-pressed', this.isPlaying ? 'true' : 'false');
        });

        document.querySelectorAll('[data-music-mute]').forEach((btn) => {
            const unmutedIcon = btn.querySelector('[data-icon-volume]');
            const mutedIcon = btn.querySelector('[data-icon-muted]');
            if (unmutedIcon && mutedIcon) {
                unmutedIcon.classList.toggle('hidden', this.isMuted);
                mutedIcon.classList.toggle('hidden', !this.isMuted);
            }
            btn.setAttribute('aria-label', this.isMuted ? 'Unmute music' : 'Mute music');
        });
    }
}

function initAmbientParticles() {
    const container = document.querySelector('#ambient-layer');
    if (!container) return;

    const enableHearts = container.dataset.hearts === '1';
    const enableSparkles = container.dataset.sparkles === '1';

    if (enableHearts) {
        const glyphs = ['❤️', '💗', '💖', '✨', '🌸'];
        for (let i = 0; i < 16; i++) {
            const el = document.createElement('span');
            el.className = 'floating-heart-particle';
            el.textContent = glyphs[i % glyphs.length];
            el.style.left = `${Math.random() * 96}%`;
            el.style.fontSize = `${12 + Math.random() * 16}px`;
            el.style.animationDuration = `${9 + Math.random() * 10}s`;
            el.style.animationDelay = `${Math.random() * 8}s`;
            el.style.setProperty('--drift', `${(Math.random() - 0.5) * 90}px`);
            container.appendChild(el);
        }
    }

    if (enableSparkles) {
        for (let i = 0; i < 22; i++) {
            const dot = document.createElement('span');
            dot.className = 'sparkle-dot';
            const size = 4 + Math.random() * 6;
            dot.style.width = `${size}px`;
            dot.style.height = `${size}px`;
            dot.style.left = `${Math.random() * 98}%`;
            dot.style.top = `${Math.random() * 96}%`;
            dot.style.animationDuration = `${2.4 + Math.random() * 3.5}s`;
            dot.style.animationDelay = `${Math.random() * 3}s`;
            container.appendChild(dot);
        }
    }
}

function initCustomCursor() {
    const ring = document.querySelector('#romantic-cursor');
    if (!ring || !window.matchMedia('(pointer: fine)').matches) return;

    window.addEventListener('mousemove', (e) => {
        ring.classList.add('is-visible');
        ring.style.left = `${e.clientX}px`;
        ring.style.top = `${e.clientY}px`;
    });

    document.querySelectorAll('a, button, input, select, textarea, [data-gift-box]').forEach((el) => {
        el.addEventListener('mouseenter', () => ring.classList.add('is-hovering'));
        el.addEventListener('mouseleave', () => ring.classList.remove('is-hovering'));
    });
}

function initPreloader() {
    const preloader = document.querySelector('#birthday-preloader');
    if (!preloader) return;

    const hide = () => preloader.classList.add('is-hidden');
    window.addEventListener('load', () => setTimeout(hide, 280));
    setTimeout(hide, 1400);
}

function initCountdown() {
    const box = document.querySelector('[data-countdown-target]');
    if (!box) return;

    const targetIso = box.dataset.countdownTarget;
    const celebration = document.querySelector('[data-birthday-celebration]');
    const grid = document.querySelector('[data-countdown-grid]');

    if (!targetIso) {
        if (celebration) celebration.classList.remove('hidden');
        if (grid) grid.classList.add('hidden');
        return;
    }

    const targetTime = new Date(targetIso).getTime();
    if (Number.isNaN(targetTime)) return;

    const tick = () => {
        const diff = targetTime - Date.now();
        if (diff <= 0) {
            if (celebration) celebration.classList.remove('hidden');
            if (grid) grid.classList.add('hidden');
            return false;
        }

        const days = Math.floor(diff / (1000 * 60 * 60 * 24));
        const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
        const mins = Math.floor((diff / (1000 * 60)) % 60);
        const secs = Math.floor((diff / 1000) % 60);

        const setUnit = (unit, val) => {
            const el = box.querySelector(`[data-unit="${unit}"]`);
            if (el) el.textContent = String(val).padStart(2, '0');
        };

        setUnit('days', days);
        setUnit('hours', hours);
        setUnit('minutes', mins);
        setUnit('seconds', secs);
        return true;
    };

    if (tick()) {
        const timer = setInterval(() => {
            if (!tick()) clearInterval(timer);
        }, 1000);
    }
}

function initTypewriter() {
    const container = document.querySelector('[data-typewriter]');
    if (!container) return;

    const fullText = container.dataset.typewriter || '';
    const output = container.querySelector('[data-typewriter-output]');
    const showAllBtn = document.querySelector('[data-typewriter-skip]');
    const replayBtn = document.querySelector('[data-typewriter-replay]');
    if (!output) return;

    let idx = 0;
    let timer = null;

    const renderFull = () => {
        if (timer) clearInterval(timer);
        output.textContent = fullText;
    };

    const startTyping = () => {
        if (timer) clearInterval(timer);
        idx = 0;
        output.textContent = '';
        timer = window.setInterval(() => {
            idx += 2;
            output.textContent = fullText.slice(0, idx);
            if (idx >= fullText.length) {
                clearInterval(timer);
            }
        }, 28);
    };

    startTyping();
    if (showAllBtn) showAllBtn.addEventListener('click', renderFull);
    if (replayBtn) replayBtn.addEventListener('click', startTyping);
}

function initGallery() {
    const filterButtons = document.querySelectorAll('[data-gallery-filter]');
    const items = Array.from(document.querySelectorAll('[data-gallery-item]'));

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.dataset.galleryFilter;
            filterButtons.forEach((b) => b.classList.remove('is-active-filter', 'btn-romantic'));
            filterButtons.forEach((b) => {
                if (b !== btn) b.classList.add('btn-romantic-outline');
            });
            btn.classList.remove('btn-romantic-outline');
            btn.classList.add('btn-romantic', 'is-active-filter');

            items.forEach((item) => {
                const match = category === 'all' || item.dataset.category === category;
                item.classList.toggle('hidden', !match);
            });
        });
    });

    const lightbox = document.querySelector('#gallery-lightbox');
    if (!lightbox || items.length === 0) return;

    const imgEl = lightbox.querySelector('[data-lightbox-img]');
    const titleEl = lightbox.querySelector('[data-lightbox-title]');
    const captionEl = lightbox.querySelector('[data-lightbox-caption]');
    const dateEl = lightbox.querySelector('[data-lightbox-date]');
    const descEl = lightbox.querySelector('[data-lightbox-desc]');
    const closeBtn = lightbox.querySelector('[data-lightbox-close]');
    const prevBtn = lightbox.querySelector('[data-lightbox-prev]');
    const nextBtn = lightbox.querySelector('[data-lightbox-next]');

    let currentIndex = 0;

    const visibleItems = () => items.filter((item) => !item.classList.contains('hidden'));

    const openAt = (index) => {
        const list = visibleItems();
        if (!list.length) return;
        currentIndex = (index + list.length) % list.length;
        const target = list[currentIndex];
        const trigger = target.querySelector('[data-lightbox-trigger]');
        if (!trigger) return;

        imgEl.src = trigger.dataset.src || '';
        imgEl.alt = trigger.dataset.title || 'Memory photograph';
        titleEl.textContent = trigger.dataset.title || '';
        captionEl.textContent = trigger.dataset.caption || '';
        dateEl.textContent = trigger.dataset.date || '';
        descEl.textContent = trigger.dataset.desc || '';

        lightbox.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    };

    const close = () => {
        lightbox.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    items.forEach((item) => {
        const trigger = item.querySelector('[data-lightbox-trigger]');
        if (!trigger) return;
        trigger.addEventListener('click', () => {
            const list = visibleItems();
            const idx = list.indexOf(item);
            openAt(idx >= 0 ? idx : 0);
        });
    });

    if (closeBtn) closeBtn.addEventListener('click', close);
    if (prevBtn) prevBtn.addEventListener('click', () => openAt(currentIndex - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => openAt(currentIndex + 1));

    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox) close();
    });

    document.addEventListener('keydown', (e) => {
        if (lightbox.classList.contains('hidden')) return;
        if (e.key === 'Escape') close();
        if (e.key === 'ArrowLeft') openAt(currentIndex - 1);
        if (e.key === 'ArrowRight') openAt(currentIndex + 1);
    });
}

function initForeverExperience() {
    const giftBox = document.querySelector('[data-gift-box]');
    const revealStage = document.querySelector('[data-forever-reveal]');
    const yesInvite = document.querySelector('[data-invite-yes]');
    const noInvite = document.querySelector('[data-invite-no]');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    if (giftBox && revealStage) {
        const openGift = () => {
            if (giftBox.classList.contains('is-open')) return;
            giftBox.classList.add('is-open');
            launchHeartConfetti(2);
            setTimeout(() => {
                revealStage.classList.remove('hidden');
                gsap.fromTo(
                    revealStage,
                    { opacity: 0, y: 24, scale: 0.96 },
                    { opacity: 1, y: 0, scale: 1, duration: 0.65, ease: 'power3.out' }
                );
                revealStage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 420);
        };

        giftBox.addEventListener('click', openGift);
        giftBox.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openGift();
            }
        });
    }

    document.querySelectorAll('[data-forever-btn]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const choice = btn.dataset.foreverBtn;
            const endpoint = btn.dataset.endpoint;

            let serverMessage = null;
            if (endpoint) {
                try {
                    const res = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ choice }),
                    });
                    if (res.ok) {
                        const data = await res.json();
                        serverMessage = data.message;
                    }
                } catch {
                    // Fallback gracefully to client UI state
                }
            }

            if (choice === 'yes') {
                launchHeartConfetti(3);
                if (yesInvite) yesInvite.classList.remove('hidden');
                if (noInvite) noInvite.classList.add('hidden');

                await Swal.fire({
                    title: 'Yayyyy! ❤️',
                    text: serverMessage || 'Yayyyy! ❤️ You just made my day even more beautiful!',
                    icon: 'success',
                    confirmButtonText: 'See Our Dinner Date ✨',
                    confirmButtonColor: '#EC4899',
                    background: '#FFF9FB',
                    color: '#2D1436',
                });

                if (yesInvite) {
                    yesInvite.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } else {
                if (noInvite) noInvite.classList.remove('hidden');
                if (yesInvite) yesInvite.classList.add('hidden');

                await Swal.fire({
                    title: 'No Pressure At All 🙈❤️',
                    text: serverMessage || 'Haha! Okay, Pallabi! No pressure. But can I still steal a little time with you? 🥺❤️',
                    confirmButtonText: 'See Our Lunch Invite ☀️',
                    confirmButtonColor: '#A855F7',
                    background: '#FFF9FB',
                    color: '#2D1436',
                });

                if (noInvite) {
                    noInvite.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        });
    });
}

function initDatePlanner() {
    const confirmSection = document.querySelector('#date-confirmation-section');
    const acceptButtons = document.querySelectorAll('[data-open-date-form]');
    acceptButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!confirmSection) return;
            confirmSection.classList.remove('hidden');
            confirmSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    const plannedBanner = document.querySelector('[data-date-planned-celebrate]');
    if (plannedBanner) {
        launchHeartConfetti(2);
    }

    document.querySelectorAll('[data-celebrate-confetti]').forEach((btn) => {
        btn.addEventListener('click', () => launchHeartConfetti(3));
    });
}

function initScrollAnimations() {
    const els = document.querySelectorAll('[data-reveal]');
    els.forEach((el) => {
        gsap.fromTo(
            el,
            { opacity: 0, y: 24 },
            {
                opacity: 1,
                y: 0,
                duration: 0.75,
                ease: 'power2.out',
                scrollTrigger: {
                    trigger: el,
                    start: 'top 90%',
                    once: true,
                },
            }
        );
    });
}

document.addEventListener('DOMContentLoaded', () => {
    createIcons({ icons });
    initPreloader();
    initAmbientParticles();
    initCustomCursor();
    initCountdown();
    initTypewriter();
    initGallery();
    initForeverExperience();
    initDatePlanner();
    initScrollAnimations();

    // Mobile drawer toggle
    const navToggle = document.querySelector('[data-mobile-nav-toggle]');
    const navDrawer = document.querySelector('[data-mobile-nav-drawer]');
    if (navToggle && navDrawer) {
        navToggle.addEventListener('click', () => {
            navDrawer.classList.toggle('hidden');
        });
    }

    // Music player setup (never autoplays without user click)
    const audioEl = document.querySelector('#romantic-audio-element');
    const musicUrl = audioEl?.dataset.musicUrl || '';
    const musicEngine = new RomanticMusicEngine(audioEl, musicUrl);
    musicEngine.syncUI();

    document.querySelectorAll('[data-music-play]').forEach((btn) => {
        btn.addEventListener('click', () => musicEngine.togglePlay());
    });

    document.querySelectorAll('[data-music-mute]').forEach((btn) => {
        btn.addEventListener('click', () => musicEngine.toggleMute());
    });
});
