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
       Pratinjau gambar sebelum diunggah
       --------------------------------------------------------------------- */
    const MAX_IMAGE_BYTES = 6 * 1024 * 1024;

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

        input.addEventListener("change", () => {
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
            showPreview(file);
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
       Unggah langsung video/audio ke Supabase Storage
       --------------------------------------------------------------------- */
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute("content") : "";

    $$("[data-direct-upload]").forEach((input) => {
        const kind = input.dataset.kind || "video";
        const target = input.dataset.target || "";
        const signUrl = input.dataset.signUrl || "";
        const form = input.closest("form");
        const status = input.parentElement ? $("[data-direct-upload-list]", input.parentElement) : null;
        const maxBytes = kind === "video" ? 200 * 1024 * 1024 : 30 * 1024 * 1024;
        const allowed = kind === "video" ? ["mp4", "webm"] : ["mp3", "m4a", "wav"];
        if (!form || !target || !signUrl) return;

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
                if (file.size > maxBytes) {
                    window.alert(kind === "video" ? "Ukuran video melebihi 200 MB." : "Ukuran audio melebihi 30 MB.");
                    input.value = "";
                    return;
                }
            }

            const added = [];
            input.disabled = true;
            if (status) status.textContent = "Mengunggah ke penyimpanan...";

            try {
                for (const file of files) {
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

                    if (!data.direct) {
                        // Supabase belum diatur: biarkan form mengirim file seperti biasa.
                        if (status) status.textContent = "";
                        input.disabled = false;
                        return;
                    }

                    const put = await fetch(data.uploadUrl, {
                        method: "PUT",
                        headers: { "Content-Type": file.type || "application/octet-stream" },
                        body: file,
                    });
                    if (!put.ok) throw new Error("Gagal mengunggah file ke penyimpanan.");

                    const hidden = document.createElement("input");
                    hidden.type = "hidden";
                    hidden.name = target + "[]";
                    hidden.value = data.path;
                    form.appendChild(hidden);
                    added.push(hidden);
                }

                input.value = "";
                if (status) status.textContent = files.map((f) => f.name).join(", ") + " siap disimpan.";
            } catch (err) {
                added.forEach((el) => el.remove());
                input.value = "";
                if (status) status.textContent = "";
                window.alert(err.message || "Unggahan gagal. Coba lagi.");
            } finally {
                input.disabled = false;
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
