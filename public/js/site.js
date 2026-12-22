(() => {
    "use strict";

    const $ = (selector, context = document) => context.querySelector(selector);
    const $$ = (selector, context = document) => Array.from(context.querySelectorAll(selector));
    const clamp = (value, min = 0, max = 1) => Math.min(max, Math.max(min, value));
    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    /* ---------------------------------------------------------------------
       Header, progress bar, back to top
       --------------------------------------------------------------------- */
    const header = $("#siteHeader");
    const progress = $("#siteProgress");
    const toTop = $("#toTop");

    const onScroll = () => {
        const y = window.scrollY || window.pageYOffset || 0;
        if (header) header.classList.toggle("is-scrolled", y > 24);
        if (progress) {
            const max = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.transform = `scaleX(${max > 0 ? clamp(y / max) : 0})`;
        }
        if (toTop) toTop.hidden = y < 700;
    };

    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();

    if (toTop) {
        toTop.addEventListener("click", () => {
            window.scrollTo({ top: 0, behavior: reduceMotion ? "auto" : "smooth" });
        });
    }

    /* ---------------------------------------------------------------------
       Navigasi mobile
       --------------------------------------------------------------------- */
    const navToggle = $("#navToggle");
    const mobileNav = $("#mobileNav");

    const setNav = (open, returnFocus = false) => {
        if (!navToggle || !mobileNav) return;
        mobileNav.hidden = !open;
        navToggle.setAttribute("aria-expanded", open ? "true" : "false");
        navToggle.setAttribute("aria-label", open ? "Tutup menu navigasi" : "Buka menu navigasi");
        document.body.classList.toggle("nav-open", open);
        if (!open && returnFocus) navToggle.focus();
    };

    if (navToggle && mobileNav) {
        navToggle.addEventListener("click", () => setNav(mobileNav.hidden));
        $$("a", mobileNav).forEach((link) => link.addEventListener("click", () => setNav(false)));
        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && !mobileNav.hidden) setNav(false, true);
        });
        window.addEventListener("resize", () => {
            if (window.innerWidth > 980 && !mobileNav.hidden) setNav(false);
        });
    }

    /* ---------------------------------------------------------------------
       Highlight link navigasi sesuai bagian yang terlihat
       --------------------------------------------------------------------- */
    const navLinks = $$(".nav-pill a");
    const navSections = navLinks
        .map((link) => {
            const id = (link.getAttribute("href") || "").replace("#", "");
            return id ? document.getElementById(id) : null;
        })
        .filter(Boolean);

    if ("IntersectionObserver" in window && navSections.length) {
        const navObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    navLinks.forEach((link) => {
                        link.classList.toggle("is-active", link.getAttribute("href") === `#${entry.target.id}`);
                    });
                });
            },
            { rootMargin: "-42% 0px -52% 0px", threshold: 0 }
        );
        navSections.forEach((section) => navObserver.observe(section));
    }

    /* ---------------------------------------------------------------------
       Animasi muncul saat scroll
       --------------------------------------------------------------------- */
    const revealEls = $$(".reveal");

    if (reduceMotion || !("IntersectionObserver" in window)) {
        revealEls.forEach((el) => el.classList.add("is-visible"));
    } else {
        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.08, rootMargin: "0px 0px -6% 0px" }
        );
        revealEls.forEach((el) => revealObserver.observe(el));
    }

    /* ---------------------------------------------------------------------
       Angka statistik berjalan
       --------------------------------------------------------------------- */
    const counters = $$(".stat-value[data-count]");
    if (counters.length && !reduceMotion && "IntersectionObserver" in window) {
        const animateCount = (el) => {
            const raw = (el.dataset.count || el.textContent || "").trim();
            const match = /^(\D*)(\d+)([^\d]*)$/.exec(raw);
            if (!match) return;

            const target = parseInt(match[2], 10);
            const duration = 1500;
            const start = performance.now();

            const tick = (now) => {
                const p = clamp((now - start) / duration);
                const eased = 1 - Math.pow(1 - p, 3);
                el.textContent = `${match[1]}${Math.round(target * eased)}${match[3]}`;
                if (p < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = raw;
                }
            };

            el.textContent = `${match[1]}0${match[3]}`;
            requestAnimationFrame(tick);
        };

        const countObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    animateCount(entry.target);
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.55 }
        );
        counters.forEach((el) => countObserver.observe(el));
    }

    /* ---------------------------------------------------------------------
       Monza Light Lab — panel cahaya interaktif
       --------------------------------------------------------------------- */
    const initLightLab = () => {
        const lab = $("#lightLab");
        const canvas = $("#lightCanvas");
        const stage = $("#lightStage");
        const readout = $("#labReadout");
        if (!lab || !canvas || !stage) return;

        const ctx = canvas.getContext("2d");
        if (!ctx) return;

        const buttons = $$(".lab-btn", lab);
        const modes = ["wave", "pulse", "sparkle", "off"];
        const labels = { wave: "WAVE", pulse: "PULSE", sparkle: "SPARKLE", off: "OFF" };
        let mode = "wave";

        const hexToRgb = (hex) => {
            const m = /^#?([0-9a-f]{6})$/i.exec((hex || "").trim());
            if (!m) return null;
            const n = parseInt(m[1], 16);
            return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
        };

        const accent = hexToRgb(getComputedStyle(document.documentElement).getPropertyValue("--accent")) || [200, 243, 29];
        const palette = [accent, [54, 224, 255], [255, 69, 200], [255, 178, 61]];
        const mix = (a, b, t) => [0, 1, 2].map((i) => Math.round(a[i] + (b[i] - a[i]) * t));
        const paletteAt = (t) => {
            const wrapped = ((t % 1) + 1) % 1;
            const scaled = wrapped * (palette.length - 1);
            const index = Math.floor(scaled);
            return mix(palette[index], palette[Math.min(index + 1, palette.length - 1)], scaled - index);
        };

        let w = 0;
        let h = 0;
        const pointer = { x: 0.5, y: 0.5, tx: 0.5, ty: 0.5, active: false };

        const roundedRect = (x, y, rw, rh, r) => {
            const radius = Math.min(r, rw / 2, rh / 2);
            ctx.beginPath();
            if (typeof ctx.roundRect === "function") {
                ctx.roundRect(x, y, rw, rh, radius);
                return;
            }
            ctx.moveTo(x + radius, y);
            ctx.lineTo(x + rw - radius, y);
            ctx.quadraticCurveTo(x + rw, y, x + rw, y + radius);
            ctx.lineTo(x + rw, y + rh - radius);
            ctx.quadraticCurveTo(x + rw, y + rh, x + rw - radius, y + rh);
            ctx.lineTo(x + radius, y + rh);
            ctx.quadraticCurveTo(x, y + rh, x, y + rh - radius);
            ctx.lineTo(x, y + radius);
            ctx.quadraticCurveTo(x, y, x + radius, y);
            ctx.closePath();
        };

        const draw = (now) => {
            if (!w || !h) return;
            const t = now / 1000;

            pointer.x += (pointer.tx - pointer.x) * 0.08;
            pointer.y += (pointer.ty - pointer.y) * 0.08;

            ctx.clearRect(0, 0, w, h);
            ctx.fillStyle = "#03031b";
            ctx.fillRect(0, 0, w, h);

            // Cahaya lembut mengikuti kursor.
            if (pointer.active) {
                const glow = ctx.createRadialGradient(pointer.x * w, pointer.y * h, 0, pointer.x * w, pointer.y * h, Math.max(w, h) * 0.52);
                glow.addColorStop(0, `rgba(${accent[0]}, ${accent[1]}, ${accent[2]}, 0.2)`);
                glow.addColorStop(1, "rgba(0, 0, 0, 0)");
                ctx.fillStyle = glow;
                ctx.fillRect(0, 0, w, h);
            }

            const cols = 12;
            const rows = 8;
            const padX = Math.max(10, w * 0.034);
            const padTop = Math.max(12, h * 0.048);
            const padBottom = Math.max(46, h * 0.125);
            const gap = Math.max(5, w * 0.012);
            const cellW = (w - padX * 2 - gap * (cols - 1)) / cols;
            const cellH = (h - padTop - padBottom - gap * (rows - 1)) / rows;

            for (let r = 0; r < rows; r++) {
                for (let c = 0; c < cols; c++) {
                    const cx = (c + 0.5) / cols;
                    const cy = (r + 0.5) / rows;
                    const dx = cx - pointer.x;
                    const dy = cy - pointer.y;
                    const hotspot = Math.exp(-((dx * dx) / (2 * 0.16 * 0.16) + (dy * dy) / (2 * 0.16 * 0.16)));
                    const idx = r * cols + c;
                    const seed = ((Math.sin(idx * 12.9898 + r * 78.233 + c * 37.719) * 43758.5453) % 1 + 1) % 1;
                    const pointerWeight = pointer.active ? 1 : 0.22;

                    let energy = 0;
                    let colorT = 0;

                    if (mode === "wave") {
                        const wave = 0.5 + 0.5 * Math.sin(c * 0.62 + r * 0.42 - t * 2 + (pointer.x - 0.5) * 4);
                        energy = wave * 0.62 + hotspot * 0.62 * pointerWeight;
                        colorT = (c / cols) * 0.55 + (r / rows) * 0.25 + t * 0.055 + (pointer.x - 0.5) * 0.35;
                    } else if (mode === "pulse") {
                        const dist = Math.sqrt(dx * dx + dy * dy);
                        const ring = 0.5 + 0.5 * Math.sin(dist * 17 - t * 3.4);
                        energy = ring * 0.55 + hotspot * 0.7;
                        colorT = dist * 0.95 - t * 0.12 + 0.3;
                    } else if (mode === "sparkle") {
                        const flicker = 0.5 + 0.5 * Math.sin(t * 3.2 + seed * Math.PI * 2);
                        const blinkCell = Math.floor(t * 2.4 + seed * 9) % 5 === 0 ? 1 : 0;
                        energy = flicker * 0.28 + blinkCell * 0.34 + hotspot * 0.82;
                        colorT = seed + t * 0.04;
                    } else {
                        energy = hotspot * 0.15 * pointerWeight;
                        colorT = 0.05;
                    }

                    energy = clamp(energy);
                    const rgb = mode === "off" ? [96, 100, 150] : paletteAt(colorT);
                    const alpha = mode === "off" ? 0.14 + energy : 0.16 + energy * 0.8;
                    const x = padX + c * (cellW + gap);
                    const y = padTop + r * (cellH + gap);

                    if (energy > 0.5) {
                        ctx.shadowColor = `rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, ${Math.min(0.72, energy * 0.62)})`;
                        ctx.shadowBlur = 13 * energy;
                    } else {
                        ctx.shadowBlur = 0;
                    }

                    ctx.fillStyle = `rgba(${rgb[0]}, ${rgb[1]}, ${rgb[2]}, ${clamp(alpha).toFixed(3)})`;
                    roundedRect(x, y, cellW, cellH, Math.min(10, cellW * 0.24));
                    ctx.fill();
                    ctx.shadowBlur = 0;

                    if (energy > 0.35) {
                        ctx.fillStyle = `rgba(255, 255, 255, ${(energy * 0.17).toFixed(3)})`;
                        roundedRect(x + cellW * 0.14, y + cellH * 0.12, cellW * 0.72, Math.max(2, cellH * 0.075), 2);
                        ctx.fill();
                    }
                }
            }
        };

        const resize = () => {
            const rect = stage.getBoundingClientRect();
            if (rect.width < 10 || rect.height < 10) return;
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            w = rect.width;
            h = rect.height;
            canvas.width = Math.round(w * dpr);
            canvas.height = Math.round(h * dpr);
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            if (reduceMotion) draw(1400);
        };

        let rafId = null;
        let isVisible = true;

        const loop = (now) => {
            draw(now);
            rafId = requestAnimationFrame(loop);
        };

        const startLoop = () => {
            if (rafId !== null || reduceMotion || !isVisible || document.hidden) return;
            rafId = requestAnimationFrame(loop);
        };

        const stopLoop = () => {
            if (rafId !== null) {
                cancelAnimationFrame(rafId);
                rafId = null;
            }
        };

        const setMode = (next) => {
            mode = next;
            buttons.forEach((button) => {
                const on = button.dataset.mode === mode;
                button.classList.toggle("is-active", on);
                button.setAttribute("aria-pressed", on ? "true" : "false");
            });
            if (readout) readout.textContent = `${labels[mode]} · ${mode === "off" ? "STANDBY" : "LIVE"}`;
            if (reduceMotion) draw(1400);
        };

        buttons.forEach((button) => {
            button.addEventListener("click", () => setMode(button.dataset.mode || "wave"));
        });

        const updatePointer = (event) => {
            const rect = canvas.getBoundingClientRect();
            if (!rect.width || !rect.height) return;
            pointer.tx = clamp((event.clientX - rect.left) / rect.width);
            pointer.ty = clamp((event.clientY - rect.top) / rect.height);
            pointer.active = true;
        };

        canvas.addEventListener("pointermove", updatePointer);
        canvas.addEventListener("pointerdown", (event) => {
            updatePointer(event);
            const next = modes[(modes.indexOf(mode) + 1) % modes.length];
            setMode(next);
        });
        canvas.addEventListener("pointerleave", () => {
            pointer.active = false;
            pointer.tx = 0.5;
            pointer.ty = 0.5;
        });
        canvas.addEventListener("pointercancel", () => {
            pointer.active = false;
        });

        resize();
        draw(1400);

        if ("ResizeObserver" in window) {
            new ResizeObserver(resize).observe(stage);
        } else {
            window.addEventListener("resize", resize);
        }

        if ("IntersectionObserver" in window) {
            new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        isVisible = entry.isIntersecting;
                        if (isVisible) startLoop();
                        else stopLoop();
                    });
                },
                { threshold: 0.05 }
            ).observe(stage);
        }

        document.addEventListener("visibilitychange", () => {
            if (document.hidden) stopLoop();
            else startLoop();
        });

        startLoop();
    };

    initLightLab();

    /* ---------------------------------------------------------------------
       Filter proyek + lightbox
       --------------------------------------------------------------------- */
    const filterButtons = $$(".filter-btn");
    const projectCards = $$(".project-card");
    const projectsEmpty = $("#projectsEmpty");

    if (filterButtons.length && projectCards.length) {
        filterButtons.forEach((button) => {
            button.addEventListener("click", () => {
                const filter = button.dataset.filter || "all";
                filterButtons.forEach((btn) => {
                    const on = btn === button;
                    btn.classList.toggle("is-active", on);
                    btn.setAttribute("aria-pressed", on ? "true" : "false");
                });

                let shown = 0;
                projectCards.forEach((card) => {
                    const show = filter === "all" || card.dataset.category === filter;
                    card.classList.toggle("is-filtered-out", !show);
                    if (show) {
                        shown += 1;
                        card.classList.add("is-visible");
                    }
                });

                if (projectsEmpty) projectsEmpty.hidden = shown > 0;
            });
        });
    }

    const lightbox = $("#lightbox");
    if (lightbox) {
        const dialog = $(".lightbox-dialog", lightbox);
        const closeBtn = $("#lightboxClose");
        const image = $("#lightboxImage");
        const placeholder = $("#lightboxPlaceholder");
        const elCategory = $("#lightboxCategory");
        const elFeatured = $("#lightboxFeatured");
        const elTitle = $("#lightboxTitle");
        const elDescription = $("#lightboxDescription");
        const elClient = $("#lightboxClient");
        const elYear = $("#lightboxYear");
        const elCount = $("#lightboxCount");
        const prevBtn = $("#lightboxPrev");
        const nextBtn = $("#lightboxNext");

        let visibleButtons = [];
        let currentIndex = 0;
        let lastTrigger = null;

        const populate = (button) => {
            const data = button.dataset;
            const hasImage = Boolean(data.image);

            if (hasImage) {
                image.src = data.image;
                image.alt = `Proyek ${data.title || ""}`;
            } else {
                image.removeAttribute("src");
                image.alt = "";
            }
            image.hidden = !hasImage;
            if (placeholder) placeholder.hidden = hasImage;

            if (elCategory) {
                elCategory.textContent = data.categoryLabel || "";
                elCategory.hidden = !data.categoryLabel;
            }
            if (elFeatured) elFeatured.hidden = data.featured !== "1";
            if (elTitle) elTitle.textContent = data.title || "";
            if (elDescription) {
                elDescription.innerHTML = data.description || "";
                elDescription.hidden = !data.description;
            }
            if (elClient) elClient.textContent = data.client || "—";
            if (elYear) elYear.textContent = data.year || "—";
            if (elCount) {
                elCount.textContent = `${String(currentIndex + 1).padStart(2, "0")} / ${String(visibleButtons.length).padStart(2, "0")}`;
            }
            if (prevBtn) prevBtn.hidden = visibleButtons.length < 2;
            if (nextBtn) nextBtn.hidden = visibleButtons.length < 2;
        };

        const openLightbox = (button) => {
            lastTrigger = button;
            visibleButtons = $$(".project-card:not(.is-filtered-out) .project-open");
            currentIndex = visibleButtons.indexOf(button);
            if (currentIndex < 0) return;

            populate(button);
            lightbox.hidden = false;
            document.body.classList.add("modal-open");
            if (closeBtn) closeBtn.focus();
        };

        const closeLightbox = () => {
            if (lightbox.hidden) return;
            lightbox.hidden = true;
            document.body.classList.remove("modal-open");
            if (image) image.removeAttribute("src");
            if (lastTrigger) lastTrigger.focus();
        };

        const stepLightbox = (direction) => {
            if (visibleButtons.length < 2) return;
            currentIndex = (currentIndex + direction + visibleButtons.length) % visibleButtons.length;
            populate(visibleButtons[currentIndex]);
        };

        $$(".project-open").forEach((button) => {
            button.addEventListener("click", () => openLightbox(button));
        });

        if (closeBtn) closeBtn.addEventListener("click", closeLightbox);
        $$("[data-lightbox-close]", lightbox).forEach((el) => el.addEventListener("click", closeLightbox));
        if (prevBtn) prevBtn.addEventListener("click", () => stepLightbox(-1));
        if (nextBtn) nextBtn.addEventListener("click", () => stepLightbox(1));

        document.addEventListener("keydown", (event) => {
            if (lightbox.hidden) return;

            if (event.key === "Escape") {
                event.preventDefault();
                closeLightbox();
            } else if (event.key === "ArrowLeft") {
                event.preventDefault();
                stepLightbox(-1);
            } else if (event.key === "ArrowRight") {
                event.preventDefault();
                stepLightbox(1);
            } else if (event.key === "Tab" && dialog) {
                const focusable = $$('button, a[href], [tabindex]:not([tabindex="-1"])', dialog).filter(
                    (el) => !el.disabled && !el.hidden && el.offsetParent !== null
                );
                if (!focusable.length) return;
                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    }

    /* ---------------------------------------------------------------------
       Slider testimoni
       --------------------------------------------------------------------- */
    const slider = $("[data-testimonial-slider]");
    if (slider) {
        const rail = $("#testimonialRail", slider);
        const prev = $("#railPrev", slider);
        const next = $("#railNext", slider);
        const bar = $("#railProgress", slider);
        const dotsWrap = $("#railDots", slider);
        const cards = $$(".testimonial-card", rail);
        let activeIndex = 0;
        let dragging = false;
        let hoverCard = false;
        let clickedCard = false;
        let touchingCard = false;
        let sliderVisible = true;

        const maxScroll = () => Math.max(0, rail.scrollWidth - rail.clientWidth);
        const progress = () => {
            const max = maxScroll();
            return max <= 0 ? 0 : clamp(rail.scrollLeft / max);
        };
        const indexFromScroll = () => {
            if (cards.length < 2) return 0;
            return Math.round(progress() * (cards.length - 1));
        };
        const behavior = () => (reduceMotion ? "auto" : "smooth");

        const dots = [];
        if (dotsWrap) {
            cards.forEach((card, i) => {
                const dot = document.createElement("button");
                dot.type = "button";
                dot.className = "rail-dot";
                dot.setAttribute("role", "tab");
                dot.setAttribute("aria-label", `${i + 1} / ${cards.length}`);
                dot.addEventListener("click", () => goTo(i));
                dotsWrap.appendChild(dot);
                dots.push(dot);
            });
        }

        const update = () => {
            const max = maxScroll();
            const p = progress();
            activeIndex = indexFromScroll();

            dots.forEach((dot, i) => {
                const on = i === activeIndex;
                dot.classList.toggle("is-active", on);
                dot.setAttribute("aria-selected", on ? "true" : "false");
            });

            if (bar) {
                bar.style.width = `${max <= 0 ? 100 : Math.max(12, p * 100)}%`;
            }
        };

        function goTo(i) {
            const max = maxScroll();
            if (max <= 0) return;
            const clamped = clamp(i, 0, Math.max(0, cards.length - 1));
            const target = cards.length > 1 ? (clamped / (cards.length - 1)) * max : 0;
            rail.scrollTo({ left: target, behavior: behavior() });
        }

        const goNext = () => {
            if (progress() >= 0.995) {
                goTo(0);
            } else {
                goTo(activeIndex + 1);
            }
        };

        const goPrev = () => {
            if (progress() <= 0.005) {
                goTo(cards.length - 1);
            } else {
                goTo(activeIndex - 1);
            }
        };

        if (prev) prev.addEventListener("click", goPrev);
        if (next) next.addEventListener("click", goNext);

        let scrollRaf = null;
        rail.addEventListener(
            "scroll",
            () => {
                if (scrollRaf !== null) return;
                scrollRaf = requestAnimationFrame(() => {
                    scrollRaf = null;
                    update();
                });
            },
            { passive: true }
        );

        rail.addEventListener("keydown", (event) => {
            if (event.key === "ArrowRight") {
                event.preventDefault();
                goNext();
            } else if (event.key === "ArrowLeft") {
                event.preventDefault();
                goPrev();
            }
        });

        // Seret dengan mouse untuk berpindah slide di desktop.
        let dragStartX = 0;
        let dragStartLeft = 0;

        rail.addEventListener("pointerdown", (event) => {
            if (event.pointerType !== "mouse" || event.button !== 0) return;
            dragging = true;
            dragStartX = event.clientX;
            dragStartLeft = rail.scrollLeft;
            rail.classList.add("is-dragging");
        });

        window.addEventListener("pointermove", (event) => {
            if (!dragging) return;
            rail.scrollLeft = dragStartLeft - (event.clientX - dragStartX);
        });

        window.addEventListener("pointerup", () => {
            if (!dragging) return;
            dragging = false;
            rail.classList.remove("is-dragging");
            goTo(indexFromScroll());
        });

        rail.addEventListener("dragstart", (event) => event.preventDefault());

        // Putar otomatis selalu jalan. Berhenti saat kursor di atas salah satu card,
        // saat card diklik, atau saat card disentuh. Lanjut lagi setelah kursor keluar.
        cards.forEach((card) => {
            card.addEventListener("pointerenter", (event) => {
                if (event.pointerType !== "touch") hoverCard = true;
            });
            card.addEventListener("pointerleave", (event) => {
                if (event.pointerType !== "touch") hoverCard = false;
            });
        });

        rail.addEventListener("click", (event) => {
            if (event.target.closest(".testimonial-card")) clickedCard = true;
        });

        slider.addEventListener("pointerleave", () => {
            hoverCard = false;
            clickedCard = false;
        });

        slider.addEventListener(
            "touchstart",
            (event) => {
                touchingCard = Boolean(event.target.closest(".testimonial-card"));
            },
            { passive: true }
        );
        ["touchend", "touchcancel"].forEach((name) => {
            slider.addEventListener(
                name,
                () => {
                    touchingCard = false;
                },
                { passive: true }
            );
        });

        // Culling: autoplay berhenti saat slider jauh di luar layar.
        if ("IntersectionObserver" in window) {
            new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        sliderVisible = entry.isIntersecting;
                    });
                },
                { threshold: 0.05 }
            ).observe(slider);
        }

        if (!reduceMotion && cards.length > 1) {
            window.setInterval(() => {
                if (
                    hoverCard ||
                    clickedCard ||
                    touchingCard ||
                    dragging ||
                    document.hidden ||
                    !sliderVisible
                ) {
                    return;
                }
                goNext();
            }, 4500);
        }

        window.addEventListener("resize", update);
        update();
        window.setTimeout(update, 350);
    }

    /* ---------------------------------------------------------------------
       Modal contoh layanan (foto/video)
       --------------------------------------------------------------------- */
    const initServiceDemo = () => {
        const modal = $("#serviceDemo");
        if (!modal) return;
        const stage = $("#serviceDemoStage", modal);
        const thumbs = $("#serviceDemoThumbs", modal);
        const caption = $("#serviceDemoCaption", modal);
        const prevBtn = $("#serviceDemoPrev", modal);
        const nextBtn = $("#serviceDemoNext", modal);
        const titleEl = $("#serviceDemoTitle", modal);
        const descEl = $("#serviceDemoDesc", modal);
        const badgeEl = $("#serviceDemoBadge", modal);
        const ctaEl = $("#serviceDemoCta", modal);
        const ctaLabelEl = $("#serviceDemoCtaLabel", modal);
        const closeBtn = $(".demo-modal-close", modal);
        let media = [];
        let index = 0;
        let lastTrigger = null;

        const toEmbed = (url) => {
            const yt = /(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/i.exec(url);
            if (yt) return { type: "iframe", src: `https://www.youtube.com/embed/${yt[1]}?autoplay=1&rel=0` };
            const vimeo = /vimeo\.com\/(?:video\/)?(\d+)/i.exec(url);
            if (vimeo) return { type: "iframe", src: `https://player.vimeo.com/video/${vimeo[1]}?autoplay=1` };
            if (/\.(mp4|webm|mov|m4v)(\?|#|$)/i.test(url)) return { type: "video", src: url };
            return { type: "link", src: url };
        };

        const render = () => {
            stage.innerHTML = "";
            if (!media.length) {
                const empty = document.createElement("p");
                empty.className = "demo-empty";
                empty.textContent = modal.dataset.empty || "";
                stage.appendChild(empty);
                caption.textContent = "";
                return;
            }
            const item = media[index];
            if (!item) return;
            if (item.type === "audio") {
                const audio = document.createElement("audio");
                audio.src = item.src;
                audio.controls = true;
                audio.preload = "metadata";
                audio.autoplay = true;
                stage.appendChild(audio);
            } else if (item.type === "video") {
                const info = toEmbed(item.src);
                if (info.type === "iframe") {
                    const frame = document.createElement("iframe");
                    frame.src = info.src;
                    frame.title = item.caption || titleEl.textContent || "Video";
                    frame.allow = "accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture";
                    frame.allowFullscreen = true;
                    frame.loading = "lazy";
                    stage.appendChild(frame);
                } else if (info.type === "video") {
                    const video = document.createElement("video");
                    video.src = info.src;
                    video.controls = true;
                    video.playsInline = true;
                    video.autoplay = true;
                    video.muted = true;
                    video.preload = "auto";
                    video.addEventListener("error", () => {
                        if (video.parentNode !== stage) return;
                        stage.innerHTML = "";
                        const note = document.createElement("p");
                        note.className = "demo-empty";
                        note.textContent = "Video contoh belum bisa diputar di perangkat ini.";
                        stage.appendChild(note);
                    }, { once: true });
                    stage.appendChild(video);
                } else {
                    const link = document.createElement("a");
                    link.href = info.src;
                    link.target = "_blank";
                    link.rel = "noopener";
                    link.className = "demo-link-card";
                    const strong = document.createElement("strong");
                    strong.textContent = info.src.replace(/^https?:\/\//, "").slice(0, 64);
                    const span = document.createElement("span");
                    span.textContent = "Buka video contoh";
                    link.appendChild(span);
                    link.appendChild(strong);
                    stage.appendChild(link);
                }
            } else {
                const img = document.createElement("img");
                img.src = item.src;
                img.alt = item.caption || titleEl.textContent || "Contoh layanan";
                img.loading = "lazy";
                img.decoding = "async";
                stage.appendChild(img);
            }
            caption.textContent = item.caption || "";
            $$(".demo-thumb", thumbs).forEach((btn, i) => btn.classList.toggle("is-active", i === index));
        };

        const buildThumbs = () => {
            thumbs.innerHTML = "";
            media.forEach((item, i) => {
                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "demo-thumb";
                btn.setAttribute("aria-label", `${i + 1} / ${media.length}`);
                if (item.type === "video" || item.type === "audio") {
                    const glyph = document.createElement("span");
                    glyph.className = "demo-thumb-play";
                    glyph.textContent = item.type === "audio" ? "♪" : "▶";
                    btn.appendChild(glyph);
                } else {
                    const img = document.createElement("img");
                    img.src = item.src;
                    img.alt = "";
                    img.loading = "lazy";
                    btn.appendChild(img);
                }
                btn.addEventListener("click", () => {
                    index = i;
                    render();
                });
                thumbs.appendChild(btn);
            });
            prevBtn.hidden = media.length < 2;
            nextBtn.hidden = media.length < 2;
        };

        const close = () => {
            if (modal.hidden) return;
            modal.hidden = true;
            document.body.classList.remove("modal-open");
            stage.innerHTML = "";
            if (lastTrigger) lastTrigger.focus();
        };

        const open = (button) => {
            let payload;
            try {
                payload = JSON.parse(button.dataset.serviceDemo || "{}");
            } catch {
                payload = {};
            }
            media = Array.isArray(payload.media) ? payload.media : [];
            index = 0;
            lastTrigger = button;
            titleEl.textContent = payload.title || "";
            descEl.innerHTML = payload.description || "";
            descEl.hidden = !payload.description;
            badgeEl.textContent = payload.badge || "";
            if (ctaEl) ctaEl.href = payload.cta || "#";
            if (ctaLabelEl) ctaLabelEl.textContent = payload.ctaLabel || "";
            modal.dataset.empty = payload.empty || "";
            buildThumbs();
            render();
            modal.hidden = false;
            document.body.classList.add("modal-open");
            if (closeBtn) closeBtn.focus();
        };

        $$("[data-service-demo]").forEach((button) => button.addEventListener("click", () => open(button)));
        $$("[data-demo-close]", modal).forEach((el) => el.addEventListener("click", close));
        prevBtn.addEventListener("click", () => {
            if (!media.length) return;
            index = (index - 1 + media.length) % media.length;
            render();
        });
        nextBtn.addEventListener("click", () => {
            if (!media.length) return;
            index = (index + 1) % media.length;
            render();
        });
        document.addEventListener("keydown", (event) => {
            if (modal.hidden) return;
            if (event.key === "Escape") {
                event.preventDefault();
                close();
            } else if (event.key === "ArrowLeft" && media.length) {
                index = (index - 1 + media.length) % media.length;
                render();
            } else if (event.key === "ArrowRight" && media.length) {
                index = (index + 1) % media.length;
                render();
            }
        });
    };

    initServiceDemo();

    /* ---------------------------------------------------------------------
       Animasi pembuka: hiu Monza membuka mulut, menggigit huruf, dan berbunyi
       --------------------------------------------------------------------- */
    const preloader = $("#preloader");
    if (preloader) {
        let seenPreloader = false;
        try {
            seenPreloader = window.sessionStorage.getItem("monza_preloader_seen") === "1";
        } catch {}

        if (reduceMotion || seenPreloader) {
            // Animasi pembuka hanya tampil sekali per sesi agar halaman berikutnya cepat.
            preloader.remove();
        } else {
            const stage = $(".preloader-stage", preloader);
            const shark = $(".preloader-shark", preloader);
            const jaw = $("#sharkJaw", preloader);
            const tail = $("#sharkTail", preloader);
            const crumbsWrap = $(".preloader-crumbs", preloader);
            const letters = $$(".preloader-word span:not(.space)", preloader);
            const soundBtn = $("[data-preloader-sound]", preloader);
            const skipBtn = $("[data-preloader-skip]", preloader);
            const soundLabel = $(".preloader-sound-label", preloader);
            const soundWord = soundBtn ? soundBtn.dataset.sound || "Suara" : "Suara";
            const duration = 1800;
            const startedAt = performance.now();
            document.body.classList.add("is-loading");

            let soundOn = true;
            let audioCtx = null;
            let pointerY = 0.5;
            let pointerNear = 0;
            let jawAngle = 6;
            let biteUntil = 0;
            let finished = false;
            const eaten = new Set();

            // Suara gigit dibuat langsung di browser (tidak ada file audio).
            const ensureAudio = () => {
                try {
                    if (!audioCtx) {
                        const Ctx = window.AudioContext || window.webkitAudioContext;
                        if (!Ctx) return null;
                        audioCtx = new Ctx();
                    }
                    if (audioCtx.state === "suspended") audioCtx.resume();
                    return audioCtx;
                } catch {
                    return null;
                }
            };

            // Coba nyalakan suara sejak awal; browser yang memblokir akan
            // membuka suara pada sentuhan/gerakan pertama pengunjung.
            ensureAudio();
            ["pointerdown", "keydown", "touchstart", "pointermove"].forEach((evt) =>
                window.addEventListener(evt, ensureAudio, { passive: true, once: true })
            );

            const playChomp = (size = 1) => {
                if (!soundOn) return;
                const ctx = ensureAudio();
                if (!ctx || ctx.state !== "running") return;
                try {
                    const now = ctx.currentTime;
                    const dur = 0.1 + 0.025 * size;

                    // Desis "kriuk" (noise pendek).
                    const buffer = ctx.createBuffer(1, Math.floor(ctx.sampleRate * dur), ctx.sampleRate);
                    const data = buffer.getChannelData(0);
                    for (let i = 0; i < data.length; i++) {
                        const p = i / data.length;
                        data[i] = (Math.random() * 2 - 1) * Math.pow(1 - p, 2.2);
                    }
                    const noise = ctx.createBufferSource();
                    noise.buffer = buffer;
                    const noiseFilter = ctx.createBiquadFilter();
                    noiseFilter.type = "bandpass";
                    noiseFilter.frequency.value = 900 + size * 300;
                    noiseFilter.Q.value = 0.8;
                    const noiseGain = ctx.createGain();
                    noiseGain.gain.setValueAtTime(0.17 * size, now);
                    noiseGain.gain.exponentialRampToValueAtTime(0.001, now + dur);
                    noise.connect(noiseFilter).connect(noiseGain).connect(ctx.destination);
                    noise.start(now);

                    // Gigitan rahang: nada rendah yang turun cepat.
                    const osc = ctx.createOscillator();
                    osc.type = "sawtooth";
                    osc.frequency.setValueAtTime(185 + size * 35, now);
                    osc.frequency.exponentialRampToValueAtTime(55, now + dur);
                    const oscGain = ctx.createGain();
                    oscGain.gain.setValueAtTime(0.001, now);
                    oscGain.gain.linearRampToValueAtTime(0.11 * size, now + 0.012);
                    oscGain.gain.exponentialRampToValueAtTime(0.001, now + dur);
                    osc.connect(oscGain).connect(ctx.destination);
                    osc.start(now);
                    osc.stop(now + dur + 0.02);
                } catch {}
            };

            const crumbBurst = (clientX, clientY) => {
                if (!crumbsWrap) return;
                const rect = stage.getBoundingClientRect();
                const size = 5 + Math.random() * 5;
                for (let i = 0; i < 3; i++) {
                    const crumb = document.createElement("span");
                    crumb.className = "preloader-crumb";
                    crumb.style.left = `${clientX - rect.left}px`;
                    crumb.style.top = `${clientY - rect.top}px`;
                    crumb.style.width = `${size}px`;
                    crumb.style.height = `${size}px`;
                    crumb.style.setProperty("--cx", `${(Math.random() - 0.5) * 90}px`);
                    crumb.style.setProperty("--cy", `${-10 + Math.random() * 70}px`);
                    crumb.style.background = i === 0 ? "var(--accent, #c8f31d)" : "#eef1ff";
                    crumbsWrap.appendChild(crumb);
                    window.setTimeout(() => crumb.remove(), 620);
                }
            };

            let finishTimer = null;
            const finish = () => {
                if (finished) return;
                finished = true;
                if (finishTimer) window.clearTimeout(finishTimer);
                try {
                    window.sessionStorage.setItem("monza_preloader_seen", "1");
                } catch {}
                document.body.classList.remove("is-loading");
                preloader.classList.add("is-done");
                window.setTimeout(() => {
                    if (preloader.parentNode) preloader.remove();
                }, 480);
            };

            // Cara melewati animasi: klik/tap di mana saja, tombol Lewati, Esc/Enter/Spasi.
            if (soundBtn && soundLabel) {
                soundBtn.addEventListener("click", (event) => {
                    event.stopPropagation();
                    soundOn = !soundOn;
                    ensureAudio();
                    soundBtn.setAttribute("aria-pressed", soundOn ? "true" : "false");
                    soundLabel.textContent = `${soundWord}: ${soundOn ? "ON" : "OFF"}`;
                    if (soundOn) playChomp(0.8);
                });
                soundBtn.addEventListener("pointerdown", (event) => event.stopPropagation());
            }
            if (skipBtn) {
                skipBtn.addEventListener("click", (event) => {
                    event.stopPropagation();
                    finish();
                });
                skipBtn.addEventListener("pointerdown", (event) => event.stopPropagation());
            }
            preloader.addEventListener("pointerdown", (event) => {
                if (event.target.closest("[data-preloader-sound]") || event.target.closest("[data-preloader-skip]")) return;
                finish();
            });
            preloader.addEventListener("click", (event) => {
                if (event.target.closest("[data-preloader-sound]") || event.target.closest("[data-preloader-skip]")) return;
                finish();
            });
            const onKey = (event) => {
                if (finished) {
                    document.removeEventListener("keydown", onKey);
                    return;
                }
                if (event.key === "Escape" || event.key === "Enter" || event.key === " ") {
                    event.preventDefault();
                    finish();
                }
            };
            document.addEventListener("keydown", onKey);

            preloader.addEventListener("pointermove", (event) => {
                const rect = stage.getBoundingClientRect();
                if (!rect.height) return;
                pointerY = clamp((event.clientY - rect.top) / rect.height, 0, 1);
                const sharkRect = shark.getBoundingClientRect();
                const dx = event.clientX - (sharkRect.left + sharkRect.width * 0.72);
                const dy = event.clientY - (sharkRect.top + sharkRect.height * 0.5);
                pointerNear = clamp(1 - Math.sqrt(dx * dx + dy * dy) / Math.max(1, sharkRect.width * 0.58), 0, 1);
            });

            const frame = (now) => {
                if (finished) return;
                const t = clamp((now - startedAt) / duration);
                const stageWidth = stage.clientWidth;
                const stageHeight = stage.clientHeight;
                const sharkWidth = shark.offsetWidth;
                const sharkHeight = shark.offsetHeight;

                // Hiu berenang dari kiri ke kanan dengan sedikit naik-turun.
                const x = -sharkWidth + t * (stageWidth + sharkWidth);
                const bob = Math.sin(now / 130) * 7;
                const y = stageHeight / 2 - sharkHeight * 0.58 + (pointerY - 0.5) * 42 + bob;
                const tilt = Math.sin(now / 170) * 3.2 + (pointerY - 0.5) * 7;
                shark.style.transform = `translate(${x}px, ${y}px) rotate(${tilt}deg)`;

                // Ekor bergoyang.
                if (tail) {
                    const wag = Math.sin(now / 85) * 10;
                    tail.setAttribute("transform", `rotate(${wag.toFixed(1)} 64 166)`);
                }

                // Huruf yang tertelan memicu gigitan, suara, dan remah huruf.
                const mouthFront = x + sharkWidth * 0.93;
                const stageRect = stage.getBoundingClientRect();
                let chomp = 0;
                letters.forEach((letter, i) => {
                    if (eaten.has(i)) return;
                    const rect = letter.getBoundingClientRect();
                    const cx = rect.left - stageRect.left + rect.width / 2;
                    if (cx < mouthFront) {
                        eaten.add(i);
                        biteUntil = now + 140;
                        playChomp(0.8 + Math.random() * 0.4);
                        crumbBurst(rect.left + rect.width / 2, rect.top + rect.height / 2);
                    } else if (cx - mouthFront < 80) {
                        chomp = Math.max(chomp, 1 - (cx - mouthFront) / 80);
                    }
                });

                const bite = now < biteUntil;
                const baseOpen = 7 + chomp * 11 + pointerNear * 6 + Math.sin(now / 75) * 2;
                const targetAngle = bite ? -5 : baseOpen;
                jawAngle += (targetAngle - jawAngle) * (bite ? 0.8 : 0.22);
                if (jaw) jaw.setAttribute("transform", `rotate(${jawAngle.toFixed(2)} 300 192)`);

                if (t < 1) {
                    window.requestAnimationFrame(frame);
                } else {
                    finish();
                }
            };

            window.requestAnimationFrame(frame);
            // Jaring pengaman bila tab tidak aktif saat animasi berjalan.
            finishTimer = window.setTimeout(() => {
                if (!finished) finish();
            }, duration + 2500);
        }
    }
})();
