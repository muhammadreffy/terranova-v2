<?php

declare(strict_types=1);
?>
<!-- Modal Lightbox Gambar Global (dirender di luar container utama biar nutup full layar z-50) -->
<div
  id="image-lightbox-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="image-lightbox-title"
  class="fixed inset-0 z-50 hidden items-center justify-center p-4 sm:p-6 bg-slate-900/80 backdrop-blur-sm">
  <div class="relative w-full max-w-4xl flex flex-col items-center gap-3">
    <!-- Bar judul dan tombol tutup -->
    <div class="w-full flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-white border border-slate-200 shadow-lg">
      <h3 id="image-lightbox-title" class="text-xs sm:text-sm font-extrabold text-ink truncate">
        Pratinjau Gambar
      </h3>
      <button
        id="image-lightbox-close"
        type="button"
        aria-label="Tutup pratinjau"
        class="inline-flex items-center justify-center shrink-0 w-8 h-8 rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 hover:text-slate-900 transition cursor-pointer">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <path d="M18 6 6 18" />
          <path d="m6 6 12 12" />
        </svg>
      </button>
    </div>

    <!-- Area konten gambar atau PDF -->
    <div id="image-lightbox-body" class="w-full flex items-center justify-center">
      <img
        id="image-lightbox-img"
        src=""
        alt=""
        class="hidden max-h-[80vh] max-w-[90vw] object-contain rounded-xl bg-white border border-slate-200 shadow-2xl" />
      <div
        id="image-lightbox-pdf-wrap"
        class="hidden w-full max-w-3xl rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
        <iframe
          id="image-lightbox-pdf"
          src=""
          title="Pratinjau Dokumen PDF"
          class="w-full h-[75vh] bg-white"></iframe>
        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-2 text-xs">
          <span class="text-muted">Dokumen PDF</span>
          <a
            id="image-lightbox-pdf-link"
            href="#"
            target="_blank"
            rel="noopener noreferrer"
            class="font-bold text-forest hover:underline">
            Buka di Tab Baru
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="/assets/js/dashboard/image-preview.js" defer></script>
