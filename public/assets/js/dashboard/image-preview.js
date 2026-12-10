// Fitur pratinjau gambar lokal sebelum upload & lightbox klik-untuk-zoom di seluruh dasbor
(() => {
  // Format ukuran file biar enak dibaca (misal: 420 KB atau 1.4 MB)
  function formatFileSize(bytes) {
    if (!Number.isFinite(bytes) || bytes <= 0) return "0 KB";
    if (bytes < 1024 * 1024) {
      return `${Math.max(1, Math.round(bytes / 1024))} KB`;
    }
    return `${(bytes / (1024 * 1024)).toFixed(1)} MB`;
  }

  // Cek apakah file yang dipilih itu dokumen PDF
  function isPdfFile(file) {
    if (!file) return false;
    const name = (file.name || "").toLowerCase();
    return file.type === "application/pdf" || name.endsWith(".pdf");
  }

  // Cek apakah URL mengarah ke file PDF
  function isPdfUrl(url) {
    if (!url) return false;
    const clean = url.split("?")[0].split("#")[0].toLowerCase();
    return clean.endsWith(".pdf");
  }

  // 1. LIVE IMAGE PREVIEW (CREATE & EDIT FORM)
  const previewInputs = document.querySelectorAll("[data-image-preview-input]");

  previewInputs.forEach((input) => {
    const targetId = input.getAttribute("data-image-preview-input");
    const box = targetId
      ? document.getElementById(targetId)
      : input.closest("form")?.querySelector("[data-image-preview-box]");

    if (!box) return;

    const initialSrc = (box.getAttribute("data-initial-src") || "").trim();
    const initialAlt = box.getAttribute("data-initial-alt") || "Gambar saat ini";
    let activeObjectUrl = null;

    // Bersihin object URL lama biar memori browser nggak bocor
    function revokeCurrentUrl() {
      if (activeObjectUrl) {
        URL.revokeObjectURL(activeObjectUrl);
        activeObjectUrl = null;
      }
    }

    // Render kondisi awal (kalau halaman Edit punya gambar lama, tampilkan langsung)
    function renderInitialState() {
      revokeCurrentUrl();
      box.innerHTML = "";

      if (!initialSrc) {
        box.classList.add("hidden");
        return;
      }

      box.classList.remove("hidden");

      const card = document.createElement("div");
      card.className = "mt-3 p-3 rounded-xl bg-white border border-slate-200 flex items-center gap-3";

      const img = document.createElement("img");
      img.src = initialSrc;
      img.alt = initialAlt;
      img.className = "w-20 h-16 rounded-xl object-cover border border-slate-200 bg-white shrink-0 cursor-zoom-in hover:opacity-90 transition";
      img.setAttribute("data-lightbox-src", initialSrc);
      img.setAttribute("data-lightbox-title", initialAlt);

      const meta = document.createElement("div");
      meta.className = "min-w-0 flex-1 space-y-1";

      const badge = document.createElement("span");
      badge.className = "inline-block px-2 py-0.5 rounded-md bg-bento text-forest text-[10px] font-extrabold uppercase tracking-wide";
      badge.textContent = "Gambar Saat Ini";

      const hint = document.createElement("p");
      hint.className = "text-[11px] text-muted leading-snug";
      hint.textContent = "Pilih file baru jika ingin mengganti gambar ini.";

      meta.appendChild(badge);
      meta.appendChild(hint);
      card.appendChild(img);
      card.appendChild(meta);
      box.appendChild(card);
    }

    // Render pratinjau file baru yang dipilih user (gambar atau PDF)
    function renderSelectedFile(file) {
      revokeCurrentUrl();
      box.innerHTML = "";
      box.classList.remove("hidden");

      const card = document.createElement("div");
      card.className = "mt-3 p-3 rounded-xl bg-white border border-slate-200 flex items-center gap-3";

      if (isPdfFile(file)) {
        const pdfIcon = document.createElement("div");
        pdfIcon.className = "w-14 h-14 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 flex flex-col items-center justify-center shrink-0 text-[10px] font-extrabold";
        pdfIcon.textContent = "PDF";
        card.appendChild(pdfIcon);
      } else {
        activeObjectUrl = URL.createObjectURL(file);
        const img = document.createElement("img");
        img.src = activeObjectUrl;
        img.alt = file.name || "Pratinjau gambar baru";
        img.className = "w-20 h-16 rounded-xl object-cover border border-slate-200 bg-white shrink-0 cursor-zoom-in hover:opacity-90 transition";
        img.setAttribute("data-lightbox-src", activeObjectUrl);
        img.setAttribute("data-lightbox-title", file.name || "Pratinjau Gambar Baru");
        card.appendChild(img);
      }

      const meta = document.createElement("div");
      meta.className = "min-w-0 flex-1 space-y-1";

      const badge = document.createElement("span");
      badge.className = "inline-block px-2 py-0.5 rounded-md bg-lime-accent/60 text-ink text-[10px] font-extrabold uppercase tracking-wide";
      badge.textContent = isPdfFile(file)
        ? "Dokumen PDF Dipilih"
        : (initialSrc ? "Pratinjau Gambar Baru" : "Pratinjau Gambar");

      const info = document.createElement("p");
      info.className = "text-xs font-semibold text-ink truncate";
      info.textContent = `${file.name} • ${formatFileSize(file.size)}`;

      const resetBtn = document.createElement("button");
      resetBtn.type = "button";
      resetBtn.className = "inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-rose-50 hover:text-rose-700 border border-slate-200 text-[11px] font-semibold text-ink transition-colors cursor-pointer";
      resetBtn.textContent = "Ganti / Batalkan Pilihan";
      resetBtn.addEventListener("click", () => {
        input.value = "";
        renderInitialState();
      });

      meta.appendChild(badge);
      meta.appendChild(info);
      meta.appendChild(resetBtn);
      card.appendChild(meta);
      box.appendChild(card);
    }

    input.addEventListener("change", () => {
      const file = input.files && input.files[0] ? input.files[0] : null;
      if (!file) {
        renderInitialState();
        return;
      }

      const isImage = file.type.startsWith("image/")
        || /\.(jpe?g|png|webp)$/i.test(file.name || "");

      if (!isImage && !isPdfFile(file)) {
        renderInitialState();
        return;
      }

      renderSelectedFile(file);
    });

    // Tampilkan gambar lama langsung saat halaman Edit dibuka
    renderInitialState();
  });

  // 2. GLOBAL CLICK-TO-PREVIEW LIGHTBOX MODAL
  const lightboxModal = document.getElementById("image-lightbox-modal");
  const lightboxTitle = document.getElementById("image-lightbox-title");
  const lightboxImg = document.getElementById("image-lightbox-img");
  const lightboxPdfWrap = document.getElementById("image-lightbox-pdf-wrap");
  const lightboxPdf = document.getElementById("image-lightbox-pdf");
  const lightboxPdfLink = document.getElementById("image-lightbox-pdf-link");
  const lightboxClose = document.getElementById("image-lightbox-close");

  if (!lightboxModal || !lightboxTitle || !lightboxImg) return;

  function openLightbox(src, title) {
    if (!src) return;

    lightboxTitle.textContent = title || "Pratinjau Gambar";

    if (isPdfUrl(src) && lightboxPdfWrap && lightboxPdf && lightboxPdfLink) {
      lightboxImg.classList.add("hidden");
      lightboxImg.src = "";
      lightboxPdf.src = src;
      lightboxPdfLink.href = src;
      lightboxPdfWrap.classList.remove("hidden");
    } else {
      if (lightboxPdfWrap && lightboxPdf) {
        lightboxPdfWrap.classList.add("hidden");
        lightboxPdf.src = "";
      }
      lightboxImg.src = src;
      lightboxImg.alt = title || "Pratinjau Gambar";
      lightboxImg.classList.remove("hidden");
    }

    lightboxModal.classList.remove("hidden");
    lightboxModal.classList.add("flex");
    document.body.classList.add("overflow-hidden");
  }

  function closeLightbox() {
    lightboxModal.classList.add("hidden");
    lightboxModal.classList.remove("flex");
    lightboxImg.src = "";
    lightboxImg.classList.add("hidden");
    if (lightboxPdfWrap && lightboxPdf) {
      lightboxPdfWrap.classList.add("hidden");
      lightboxPdf.src = "";
    }
    document.body.classList.remove("overflow-hidden");
  }

  // Pakai event delegation biar thumbnail dinamis (termasuk dari live preview) ikut bisa di-klik
  document.addEventListener("click", (event) => {
    const trigger = event.target instanceof Element
      ? event.target.closest("[data-lightbox-src]")
      : null;

    if (!trigger) return;

    const src = trigger.getAttribute("data-lightbox-src") || "";
    const title = trigger.getAttribute("data-lightbox-title")
      || trigger.getAttribute("alt")
      || "Pratinjau Gambar";

    if (src) {
      event.preventDefault();
      openLightbox(src, title);
    }
  });

  if (lightboxClose) {
    lightboxClose.addEventListener("click", closeLightbox);
  }

  lightboxModal.addEventListener("click", (event) => {
    if (event.target === lightboxModal || event.target.id === "image-lightbox-body") {
      closeLightbox();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !lightboxModal.classList.contains("hidden")) {
      closeLightbox();
    }
  });
})();
