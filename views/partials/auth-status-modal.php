<?php

declare(strict_types=1);

// Jangan tampilkan modal apa-apa kalau nggak ada pesan modal di flash session
if (empty($authModal) || !is_array($authModal)) {
    return;
}

$modalType  = (string) ($authModal['type'] ?? 'login');
$modalTitle = (string) ($authModal['title'] ?? 'Berhasil');
$modalMsg   = (string) ($authModal['message'] ?? '');
$modalBtn   = (string) ($authModal['button_text'] ?? 'Mengerti');
$isLogout   = $modalType === 'logout';
?>
<div
  id="auth-status-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="auth-modal-title"
  aria-describedby="auth-modal-message"
  class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-ink/50 backdrop-blur-md transition-opacity duration-200">
  <div
    id="auth-status-modal-card"
    class="relative w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 sm:p-8 text-center transform transition-all duration-200 scale-100 opacity-100">
    <button
      id="auth-modal-close-x"
      type="button"
      aria-label="Tutup notifikasi"
      class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-bento/80 hover:bg-bento text-muted hover:text-ink flex items-center justify-center transition-colors cursor-pointer">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
      </svg>
    </button>

    <div class="mx-auto mb-5 w-16 h-16 rounded-2xl <?= $isLogout ? 'bg-bento text-forest border border-black/8' : 'bg-forest text-lime-accent' ?> flex items-center justify-center shadow-xs">
      <?php if ($isLogout): ?>
        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
        </svg>
      <?php else: ?>
        <svg class="w-9 h-9" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
      <?php endif; ?>
    </div>

    <h2 id="auth-modal-title" class="text-xl sm:text-2xl font-extrabold tracking-tight text-ink">
      <?= e($modalTitle) ?>
    </h2>

    <p id="auth-modal-message" class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
      <?= e($modalMsg) ?>
    </p>

    <div class="mt-6">
      <button
        id="auth-modal-primary-btn"
        type="button"
        class="w-full py-3.5 px-6 rounded-xl bg-forest text-white text-sm font-semibold shadow-sm hover:bg-forest-hover transition-all cursor-pointer">
        <?= e($modalBtn) ?>
      </button>
    </div>
  </div>
</div>

<script>
  // Tutup modal kalau user klik tombol X, tombol utama, area gelap di luar, atau pencet Escape
  (() => {
    const overlay = document.getElementById("auth-status-modal");
    const card = document.getElementById("auth-status-modal-card");
    const closeX = document.getElementById("auth-modal-close-x");
    const primaryBtn = document.getElementById("auth-modal-primary-btn");

    if (!overlay) return;

    document.body.classList.add("overflow-hidden");

    const closeModal = () => {
      overlay.classList.add("opacity-0");
      if (card) {
        card.classList.add("scale-95", "opacity-0");
      }
      document.body.classList.remove("overflow-hidden");
      document.removeEventListener("keydown", onKeyDown);
      setTimeout(() => {
        overlay.remove();
      }, 180);
    };

    const onKeyDown = (e) => {
      if (e.key === "Escape") {
        closeModal();
      }
    };

    if (closeX) closeX.addEventListener("click", closeModal);
    if (primaryBtn) primaryBtn.addEventListener("click", closeModal);
    overlay.addEventListener("click", (e) => {
      if (e.target === overlay) {
        closeModal();
      }
    });
    document.addEventListener("keydown", onKeyDown);
  })();
</script>
