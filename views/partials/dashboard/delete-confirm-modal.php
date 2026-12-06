<?php

declare(strict_types=1);
?>
<!-- Modal Konfirmasi Hapus (dipakai bareng untuk aksi hapus data di dasbor) -->
<div
  id="delete-confirm-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="delete-confirm-title"
  aria-describedby="delete-confirm-message"
  class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ink/50 backdrop-blur-md transition-opacity duration-200">
  <div
    id="delete-confirm-card"
    class="relative w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 sm:p-8 text-center">
    <button
      id="delete-confirm-close-x"
      type="button"
      aria-label="Tutup konfirmasi"
      class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-bento/80 hover:bg-bento text-muted hover:text-ink flex items-center justify-center transition-colors cursor-pointer">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
      </svg>
    </button>

    <div class="mx-auto mb-5 w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center">
      <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
      </svg>
    </div>

    <h2 id="delete-confirm-title" class="text-xl font-extrabold tracking-tight text-ink">
      Konfirmasi Penghapusan
    </h2>

    <p id="delete-confirm-message" class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
      Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.
    </p>

    <div class="mt-6 grid grid-cols-2 gap-3">
      <button
        id="delete-confirm-cancel"
        type="button"
        class="w-full py-3 px-4 rounded-xl bg-canvas border border-black/10 text-ink text-sm font-semibold hover:bg-bento transition-colors cursor-pointer">
        Batal
      </button>
      <button
        id="delete-confirm-submit"
        type="button"
        class="w-full py-3 px-4 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700 transition-colors cursor-pointer">
        Ya, Hapus
      </button>
    </div>
  </div>
</div>

<script src="/assets/js/dashboard/delete-confirm.js" defer></script>
