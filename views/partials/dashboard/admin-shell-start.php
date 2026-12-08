<?php

declare(strict_types=1);

// Kerangka pembuka dasbor Admin (sidebar kiri, topbar, dan pembungkus konten utama).

require __DIR__ . '/../../layouts/header.php';

$shellActiveMenu  = is_string($activeMenu ?? null) ? $activeMenu : 'dashboard';
$shellTitle       = is_string($topbarTitle ?? null) ? $topbarTitle : 'Dasbor Admin';
$shellSubtitle    = is_string($topbarSubtitle ?? null) ? $topbarSubtitle : 'Pengawasan ekosistem, peninjauan pengajuan mitra, dan manajemen gamifikasi Terranova.';
$shellActionHtml  = is_string($topbarActionHtml ?? null) ? $topbarActionHtml : '';

$shellCounts = is_array($partnerCounts ?? null) ? $partnerCounts : ['pending' => 0];
$shellKpi    = is_array($kpiSummary ?? null) ? $kpiSummary : ['pending_events' => 0, 'pending_rewards' => 0];
$shellAdmin  = is_array($adminProfile ?? null) ? $adminProfile : [
    'display_name' => 'Admin Terranova',
    'email'        => 'admin@terranova.id',
    'initials'     => 'AT',
];

$navClass = static fn (bool $isActive): string => $isActive
    ? 'flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold shadow-2xs transition-all'
    : 'flex items-center justify-between px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group';

$iconClass = static fn (bool $isActive): string => $isActive
    ? 'w-5 h-5 text-lime-accent shrink-0'
    : 'w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors';
?>
<div class="fixed inset-0 hero-grid-bg pointer-events-none z-0" aria-hidden="true"></div>

<!-- Latar Belakang Gelap Sidebar versi HP -->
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

    <nav class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto" aria-label="Menu Administrator">
      <div class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Menu Utama
      </div>

      <a
        href="/dashboard/admin.php"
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
        href="/dashboard/admin-users.php"
        <?= $shellActiveMenu === 'users' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'users') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'users') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
          </svg>
          <span>Pengguna &amp; Mitra</span>
        </div>
      </a>

      <a
        href="/dashboard/admin-partner-applications.php"
        <?= $shellActiveMenu === 'partner_applications' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'partner_applications') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'partner_applications') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
          </svg>
          <span>Pengajuan Mitra</span>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
          <?= (int) ($shellCounts['pending'] ?? 0) ?>
        </span>
      </a>

      <div class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Operasional &amp; Moderasi
      </div>

      <a
        href="/dashboard/admin-events.php"
        <?= $shellActiveMenu === 'events' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'events') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'events') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
          </svg>
          <span>Manajemen Kegiatan</span>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
          <?= (int) ($shellKpi['pending_events'] ?? 0) ?>
        </span>
      </a>

      <a
        href="/dashboard/admin-attendance.php"
        <?= $shellActiveMenu === 'attendance' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'attendance') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'attendance') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
          </svg>
          <span>Verifikasi Bukti Resmi</span>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
          <?= (int) ($shellKpi['pending_official_submissions'] ?? 0) ?>
        </span>
      </a>

      <a
        href="/dashboard/admin-rewards.php"
        <?= $shellActiveMenu === 'rewards' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'rewards') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'rewards') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
          </svg>
          <span>Manajemen Reward</span>
        </div>
        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
          <?= (int) ($shellKpi['pending_rewards'] ?? 0) ?>
        </span>
      </a>

      <a
        href="/dashboard/admin-redemptions.php"
        <?= $shellActiveMenu === 'redemptions' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'redemptions') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'redemptions') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
          </svg>
          <span>Verifikasi Kode Reward</span>
        </div>
      </a>

      <div class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Sistem &amp; Gamifikasi
      </div>

      <a
        href="/dashboard/admin-points.php"
        <?= $shellActiveMenu === 'points' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'points') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'points') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375" />
          </svg>
          <span>Riwayat &amp; Penyesuaian Poin</span>
        </div>
      </a>

      <a
        href="/dashboard/admin-gamification.php"
        <?= $shellActiveMenu === 'gamification' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'gamification') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'gamification') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
          </svg>
          <span>Level &amp; Badge</span>
        </div>
      </a>

      <a
        href="/dashboard/admin-event-categories.php"
        <?= $shellActiveMenu === 'categories' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'categories') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'categories') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
          </svg>
          <span>Kategori Kegiatan</span>
        </div>
      </a>

      <a
        href="/dashboard/admin-reward-categories.php"
        <?= $shellActiveMenu === 'reward_categories' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'reward_categories') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'reward_categories') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" />
          </svg>
          <span>Kategori Reward</span>
        </div>
      </a>

      <div class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Pengaturan Akun
      </div>

      <a
        href="/dashboard/admin-profile.php"
        <?= $shellActiveMenu === 'profile' ? 'aria-current="page"' : '' ?>
        class="<?= $navClass($shellActiveMenu === 'profile') ?>">
        <div class="flex items-center gap-3">
          <svg class="<?= $iconClass($shellActiveMenu === 'profile') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
          </svg>
          <span>Profil Saya</span>
        </div>
      </a>
    </nav>
  </div>

  <div class="p-4 border-t border-slate-200 bg-slate-50">
    <div class="p-3 rounded-2xl bg-white border border-slate-200 shadow-2xs">
      <div class="flex items-center gap-3">
        <?php $adminAvatarUrl = profile_avatar_url(isset($shellAdmin['profile_photo']) ? (string) $shellAdmin['profile_photo'] : null); ?>
        <?php if ($adminAvatarUrl !== null): ?>
          <img
            src="<?= e($adminAvatarUrl) ?>"
            alt="<?= e((string) ($shellAdmin['display_name'] ?? 'Admin Terranova')) ?>"
            class="w-10 h-10 rounded-full object-cover ring-2 ring-lime-accent shrink-0" />
        <?php else: ?>
          <div class="w-10 h-10 rounded-full bg-forest text-lime-accent flex items-center justify-center font-extrabold text-sm ring-2 ring-lime-accent shrink-0">
            <?= e((string) ($shellAdmin['initials'] ?? 'AT')) ?>
          </div>
        <?php endif; ?>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-ink truncate">
            <?= e((string) ($shellAdmin['display_name'] ?? 'Admin Terranova')) ?>
          </div>
          <div class="text-[11px] font-medium text-muted truncate">
            <?= e((string) ($shellAdmin['email'] ?? 'admin@terranova.id')) ?>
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

      <div class="flex items-center gap-2.5 shrink-0">
        <div class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-bento border border-slate-200">
          <span class="w-2 h-2 rounded-full bg-forest"></span>
          <span class="text-xs font-bold text-forest tracking-wide">Admin</span>
        </div>
        <?= $shellActionHtml ?>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
