<?php

declare(strict_types=1);

// Kerangka pembuka dasbor Partner (sidebar kiri, status mitra, dan topbar).

require __DIR__ . '/../../layouts/header.php';

$shellActiveMenu = is_string($activeMenu ?? null) ? $activeMenu : 'dashboard';
$shellAppStatus  = is_string($applicationStatus ?? null) ? $applicationStatus : 'not_submitted';
$shellIsApproved = $shellAppStatus === 'approved';
$shellAppData    = is_array($partnerApplication ?? null) ? $partnerApplication : [];
$shellStats      = is_array($partnerStats ?? null) ? $partnerStats : ['pending_submissions_count' => 0];
$shellActionHtml = is_string($topbarActionHtml ?? null) ? $topbarActionHtml : '';

$shellStatusMeta = match ($shellAppStatus) {
    'approved' => ['label' => 'Mitra Terverifikasi', 'dot' => 'bg-emerald-500', 'pill' => 'bg-bento border-slate-200 text-forest'],
    'pending'  => ['label' => 'Menunggu Verifikasi', 'dot' => 'bg-amber-500', 'pill' => 'bg-amber-50 border-amber-200 text-amber-900'],
    'rejected' => ['label' => 'Perlu Revisi', 'dot' => 'bg-rose-500', 'pill' => 'bg-rose-50 border-rose-200 text-rose-800'],
    default    => ['label' => 'Belum Mengajukan', 'dot' => 'bg-muted', 'pill' => 'bg-bento border-slate-200 text-muted'],
};

$rawBizName   = trim((string) ($shellAppData['business_name'] ?? ''));
$bizDisplay   = $rawBizName !== '' ? $rawBizName : ($shellIsApproved ? 'Mitra Terranova' : 'Calon Mitra Bisnis');
$bizParts     = preg_split('/\s+/', $bizDisplay) ?: [];
$bizInitials  = '';
foreach (array_slice($bizParts, 0, 2) as $part) {
    if ($part !== '') {
        $bizInitials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
}
if ($bizInitials === '') {
    $bizInitials = 'MT';
}

// Ambil URL logo usaha kalau ada dan pastikan filenya beneran ada di disk biar nggak pecah
$rawBizLogo = trim((string) ($shellAppData['logo'] ?? ''));
$bizLogoUrl = null;
if ($rawBizLogo !== '') {
    if (str_starts_with($rawBizLogo, 'http://') || str_starts_with($rawBizLogo, 'https://')) {
        $bizLogoUrl = $rawBizLogo;
    } else {
        $relativeLogoPath = ltrim($rawBizLogo, '/');
        $logoDiskPath     = str_starts_with($relativeLogoPath, 'assets/')
            ? dirname(__DIR__, 3) . '/public/' . $relativeLogoPath
            : dirname(__DIR__, 3) . '/public/assets/' . $relativeLogoPath;
        if (is_file($logoDiskPath)) {
            $bizLogoUrl = profile_avatar_url($rawBizLogo);
        }
    }
}

$shellTitle    = is_string($topbarTitle ?? null) ? $topbarTitle : ($shellIsApproved ? 'Dasbor Mitra' : 'Pendaftaran Mitra Terranova');
$shellSubtitle = is_string($topbarSubtitle ?? null) ? $topbarSubtitle : ($shellIsApproved
    ? 'Kelola kegiatan lingkungan, verifikasi bukti kehadiran, dan kode voucher mitra.'
    : 'Lengkapi profil bisnis dan pantau verifikasi pengajuan sebelum mengelola kegiatan dan reward.');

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

    <nav class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto" aria-label="Menu Partner">
      <?php if ($shellIsApproved): ?>
        <div class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
          Menu Utama
        </div>

        <a
          href="/dashboard/partner.php"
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
          href="/dashboard/partner-events.php"
          <?= $shellActiveMenu === 'events' ? 'aria-current="page"' : '' ?>
          class="<?= $navClass($shellActiveMenu === 'events') ?>">
          <div class="flex items-center gap-3">
            <svg class="<?= $iconClass($shellActiveMenu === 'events') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <span>Kegiatan Saya</span>
          </div>
        </a>

        <a
          href="/dashboard/partner-attendance.php"
          <?= $shellActiveMenu === 'attendance' ? 'aria-current="page"' : '' ?>
          class="<?= $navClass($shellActiveMenu === 'attendance') ?>">
          <div class="flex items-center gap-3">
            <svg class="<?= $iconClass($shellActiveMenu === 'attendance') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
            </svg>
            <span>Peserta &amp; Bukti Hadir</span>
          </div>
          <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
            <?= (int) ($shellStats['pending_submissions_count'] ?? 0) ?>
          </span>
        </a>

        <div class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
          Katalog &amp; Penukaran
        </div>

        <a
          href="/dashboard/partner-rewards.php"
          <?= $shellActiveMenu === 'rewards' ? 'aria-current="page"' : '' ?>
          class="<?= $navClass($shellActiveMenu === 'rewards') ?>">
          <div class="flex items-center gap-3">
            <svg class="<?= $iconClass($shellActiveMenu === 'rewards') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
            </svg>
            <span>Reward Saya</span>
          </div>
        </a>

        <a
          href="/dashboard/partner-redemptions.php"
          <?= $shellActiveMenu === 'redemptions' ? 'aria-current="page"' : '' ?>
          class="<?= $navClass($shellActiveMenu === 'redemptions') ?>">
          <div class="flex items-center gap-3">
            <svg class="<?= $iconClass($shellActiveMenu === 'redemptions') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
            </svg>
            <span>Verifikasi Kode Reward</span>
          </div>
        </a>

        <div class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
          Pengaturan Mitra
        </div>

        <a
          href="/dashboard/partner-profile.php"
          <?= $shellActiveMenu === 'profile' ? 'aria-current="page"' : '' ?>
          class="<?= $navClass($shellActiveMenu === 'profile') ?>">
          <div class="flex items-center gap-3">
            <svg class="<?= $iconClass($shellActiveMenu === 'profile') ?>" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
            </svg>
            <span>Profil Bisnis</span>
          </div>
        </a>
      <?php else: ?>
        <div class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
          Pendaftaran Mitra
        </div>

        <a href="/dashboard/partner.php" aria-current="page" class="<?= $navClass(true) ?>">
          <div class="flex items-center gap-3">
            <svg class="<?= $iconClass(true) ?>" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
            </svg>
            <span>Status &amp; Pengajuan Mitra</span>
          </div>
        </a>

        <div class="mt-4 mx-1 p-3.5 rounded-2xl bg-bento border border-slate-200">
          <p class="text-[11px] font-bold text-ink">Akses Fitur Terkunci</p>
          <p class="mt-1 text-[11px] text-muted leading-relaxed">
            Menu manajemen kegiatan, peserta, dan katalog reward akan otomatis aktif setelah pengajuan mitra disetujui admin.
          </p>
        </div>
      <?php endif; ?>
    </nav>
  </div>

  <div class="p-4 border-t border-slate-200 bg-slate-50">
    <div class="p-3 rounded-2xl bg-white border border-slate-200 shadow-2xs">
      <div class="flex items-center gap-3">
        <?php if ($bizLogoUrl !== null): ?>
          <img
            src="<?= e($bizLogoUrl) ?>"
            alt="<?= e($bizDisplay) ?>"
            class="w-10 h-10 rounded-full object-cover bg-white border border-slate-200 shrink-0" />
        <?php else: ?>
          <div class="w-10 h-10 rounded-full bg-forest text-lime-accent flex items-center justify-center font-extrabold text-sm ring-2 ring-lime-accent shrink-0">
            <?= e($bizInitials) ?>
          </div>
        <?php endif; ?>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-ink truncate">
            <?= e($bizDisplay) ?>
          </div>
          <div class="text-[11px] font-medium text-muted truncate">
            Mitra Bisnis • <?= $shellIsApproved ? 'Terverifikasi' : e($shellStatusMeta['label']) ?>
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
        <div class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border <?= $shellStatusMeta['pill'] ?>">
          <span class="w-2 h-2 rounded-full <?= $shellStatusMeta['dot'] ?>"></span>
          <span class="text-xs font-bold tracking-wide"><?= e($shellStatusMeta['label']) ?></span>
        </div>
        <?= $shellActionHtml ?>
      </div>
    </div>
  </header>

  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
