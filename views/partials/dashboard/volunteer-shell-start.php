<?php

declare(strict_types=1);

// Kerangka pembuka dasbor Volunteer (sidebar kiri, info level, dan topbar).

require __DIR__ . '/../../layouts/header.php';

$shellActiveMenu = is_string($activeMenu ?? null) ? $activeMenu : 'dashboard';
$shellOv         = is_array($volunteerOverview ?? null) ? $volunteerOverview : [
    'display_name'         => 'Volunteer',
    'first_name'           => 'Volunteer',
    'initials'             => 'VL',
    'profile_photo'        => null,
    'account_type'         => 'personal',
    'current_level_number' => 1,
    'rejected_submissions' => 0,
    'available_vouchers'   => 0,
];
$shellAccountLabel = ($shellOv['account_type'] ?? 'personal') === 'business' ? 'Akun Bisnis' : 'Akun Personal';
$shellTitle        = is_string($topbarTitle ?? null) ? $topbarTitle : 'Dasbor Volunteer';
$shellSubtitle     = is_string($topbarSubtitle ?? null) ? $topbarSubtitle : ('Selamat datang kembali, ' . ($shellOv['first_name'] ?? 'Volunteer') . '! Siap melanjutkan aksi lingkungan hari ini?');
$shellActionHtml   = is_string($topbarActionHtml ?? null) ? $topbarActionHtml : '';

$navClass = static fn (bool $isActive): string => $isActive
    ? 'flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold shadow-2xs transition-all'
    : 'flex items-center justify-between px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group';

$iconClass = static fn (bool $isActive): string => $isActive
    ? 'w-5 h-5 text-lime-accent shrink-0'
    : 'w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors';
?>
<div class="fixed inset-0 hero-grid-bg pointer-events-none z-0" aria-hidden="true"></div>

<div
  id="sidebar-backdrop"
  class="fixed inset-0 bg-ink/45 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"
  aria-hidden="true">
</div>

<aside
  id="sidebar"
  aria-label="Navigasi Samping Dasbor"
  class="fixed inset-y-0 left-0 z-40 lg:z-30 w-64 bg-white border-r border-slate-200 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
  <div class="flex-1 flex flex-col min-h-0">
    <div class="h-20 px-6 flex items-center justify-between border-b border-slate-200 shrink-0">
      <a href="/index.php" class="inline-flex items-center gap-2.5 group focus:outline-none">
        <div class="w-9 h-9 rounded-xl bg-forest flex items-center justify-center shadow-xs group-hover:bg-forest-hover transition-colors">
          <svg class="w-5 h-5 text-lime-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M17.657 4.343a1 1 0 0 1 .282.905c-.445 3.116-1.89 5.792-4.293 7.826a11.95 11.95 0 0 1-4.889 2.464l-1.343 1.343a1 1 0 1 1-1.414-1.414l1.39-1.39C6.122 10.618 7.51 6.72 10.757 4.62c1.995-1.29 4.44-1.577 6.9-.277ZM11.83 6.302c-2.31 1.494-3.368 4.19-2.592 6.817a9.957 9.957 0 0 0 3.12-1.768c1.9-1.608 3.105-3.733 3.553-6.212-1.454-.216-2.856.37-4.08 1.163Z" />
            <path d="M13.5 18.75a.75.75 0 0 0 0-1.5H9.75a.75.75 0 0 0 0 1.5h3.75Z" />
          </svg>
        </div>
        <span class="text-xl font-extrabold tracking-tight text-ink">Terranova</span>
      </a>

      <button
        id="sidebar-close-btn"
        type="button"
        aria-label="Tutup Menu Samping"
        class="lg:hidden p-2 rounded-xl text-muted hover:text-ink hover:bg-bento transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <nav class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto" aria-label="Menu Volunteer">
      <div class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Menu Utama
      </div>

      <a
        href="/dashboard/volunteer.php"
        <?= $shellActiveMenu === 'dashboard' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'dashboard') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'dashboard') ?>" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
          </svg>
          <span>Dasbor</span>
        </div>
      </a>

      <a
        href="/dashboard/volunteer-events.php"
        <?= $shellActiveMenu === 'explore_events' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'explore_events') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'explore_events') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
          </svg>
          <span>Jelajahi Kegiatan</span>
        </div>
      </a>

      <a
        href="/dashboard/volunteer-my-events.php"
        <?= $shellActiveMenu === 'my_events' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'my_events') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'my_events') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
          </svg>
          <span>Kegiatan Saya</span>
        </div>
      </a>

      <a
        href="/dashboard/volunteer-my-events.php?status=Registered"
        <?= $shellActiveMenu === 'my_events_proof' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'my_events_proof') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'my_events_proof') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
          </svg>
          <span>Bukti Kehadiran</span>
        </div>
        <?php if ((int) ($shellOv['rejected_submissions'] ?? 0) > 0): ?>
          <span class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-extrabold">
            <?= (int) $shellOv['rejected_submissions'] ?> Revisi
          </span>
        <?php endif; ?>
      </a>

      <div class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Apresiasi &amp; Gamifikasi
      </div>

      <a
        href="/dashboard/volunteer-rewards.php"
        <?= $shellActiveMenu === 'rewards' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'rewards') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'rewards') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
          </svg>
          <span>Katalog Reward</span>
        </div>
      </a>

      <a
        href="/dashboard/volunteer-redemptions.php"
        <?= $shellActiveMenu === 'redemptions' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'redemptions') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'redemptions') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
          </svg>
          <span>Penukaran &amp; Kode Saya</span>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-bento border border-black/6 text-forest text-[10px] font-bold">
          <?= (int) ($shellOv['available_vouchers'] ?? 0) ?> Aktif
        </span>
      </a>

      <a
        href="/dashboard/volunteer-points.php"
        <?= $shellActiveMenu === 'points' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'points') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'points') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
          </svg>
          <span>Riwayat Poin</span>
        </div>
      </a>

      <a
        href="/dashboard/volunteer-gamification.php"
        <?= $shellActiveMenu === 'gamification' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'gamification') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'gamification') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
          </svg>
          <span>Level &amp; Badge</span>
        </div>
      </a>

      <div class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Pengaturan Akun
      </div>

      <a
        href="/dashboard/volunteer-profile.php"
        <?= $shellActiveMenu === 'profile' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'profile') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'profile') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
          </svg>
          <span>Profil Saya</span>
        </div>
        <?php if (empty($shellOv['is_profile_complete'])): ?>
          <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
            Lengkapi
          </span>
        <?php endif; ?>
      </a>
    </nav>
  </div>

  <div class="p-4 border-t border-slate-200 bg-slate-50">
    <div class="p-3 rounded-2xl bg-white border border-slate-200 shadow-2xs">
      <div class="flex items-center gap-3">
        <?php $shellAvatarUrl = profile_avatar_url(isset($shellOv['profile_photo']) ? (string) $shellOv['profile_photo'] : null); ?>
        <?php if ($shellAvatarUrl !== null): ?>
          <img
            src="<?= e($shellAvatarUrl) ?>"
            alt="<?= e((string) ($shellOv['display_name'] ?? 'Volunteer')) ?>"
            class="w-10 h-10 rounded-full object-cover ring-2 ring-lime-accent shrink-0" />
        <?php else: ?>
          <div class="w-10 h-10 rounded-full bg-forest text-lime-accent flex items-center justify-center font-extrabold text-sm ring-2 ring-lime-accent shrink-0">
            <?= e((string) ($shellOv['initials'] ?? 'VL')) ?>
          </div>
        <?php endif; ?>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-ink truncate">
            <?= e((string) ($shellOv['display_name'] ?? 'Volunteer')) ?>
          </div>
          <div class="text-[11px] font-medium text-muted truncate">
            <?= e($shellAccountLabel) ?> • Level <?= (int) ($shellOv['current_level_number'] ?? 1) ?>
          </div>
        </div>
      </div>

      <div class="mt-3 pt-2.5 border-t border-gray-100 flex items-center justify-between">
        <span class="inline-flex items-center gap-1 text-[10px] font-bold text-forest">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
          OTP Terverifikasi
        </span>
        <form action="/logout.php" method="POST" class="inline">
          <?= csrf_field() ?>
          <button type="submit" class="inline-flex items-center gap-1 text-xs font-bold text-muted hover:text-rose-600 transition-colors cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            <span>Keluar</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</aside>

<!-- Pembungkus kolom kanan (tinggi minimal 1 layar penuh biar footer nempel di bawah) -->
<div class="min-h-screen flex-1 flex flex-col lg:pl-64 min-w-0 relative z-10">
  <header class="sticky top-0 z-20 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3.5 min-w-0">
        <button
          id="sidebar-open-btn"
          type="button"
          aria-label="Buka Menu Samping"
          aria-expanded="false"
          class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-xl bg-slate-50 border border-slate-200 text-ink hover:bg-bento transition-colors shrink-0 cursor-pointer">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>

        <div class="min-w-0">
          <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-ink truncate">
            <?= e($shellTitle) ?>
          </h1>
          <p class="text-xs text-muted truncate">
            <?= e($shellSubtitle) ?>
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-bento border border-slate-200">
          <span class="w-2 h-2 rounded-full bg-forest"></span>
          <span class="text-xs font-bold text-forest tracking-wide">Volunteer</span>
        </div>
        <?= $shellActionHtml ?>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
