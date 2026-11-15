<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';
?>
<?php if (!empty($authModal)): ?>
  <?php require __DIR__ . '/../partials/auth-status-modal.php'; ?>
<?php endif; ?>

<div
  class="fixed inset-0 hero-grid-bg pointer-events-none z-0"
  aria-hidden="true">
</div>

<div
  id="sidebar-backdrop"
  class="fixed inset-0 bg-ink/45 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity"
  aria-hidden="true">
</div>

<aside
  id="sidebar"
  aria-label="Navigasi Samping Dasbor"
  class="fixed inset-y-0 left-0 z-50 w-64 bg-surface border-r border-black/6 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
  <div class="flex-1 flex flex-col min-h-0">
    <div
      class="h-20 px-6 flex items-center justify-between border-b border-black/5 shrink-0">
      <a
        href="/index.php"
        class="inline-flex items-center gap-2.5 group focus:outline-none">
        <div
          class="w-9 h-9 rounded-xl bg-forest flex items-center justify-center shadow-xs group-hover:bg-forest-hover transition-colors">
          <svg
            class="w-5 h-5 text-lime-accent"
            viewBox="0 0 24 24"
            fill="currentColor"
            aria-hidden="true">
            <path
              d="M17.657 4.343a1 1 0 0 1 .282.905c-.445 3.116-1.89 5.792-4.293 7.826a11.95 11.95 0 0 1-4.889 2.464l-1.343 1.343a1 1 0 1 1-1.414-1.414l1.39-1.39C6.122 10.618 7.51 6.72 10.757 4.62c1.995-1.29 4.44-1.577 6.9-.277ZM11.83 6.302c-2.31 1.494-3.368 4.19-2.592 6.817a9.957 9.957 0 0 0 3.12-1.768c1.9-1.608 3.105-3.733 3.553-6.212-1.454-.216-2.856.37-4.08 1.163Z" />
            <path
              d="M13.5 18.75a.75.75 0 0 0 0-1.5H9.75a.75.75 0 0 0 0 1.5h3.75Z" />
          </svg>
        </div>
        <span class="text-xl font-extrabold tracking-tight text-ink">Terranova</span>
      </a>

      <button
        id="sidebar-close-btn"
        type="button"
        aria-label="Tutup Menu Samping"
        class="lg:hidden p-2 rounded-xl text-muted hover:text-ink hover:bg-bento transition-colors cursor-pointer">
        <svg
          class="w-5 h-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="2"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M6 18 18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <nav
      class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto"
      aria-label="Menu Partner">
      <div
        class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Menu Utama
      </div>

      <a
        href="/dashboard/partner.php"
        aria-current="page"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold shadow-2xs transition-all">
        <svg
          class="w-5 h-5 text-lime-accent shrink-0"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="2"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
        </svg>
        <span>Dasbor</span>
      </a>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
        </svg>
        <span>Kegiatan Saya</span>
      </a>

      <a
        href="#"
        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <div class="flex items-center gap-3">
          <svg
            class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.8"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
          </svg>
          <span>Peserta &amp; Bukti Hadir</span>
        </div>
        <span
          class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
          14
        </span>
      </a>

      <div
        class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Katalog &amp; Penukaran
      </div>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
        </svg>
        <span>Reward Saya</span>
      </a>

      <!-- 5. Verifikasi Kode Reward -->
      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
        </svg>
        <span>Verifikasi Kode Reward</span>
      </a>

      <div
        class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Pengaturan Mitra
      </div>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
        </svg>
        <span>Profil Bisnis</span>
      </a>
    </nav>
  </div>

  <div class="p-4 border-t border-black/6 bg-canvas/60">
    <div
      class="p-3 rounded-2xl bg-surface border border-black/6 shadow-2xs">
      <div class="flex items-center gap-3">
        <div
          class="w-10 h-10 rounded-full bg-forest text-lime-accent flex items-center justify-center font-extrabold text-sm ring-2 ring-lime-accent shrink-0">
          EN
        </div>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-ink truncate">
            EcoMart Nusantara
          </div>
          <div class="text-[11px] font-medium text-muted truncate">
            Mitra Bisnis • Terverifikasi
          </div>
        </div>
      </div>

      <div
        class="mt-3 pt-2.5 border-t border-gray-100 flex items-center justify-between">
        <span
          class="inline-flex items-center gap-1 text-[10px] font-bold text-forest">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
          OTP Terverifikasi
        </span>
        <form action="/logout.php" method="POST" class="inline">
          <?= csrf_field() ?>
          <button
            type="submit"
            class="inline-flex items-center gap-1 text-xs font-bold text-muted hover:text-rose-600 transition-colors cursor-pointer">
            <svg
              class="w-3.5 h-3.5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="2"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            <span>Keluar</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</aside>

<div class="flex-1 flex flex-col lg:pl-64 min-w-0 relative z-10">
  <header
    class="sticky top-0 z-30 bg-surface/85 backdrop-blur-md border-b border-black/6">
    <div
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3.5 min-w-0">
        <button
          id="sidebar-open-btn"
          type="button"
          aria-label="Buka Menu Samping"
          aria-expanded="false"
          class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-xl bg-canvas border border-black/10 text-ink hover:bg-bento transition-colors shrink-0 cursor-pointer">
          <svg
            class="w-5 h-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="2"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>

        <div class="min-w-0">
          <h1
            class="text-lg sm:text-xl font-extrabold tracking-tight text-ink truncate">
            Dasbor Partner
          </h1>
          <p class="text-xs text-muted truncate">
            Kelola kegiatan lingkungan, verifikasi bukti peserta, dan kode
            reward mitra.
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div
          class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-bento border border-black/8">
          <span class="w-2 h-2 rounded-full bg-forest"></span>
          <span class="text-xs font-bold text-forest tracking-wide">Partner</span>
        </div>

        <a
          href="#"
          class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all">
          <svg
            class="w-4 h-4 text-lime-accent shrink-0"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="2.2"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span>+ Ajukan Kegiatan Baru</span>
        </a>
      </div>
    </div>
  </header>

  <div
    class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
    <section aria-label="Identitas Profil Bisnis Mitra">
      <div
        class="bg-surface rounded-2xl p-4 sm:px-6 border border-black/6 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3.5">
        <div class="flex items-start sm:items-center gap-3.5">
          <div
            class="w-9 h-9 rounded-xl bg-lime-accent/55 text-forest flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="2"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
            </svg>
          </div>
          <div class="text-xs sm:text-sm leading-snug">
            <div class="flex flex-wrap items-center gap-2">
              <span class="font-extrabold text-ink">EcoMart Nusantara</span>
              <span
                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-forest/10 text-forest text-[11px] font-bold">
                <svg
                  class="w-3 h-3 text-forest"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="2.5"
                  stroke="currentColor"
                  aria-hidden="true">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                Partner Terverifikasi Admin
              </span>
            </div>
            <p class="text-xs text-muted mt-0.5">
              Kota Medan, Sumatera Utara • Metode Pemenuhan Reward:
              <strong class="font-semibold text-ink">Lokasi Mitra</strong>
            </p>
          </div>
        </div>

        <a
          href="#"
          class="self-start md:self-auto inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-bento hover:bg-lime-accent/40 text-xs font-bold text-forest transition-colors shrink-0">
          <svg
            class="w-3.5 h-3.5"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="2"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
          </svg>
          <span>Lihat Profil Bisnis</span>
        </a>
      </div>
    </section>

    <section
      aria-label="Ringkasan Metrik Partner"
      class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
      <!-- Card 1: Kegiatan Saya -->
      <div
        class="bg-surface rounded-2xl p-5 sm:p-6 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Kegiatan Saya</span>
          <div
            class="w-9 h-9 rounded-xl bg-forest text-lime-accent flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.8"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            5 Kegiatan
          </div>
          <p class="mt-1 text-xs text-muted">
            3 Published, 1 Pending Admin, 1 Completed
          </p>
        </div>
      </div>

      <!-- Card 2: Bukti Menunggu Verifikasi -->
      <div
        class="bg-surface rounded-2xl p-5 sm:p-6 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Bukti Menunggu Verifikasi</span>
          <div
            class="w-9 h-9 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.8"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            14 Bukti
          </div>
          <p class="mt-1 text-xs text-muted">
            Perlu pemeriksaan pada kegiatan mitra
          </p>
        </div>
      </div>

      <!-- Card 3: Reward Aktif -->
      <div
        class="bg-surface rounded-2xl p-5 sm:p-6 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Reward Aktif</span>
          <div
            class="w-9 h-9 rounded-xl bg-bento text-forest flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.8"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            4 Reward
          </div>
          <p class="mt-1 text-xs text-muted">
            Tersedia di katalog penukaran
          </p>
        </div>
      </div>

      <!-- Card 4: Kode Reward Terverifikasi -->
      <div
        class="bg-surface rounded-2xl p-5 sm:p-6 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Kode Reward Terverifikasi</span>
          <div
            class="w-9 h-9 rounded-xl bg-lime-accent/55 text-forest flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.8"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            68 Unit
          </div>
          <p class="mt-1 text-xs text-muted">Status Used di lokasi mitra</p>
        </div>
      </div>
    </section>

    <section
      aria-label="Tindakan Prioritas Mitra"
      class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div
        class="lg:col-span-7 bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div>
          <div
            class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
              <h2
                class="text-lg sm:text-xl font-extrabold text-ink tracking-tight">
                Antrean Verifikasi Bukti Peserta
              </h2>
              <p class="text-xs text-muted mt-0.5">
                Periksa dokumentasi keikutsertaan volunteer pada kegiatan
                yang Anda selenggarakan
              </p>
            </div>
            <a
              href="#"
              class="self-start sm:self-auto text-xs font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Lihat Semua Bukti
            </a>
          </div>

          <div class="mt-5 space-y-3.5">
            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div class="flex items-start gap-3.5 min-w-0">
                <div
                  class="w-14 h-14 rounded-xl bg-bento border border-black/8 overflow-hidden shrink-0 relative group">
                  <img
                    src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=160&q=80"
                    alt="Bukti Hadir Raka Pratama"
                    class="w-full h-full object-cover" />
                  <span
                    class="inset-0 bg-ink/30 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity absolute">
                    <svg
                      class="w-4 h-4"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="2"
                      stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                  </span>
                </div>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs sm:text-sm font-bold text-ink">Raka Pratama</span>
                    <span
                      class="px-2 py-0.5 rounded-full bg-amber-100/90 text-amber-900 text-[10px] font-bold">
                      Percobaan 1/3 • Pending
                    </span>
                  </div>
                  <div
                    class="text-xs font-semibold text-forest mt-0.5 truncate">
                    Penanaman 500 Mangrove Pesisir
                  </div>
                  <div class="text-[11px] text-muted mt-0.5">
                    Dikirim 10 mnt lalu
                  </div>
                </div>
              </div>

              <div
                class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                <a
                  href="#"
                  class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors shadow-2xs">
                  Setujui
                </a>
                <a
                  href="#"
                  class="px-3.5 py-2 rounded-xl bg-surface border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-colors">
                  Tolak
                </a>
              </div>
            </div>

            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div class="flex items-start gap-3.5 min-w-0">
                <div
                  class="w-14 h-14 rounded-xl bg-bento border border-black/8 overflow-hidden shrink-0 relative group">
                  <img
                    src="https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=160&q=80"
                    alt="Bukti Hadir Siti Aminah"
                    class="w-full h-full object-cover" />
                  <span
                    class="inset-0 bg-ink/30 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity absolute">
                    <svg
                      class="w-4 h-4"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="2"
                      stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                  </span>
                </div>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs sm:text-sm font-bold text-ink">Siti Aminah</span>
                    <span
                      class="px-2 py-0.5 rounded-full bg-amber-100/90 text-amber-900 text-[10px] font-bold">
                      Percobaan 2/3 • Pending
                    </span>
                  </div>
                  <div
                    class="text-xs font-semibold text-forest mt-0.5 truncate">
                    Penanaman 500 Mangrove Pesisir
                  </div>
                  <div class="text-[11px] text-muted mt-0.5">
                    Dikirim 35 mnt lalu
                  </div>
                </div>
              </div>

              <div
                class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                <a
                  href="#"
                  class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors shadow-2xs">
                  Setujui
                </a>
                <a
                  href="#"
                  class="px-3.5 py-2 rounded-xl bg-surface border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-colors">
                  Tolak
                </a>
              </div>
            </div>

            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
              <div class="flex items-start gap-3.5 min-w-0">
                <div
                  class="w-14 h-14 rounded-xl bg-bento border border-black/8 overflow-hidden shrink-0 relative group">
                  <img
                    src="https://images.unsplash.com/photo-1618477461853-cf6ed80faba5?auto=format&fit=crop&w=160&q=80"
                    alt="Bukti Hadir Dimas Saputra"
                    class="w-full h-full object-cover" />
                  <span
                    class="inset-0 bg-ink/30 flex items-center justify-center text-white opacity-0 group-hover:opacity-100 transition-opacity absolute">
                    <svg
                      class="w-4 h-4"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="2"
                      stroke="currentColor">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                  </span>
                </div>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs sm:text-sm font-bold text-ink">Dimas Saputra</span>
                    <span
                      class="px-2 py-0.5 rounded-full bg-amber-100/90 text-amber-900 text-[10px] font-bold">
                      Percobaan 1/3 • Pending
                    </span>
                  </div>
                  <div
                    class="text-xs font-semibold text-forest mt-0.5 truncate">
                    Bersih Sungai Deli Medan
                  </div>
                  <div class="text-[11px] text-muted mt-0.5">
                    Dikirim 2 jam lalu
                  </div>
                </div>
              </div>

              <!-- Compact Action Buttons -->
              <div
                class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                <a
                  href="#"
                  class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors shadow-2xs">
                  Setujui
                </a>
                <a
                  href="#"
                  class="px-3.5 py-2 rounded-xl bg-surface border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-colors">
                  Tolak
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div
        class="lg:col-span-5 bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div>
          <div class="pb-5 border-b border-gray-100">
            <div
              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-lime-accent/55 text-forest text-[10px] font-extrabold uppercase tracking-wider mb-2">
              <svg
                class="w-3.5 h-3.5"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="2.2"
                stroke="currentColor"
                aria-hidden="true">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5Z" />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M6.75 6.75h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75Z" />
              </svg>
              <span>Lokasi Mitra</span>
            </div>
            <h2
              class="text-lg sm:text-xl font-extrabold text-ink tracking-tight">
              Verifikasi Kode Reward Mitra
            </h2>
            <p class="text-xs text-muted mt-1 leading-relaxed">
              Masukkan kode unik redemption yang ditunjukkan pengguna di
              lokasi mitra.
            </p>
          </div>

          <div class="mt-5 space-y-3">
            <div>
              <label for="reward-code-input" class="sr-only">Kode Unik Reward</label>
              <div class="relative">
                <input
                  id="reward-code-input"
                  type="text"
                  placeholder="Contoh: TRN-8492-ECO"
                  class="w-full px-4 py-3.5 rounded-xl bg-canvas border border-black/15 font-mono text-sm font-extrabold uppercase tracking-wider text-ink placeholder:text-muted/60 placeholder:font-sans placeholder:font-medium placeholder:normal-case placeholder:tracking-normal focus:outline-none focus:bg-surface focus:border-forest focus:ring-3 focus:ring-forest/10 transition-all" />
              </div>
            </div>

            <a
              href="#"
              class="w-full py-3.5 px-5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all flex items-center justify-center gap-2">
              <svg
                class="w-4 h-4 text-lime-accent shrink-0"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="2.2"
                stroke="currentColor"
                aria-hidden="true">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
              </svg>
              <span>Cek &amp; Verifikasi Kode</span>
            </a>
          </div>

          <div class="mt-6 pt-5 border-t border-gray-100">
            <div class="flex items-center justify-between mb-3">
              <span
                class="text-[11px] font-extrabold uppercase tracking-wider text-muted">
                Riwayat Verifikasi Terbaru
              </span>
              <a
                href="#"
                class="text-[11px] font-bold text-forest hover:underline">
                Semua Log
              </a>
            </div>

            <div class="space-y-2.5">
              <div
                class="p-3.5 rounded-2xl bg-canvas border border-black/5">
                <div class="flex items-center justify-between gap-2">
                  <span
                    class="font-mono text-xs font-extrabold text-ink tracking-tight">
                    Kode TRN-3104-KOP
                  </span>
                  <span
                    class="px-2 py-0.5 rounded-full bg-forest/10 text-forest text-[10px] font-bold">
                    Status: Used
                  </span>
                </div>
                <div class="text-xs font-semibold text-ink/90 mt-1">
                  Voucher Kopi Organik Gratis
                </div>
                <div class="text-[11px] text-muted mt-0.5">
                  10 Nov 2026, 14:20 WIB
                </div>
              </div>

              <div
                class="p-3.5 rounded-2xl bg-canvas border border-black/5">
                <div class="flex items-center justify-between gap-2">
                  <span
                    class="font-mono text-xs font-extrabold text-ink tracking-tight">
                    Kode TRN-7721-TMB
                  </span>
                  <span
                    class="px-2 py-0.5 rounded-full bg-forest/10 text-forest text-[10px] font-bold">
                    Status: Used
                  </span>
                </div>
                <div class="text-xs font-semibold text-ink/90 mt-1">
                  Tumbler Bambu Eco
                </div>
                <div class="text-[11px] text-muted mt-0.5">
                  09 Nov 2026, 16:05 WIB
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section
      aria-label="Portofolio Kegiatan dan Katalog Reward Mitra"
      class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div
        class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
              <h2 class="text-lg font-extrabold text-ink tracking-tight">
                Kegiatan Lingkungan Saya
              </h2>
              <p class="text-xs text-muted mt-0.5">
                Status publikasi dan keterisian kuota peserta
              </p>
            </div>
            <a
              href="#"
              class="text-xs font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Kelola Kegiatan
            </a>
          </div>

          <div class="mt-5 space-y-3.5">
            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-xs sm:text-sm font-bold text-ink">
                    Penanaman 500 Mangrove Pesisir
                  </div>
                  <div
                    class="mt-1 flex flex-wrap items-center gap-2 text-xs text-muted">
                    <span>15 Nov 2026, 08:00 WIB</span>
                    <span>•</span>
                    <span class="font-semibold text-ink">28/30 Peserta</span>
                  </div>
                </div>
                <span
                  class="px-2.5 py-0.5 rounded-full bg-forest text-white text-[10px] font-bold shrink-0">
                  Published
                </span>
              </div>
            </div>

            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-xs sm:text-sm font-bold text-ink">
                    Edukasi Pilah Sampah Sekolah
                  </div>
                  <div
                    class="mt-1 flex flex-wrap items-center gap-2 text-xs text-muted">
                    <span>22 Nov 2026, 09:00 WIB</span>
                    <span>•</span>
                    <span class="font-semibold text-ink">Kuota 40</span>
                  </div>
                </div>
                <span
                  class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-bold shrink-0">
                  Pending Tinjauan Admin
                </span>
              </div>
            </div>

            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="text-xs sm:text-sm font-bold text-ink">
                    Aksi Bersih Taman Kota
                  </div>
                  <div class="mt-1 text-xs text-muted">
                    05 Nov 2026, 07:00 WIB
                  </div>
                </div>
                <span
                  class="px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-bold shrink-0">
                  Rejected
                </span>
              </div>
              <div
                class="mt-2.5 text-xs text-rose-700 bg-rose-50/80 px-3 py-1.5 rounded-xl border border-rose-200/60 leading-snug">
                <strong class="font-bold">Catatan:</strong> Detail lokasi
                kecamatan belum lengkap
              </div>
            </div>
          </div>
        </div>
      </div>

      <div
        class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
              <h2 class="text-lg font-extrabold text-ink tracking-tight">
                Katalog Reward Saya
              </h2>
              <p class="text-xs text-muted mt-0.5">
                Daftar item apresiasi yang disediakan oleh mitra
              </p>
            </div>
            <a
              href="#"
              class="text-xs font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Kelola Reward
            </a>
          </div>

          <div class="mt-5 space-y-3.5">
            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs sm:text-sm font-bold text-ink">Tumbler Bambu Eco</span>
                    <span
                      class="px-2 py-0.5 rounded-md bg-bento border border-black/6 text-[10px] font-bold text-forest">
                      Physical
                    </span>
                  </div>
                  <div
                    class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-muted">
                    <span class="font-bold text-forest">500 Poin</span>
                    <span>•</span>
                    <span>Stok:
                      <strong class="font-semibold text-ink">18 Tersisa</strong></span>
                  </div>
                </div>
                <span
                  class="px-2.5 py-0.5 rounded-full bg-lime-accent/65 text-forest text-[10px] font-extrabold shrink-0">
                  Active
                </span>
              </div>
            </div>

            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs sm:text-sm font-bold text-ink">Diskon 25% Produk Ramah Lingkungan</span>
                    <span
                      class="px-2 py-0.5 rounded-md bg-bento border border-black/6 text-[10px] font-bold text-forest">
                      Discount
                    </span>
                  </div>
                  <div
                    class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-muted">
                    <span class="font-bold text-forest">200 Poin</span>
                    <span>•</span>
                    <span>Stok:
                      <strong class="font-semibold text-ink">Tanpa Batas</strong></span>
                  </div>
                </div>
                <span
                  class="px-2.5 py-0.5 rounded-full bg-lime-accent/65 text-forest text-[10px] font-extrabold shrink-0">
                  Active
                </span>
              </div>
            </div>

            <div
              class="p-4 rounded-2xl bg-canvas border border-black/5">
              <div class="flex items-start justify-between gap-3">
                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs sm:text-sm font-bold text-ink">Paket Bibit Tanaman Hias</span>
                    <span
                      class="px-2 py-0.5 rounded-md bg-bento border border-black/6 text-[10px] font-bold text-forest">
                      Free_Product_Service
                    </span>
                  </div>
                  <div
                    class="mt-1.5 flex flex-wrap items-center gap-2 text-xs text-muted">
                    <span class="font-bold text-forest">350 Poin</span>
                    <span>•</span>
                    <span>Stok:
                      <strong class="font-semibold text-ink">25 Unit</strong></span>
                  </div>
                </div>
                <span
                  class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-bold shrink-0">
                  Pending Tinjauan Admin
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer
    class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 border-t border-black/5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-muted">
    <span>© 2026 Terranova — Environmental Action Gamification Platform</span>
    <span>Zona Waktu Sistem ditampilkan sesuai Waktu Lokal Kegiatan</span>
  </footer>
</div>
<?php
require __DIR__ . '/../layouts/footer.php';
