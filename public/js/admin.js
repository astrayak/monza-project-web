(() => {
    "use strict";

    const $ = (selector, context = document) => context.querySelector(selector);
    const $$ = (selector, context = document) => Array.from(context.querySelectorAll(selector));

    /* ---------------------------------------------------------------------
       Sidebar mobile
       --------------------------------------------------------------------- */
    const sidebar = $("#adminSidebar");
    const sidebarToggle = $("#sidebarToggle");
    const sidebarClose = $("#sidebarClose");
    const sidebarBackdrop = $("#sidebarBackdrop");

    const setSidebar = (open, returnFocus = false) => {
        document.body.classList.toggle("sidebar-open", open);
        if (sidebarBackdrop) sidebarBackdrop.hidden = !open;
        if (sidebarToggle) sidebarToggle.setAttribute("aria-expanded", open ? "true" : "false");
        if (!open && returnFocus && sidebarToggle) sidebarToggle.focus();
    };

    if (sidebar && sidebarToggle) {
        sidebarToggle.addEventListener("click", () => setSidebar(!document.body.classList.contains("sidebar-open")));
        if (sidebarClose) sidebarClose.addEventListener("click", () => setSidebar(false, true));
        if (sidebarBackdrop) sidebarBackdrop.addEventListener("click", () => setSidebar(false, true));
        $$("a", sidebar).forEach((link) => link.addEventListener("click", () => setSidebar(false)));
        document.addEventListener("keydown", (event) => {
            if (event.key === "Escape" && document.body.classList.contains("sidebar-open")) {
                setSidebar(false, true);
            }
        });
        window.addEventListener("resize", () => {
            if (window.innerWidth > 1100 && document.body.classList.contains("sidebar-open")) setSidebar(false);
        });
    }

        /* ---------------------------------------------------------------------
       Tutup alert
       --------------------------------------------------------------------- */
    $$(".alert-close").forEach((button) => {
        button.addEventListener("click", () => {
            const alert = button.closest(".alert");
            if (alert) alert.remove();
        });
    });

    /* ---------------------------------------------------------------------
       Notifikasi ngambang (toast): tutup manual + hilang otomatis
       --------------------------------------------------------------------- */
    $$("[data-toast]").forEach((toast) => {
        let leaving = false;
        const dismiss = () => {
            if (leaving) return;
            leaving = true;
            toast.classList.add("is-leaving");
            window.setTimeout(() => toast.remove(), 240);
        };

        const closeBtn = $("[data-toast-close]", toast);
        if (closeBtn) closeBtn.addEventListener("click", dismiss);

        const duration = Number(toast.dataset.toastDuration || 0);
        if (duration > 0) {
            let timer = window.setTimeout(dismiss, duration);
            const pause = () => window.clearTimeout(timer);
            const resume = () => {
                if (!leaving) timer = window.setTimeout(dismiss, 2000);
            };
            toast.addEventListener("mouseenter", pause);
            toast.addEventListener("focusin", pause);
            toast.addEventListener("mouseleave", resume);
            toast.addEventListener("focusout", resume);
        }
    });

    /* ---------------------------------------------------------------------
       Teks status sakelar tampil/sembunyi di pengaturan
       --------------------------------------------------------------------- */
    $$(".atoggle--inline input[type=checkbox]").forEach((input) => {
        const label = input.closest("label");
        const note = label ? $(".atoggle-text small", label) : null;
        if (!note) return;
        const sync = () => {
            const text = input.checked ? "Tampil di situs" : "Disembunyikan dari situs";
            note.textContent = (window.MONZA_I18N && window.MONZA_I18N[text]) || text;
        };
        input.addEventListener("change", sync);
    });


    /* ---------------------------------------------------------------------
       Konfirmasi hapus
       --------------------------------------------------------------------- */
    $$("form[data-confirm]").forEach((form) => {
        form.addEventListener("submit", (event) => {
            const message = form.dataset.confirm || "Yakin ingin menghapus? Tindakan ini tidak bisa dibatalkan.";
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

        /* ---------------------------------------------------------------------
       Modal editor media (potong gambar / durasi video)
       --------------------------------------------------------------------- */
    const MediaEditor = (() => {
        let root, titleEl, bodyEl, footEl, onEscape = null;

        const ensure = () => {
            if (root) return;
            root = document.createElement("div");
            root.className = "mmed";
            root.hidden = true;
            root.innerHTML =
                '<div class="mmed-backdrop" data-mmed-close></div>' +
                '<div class="mmed-box" role="dialog" aria-modal="true">' +
                '<div class="mmed-head"><h3 data-mmed-title></h3><button type="button" class="mmed-x" data-mmed-close aria-label="Tutup">×</button></div>' +
                '<div class="mmed-body" data-mmed-body></div>' +
                '<div class="mmed-foot" data-mmed-foot></div>' +
                "</div>";
            document.body.appendChild(root);
            titleEl = $("[data-mmed-title]", root);
            bodyEl = $("[data-mmed-body]", root);
            footEl = $("[data-mmed-foot]", root);
            $$("[data-mmed-close]", root).forEach((el) => el.addEventListener("click", () => MediaEditor.close()));
            document.addEventListener("keydown", (event) => {
                if (event.key === "Escape" && root && !root.hidden) MediaEditor.close();
            });
        };

        const close = () => {
            if (!root || root.hidden) return;
            root.hidden = true;
            document.body.classList.remove("mmed-open");
            $$("video", bodyEl).forEach((video) => {
                video.pause();
                video.removeAttribute("src");
                video.load();
            });
            const cancel = onEscape;
            onEscape = null;
            bodyEl.innerHTML = "";
            footEl.innerHTML = "";
            if (typeof cancel === "function") cancel();
        };

        const button = (label, className, handler) => {
            const b = document.createElement("button");
            b.type = "button";
            b.className = "abtn " + className;
            b.textContent = label;
            b.addEventListener("click", handler);
            return b;
        };

        return {
            open({ title, onCancel, floating = false }) {
                ensure();
                root.classList.toggle("mmed--float", !!floating);
                titleEl.textContent = title || "";
                bodyEl.innerHTML = "";
                footEl.innerHTML = "";
                root.hidden = false;
                document.body.classList.add("mmed-open");
                onEscape = onCancel || null;
            },
            close,
            bodyEl: () => bodyEl,
            footEl: () => footEl,
            button,
        };
    })();

    const formatMediaTime = (sec) => {
        const total = Math.max(0, Math.floor(Number(sec) || 0));
        return Math.floor(total / 60) + ":" + String(total % 60).padStart(2, "0");
    };

    // Cek apakah browser bisa membaca video (codec didukung) sebelum membuka editor.
    const probeVideo = (file) => new Promise((resolve) => {
        const url = URL.createObjectURL(file);
        const probe = document.createElement("video");
        probe.preload = "metadata";
        probe.muted = true;
        let settled = false;
        const done = (result) => {
            if (settled) return;
            settled = true;
            probe.removeAttribute("src");
            try { probe.load(); } catch {}
            URL.revokeObjectURL(url);
            resolve(result);
        };
        probe.addEventListener("loadedmetadata", () => {
            const duration = Number.isFinite(probe.duration) && probe.duration > 0 ? probe.duration : 0;
            done({ readable: true, duration });
        }, { once: true });
        probe.addEventListener("error", () => done({ readable: false, duration: 0 }), { once: true });
        window.setTimeout(() => done({ readable: false, duration: 0 }), 8000);
        probe.src = url;
    });

    /* ---------------------------------------------------------------------
       Encode cepat video dengan WebCodecs (mediabunny). Jauh lebih cepat dari
       perekaman real-time. Mengembalikan null bila tidak didukung/gagal.
       --------------------------------------------------------------------- */
    let mediabunnyPromise = null;
    const loadMediabunny = () => {
        if (!mediabunnyPromise) {
            const url = new URL("/js/vendor/mediabunny.min.js", window.location.origin).href;
            mediabunnyPromise = import(url).catch(() => null);
        }
        return mediabunnyPromise;
    };

    const fastTranscode = async ({ file, durationSec, targetBytes, crop, trim, onProgress, onCancelReady }) => {
        if (typeof window.VideoEncoder === "undefined" || typeof window.VideoDecoder === "undefined") return null;
        const mb = await loadMediabunny();
        if (!mb) return null;
        try {
            const { Input, Output, WebMOutputFormat, BufferTarget, Conversion, ALL_FORMATS, BlobSource } = mb;
            const input = new Input({ formats: ALL_FORMATS, source: new BlobSource(file) });
            const output = new Output({ format: new WebMOutputFormat(), target: new BufferTarget() });
            const sec = Math.max(0.1, Number(durationSec) || 1);
            const audioBps = 96000;
            const goal = targetBytes || AUTO_COMPRESS_TARGET_BYTES;
            let videoBps = Math.floor(((goal * 8) / sec) - audioBps);
            videoBps = Math.max(120000, Math.min(8000000, videoBps));
            const options = {
                input,
                output,
                video: { bitrate: videoBps },
                audio: { bitrate: audioBps },
                showWarnings: false,
            };
            if (crop) options.video.crop = crop;
            if (trim) options.trim = trim;
            const conversion = await Conversion.init(options);
            if (!conversion.isValid) {
                try { await conversion.cancel(); } catch {}
                return null;
            }
            if (typeof onCancelReady === "function") {
                onCancelReady(() => { try { conversion.cancel(); } catch {} });
            }
            if (typeof onProgress === "function") {
                conversion.onProgress = (p) => onProgress(Math.max(0, Math.min(0.99, Number(p) || 0)));
            }
            await conversion.execute();
            const buffer = output.target.buffer;
            if (!buffer || !buffer.byteLength) return null;
            return new Blob([buffer], { type: "video/webm" });
        } catch {
            return null;
        }
    };

    const ASPECTS = { "16:9": 16 / 9, "9:16": 9 / 16, "4:3": 4 / 3, "3:4": 3 / 4, "1:1": 1, "3:2": 3 / 2, "2:3": 2 / 3 };
    const MAX_IMAGE_BYTES = 6 * 1024 * 1024;
    // Di bawah limit 50 MB Supabase Storage agar unggahan tidak ditolak.
    const MAX_VIDEO_UPLOAD_BYTES = 48 * 1024 * 1024;
    // Video di atas batas ini dikompres otomatis di browser ke sekitar 35–40 MB.
    const AUTO_COMPRESS_THRESHOLD_BYTES = 40 * 1024 * 1024;
    const AUTO_COMPRESS_TARGET_BYTES = 38 * 1024 * 1024;
    const MAX_AUDIO_UPLOAD_BYTES = 30 * 1024 * 1024;

    const cropImage = (file, initialAspect = "asli") => new Promise((resolve) => {
        const objectUrl = URL.createObjectURL(file);
        const img = new Image();
        let done = false;
        let aspect = ASPECTS[initialAspect] ? initialAspect : "asli";
        let zoom = 1;
        let offX = 0;
        let offY = 0;
        let frameW = 320;
        let frameH = 180;
        let canvas, ctx, zoomInput, hint;

        const finish = (result) => {
            if (done) return;
            done = true;
            MediaEditor.close();
            URL.revokeObjectURL(objectUrl);
            resolve(result);
        };

        img.onload = () => {
            MediaEditor.open({ title: "Potong gambar · " + file.name, onCancel: () => finish(null) });
            const body = MediaEditor.bodyEl();
            const foot = MediaEditor.footEl();
            const cropMode = () => aspect !== "asli";

            const chips = document.createElement("div");
            chips.className = "mmed-chips";
            ["asli", ...Object.keys(ASPECTS)].forEach((key) => {
                const chip = document.createElement("button");
                chip.type = "button";
                chip.className = "mmed-chip" + (key === aspect ? " is-active" : "");
                chip.textContent = key === "asli" ? "Asli" : key;
                chip.addEventListener("click", () => {
                    aspect = key;
                    zoom = 1;
                    offX = 0;
                    offY = 0;
                    $$(".mmed-chip", chips).forEach((c) => c.classList.toggle("is-active", c === chip));
                    resize();
                });
                chips.appendChild(chip);
            });

            const stage = document.createElement("div");
            stage.className = "mmed-stage";
            canvas = document.createElement("canvas");
            canvas.className = "mmed-canvas";
            stage.appendChild(canvas);
            ctx = canvas.getContext("2d");

            const zoomRow = document.createElement("label");
            zoomRow.className = "mmed-zoom";
            const zoomLabel = document.createElement("span");
            zoomLabel.textContent = "Perbesar";
            zoomInput = document.createElement("input");
            zoomInput.type = "range";
            zoomInput.min = "1";
            zoomInput.max = "3";
            zoomInput.step = "0.01";
            zoomInput.value = "1";
            zoomInput.addEventListener("input", () => {
                zoom = Number(zoomInput.value) || 1;
                clampOffsets();
                draw();
            });
            zoomRow.appendChild(zoomLabel);
            zoomRow.appendChild(zoomInput);

            hint = document.createElement("p");
            hint.className = "mmed-hint";
            hint.textContent = "Geser gambar di dalam kotak untuk mengatur posisi, atau pilih rasio di atas.";

            body.appendChild(chips);
            body.appendChild(stage);
            body.appendChild(zoomRow);
            body.appendChild(hint);

            const clampOffsets = () => {
                const scale = Math.max(frameW / img.naturalWidth, frameH / img.naturalHeight) * zoom;
                const dw = img.naturalWidth * scale;
                const dh = img.naturalHeight * scale;
                const maxX = Math.max(0, (dw - frameW) / 2);
                const maxY = Math.max(0, (dh - frameH) / 2);
                offX = Math.min(maxX, Math.max(-maxX, offX));
                offY = Math.min(maxY, Math.max(-maxY, offY));
            };

            const metrics = () => {
                const scale = Math.max(frameW / img.naturalWidth, frameH / img.naturalHeight) * zoom;
                const dw = img.naturalWidth * scale;
                const dh = img.naturalHeight * scale;
                return { scale, left: (frameW - dw) / 2 + offX, top: (frameH - dh) / 2 + offY };
            };

            const draw = () => {
                const dpr = Math.min(window.devicePixelRatio || 1, 2);
                canvas.width = Math.round(frameW * dpr);
                canvas.height = Math.round(frameH * dpr);
                canvas.style.width = frameW + "px";
                canvas.style.height = frameH + "px";
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, frameW, frameH);
                const m = metrics();
                ctx.drawImage(img, m.left, m.top, img.naturalWidth * m.scale, img.naturalHeight * m.scale);
            };

            const resize = () => {
                const maxW = Math.min(540, (window.innerWidth || 800) - 80);
                const maxH = Math.min(340, (window.innerHeight || 700) * 0.45);
                if (cropMode()) {
                    const ratio = ASPECTS[aspect];
                    frameW = maxW;
                    frameH = frameW / ratio;
                    if (frameH > maxH) {
                        frameH = maxH;
                        frameW = frameH * ratio;
                    }
                } else {
                    const ratio = img.naturalWidth / img.naturalHeight;
                    frameW = maxW;
                    frameH = frameW / ratio;
                    if (frameH > maxH) {
                        frameH = maxH;
                        frameW = frameH * ratio;
                    }
                }
                frameW = Math.max(80, Math.round(frameW));
                frameH = Math.max(80, Math.round(frameH));
                zoomInput.disabled = !cropMode();
                zoomInput.value = String(zoom);
                hint.style.display = cropMode() ? "" : "none";
                clampOffsets();
                draw();
            };

            let dragging = false;
            let lastX = 0;
            let lastY = 0;
            canvas.addEventListener("pointerdown", (event) => {
                if (!cropMode()) return;
                dragging = true;
                lastX = event.clientX;
                lastY = event.clientY;
                try { canvas.setPointerCapture(event.pointerId); } catch {}
            });
            canvas.addEventListener("pointermove", (event) => {
                if (!dragging) return;
                offX += event.clientX - lastX;
                offY += event.clientY - lastY;
                lastX = event.clientX;
                lastY = event.clientY;
                clampOffsets();
                draw();
            });
            const stopDrag = () => { dragging = false; };
            canvas.addEventListener("pointerup", stopDrag);
            canvas.addEventListener("pointercancel", stopDrag);

            foot.appendChild(MediaEditor.button("Batal", "abtn-ghost", () => finish(null)));
            foot.appendChild(MediaEditor.button("Pakai asli", "abtn-ghost", () => finish(file)));
            foot.appendChild(MediaEditor.button("Terapkan potongan", "abtn-primary", () => {
                if (!cropMode()) {
                    finish(file);
                    return;
                }
                const m = metrics();
                let sx = -m.left / m.scale;
                let sy = -m.top / m.scale;
                const sw = frameW / m.scale;
                const sh = frameH / m.scale;
                sx = Math.min(Math.max(0, sx), Math.max(0, img.naturalWidth - sw));
                sy = Math.min(Math.max(0, sy), Math.max(0, img.naturalHeight - sh));
                const outW = Math.max(1, Math.min(1920, Math.round(sw)));
                const outH = Math.max(1, Math.round(outW * frameH / frameW));
                const out = document.createElement("canvas");
                out.width = outW;
                out.height = outH;
                out.getContext("2d").drawImage(img, sx, sy, sw, sh, 0, 0, outW, outH);
                out.toBlob((blob) => {
                    if (!blob) {
                        finish(file);
                        return;
                    }
                    const base = file.name.replace(/\.[^.]+$/, "") || "gambar";
                    finish(new File([blob], base + "-potong.jpg", { type: "image/jpeg" }));
                }, "image/jpeg", 0.9);
            }));

            resize();
        };
        img.onerror = () => finish(file);
        img.src = objectUrl;
    });

    /* ---------------------------------------------------------------------
       Kompresi video otomatis di browser (tanpa mengubah resolusi)
       --------------------------------------------------------------------- */
    const compressVideo = (file, targetBytes = AUTO_COMPRESS_TARGET_BYTES) => new Promise((resolve) => {
        const objectUrl = URL.createObjectURL(file);
        let done = false;
        let abort = null;
        let card = null;
        let video = null;
        let fill = null;
        let labelEl = null;
        let pctEl = null;
        let statusEl = null;
        let startBtn = null;
        let fastCancel = null;

        const finish = (result) => {
            if (done) return;
            done = true;
            if (fastCancel) {
                try { fastCancel(); } catch {}
                fastCancel = null;
            }
            if (abort) abort();
            if (video) {
                try { video.pause(); } catch {}
                video.removeAttribute("src");
                try { video.load(); } catch {}
                video.remove();
                video = null;
            }
            if (card) {
                card.remove();
                card = null;
            }
            URL.revokeObjectURL(objectUrl);
            resolve(result);
        };

        // Kartu notifikasi mengambang di pojok kanan bawah.
        card = document.createElement("div");
        card.className = "vcomp-float";
        card.setAttribute("role", "status");
        card.setAttribute("aria-live", "polite");

        const head = document.createElement("div");
        head.className = "vcomp-head";
        const headText = document.createElement("div");
        headText.className = "vcomp-title-wrap";
        const titleEl = document.createElement("strong");
        titleEl.className = "vcomp-title";
        titleEl.textContent = "Mengompres video";
        const nameEl = document.createElement("span");
        nameEl.className = "vcomp-file";
        nameEl.textContent = file.name;
        headText.appendChild(titleEl);
        headText.appendChild(nameEl);
        const cancelBtn = document.createElement("button");
        cancelBtn.type = "button";
        cancelBtn.className = "vcomp-cancel";
        cancelBtn.textContent = "Batal";
        cancelBtn.addEventListener("click", () => finish(null));
        head.appendChild(headText);
        head.appendChild(cancelBtn);
        card.appendChild(head);

        const pctRow = document.createElement("div");
        pctRow.className = "vcomp-pct-row";
        labelEl = document.createElement("span");
        labelEl.className = "vcomp-label";
        labelEl.textContent = "Menyiapkan kompresi…";
        pctEl = document.createElement("strong");
        pctEl.className = "vcomp-pct";
        pctEl.textContent = "0%";
        pctRow.appendChild(labelEl);
        pctRow.appendChild(pctEl);
        card.appendChild(pctRow);

        const bar = document.createElement("div");
        bar.className = "vcomp-bar";
        fill = document.createElement("span");
        fill.style.width = "0%";
        bar.appendChild(fill);
        card.appendChild(bar);

        statusEl = document.createElement("p");
        statusEl.className = "vcomp-status";
        statusEl.textContent = "Video diproses tanpa mengubah resolusi.";
        card.appendChild(statusEl);

        startBtn = document.createElement("button");
        startBtn.type = "button";
        startBtn.className = "vcomp-start";
        startBtn.textContent = "Mulai kompres";
        startBtn.hidden = true;
        card.appendChild(startBtn);

        document.body.appendChild(card);

        video = document.createElement("video");
        video.className = "vcomp-src";
        video.playsInline = true;
        video.preload = "auto";
        document.body.appendChild(video);

        const record = async (videoBps) => {
            video.pause();
            video.currentTime = 0;
            await new Promise((res) => {
                let settled = false;
                const finishSeek = () => { if (!settled) { settled = true; res(); } };
                video.addEventListener("seeked", finishSeek, { once: true });
                window.setTimeout(finishSeek, 600);
            });
            if (done) return null;

            const stream = video.captureStream ? video.captureStream() : video.mozCaptureStream();
            const hasAudio = stream.getAudioTracks().length > 0;
            const candidates = hasAudio
                ? [["video/webm;codecs=vp9,opus", "webm"], ["video/webm;codecs=vp8,opus", "webm"], ["video/webm", "webm"], ["video/mp4", "mp4"]]
                : [["video/webm;codecs=vp9", "webm"], ["video/webm;codecs=vp8", "webm"], ["video/webm", "webm"], ["video/mp4", "mp4"]];
            const picked = MediaRecorder.isTypeSupported
                ? candidates.find(([candidate]) => MediaRecorder.isTypeSupported(candidate))
                : null;
            if (!picked) throw new Error("Browser ini belum mendukung kompresi video.");
            const [mime, ext] = picked;
            const recOptions = { mimeType: mime, videoBitsPerSecond: videoBps };
            if (hasAudio) recOptions.audioBitsPerSecond = 96000;
            const recorder = new MediaRecorder(stream, recOptions);
            const chunks = [];
            recorder.addEventListener("dataavailable", (event) => {
                if (event.data && event.data.size) chunks.push(event.data);
            });
            const stopped = new Promise((res) => recorder.addEventListener("stop", res, { once: true }));
            abort = () => {
                try { if (recorder.state !== "inactive") recorder.stop(); } catch {}
                try { video.pause(); } catch {}
                stream.getTracks().forEach((track) => track.stop());
            };
            recorder.start(500);

            const duration = Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 0;
            try {
                await video.play();
            } catch {
                // Browser butuh klik dulu sebelum video bersuara boleh diputar.
                statusEl.textContent = "Klik tombol “Mulai kompres” untuk memproses video ini.";
                startBtn.hidden = false;
                await new Promise((res) => {
                    startBtn.onclick = () => {
                        startBtn.hidden = true;
                        startBtn.onclick = null;
                        res();
                    };
                });
                if (done) return null;
                video.play().catch(() => {});
            }
            labelEl.textContent = "Sedang mengompres";

            await new Promise((res) => {
                const check = () => {
                    if (done) { res(); return; }
                    const total = duration || (Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 0);
                    const pct = total ? Math.min(99, Math.round((video.currentTime / total) * 100)) : 0;
                    fill.style.width = pct + "%";
                    pctEl.textContent = pct + "%";
                    const remain = total ? Math.max(0, Math.ceil(total - video.currentTime)) : 0;
                    statusEl.textContent = (remain ? "Sisa sekitar " + formatMediaTime(remain) + ". " : "") + "Jangan tutup halaman ini.";
                    if ((total && video.currentTime >= total - 0.05) || video.ended) { res(); return; }
                    window.requestAnimationFrame(check);
                };
                check();
            });

            if (done) {
                try { if (recorder.state !== "inactive") recorder.stop(); } catch {}
                return null;
            }
            video.pause();
            if (recorder.state !== "inactive") recorder.stop();
            await stopped;
            stream.getTracks().forEach((track) => track.stop());
            abort = null;
            if (done) return null;
            const blob = new Blob(chunks, { type: mime.split(";")[0] });
            if (!blob.size) throw new Error("Hasil kompresi kosong.");
            return { blob, mime, ext };
        };

        video.addEventListener("error", () => {
            if (!done) finish({ failed: true });
        });

        video.addEventListener("loadedmetadata", async () => {
            try {
                if (!window.MediaRecorder || (!video.captureStream && !video.mozCaptureStream)) {
                    finish({ failed: true });
                    return;
                }
                const duration = Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 0;
                if (!duration) {
                    finish({ failed: true });
                    return;
                }
                const targetLimit = Math.min(MAX_VIDEO_UPLOAD_BYTES, Math.round(targetBytes * 1.08));

                // Jalur cepat (WebCodecs): tidak perlu menunggu video diputar sampai habis.
                const fastProgress = (ratio) => {
                    const pct = Math.max(0, Math.min(99, Math.round(ratio * 100)));
                    fill.style.width = pct + "%";
                    pctEl.textContent = pct + "%";
                    labelEl.textContent = "Mengompres cepat";
                    statusEl.textContent = "Memproses video tanpa mengubah resolusi. Jangan tutup halaman ini.";
                };
                let fastBlob = await fastTranscode({
                    file,
                    durationSec: duration,
                    targetBytes,
                    onProgress: fastProgress,
                    onCancelReady: (cancel) => { fastCancel = cancel; },
                });
                fastCancel = null;
                if (done) return;
                if (fastBlob && fastBlob.size > targetLimit) {
                    const retryTarget = Math.max(5 * 1024 * 1024, Math.floor(targetBytes * (targetBytes / fastBlob.size) * 0.92));
                    const retried = await fastTranscode({
                        file,
                        durationSec: duration,
                        targetBytes: retryTarget,
                        onProgress: fastProgress,
                        onCancelReady: (cancel) => { fastCancel = cancel; },
                    });
                    fastCancel = null;
                    if (done) return;
                    if (retried && retried.size && retried.size < fastBlob.size) fastBlob = retried;
                }

                let out = null;
                if (fastBlob && fastBlob.size) {
                    out = { blob: fastBlob, mime: "video/webm", ext: "webm" };
                } else {
                    // Cadangan: rekam real-time di browser.
                    let videoBps = Math.floor(((targetBytes * 8) / duration) - 96000);
                    videoBps = Math.max(100000, Math.min(8000000, videoBps));
                    out = await record(videoBps);
                    if (!out || done) return;
                    if (out.blob.size > targetLimit) {
                        const ratio = targetBytes / out.blob.size;
                        out = await record(Math.max(60000, Math.floor(videoBps * ratio * 0.95)));
                        if (!out || done) return;
                    }
                }

                const sizeMb = (out.blob.size / (1024 * 1024)).toFixed(1);
                fill.style.width = "100%";
                pctEl.textContent = "100%";
                labelEl.textContent = "Selesai";
                statusEl.textContent = "Selesai · ukuran " + sizeMb + " MB. Video siap diunggah.";
                startBtn.hidden = true;
                const base = file.name.replace(/\.[^.]+$/, "") || "video";
                const result = new File([out.blob], base + "-kompres." + out.ext, { type: out.mime.split(";")[0] });
                if (result.size > MAX_VIDEO_UPLOAD_BYTES) {
                    finish({ failed: true, tooBig: true });
                    return;
                }
                // Biarkan kartu menampilkan 100% sebentar sebelum ditutup.
                await new Promise((res) => window.setTimeout(res, 900));
                if (!done) finish({ file: result });
            } catch {
                if (!done) finish({ failed: true });
            }
        });

        video.src = objectUrl;
    });

    const trimVideoDialog = (file, targetBytes = AUTO_COMPRESS_TARGET_BYTES) => new Promise((resolve) => {
        const objectUrl = URL.createObjectURL(file);
        let done = false;
        let start = 0;
        let end = 0;
        let duration = 0;
        let aspect = "asli";
        let zoom = 1;
        let offX = 0;
        let offY = 0;
        let recording = false;
        let drawHandle = 0;
        let canvas = null;
        let ctx = null;
        let video = null;
        let trimBtn = null;

        const finish = (result) => {
            if (done) return;
            done = true;
            recording = false;
            window.cancelAnimationFrame(drawHandle);
            if (video) {
                try { video.pause(); } catch {}
                video.removeAttribute("src");
                try { video.load(); } catch {}
                video.remove();
                video = null;
            }
            MediaEditor.close();
            URL.revokeObjectURL(objectUrl);
            resolve(result);
        };

        MediaEditor.open({ title: "Potong & atur rasio video · " + file.name, onCancel: () => finish(null), floating: true });
        const body = MediaEditor.bodyEl();
        const foot = MediaEditor.footEl();

        // Video sumber diputar di luar layar; gambarnya dipindah ke kanvas untuk dipotong.
        video = document.createElement("video");
        video.className = "mmed-source";
        video.playsInline = true;
        video.preload = "auto";
        video.style.cssText = "position:fixed;left:0;top:0;width:2px;height:2px;opacity:0.01;pointer-events:none;z-index:-1;";
        document.body.appendChild(video);
        video.src = objectUrl;

        const chips = document.createElement("div");
        chips.className = "mmed-chips";
        ["asli", ...Object.keys(ASPECTS)].forEach((key) => {
            const chip = document.createElement("button");
            chip.type = "button";
            chip.className = "mmed-chip" + (key === aspect ? " is-active" : "");
            chip.textContent = key === "asli" ? "Asli" : key;
            chip.addEventListener("click", () => {
                aspect = key;
                zoom = 1;
                offX = 0;
                offY = 0;
                zoomInput.value = "1";
                $$(".mmed-chip", chips).forEach((c) => c.classList.toggle("is-active", c === chip));
                setupOutput();
            });
            chips.appendChild(chip);
        });
        body.appendChild(chips);

        const stage = document.createElement("div");
        stage.className = "mmed-stage";
        canvas = document.createElement("canvas");
        canvas.className = "mmed-canvas";
        stage.appendChild(canvas);
        ctx = canvas.getContext("2d");
        body.appendChild(stage);

        const zoomRow = document.createElement("label");
        zoomRow.className = "mmed-zoom";
        const zoomLabel = document.createElement("span");
        zoomLabel.textContent = "Perbesar";
        const zoomInput = document.createElement("input");
        zoomInput.type = "range";
        zoomInput.min = "1";
        zoomInput.max = "2";
        zoomInput.step = "0.01";
        zoomInput.value = "1";
        zoomInput.addEventListener("input", () => {
            zoom = Number(zoomInput.value) || 1;
            draw();
        });
        zoomRow.appendChild(zoomLabel);
        zoomRow.appendChild(zoomInput);
        body.appendChild(zoomRow);

        const rows = document.createElement("div");
        rows.className = "mmed-trim";
        rows.innerHTML =
            '<label><span>Mulai <strong data-trim-start-label>0:00</strong></span><input type="range" data-trim-start min="0" max="1" step="0.1" value="0"></label>' +
            '<label><span>Selesai <strong data-trim-end-label>0:00</strong></span><input type="range" data-trim-end min="0" max="1" step="0.1" value="1"></label>';
        body.appendChild(rows);

        const status = document.createElement("p");
        status.className = "mmed-hint";
        status.textContent = "Pilih rasio lalu geser gambar untuk mengatur posisi. Atur Mulai–Selesai. Target ukuran ±" + Math.round(targetBytes / (1024 * 1024)) + " MB (maks 48 MB).";
        body.appendChild(status);

        const startInput = $("[data-trim-start]", rows);
        const endInput = $("[data-trim-end]", rows);
        const startLabel = $("[data-trim-start-label]", rows);
        const endLabel = $("[data-trim-end-label]", rows);

        const syncLabels = () => {
            startLabel.textContent = formatMediaTime(start);
            endLabel.textContent = formatMediaTime(end);
            startInput.value = String(start);
            endInput.value = String(end);
        };

        const cropBox = () => {
            const vw = video.videoWidth || 16;
            const vh = video.videoHeight || 9;
            const ratio = aspect === "asli" ? vw / vh : ASPECTS[aspect];
            let sw = vw;
            let sh = vw / ratio;
            if (vh < sh) {
                sh = vh;
                sw = vh * ratio;
            }
            sw = sw / zoom;
            sh = sh / zoom;
            const maxX = (vw - sw) / 2;
            const maxY = (vh - sh) / 2;
            offX = Math.max(-maxX, Math.min(maxX, offX));
            offY = Math.max(-maxY, Math.min(maxY, offY));
            return { sx: (vw - sw) / 2 + offX, sy: (vh - sh) / 2 + offY, sw, sh };
        };

        const draw = () => {
            if (!video || !video.videoWidth || !ctx) return;
            const box = cropBox();
            ctx.drawImage(video, box.sx, box.sy, box.sw, box.sh, 0, 0, canvas.width, canvas.height);
        };

        const setupOutput = () => {
            if (!video.videoWidth || !video.videoHeight) return;
            const box = cropBox();
            const scale = Math.min(1, 1920 / Math.max(box.sw, box.sh));
            const w = Math.max(2, Math.round((box.sw * scale) / 2) * 2);
            const h = Math.max(2, Math.round((box.sh * scale) / 2) * 2);
            if (canvas.width !== w || canvas.height !== h) {
                canvas.width = w;
                canvas.height = h;
            }
            draw();
            status.textContent = "Ukuran hasil " + w + " × " + h + " px. Geser gambar untuk mengatur posisi.";
        };

        // Gambar ulang pratinjau setiap frame saat video diputar.
        const loop = () => {
            if (done) return;
            if (!recording && video && !video.paused && end > start && video.currentTime >= end) {
                try { video.currentTime = start; } catch {}
            }
            draw();
            drawHandle = window.requestAnimationFrame(loop);
        };

        let drag = null;
        canvas.addEventListener("pointerdown", (event) => {
            if (done || recording) return;
            const box = cropBox();
            const rect = canvas.getBoundingClientRect();
            drag = {
                x: event.clientX,
                y: event.clientY,
                offX,
                offY,
                sx: box.sw / Math.max(1, rect.width),
                sy: box.sh / Math.max(1, rect.height),
            };
            try { canvas.setPointerCapture(event.pointerId); } catch {}
        });
        canvas.addEventListener("pointermove", (event) => {
            if (!drag) return;
            offX = drag.offX - (event.clientX - drag.x) * drag.sx;
            offY = drag.offY - (event.clientY - drag.y) * drag.sy;
            draw();
        });
        ["pointerup", "pointercancel"].forEach((name) => canvas.addEventListener(name, () => { drag = null; }));

        const resolveDuration = () => new Promise((res) => {
            if (Number.isFinite(video.duration) && video.duration > 0) {
                res(video.duration);
                return;
            }
            let settled = false;
            const finishDur = (value) => {
                if (settled) return;
                settled = true;
                video.removeEventListener("durationchange", onChange);
                res(value);
            };
            const onChange = () => {
                if (Number.isFinite(video.duration) && video.duration > 0) {
                    const d = video.duration;
                    try { video.currentTime = 0; } catch {}
                    finishDur(d);
                }
            };
            video.addEventListener("durationchange", onChange);
            try { video.currentTime = 1e101; } catch {}
            window.setTimeout(() => finishDur(Number.isFinite(video.duration) && video.duration > 0 ? video.duration : 0), 3000);
        });

        video.addEventListener("loadedmetadata", async () => {
            duration = await resolveDuration();
            if (done) return;
            start = 0;
            end = duration || 1;
            startInput.max = String(duration || 1);
            endInput.max = String(duration || 1);
            syncLabels();
            setupOutput();
            // Putar pratinjau tanpa suara agar hasil potong terlihat.
            video.muted = true;
            try { video.currentTime = 0; } catch {}
            video.play().catch(() => {});
            loop();
        });
        video.addEventListener("error", () => {
            status.textContent = "Video tidak bisa dibaca di browser ini (format/codec tidak didukung). Pakai video asli atau ubah ke MP4 H.264.";
            if (trimBtn) trimBtn.disabled = true;
        });
        video.addEventListener("seeked", draw);

        startInput.addEventListener("input", () => {
            start = Number(startInput.value) || 0;
            if (start > end - 0.1) start = Math.max(0, end - 0.1);
            syncLabels();
            if (!recording) {
                try { video.currentTime = start; } catch {}
            }
        });
        endInput.addEventListener("input", () => {
            end = Number(endInput.value) || 0;
            if (end < start + 0.1) end = Math.min(Number(endInput.max), start + 0.1);
            syncLabels();
        });

        const trimNow = async () => {
            if (!duration || !Number.isFinite(duration)) {
                window.alert("Durasi video tidak terbaca. Pakai video asli.");
                return;
            }
            if (end - start < 0.2) {
                window.alert("Durasi potongan terlalu pendek. Geser Mulai atau Selesai.");
                return;
            }
            const buttons = $$("button", foot);
            buttons.forEach((b) => (b.disabled = true));
            status.textContent = "Memotong video " + formatMediaTime(start) + "–" + formatMediaTime(end) + "…";

            // Jalur cepat (WebCodecs): potong + atur rasio tanpa menunggu real-time.
            try {
                const box = cropBox();
                const vw = video.videoWidth || 0;
                const vh = video.videoHeight || 0;
                const needsCrop = vw > 0 && vh > 0 && (Math.round(box.sw) < vw - 1 || Math.round(box.sh) < vh - 1);
                const fastBlob = await fastTranscode({
                    file,
                    durationSec: Math.max(0.1, end - start),
                    targetBytes,
                    crop: needsCrop ? {
                        left: Math.max(0, Math.round(box.sx)),
                        top: Math.max(0, Math.round(box.sy)),
                        width: Math.max(2, Math.round(box.sw)),
                        height: Math.max(2, Math.round(box.sh)),
                    } : undefined,
                    trim: { start, end },
                    onProgress: (p) => {
                        status.textContent = "Memproses video… " + Math.round(p * 100) + "%";
                    },
                });
                if (done) return;
                if (fastBlob && fastBlob.size) {
                    if (fastBlob.size > MAX_VIDEO_UPLOAD_BYTES) {
                        buttons.forEach((b) => (b.disabled = false));
                        status.textContent = "";
                        window.alert("Hasil video masih melebihi 48 MB. Perpendek durasi atau perkecil target ukuran lalu coba lagi.");
                        return;
                    }
                    const base = file.name.replace(/\.[^.]+$/, "") || "video";
                    finish(new File([fastBlob], base + "-potong.webm", { type: "video/webm" }));
                    return;
                }
            } catch {
                // Lanjut ke cara lama di bawah.
            }
            if (done) return;

            if (!window.MediaRecorder || !canvas.captureStream) {
                buttons.forEach((b) => (b.disabled = false));
                status.textContent = "";
                window.alert("Browser ini belum mendukung potong video. Pakai video asli.");
                return;
            }
            status.textContent = "Memotong video " + formatMediaTime(start) + "–" + formatMediaTime(end) + "… jangan tutup halaman ini.";

            let stream = null;
            let recorder = null;
            try {
                recording = true;
                video.pause();
                video.muted = false;
                try { video.currentTime = start; } catch {}
                // Panggil play() langsung di dalam klik agar suara diizinkan browser.
                const playPromise = video.play();
                await new Promise((res) => {
                    let settled = false;
                    const onSeeked = () => { if (!settled) { settled = true; res(); } };
                    video.addEventListener("seeked", onSeeked, { once: true });
                    window.setTimeout(onSeeked, 800);
                });

                // Audio diambil dari video, gambar diambil dari kanvas hasil potong.
                let audioTracks = [];
                try {
                    const srcStream = video.captureStream ? video.captureStream() : video.mozCaptureStream();
                    audioTracks = srcStream.getAudioTracks();
                } catch {}
                const hasAudio = audioTracks.length > 0;
                const candidates = hasAudio
                    ? [["video/webm;codecs=vp9,opus", "webm"], ["video/webm;codecs=vp8,opus", "webm"], ["video/webm", "webm"], ["video/mp4", "mp4"]]
                    : [["video/webm;codecs=vp9", "webm"], ["video/webm;codecs=vp8", "webm"], ["video/webm", "webm"], ["video/mp4", "mp4"]];
                const picked = MediaRecorder.isTypeSupported
                    ? candidates.find(([candidate]) => MediaRecorder.isTypeSupported(candidate))
                    : null;
                if (!picked) throw new Error("Browser ini belum mendukung format potongan video.");
                const [mime, ext] = picked;
                const durationSec = Math.max(1, end - start);
                const totalBps = Math.floor((targetBytes * 8) / durationSec);
                const audioBps = hasAudio ? 96000 : 0;
                const videoBps = Math.max(150000, Math.min(8000000, totalBps - audioBps));

                const canvasStream = canvas.captureStream(30);
                stream = new MediaStream([...canvasStream.getVideoTracks(), ...audioTracks]);
                const recOptions = { mimeType: mime, videoBitsPerSecond: videoBps };
                if (hasAudio) recOptions.audioBitsPerSecond = 96000;
                recorder = new MediaRecorder(stream, recOptions);
                const chunks = [];
                recorder.addEventListener("dataavailable", (event) => {
                    if (event.data && event.data.size) chunks.push(event.data);
                });
                const stopped = new Promise((res) => recorder.addEventListener("stop", res, { once: true }));
                recorder.start(200);
                draw();
                try {
                    await playPromise;
                } catch {
                    throw new Error("Video tidak bisa diputar di browser ini. Coba lagi atau pakai video asli.");
                }
                await new Promise((res) => {
                    const check = () => {
                        if (video.currentTime >= end - 0.04 || video.ended) {
                            res();
                            return;
                        }
                        window.requestAnimationFrame(check);
                    };
                    check();
                });
                video.pause();
                if (recorder.state !== "inactive") recorder.stop();
                await stopped;
                stream.getTracks().forEach((track) => track.stop());
                stream = null;
                const blob = new Blob(chunks, { type: mime.split(";")[0] });
                if (!blob.size) throw new Error("Hasil potongan kosong.");
                if (blob.size > MAX_VIDEO_UPLOAD_BYTES) {
                    throw new Error("Hasil video masih melebihi 48 MB. Perpendek durasi atau perkecil target ukuran lalu coba lagi.");
                }
                const base = file.name.replace(/\.[^.]+$/, "") || "video";
                finish(new File([blob], base + "-potong." + ext, { type: mime.split(";")[0] }));
            } catch (err) {
                recording = false;
                if (stream) stream.getTracks().forEach((track) => track.stop());
                try { video.pause(); } catch {}
                video.muted = true;
                buttons.forEach((b) => (b.disabled = false));
                status.textContent = "";
                try { video.currentTime = start; } catch {}
                video.play().catch(() => {});
                window.alert("Gagal memotong video: " + (err && err.message ? err.message : "coba lagi."));
            }
        };

        const compressOnlyNow = async () => {
            if (!duration || !Number.isFinite(duration)) {
                window.alert("Durasi video tidak terbaca. Pakai video asli.");
                return;
            }
            const buttons = $$("button", foot);
            buttons.forEach((b) => (b.disabled = true));
            status.textContent = "Mengompres video…";
            try {
                const fastBlob = await fastTranscode({
                    file,
                    durationSec: Math.max(0.1, duration),
                    targetBytes,
                    onProgress: (p) => {
                        status.textContent = "Memproses video… " + Math.round(p * 100) + "%";
                    },
                });
                if (done) return;
                if (fastBlob && fastBlob.size && fastBlob.size <= MAX_VIDEO_UPLOAD_BYTES) {
                    const base = file.name.replace(/\.[^.]+$/, "") || "video";
                    finish(new File([fastBlob], base + "-kompres.webm", { type: "video/webm" }));
                    return;
                }
            } catch {
                // Lanjut ke cara lama di bawah.
            }
            if (done) return;
            const fallback = await compressVideo(file, targetBytes);
            if (done) return;
            if (fallback && fallback.file) {
                finish(fallback.file);
                return;
            }
            buttons.forEach((b) => (b.disabled = false));
            status.textContent = "";
            window.alert("Kompresi video gagal di browser ini. Perpendek durasi di editor lalu coba lagi.");
        };

        foot.appendChild(MediaEditor.button("Batal", "abtn-ghost", () => finish(null)));
        if (file.size <= MAX_VIDEO_UPLOAD_BYTES) {
            foot.appendChild(MediaEditor.button("Pakai video asli", "abtn-ghost", () => finish(file)));
        } else {
            foot.appendChild(MediaEditor.button("Kompres saja", "abtn-ghost", compressOnlyNow));
            status.textContent = "Video ini " + (file.size / (1024 * 1024)).toFixed(1) + " MB, lebih dari batas 48 MB. Potong durasinya atau klik “Kompres saja”, lalu unggah.";
        }
        trimBtn = MediaEditor.button("Potong & unggah", "abtn-primary", trimNow);
        foot.appendChild(trimBtn);
    });

    /* ---------------------------------------------------------------------
       Pratinjau gambar sebelum diunggah (dengan editor potong)
       --------------------------------------------------------------------- */
    $$("[data-image-field]").forEach((field) => {
        const input = $("[data-image-input]", field);
        const preview = $("[data-image-preview]", field);
        const dropLabel = $(".image-drop", field);
        const removeCheckbox = $("[data-image-remove]", field);
        if (!input || !preview) return;

        const showPreview = (file) => {
            const objectUrl = URL.createObjectURL(file);
            preview.classList.remove("image-preview--empty", "image-preview--dark");
            preview.innerHTML = "";

            const image = document.createElement("img");
            image.src = objectUrl;
            image.alt = "Pratinjau gambar baru";
            preview.appendChild(image);

            const note = document.createElement("span");
            note.className = "image-new-note";
            note.textContent = "Pratinjau gambar baru — belum tersimpan";
            preview.appendChild(note);
        };

        input.addEventListener("change", async () => {
            const file = input.files && input.files[0];
            if (!file) return;

            if (!file.type || !["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
                window.alert("File harus berupa gambar JPG, PNG, atau WebP.");
                input.value = "";
                return;
            }
            if (file.size > MAX_IMAGE_BYTES) {
                window.alert("Ukuran gambar melebihi 6 MB. Pilih gambar yang lebih kecil.");
                input.value = "";
                return;
            }

            if (removeCheckbox) removeCheckbox.checked = false;
            const cropped = await cropImage(file, field.dataset.cropAspect || "asli");
            if (!cropped) {
                input.value = "";
                return;
            }
            try {
                const transfer = new DataTransfer();
                transfer.items.add(cropped);
                input.files = transfer.files;
            } catch {}
            showPreview(cropped);
        });

        if (dropLabel) {
            ["dragenter", "dragover"].forEach((eventName) => {
                dropLabel.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    dropLabel.classList.add("is-dragover");
                });
            });

            ["dragleave", "dragend", "drop"].forEach((eventName) => {
                dropLabel.addEventListener(eventName, (event) => {
                    event.preventDefault();
                    dropLabel.classList.remove("is-dragover");
                });
            });

            dropLabel.addEventListener("drop", (event) => {
                const file = event.dataTransfer && event.dataTransfer.files ? event.dataTransfer.files[0] : null;
                if (!file) return;
                try {
                    const transfer = new DataTransfer();
                    transfer.items.add(file);
                    input.files = transfer.files;
                    input.dispatchEvent(new Event("change", { bubbles: true }));
                } catch {
                    // Browser lama: pengguna tetap bisa memilih lewat klik.
                }
            });
        }
    });

    /* ---------------------------------------------------------------------
       Banyak foto contoh: potong satu per satu sebelum diunggah
       --------------------------------------------------------------------- */
    $$("[data-crop-multiple]").forEach((input) => {
        const aspect = input.dataset.cropAspect || "16:9";
        input.addEventListener("change", async () => {
            const files = Array.from(input.files || []);
            if (!files.length) return;

            for (const file of files) {
                if (!file.type || !["image/jpeg", "image/png", "image/webp"].includes(file.type)) {
                    window.alert("File harus berupa gambar JPG, PNG, atau WebP.");
                    input.value = "";
                    return;
                }
                if (file.size > MAX_IMAGE_BYTES) {
                    window.alert("Ukuran gambar " + file.name + " melebihi 6 MB.");
                    input.value = "";
                    return;
                }
            }

            const result = [];
            for (const file of files) {
                const cropped = await cropImage(file, aspect);
                if (!cropped) {
                    input.value = "";
                    return;
                }
                result.push(cropped);
            }
            try {
                const transfer = new DataTransfer();
                result.forEach((f) => transfer.items.add(f));
                input.files = transfer.files;
            } catch {}
            if (input.parentElement) {
                let note = $("[data-crop-status]", input.parentElement);
                if (!note) {
                    note = document.createElement("p");
                    note.className = "ahint";
                    note.setAttribute("data-crop-status", "");
                    input.parentElement.appendChild(note);
                }
                note.textContent = result.length + " foto siap diunggah (sudah dipotong).";
            }
        });
    });

    /* ---------------------------------------------------------------------
       Unggah langsung video/audio ke Supabase Storage (dengan potong video)
       --------------------------------------------------------------------- */
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute("content") : "";

    /* ---------------------------------------------------------------------
       Edit keterangan & hapus contoh layanan yang sudah tersimpan
       --------------------------------------------------------------------- */
    $$("[data-media-edit]").forEach((btn) => {
        btn.addEventListener("click", () => {
            const item = btn.closest(".media-item");
            if (!item) return;
            const field = Array.from(item.querySelectorAll('.media-item-fields input[type="text"]')).find((el) => !el.readOnly && !el.disabled);
            if (!field) return;
            item.classList.add("is-editing");
            field.focus();
            try { field.select(); } catch {}
            field.scrollIntoView({ behavior: "smooth", block: "center" });
        });
    });

    $$("[data-media-delete]").forEach((btn) => {
        btn.addEventListener("click", () => {
            if (!window.confirm("Hapus contoh layanan ini? Tindakan ini tidak bisa dibatalkan.")) return;
            const form = document.createElement("form");
            form.method = "POST";
            form.action = btn.dataset.mediaUrl || "";
            form.hidden = true;
            const token = document.createElement("input");
            token.type = "hidden";
            token.name = "_token";
            token.value = csrfToken;
            const method = document.createElement("input");
            method.type = "hidden";
            method.name = "_method";
            method.value = "DELETE";
            form.appendChild(token);
            form.appendChild(method);
            document.body.appendChild(form);
            btn.disabled = true;
            form.submit();
        });
    });

    $$("[data-direct-upload]").forEach((input) => {
        const kind = input.dataset.kind || "video";
        const target = input.dataset.target || "";
        const signUrl = input.dataset.signUrl || "";
        const form = input.closest("form");
        const status = input.parentElement ? $("[data-direct-upload-list]", input.parentElement) : null;
        const maxBytes = kind === "video" ? MAX_VIDEO_UPLOAD_BYTES : MAX_AUDIO_UPLOAD_BYTES;
        const allowed = kind === "video" ? ["mp4", "webm"] : ["mp3", "m4a", "wav"];
        const maxItems = 6;
        if (!form || !target || !signUrl) return;
        // Pilihan target ukuran video (MB) di form, bawaan 38 MB.
        const targetField = form.querySelector("[data-video-target]");
        const readTargetBytes = () => {
            if (kind !== "video" || !targetField) return AUTO_COMPRESS_TARGET_BYTES;
            const mb = Math.min(40, Math.max(5, Number(targetField.value) || 38));
            return Math.round(mb * 1024 * 1024);
        };

        let busy = false;

        window.addEventListener("beforeunload", (event) => {
            if (!busy) return;
            event.preventDefault();
            event.returnValue = "";
        });

        form.addEventListener("submit", (event) => {
            if (!busy) return;
            event.preventDefault();
            window.alert("Tunggu unggahan selesai dulu, lalu klik Simpan.");
        }, true);

        const uploadWithProgress = (file, url, onProgress) => new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open("PUT", url, true);
            xhr.setRequestHeader("Content-Type", file.type || "application/octet-stream");
            xhr.timeout = 30 * 60 * 1000;
            xhr.upload.onprogress = (event) => {
                if (event.lengthComputable && typeof onProgress === "function") {
                    onProgress(Math.round((event.loaded / event.total) * 100));
                }
            };
            xhr.onload = () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    resolve();
                    return;
                }
                if (xhr.status === 413) {
                    reject(new Error("File ditolak penyimpanan karena terlalu besar (batas 50 MB). Perkecil atau potong video."));
                    return;
                }
                reject(new Error("Gagal mengunggah file ke penyimpanan (HTTP " + xhr.status + "). Coba lagi."));
            };
            xhr.onerror = () => reject(new Error("Koneksi terputus saat mengunggah. Periksa internet lalu coba lagi."));
            xhr.ontimeout = () => reject(new Error("Unggahan terlalu lama. Coba lagi."));
            xhr.onabort = () => reject(new Error("Unggahan dibatalkan."));
            xhr.send(file);
        });

        const uploadFile = async (file, onProgress) => {
            const meta = new FormData();
            meta.append("kind", kind);
            meta.append("filename", file.name);
            meta.append("size", String(file.size));

            const res = await fetch(signUrl, {
                method: "POST",
                headers: { "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" },
                body: meta,
                credentials: "same-origin",
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(data.message || "Gagal menyiapkan unggahan.");
            if (!data.direct) return { direct: false };

            await uploadWithProgress(file, data.uploadUrl, onProgress);
            return { direct: true, path: data.path };
        };

        input.addEventListener("change", async () => {
            const files = Array.from(input.files || []);
            if (!files.length) return;

            for (const file of files) {
                const ext = (file.name.split(".").pop() || "").toLowerCase();
                if (!allowed.includes(ext)) {
                    window.alert(kind === "video" ? "File video harus MP4 atau WebM." : "File audio harus MP3, M4A, atau WAV.");
                    input.value = "";
                    return;
                }
                if (file.size > maxBytes && kind !== "video") {
                    window.alert("Ukuran audio melebihi 30 MB.");
                    input.value = "";
                    return;
                }
            }

            const existing = form.querySelectorAll('input[type="hidden"][name="' + target + '[]"]').length;
            if (existing + files.length > maxItems) {
                window.alert("Maksimal " + maxItems + " file " + (kind === "video" ? "video" : "audio") + " per layanan.");
                input.value = "";
                return;
            }

            busy = true;
            input.disabled = true;
            const added = [];
            const finalFiles = [];

            try {
                for (const original of files) {
                    let file = original;
                    if (kind === "video") {
                        const targetBytes = readTargetBytes();
                        const targetMb = Math.round(targetBytes / (1024 * 1024));
                        const probe = await probeVideo(original);
                        if (!probe.readable) {
                            // Browser tidak bisa memutar video (codec tidak didukung): jangan buka editor.
                            if (original.size <= maxBytes) {
                                file = original;
                                if (status) status.textContent = original.name + ": browser tidak bisa memutar video ini (format tidak didukung). Video asli langsung dipakai.";
                            } else {
                                throw new Error("Browser tidak bisa membaca video ini dan ukurannya lebih dari 48 MB. Ubah dulu ke MP4 (H.264) atau perkecil ukurannya, lalu unggah lagi.");
                            }
                        } else {
                            // Semua video yang bisa dibaca langsung dibuka di editor Potong & atur rasio.
                            if (status) status.textContent = "Menyiapkan editor video…";
                            const trimmed = await trimVideoDialog(original, targetBytes);
                            if (!trimmed) {
                                added.forEach((el) => el.remove());
                                input.value = "";
                                if (status) status.textContent = "";
                                return;
                            }
                            file = trimmed;
                        }
                        if (file.size > maxBytes) {
                            throw new Error("Ukuran video masih melebihi 48 MB. Perkecil target atau perpendek durasi di editor lalu coba lagi.");
                        }
                    }
                    finalFiles.push(file);
                    if (status) status.textContent = "Mengunggah " + file.name + "… 0%";
                    const res = await uploadFile(file, (pct) => {
                        if (status) status.textContent = "Mengunggah " + file.name + "… " + pct + "%";
                    });

                    if (!res.direct) {
                        // Supabase belum diatur: kirim file (termasuk hasil potongan) lewat form biasa.
                        try {
                            const transfer = new DataTransfer();
                            finalFiles.forEach((f) => transfer.items.add(f));
                            input.files = transfer.files;
                        } catch {
                            window.alert("Penyimpanan langsung belum diatur. Unggah ulang file.");
                        }
                        if (status) status.textContent = "";
                        return;
                    }

                    const hidden = document.createElement("input");
                    hidden.type = "hidden";
                    hidden.name = target + "[]";
                    hidden.value = res.path;
                    form.appendChild(hidden);
                    added.push(hidden);
                }

                input.value = "";
                if (status) status.textContent = finalFiles.map((f) => f.name).join(", ") + " siap disimpan. Klik Simpan untuk menyimpan layanan.";
            } catch (err) {
                added.forEach((el) => el.remove());
                input.value = "";
                if (status) status.textContent = "";
                window.alert(err.message || "Unggahan gagal. Coba lagi.");
            } finally {
                busy = false;
                input.disabled = false;
            }
        });
    });

    /* ---------------------------------------------------------------------
       Edit / ganti file contoh layanan yang sudah tersimpan
       (gambar dipotong, video dipotong + diatur rasio, audio diganti)
       --------------------------------------------------------------------- */
    const uploadSignedFile = async (file, kind, signUrl, onProgress) => {
        const meta = new FormData();
        meta.append("kind", kind);
        meta.append("filename", file.name);
        meta.append("size", String(file.size));

        const res = await fetch(signUrl, {
            method: "POST",
            headers: { "X-CSRF-TOKEN": csrfToken, "Accept": "application/json" },
            body: meta,
            credentials: "same-origin",
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok) throw new Error(data.message || "Gagal menyiapkan unggahan.");
        if (!data.direct) return null;

        await new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open("PUT", data.uploadUrl, true);
            xhr.setRequestHeader("Content-Type", file.type || "application/octet-stream");
            xhr.timeout = 30 * 60 * 1000;
            xhr.upload.onprogress = (event) => {
                if (event.lengthComputable && typeof onProgress === "function") {
                    onProgress(Math.round((event.loaded / event.total) * 100));
                }
            };
            xhr.onload = () => {
                if (xhr.status >= 200 && xhr.status < 300) resolve();
                else reject(new Error("Gagal mengunggah file ke penyimpanan (HTTP " + xhr.status + "). Coba lagi."));
            };
            xhr.onerror = () => reject(new Error("Koneksi terputus saat mengunggah. Coba lagi."));
            xhr.ontimeout = () => reject(new Error("Unggahan terlalu lama. Coba lagi."));
            xhr.send(file);
        });

        return data.path;
    };

    $$("[data-media-replace]").forEach((input) => {
        const item = input.closest(".media-item");
        const kind = input.dataset.kind || "image";
        const id = input.dataset.mediaId || "";
        const signUrl = input.dataset.signUrl || "";
        const form = input.closest("form");
        const thumb = item ? $(".media-item-thumb", item) : null;
        const fields = item ? $(".media-item-fields", item) : null;
        if (!item || !fields || !form || !id) return;

        const note = document.createElement("p");
        note.className = "ahint";
        note.setAttribute("data-media-replace-note", "");
        fields.insertBefore(note, fields.firstChild);
        const setNote = (text) => { note.textContent = text; };

        const fileHolder = () => {
            let holder = $('input[type="file"][name="media_replace[' + id + ']"]', item);
            if (!holder) {
                holder = document.createElement("input");
                holder.type = "file";
                holder.name = "media_replace[" + id + "]";
                holder.hidden = true;
                fields.appendChild(holder);
            }
            return holder;
        };

        const pathHolder = () => {
            let holder = $('input[type="hidden"][name="media_replace_paths[' + id + ']"]', item);
            if (!holder) {
                holder = document.createElement("input");
                holder.type = "hidden";
                holder.name = "media_replace_paths[" + id + "]";
                fields.appendChild(holder);
            }
            return holder;
        };

        input.addEventListener("change", async () => {
            const original = input.files && input.files[0];
            input.value = "";
            if (!original) return;

            try {
                let file = original;
                if (kind === "image") {
                    if (!["image/jpeg", "image/png", "image/webp"].includes(original.type)) {
                        window.alert("File harus berupa gambar JPG, PNG, atau WebP.");
                        return;
                    }
                    if (original.size > MAX_IMAGE_BYTES) {
                        window.alert("Ukuran gambar melebihi 6 MB.");
                        return;
                    }
                    setNote("Potong gambar dulu…");
                    const cropped = await cropImage(original, "16:9");
                    if (!cropped) {
                        setNote("");
                        return;
                    }
                    const transfer = new DataTransfer();
                    transfer.items.add(cropped);
                    fileHolder().files = transfer.files;
                    if (thumb) {
                        thumb.innerHTML = "";
                        const img = document.createElement("img");
                        img.src = URL.createObjectURL(cropped);
                        img.alt = "";
                        thumb.appendChild(img);
                    }
                    setNote("Gambar baru siap diganti. Klik Simpan Perubahan.");
                    return;
                }

                if (kind === "video") {
                    const ext = (original.name.split(".").pop() || "").toLowerCase();
                    if (!["mp4", "webm"].includes(ext)) {
                        window.alert("File video harus MP4 atau WebM.");
                        return;
                    }
                    setNote("Menyiapkan editor video…");
                    const probe = await probeVideo(original);
                    if (!probe.readable) {
                        window.alert("Browser tidak bisa membaca video ini (format tidak didukung). Ubah dulu ke MP4 (H.264).");
                        setNote("");
                        return;
                    }
                    const targetField = form.querySelector("[data-video-target]");
                    const targetMb = targetField ? Math.min(40, Math.max(5, Number(targetField.value) || 38)) : 38;
                    const trimmed = await trimVideoDialog(original, Math.round(targetMb * 1024 * 1024));
                    if (!trimmed) {
                        setNote("");
                        return;
                    }
                    file = trimmed;
                }

                if (kind === "audio") {
                    const ext = (original.name.split(".").pop() || "").toLowerCase();
                    if (!["mp3", "m4a", "wav"].includes(ext)) {
                        window.alert("File audio harus MP3, M4A, atau WAV.");
                        return;
                    }
                    if (original.size > MAX_AUDIO_UPLOAD_BYTES) {
                        window.alert("Ukuran audio melebihi 30 MB.");
                        return;
                    }
                }

                if (file.size > MAX_VIDEO_UPLOAD_BYTES) {
                    window.alert("Ukuran file masih melebihi 48 MB. Perkecil atau perpendek dulu.");
                    setNote("");
                    return;
                }

                if (kind !== "image" && signUrl) {
                    setNote("Mengunggah " + file.name + "… 0%");
                    let path = null;
                    try {
                        path = await uploadSignedFile(file, kind, signUrl, (pct) => {
                            setNote("Mengunggah " + file.name + "… " + pct + "%");
                        });
                    } catch (err) {
                        setNote("");
                        window.alert(err && err.message ? err.message : "Unggahan gagal. Coba lagi.");
                        return;
                    }
                    if (path) {
                        pathHolder().value = path;
                        const oldFile = $('input[type="file"][name="media_replace[' + id + ']"]', item);
                        if (oldFile) oldFile.value = "";
                        setNote((kind === "video" ? "Video" : "Audio") + " baru siap diganti. Klik Simpan Perubahan.");
                        if (thumb && kind === "video") {
                            thumb.innerHTML = "";
                            const playIcon = document.createElement("span");
                            playIcon.textContent = "▶";
                            thumb.appendChild(playIcon);
                        }
                        return;
                    }
                }

                // Cadangan: kirim lewat form biasa (gambar, atau bila Supabase belum diatur).
                const transfer = new DataTransfer();
                transfer.items.add(file);
                fileHolder().files = transfer.files;
                const oldPath = $('input[type="hidden"][name="media_replace_paths[' + id + ']"]', item);
                if (oldPath) oldPath.value = "";
                setNote("File baru siap diganti. Klik Simpan Perubahan.");
            } catch (err) {
                setNote("");
                window.alert(err && err.message ? err.message : "Gagal menyiapkan file. Coba lagi.");
            }
        });
    });

    /* ---------------------------------------------------------------------
       Baris video contoh layanan
       --------------------------------------------------------------------- */
    const videoRows = $("[data-video-rows]");
    const addVideoBtn = $("[data-add-video]");
    if (videoRows && addVideoBtn) {
        const MAX_VIDEO_ROWS = 6;

        const wireRemove = (row) => {
            if (!row || row.querySelector("[data-remove-video]")) return;
            const btn = document.createElement("button");
            btn.type = "button";
            btn.className = "icon-btn icon-btn--danger";
            btn.setAttribute("data-remove-video", "");
            btn.setAttribute("aria-label", "Hapus baris video");
            btn.innerHTML = '<svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>';
            row.appendChild(btn);
        };

        addVideoBtn.addEventListener("click", () => {
            if (videoRows.children.length >= MAX_VIDEO_ROWS) return;
            const row = document.createElement("div");
            row.className = "video-row";
            row.setAttribute("data-video-row", "");
            row.innerHTML =
                '<input type="text" name="new_video_url[]" placeholder="https://youtube.com/watch?v=... atau https://.../video.mp4" maxlength="500">' +
                '<input type="text" name="new_video_caption[]" placeholder="Keterangan video (opsional)" maxlength="160">';
            wireRemove(row);
            videoRows.appendChild(row);
            const first = row.querySelector("input");
            if (first) first.focus();
        });

        videoRows.addEventListener("click", (event) => {
            const btn = event.target.closest("[data-remove-video]");
            if (!btn) return;
            const row = btn.closest("[data-video-row]");
            if (row && videoRows.children.length > 1) row.remove();
        });
    }

    /* ---------------------------------------------------------------------
       Tab pengaturan
       --------------------------------------------------------------------- */
    const tabsRoot = $("[data-tabs]");
    if (tabsRoot) {
        const buttons = $$("[data-tab-target]", tabsRoot);
        const panels = $$("[data-tab-panel]", tabsRoot);
        const hiddenInput = $("[data-tab-input]", tabsRoot);

        const activateTab = (name, focusPanel = false) => {
            const target = panels.find((panel) => panel.dataset.tabPanel === name) ? name : panels[0]?.dataset.tabPanel;
            if (!target) return;

            buttons.forEach((button) => {
                const on = button.dataset.tabTarget === target;
                button.classList.toggle("is-active", on);
                button.setAttribute("aria-selected", on ? "true" : "false");
                button.tabIndex = on ? 0 : -1;
            });

            panels.forEach((panel) => {
                const on = panel.dataset.tabPanel === target;
                panel.hidden = !on;
                panel.classList.toggle("is-active", on);
                if (on && focusPanel) {
                    panel.scrollIntoView({ behavior: "smooth", block: "start" });
                }
            });

            if (hiddenInput) hiddenInput.value = target;
            try {
                window.history.replaceState(null, "", `#${target}`);
            } catch {}
        };

        buttons.forEach((button, index) => {
            button.addEventListener("click", () => activateTab(button.dataset.tabTarget));
            button.addEventListener("keydown", (event) => {
                if (event.key !== "ArrowRight" && event.key !== "ArrowLeft") return;
                event.preventDefault();
                const direction = event.key === "ArrowRight" ? 1 : -1;
                const next = buttons[(index + direction + buttons.length) % buttons.length];
                next.focus();
                activateTab(next.dataset.tabTarget);
            });
        });

        const initial = tabsRoot.dataset.initialTab || panels[0]?.dataset.tabPanel;
        activateTab(initial);
    }

    /* ---------------------------------------------------------------------
       Pemilih warna: tampilkan kode HEX
       --------------------------------------------------------------------- */
    $$("[data-color-input]").forEach((input) => {
        const wrapper = input.closest(".color-field");
        const output = wrapper ? $("[data-color-value]", wrapper) : null;
        if (!output) return;

        const sync = () => {
            output.textContent = (input.value || "").toUpperCase();
        };
        input.addEventListener("input", sync);
        sync();
    });

    /* ---------------------------------------------------------------------
       Tampilkan / sembunyikan password
       --------------------------------------------------------------------- */
    $$("[data-password-toggle]").forEach((button) => {
        const target = document.getElementById(button.dataset.passwordTarget || "");
        if (!target) return;

        button.addEventListener("click", () => {
            const show = target.type === "password";
            target.type = show ? "text" : "password";
            button.classList.toggle("is-visible", show);
            button.setAttribute("aria-label", show ? "Sembunyikan password" : "Tampilkan password");
            target.focus({ preventScroll: true });
        });
    });

    /* ---------------------------------------------------------------------
       Mode terang / gelap
       --------------------------------------------------------------------- */
    const dict = window.MONZA_I18N || {};
    const t = (text) => dict[text] || text;
    const themeToggle = $("#themeToggle");

    const syncThemeToggle = () => {
        if (!themeToggle) return;
        const dark = document.documentElement.getAttribute("data-theme") === "dark";
        const label = dark ? t("Mode terang") : t("Mode gelap");
        themeToggle.setAttribute("aria-label", label);
        themeToggle.setAttribute("title", label);
    };

    if (themeToggle) {
        themeToggle.addEventListener("click", () => {
            const dark = document.documentElement.getAttribute("data-theme") === "dark";
            const next = dark ? "light" : "dark";
            document.documentElement.setAttribute("data-theme", next);
            try {
                window.localStorage.setItem("monza-admin-theme", next);
            } catch {}
            syncThemeToggle();
        });
        syncThemeToggle();
    }

    /* ---------------------------------------------------------------------
       Harga diskon otomatis dari harga asli + diskon (%)
       --------------------------------------------------------------------- */
    (function () {
        const parseMoney = (text) => {
            let raw = String(text || "").toLowerCase().trim();
            if (!raw) return null;
            raw = raw.replace(/[\s\u00a0]/g, "").replace(/^rp\.?/i, "");
            let mult = 1;
            if (/(jt|juta)$/.test(raw)) { mult = 1e6; raw = raw.replace(/(jt|juta)$/, ""); }
            else if (/(rb|ribu|k)$/.test(raw)) { mult = 1e3; raw = raw.replace(/(rb|ribu|k)$/, ""); }
            else if (/(m|miliar)$/.test(raw)) { mult = 1e9; raw = raw.replace(/(m|miliar)$/, ""); }
            if (mult > 1) {
                raw = raw.replace(/,/g, ".").replace(/[^0-9.]/g, "");
                if (!raw || (raw.match(/\./g) || []).length > 1) return null;
                const n = parseFloat(raw);
                return isNaN(n) ? null : n * mult;
            }
            raw = raw.replace(/[^0-9.,]/g, "");
            if (!raw) return null;
            if (raw.indexOf(",") !== -1) {
                raw = /,\d{1,2}$/.test(raw) && raw.indexOf(".") === -1
                    ? raw.replace(/,/g, ".")
                    : raw.replace(/,/g, "");
            }
            raw = raw.replace(/\./g, "");
            const n = parseFloat(raw);
            return isNaN(n) ? null : n;
        };
        const formatRupiah = (value) => "Rp" + Math.round(value).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");

        // Ketik angka harga -> otomatis beri titik ribuan (1.000.000).
        const attachThousands = (input) => {
            if (!input) return;
            input.addEventListener("input", () => {
                const val = input.value;

                // Biarkan ketikan berakhiran satuan seperti "1,2jt".
                if (/[a-zA-Z]/.test(val)) return;

                // Nilai awal dari server memakai "Rp" -> tetap dirapikan tanpa Rp.
                const digits = val.replace(/^\s*rp\.?\s*/i, "").replace(/\D/g, "");
                if (!digits) {
                    input.value = "";
                    return;
                }

                const caret = input.selectionStart ?? val.length;
                const digitsBefore = val.slice(0, caret).replace(/\D/g, "").length;
                const formatted = digits.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                input.value = formatted;

                let pos = 0;
                let seen = 0;
                while (pos < formatted.length && seen < digitsBefore) {
                    if (/\d/.test(formatted[pos])) seen++;
                    pos++;
                }
                try {
                    input.setSelectionRange(pos, pos);
                } catch (err) {
                    /* abaikan */
                }
            });
        };

        document.querySelectorAll("[data-price-original], [data-price-format]").forEach(attachThousands);

        const original = document.querySelector("[data-price-original]");
        const percent = document.querySelector("[data-discount-percent]");
        const discount = document.querySelector("[data-price-discount]");

        if (!original || !percent || !discount) return;

        const update = () => {
            const pct = parseFloat(percent.value);
            const base = parseMoney(original.value);
            if (!isNaN(pct) && pct > 0 && base !== null && base > 0) {
                discount.value = formatRupiah(base * (1 - pct / 100));
            } else if (!discount.dataset.manual) {
                discount.value = "";
            }
        };

        original.addEventListener("input", update);
        percent.addEventListener("input", update);
        update();
    })();

    /* ---------------------------------------------------------------------
       Isi kolom English otomatis dari kolom Indonesia (terjemahan)
       --------------------------------------------------------------------- */
    (function () {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
        const endpoint = document.querySelector('meta[name="admin-translate-url"]')?.getAttribute("content") || "";
        if (!endpoint) return;

        const pairs = [];
        document.querySelectorAll("input[name], textarea[name]").forEach((base) => {
            const name = base.getAttribute("name") || "";
            if (!name || name.endsWith("_en") || name.endsWith("_en[]") || base.type === "hidden" || base.type === "file") return;

            let enName = "";
            if (/^(.*)\[(\d+)\]$/.test(name)) {
                enName = name.replace(/\[(\d+)\]$/, "_en[$1]");
            } else if (/^(.*)\[\]$/.test(name)) {
                enName = name.replace(/\[\]$/, "_en[]");
            } else if (base.form) {
                enName = name + "_en";
            }
            if (!enName) return;

            const en = base.form ? base.form.querySelector('[name="' + enName.replace(/"/g, '\\"') + '"]') : null;
            if (!en) return;

            pairs.push({ base, en, enName });
        });

        if (pairs.length === 0) return;

        const translate = async (text) => {
            const body = new URLSearchParams();
            body.append("_token", csrf);
            body.append("texts[]", text);
            const res = await fetch(endpoint, {
                method: "POST",
                headers: { "Accept": "application/json", "X-CSRF-TOKEN": csrf },
                body,
                credentials: "same-origin",
            });
            if (!res.ok) throw new Error("translate failed");
            const data = await res.json();
            return (data.translations && data.translations[0]) || "";
        };

        pairs.forEach(({ base, en }) => {
            let timer = null;
            let lastValue = base.value;
            let seq = 0;

            // Tandai bila admin mengetik sendiri di kolom English.
            en.addEventListener("input", () => {
                en.dataset.manual = "1";
            });

            const schedule = () => {
                window.clearTimeout(timer);
                timer = window.setTimeout(async () => {
                    const value = base.value.trim();
                    if (value === lastValue.trim()) return;
                    lastValue = base.value;

                    // Kolom English yang sudah diketik manual tidak ditimpa.
                    if (en.dataset.manual === "1") return;

                    if (value === "") {
                        en.value = "";
                        return;
                    }

                    const current = ++seq;
                    try {
                        const result = await translate(value);
                        if (current !== seq) return;
                        if (en.dataset.manual !== "1") {
                            en.value = result;
                        }
                    } catch (err) {
                        /* biarkan bila gagal */
                    }
                }, 700);
            };

            base.addEventListener("input", schedule);
            base.addEventListener("change", schedule);
        });
    })();

    /* ---------------------------------------------------------------------
       Toolbar format teks (tebal, miring, garis bawah, coret) + kunci kolom otomatis
       --------------------------------------------------------------------- */
    (function () {
        const wrapSelection = (ta, marker) => {
            const value = ta.value;
            const start = ta.selectionStart ?? value.length;
            const end = ta.selectionEnd ?? value.length;
            const selected = value.slice(start, end);
            const m = marker.length;
            const before = value.slice(Math.max(0, start - m), start);
            const after = value.slice(end, end + m);

            if (before === marker && after === marker) {
                ta.value = value.slice(0, start - m) + selected + value.slice(end + m);
                try { ta.setSelectionRange(start - m, end - m); } catch {}
            } else {
                ta.value = value.slice(0, start) + marker + selected + marker + value.slice(end);
                try {
                    if (selected) ta.setSelectionRange(start + m, end + m);
                    else ta.setSelectionRange(start + m, start + m);
                } catch {}
            }
            ta.focus();
            ta.dispatchEvent(new Event("input", { bubbles: true }));
        };

        const clearFormat = (ta) => {
            ta.value = ta.value.replace(/\*\*|__|~~|\*/g, "");
            ta.focus();
            ta.dispatchEvent(new Event("input", { bubbles: true }));
        };

        const toolbarButtons = [
            { label: "B", style: "font-weight:800", title: "Tebal", action: (ta) => wrapSelection(ta, "**") },
            { label: "I", style: "font-style:italic", title: "Miring", action: (ta) => wrapSelection(ta, "*") },
            { label: "U", style: "text-decoration:underline", title: "Garis bawah", action: (ta) => wrapSelection(ta, "__") },
            { label: "S", style: "text-decoration:line-through", title: "Coret", action: (ta) => wrapSelection(ta, "~~") },
            { label: "Hapus format", style: "", title: "Hapus semua format", action: (ta) => clearFormat(ta) },
        ];

        document.querySelectorAll("textarea").forEach((ta) => {
            if (ta.readOnly || ta.hasAttribute("data-no-rich")) return;
            if ((ta.getAttribute("name") || "").includes("_en")) return;
            if (ta.closest(".rich-field")) return;

            const wrapper = document.createElement("div");
            wrapper.className = "rich-field";
            const toolbar = document.createElement("div");
            toolbar.className = "rich-toolbar";
            toolbar.setAttribute("role", "toolbar");
            toolbar.setAttribute("aria-label", "Format teks");

            toolbarButtons.forEach(({ label, style, title, action }) => {
                const btn = document.createElement("button");
                btn.type = "button";
                btn.className = "rich-btn";
                btn.textContent = label;
                btn.title = title;
                btn.setAttribute("aria-label", title);
                if (style) btn.setAttribute("style", style);
                btn.addEventListener("mousedown", (event) => event.preventDefault());
                btn.addEventListener("click", () => action(ta));
                toolbar.appendChild(btn);
            });

            ta.parentNode.insertBefore(wrapper, ta);
            wrapper.appendChild(toolbar);
            wrapper.appendChild(ta);
        });

        // Kolom yang terisi otomatis: abu tua, tidak bisa diketik atau diklik.
        const lockField = (field) => {
            if (!field || field.type === "hidden" || field.type === "file") return;
            field.readOnly = true;
            field.tabIndex = -1;
            field.setAttribute("aria-readonly", "true");
            field.classList.add("is-auto-fill");
        };
        document.querySelectorAll('input[name*="_en"], textarea[name*="_en"], input[readonly], textarea[readonly]').forEach(lockField);
    })();

    /* ---------------------------------------------------------------------
       Terjemahan teks panel admin ke bahasa Inggris (mode EN)
       --------------------------------------------------------------------- */
    if (window.MONZA_LOCALE === "en" && Object.keys(dict).length > 0) {
        const skipTags = new Set(["SCRIPT", "STYLE", "CODE", "PRE", "TEXTAREA", "INPUT", "SELECT", "OPTION"]);
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
            acceptNode(node) {
                if (!node.nodeValue || !node.nodeValue.trim()) return NodeFilter.FILTER_REJECT;
                const parent = node.parentElement;
                if (!parent || skipTags.has(parent.tagName) || parent.closest("[data-no-translate]")) {
                    return NodeFilter.FILTER_REJECT;
                }
                return NodeFilter.FILTER_ACCEPT;
            },
        });
        const textNodes = [];
        while (walker.nextNode()) textNodes.push(walker.currentNode);

        textNodes.forEach((node) => {
            const match = node.nodeValue.match(/^(\s*)([\s\S]*?)(\s*)$/);
            if (!match) return;
            const key = match[2];
            if (Object.prototype.hasOwnProperty.call(dict, key)) {
                node.nodeValue = match[1] + dict[key] + match[3];
            }
        });
    }
})();
