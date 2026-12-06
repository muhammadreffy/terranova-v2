<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';

$statusCurrent = $applicationStatus ?? 'not_submitted';
$isApproved    = $statusCurrent === 'approved';
$isPending     = $statusCurrent === 'pending';
$isRejected    = $statusCurrent === 'rejected';
$appData       = is_array($partnerApplication ?? null) ? $partnerApplication : [];
$errors        = is_array($fieldErrors ?? null) ? $fieldErrors : [];
$oldValues     = is_array($oldInput ?? null) ? $oldInput : [];

$rawBusinessName     = trim((string) ($appData['business_name'] ?? ''));
$businessNameDisplay = $rawBusinessName !== ''
    ? $rawBusinessName
    : ($isApproved ? 'Mitra TerraNova' : 'Calon Mitra Bisnis');

$nameParts = preg_split('/\s+/', $businessNameDisplay) ?: [];
$businessInitials = '';
foreach (array_slice($nameParts, 0, 2) as $part) {
    if ($part !== '') {
        $businessInitials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
}
if ($businessInitials === '') {
    $businessInitials = 'MT';
}

// Label status ringkas untuk header, sidebar, dan badge onboarding
$statusMeta = match ($statusCurrent) {
    'approved' => [
        'label' => 'Partner Terverifikasi',
        'dot'   => 'bg-emerald-500',
        'pill'  => 'bg-bento border-black/8 text-forest',
    ],
    'pending' => [
        'label' => 'Menunggu Verifikasi',
        'dot'   => 'bg-amber-500',
        'pill'  => 'bg-amber-50 border-amber-200 text-amber-900',
    ],
    'rejected' => [
        'label' => 'Perlu Revisi',
        'dot'   => 'bg-rose-500',
        'pill'  => 'bg-rose-50 border-rose-200 text-rose-800',
    ],
    default => [
        'label' => 'Belum Mengajukan',
        'dot'   => 'bg-muted',
        'pill'  => 'bg-bento border-black/8 text-muted',
    ],
};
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
      <?php if ($isApproved): ?>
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
      <?php else: ?>
      <!-- Mode onboarding: sembunyikan menu operasional sebelum akun mitra disetujui admin -->
      <div
        class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Onboarding Mitra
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
            d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
        </svg>
        <span>Status &amp; Pengajuan Mitra</span>
      </a>

      <div class="mt-4 mx-1 p-3.5 rounded-2xl bg-bento/80 border border-black/6">
        <p class="text-[11px] font-bold text-ink">Akses Fitur Terkunci</p>
        <p class="mt-1 text-[11px] text-muted leading-relaxed">
          Menu manajemen kegiatan, peserta, dan katalog reward akan otomatis aktif setelah pengajuan mitra disetujui admin.
        </p>
      </div>
      <?php endif; ?>
    </nav>
  </div>

  <div class="p-4 border-t border-black/6 bg-canvas/60">
    <div
      class="p-3 rounded-2xl bg-surface border border-black/6 shadow-2xs">
      <div class="flex items-center gap-3">
        <div
          class="w-10 h-10 rounded-full bg-forest text-lime-accent flex items-center justify-center font-extrabold text-sm ring-2 ring-lime-accent shrink-0">
          <?= e($businessInitials) ?>
        </div>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-ink truncate">
            <?= e($businessNameDisplay) ?>
          </div>
          <div class="text-[11px] font-medium text-muted truncate">
            Mitra Bisnis • <?= $isApproved ? 'Terverifikasi' : e($statusMeta['label']) ?>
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
            <?= $isApproved ? 'Dasbor Partner' : 'Onboarding Mitra TerraNova' ?>
          </h1>
          <p class="text-xs text-muted truncate">
            <?php if ($isApproved): ?>
              Kelola kegiatan lingkungan, verifikasi bukti peserta, dan kode reward mitra.
            <?php else: ?>
              Lengkapi profil bisnis dan pantau verifikasi pengajuan sebelum mengelola kegiatan &amp; reward.
            <?php endif; ?>
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div
          class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full border <?= $statusMeta['pill'] ?>">
          <span class="w-2 h-2 rounded-full <?= $statusMeta['dot'] ?>"></span>
          <span class="text-xs font-bold tracking-wide"><?= e($statusMeta['label']) ?></span>
        </div>

        <?php if ($isApproved): ?>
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
        <?php endif; ?>
      </div>
    </div>
  </header>

  <div
    class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
    <?php if (!empty($flashError) && empty($errors)): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3" role="alert">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <p class="text-xs sm:text-sm font-medium text-rose-900"><?= e((string) $flashError) ?></p>
      </div>
    <?php endif; ?>
    <?php if ($isApproved): ?>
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
              <span class="font-extrabold text-ink"><?= e($businessNameDisplay) ?></span>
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
              <?php
              $locationParts = array_filter([
                  trim((string) ($appData['city'] ?? '')),
                  trim((string) ($appData['province'] ?? '')),
              ]);
              $locationDisplay = !empty($locationParts) ? implode(', ', $locationParts) : 'Lokasi mitra belum dilengkapi';
              ?>
              <?= e($locationDisplay) ?> • Metode Pemenuhan Reward:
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
    <?php else: ?>
    <!-- Mode Onboarding Mitra: State not_submitted, pending, atau rejected -->
    <?php if ($isPending): ?>
      <!-- State 2: Pelacak Status Verifikasi (Menunggu Review Admin) -->
      <section aria-label="Pelacak Status Verifikasi Mitra" class="space-y-6">
        <div class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-black/6">
            <div>
              <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-100 text-amber-900 text-[11px] font-bold">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                Menunggu Review Admin
              </span>
              <h2 class="mt-3 text-xl sm:text-2xl font-extrabold tracking-tight text-ink">
                Pengajuan Mitra Sedang Ditinjau
              </h2>
              <p class="mt-1 text-xs sm:text-sm text-muted">
                Proposal dan profil bisnis Anda telah kami terima pada
                <strong class="font-semibold text-ink"><?= e((string) ($appData['submitted_at'] ?? '-')) ?></strong>.
              </p>
            </div>
            <div class="px-4 py-3 rounded-2xl bg-bento border border-black/6 text-xs text-muted shrink-0">
              <div class="font-bold text-ink">Estimasi Proses</div>
              <div class="mt-0.5 font-semibold text-forest">1 – 3 Hari Kerja</div>
            </div>
          </div>

          <!-- Indikator progres visual 4 tahap -->
          <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" aria-label="Tahapan Verifikasi Mitra">
            <!-- Tahap 1: Selesai -->
            <div class="p-4 rounded-2xl bg-bento/60 border border-forest/20">
              <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-full bg-forest text-lime-accent flex items-center justify-center shadow-2xs">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                  </svg>
                </span>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-forest">Selesai</span>
              </div>
              <div class="mt-3 text-sm font-bold text-ink">1. Akun Dibuat</div>
              <p class="mt-1 text-xs text-muted">Akun Partner aktif dan email sudah terverifikasi OTP.</p>
            </div>

            <!-- Tahap 2: Selesai -->
            <div class="p-4 rounded-2xl bg-bento/60 border border-forest/20">
              <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-full bg-forest text-lime-accent flex items-center justify-center shadow-2xs">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                  </svg>
                </span>
                <span class="text-[10px] font-extrabold uppercase tracking-wider text-forest">Selesai</span>
              </div>
              <div class="mt-3 text-sm font-bold text-ink">2. Proposal Dikirim</div>
              <p class="mt-1 text-xs text-muted">Profil bisnis dan ide program hijau berhasil dikirim.</p>
            </div>

            <!-- Tahap 3: Aktif / Menunggu -->
            <div class="p-4 rounded-2xl bg-amber-50/70 border-2 border-amber-300 shadow-2xs">
              <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-full bg-amber-500 text-white flex items-center justify-center shadow-2xs">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                  </svg>
                </span>
                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold uppercase tracking-wider">Aktif</span>
              </div>
              <div class="mt-3 text-sm font-bold text-ink">3. Verifikasi Admin</div>
              <p class="mt-1 text-xs text-muted">Tim TerraNova sedang memeriksa kelayakan profil &amp; ide.</p>
            </div>

            <!-- Tahap 4: Menunggu -->
            <div class="p-4 rounded-2xl bg-canvas border border-black/8 opacity-75">
              <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-full bg-surface border border-black/15 text-muted flex items-center justify-center text-xs font-extrabold">
                  4
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider text-muted">Berikutnya</span>
              </div>
              <div class="mt-3 text-sm font-bold text-ink">4. Akses Penuh Aktif</div>
              <p class="mt-1 text-xs text-muted">Dasbor event, bukti hadir, dan katalog reward terbuka.</p>
            </div>
          </div>
        </div>

        <!-- Ringkasan detail proposal & profil yang sudah dikirim -->
        <div class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs">
          <div class="flex items-center justify-between gap-3 pb-4 border-b border-black/6">
            <div>
              <h3 class="text-base sm:text-lg font-extrabold text-ink">Ringkasan Proposal &amp; Profil Terkirim</h3>
              <p class="text-xs text-muted mt-0.5">Data berikut sedang ditinjau oleh tim Admin TerraNova dan belum dapat diubah selama proses verifikasi.</p>
            </div>
          </div>

          <dl class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5 text-xs sm:text-sm">
            <div class="p-4 rounded-2xl bg-canvas border border-black/6">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Nama Organisasi / Bisnis</dt>
              <dd class="mt-1 font-bold text-ink"><?= e((string) ($appData['business_name'] ?? '-')) ?></dd>
            </div>

            <div class="p-4 rounded-2xl bg-canvas border border-black/6">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Lokasi Mitra</dt>
              <dd class="mt-1 font-medium text-ink">
                <?= e((string) ($appData['address'] ?? '-')) ?>,
                Kel. <?= e((string) ($appData['village'] ?? '-')) ?>,
                Kec. <?= e((string) ($appData['district'] ?? '-')) ?>,
                <?= e((string) ($appData['city'] ?? '-')) ?>,
                <?= e((string) ($appData['province'] ?? '-')) ?>
                <?= !empty($appData['postal_code']) ? ' (' . e((string) $appData['postal_code']) . ')' : '' ?>
              </dd>
            </div>

            <div class="md:col-span-2 p-4 rounded-2xl bg-canvas border border-black/6">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Deskripsi Bisnis &amp; Ide Program Hijau</dt>
              <dd class="mt-1.5 text-ink leading-relaxed"><?= e((string) ($appData['description'] ?? '-')) ?></dd>
            </div>

            <div class="p-4 rounded-2xl bg-canvas border border-black/6">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Website Resmi</dt>
              <dd class="mt-1 font-medium text-forest break-all">
                <?= !empty($appData['website_url']) ? e((string) $appData['website_url']) : '<span class="text-muted">Tidak dicantumkan</span>' ?>
              </dd>
            </div>

            <div class="p-4 rounded-2xl bg-canvas border border-black/6">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Media Sosial</dt>
              <dd class="mt-1 font-medium text-forest break-all">
                <?= !empty($appData['social_media_url']) ? e((string) $appData['social_media_url']) : '<span class="text-muted">Tidak dicantumkan</span>' ?>
              </dd>
            </div>
          </dl>
        </div>
      </section>

    <?php else: ?>
      <!-- State 1 (not_submitted) & State 3 (rejected) -->
      <?php if ($isRejected): ?>
        <!-- Banner peringatan alasan penolakan dari Admin -->
        <section aria-label="Catatan Penolakan Admin">
          <div class="rounded-3xl p-5 sm:p-6 bg-rose-50 border border-rose-200 shadow-2xs">
            <div class="flex items-start gap-4">
              <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
              </div>
              <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <h2 class="text-sm sm:text-base font-extrabold text-rose-950">
                    Pengajuan Mitra Perlu Diperbaiki
                  </h2>
                  <span class="text-[11px] font-semibold text-rose-700">
                    Ditinjau pada <?= e((string) ($appData['reviewed_at'] ?? '-')) ?>
                  </span>
                </div>
                <p class="mt-2 text-xs sm:text-sm text-rose-900 leading-relaxed">
                  <strong class="font-bold">Catatan Admin:</strong>
                  <?= e(trim((string) ($appData['rejection_reason'] ?? '')) !== '' ? (string) $appData['rejection_reason'] : 'Mohon lengkapi kembali detail profil bisnis dan rencana kolaborasi Anda.') ?>
                </p>
                <p class="mt-2 text-xs text-rose-700">
                  Silakan perbarui data di formulir di bawah ini lalu kirim ulang untuk ditinjau kembali.
                </p>
              </div>
            </div>
          </div>
        </section>
      <?php else: ?>
        <!-- Header penyambutan khusus akun Mitra Bisnis + 3 langkah ringkas -->
        <section aria-label="Selamat Datang Mitra TerraNova" class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs">
          <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-bento border border-black/10">
              <span class="w-2 h-2 rounded-full bg-forest"></span>
              <span class="text-[11px] font-bold uppercase tracking-widest text-forest">Langkah Awal Mitra Bisnis</span>
            </div>
            <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold tracking-tight text-ink">
              Selamat datang di Ekosistem Mitra
              <span class="relative inline-block z-10">
                Terranova
                <span class="absolute left-0 right-0 bottom-0.5 h-2.5 bg-lime-accent -z-10 rounded-xs" aria-hidden="true"></span>
              </span>
            </h2>
            <p class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
              Sebelum dapat membuat kegiatan lingkungan dan menawarkan katalog reward kepada para volunteer, lengkapi profil bisnis serta ide kolaborasi Anda agar tim Admin dapat melakukan verifikasi.
            </p>
          </div>

          <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-4 rounded-2xl bg-bento/70 border border-black/6 flex items-start gap-3">
              <span class="w-7 h-7 rounded-lg bg-forest text-lime-accent text-xs font-extrabold flex items-center justify-center shrink-0">1</span>
              <div>
                <div class="text-xs sm:text-sm font-bold text-ink">Lengkapi Profil &amp; Ide</div>
                <p class="mt-0.5 text-xs text-muted">Isi identitas bisnis, lokasi mitra, serta gagasan program hijau.</p>
              </div>
            </div>

            <div class="p-4 rounded-2xl bg-bento/70 border border-black/6 flex items-start gap-3">
              <span class="w-7 h-7 rounded-lg bg-surface border border-black/10 text-forest text-xs font-extrabold flex items-center justify-center shrink-0">2</span>
              <div>
                <div class="text-xs sm:text-sm font-bold text-ink">Verifikasi oleh Admin</div>
                <p class="mt-0.5 text-xs text-muted">Tim TerraNova meninjau kelayakan dan kesesuaian misi lingkungan.</p>
              </div>
            </div>

            <div class="p-4 rounded-2xl bg-bento/70 border border-black/6 flex items-start gap-3">
              <span class="w-7 h-7 rounded-lg bg-surface border border-black/10 text-forest text-xs font-extrabold flex items-center justify-center shrink-0">3</span>
              <div>
                <div class="text-xs sm:text-sm font-bold text-ink">Akses Dasbor Penuh</div>
                <p class="mt-0.5 text-xs text-muted">Kelola kegiatan, verifikasi peserta, dan penukaran kode reward.</p>
              </div>
            </div>
          </div>
        </section>
      <?php endif; ?>

      <!-- Kartu Formulir Pengajuan Ide & Profil Mitra (dipakai ulang untuk State 1 & State 3) -->
      <?php
      // Nilai awal form: pakai old input jika baru gagal validasi, atau data sebelumnya jika rejected
      $formValues = !empty($oldValues) ? $oldValues : ($isRejected ? $appData : []);
      ?>
      <section aria-label="Formulir Pengajuan Mitra" class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs">
        <div class="pb-5 border-b border-black/6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div>
            <h3 class="text-lg sm:text-xl font-extrabold tracking-tight text-ink">
              <?= $isRejected ? 'Formulir Pengajuan Ulang Mitra' : 'Formulir Pengajuan Ide &amp; Profil Mitra' ?>
            </h3>
            <p class="mt-1 text-xs sm:text-sm text-muted">
              Kolom bertanda <span class="text-rose-600 font-bold">*</span> wajib diisi sesuai identitas resmi organisasi atau bisnis Anda.
            </p>
          </div>
        </div>

        <?php if (!empty($errors)): ?>
          <div class="mt-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3" role="alert">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
            </svg>
            <div class="text-xs text-rose-900">
              <p class="font-bold">Periksa kembali beberapa isian formulir berikut:</p>
              <p class="mt-0.5 text-rose-700">Pastikan seluruh kolom wajib telah diisi dengan format yang benar sebelum mengirim pengajuan.</p>
            </div>
          </div>
        <?php endif; ?>

        <form action="/dashboard/partner.php" method="POST" class="mt-6 space-y-6">
          <?= csrf_field() ?>

          <!-- Identitas & Deskripsi Ide Kolaborasi -->
          <div class="grid grid-cols-1 gap-5">
            <div>
              <label for="business_name" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                Nama Organisasi / Bisnis <span class="text-rose-600">*</span>
              </label>
              <input
                id="business_name"
                name="business_name"
                type="text"
                maxlength="150"
                required
                placeholder="Contoh: EcoMart Nusantara"
                value="<?= e((string) ($formValues['business_name'] ?? '')) ?>"
                class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['business_name']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
              <?php if (!empty($errors['business_name'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['business_name']) ?></p>
              <?php endif; ?>
            </div>

            <div>
              <label for="description" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                Deskripsi Bisnis &amp; Ide Program Hijau / Kolaborasi <span class="text-rose-600">*</span>
              </label>
              <textarea
                id="description"
                name="description"
                rows="4"
                required
                placeholder="Jelaskan profil singkat bisnis/komunitas Anda beserta rencana kegiatan lingkungan atau reward yang ingin dikolaborasikan di TerraNova..."
                class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['description']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all"><?= e((string) ($formValues['description'] ?? '')) ?></textarea>
              <?php if (!empty($errors['description'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['description']) ?></p>
              <?php else: ?>
                <p class="mt-1.5 text-[11px] text-muted">Sertakan gambaran bentuk kegiatan aksi lingkungan atau mekanisme penukaran reward di lokasi mitra.</p>
              <?php endif; ?>
            </div>
          </div>

          <!-- Alamat & Lokasi Mitra -->
          <div class="pt-4 border-t border-black/6 space-y-5">
            <div>
              <h4 class="text-sm font-extrabold text-ink">Alamat &amp; Lokasi Operasional Mitra</h4>
              <p class="text-xs text-muted mt-0.5">Digunakan sebagai acuan lokasi kegiatan maupun titik penukaran reward oleh volunteer.</p>
            </div>

            <div>
              <label for="address" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                Alamat Lengkap <span class="text-rose-600">*</span>
              </label>
              <input
                id="address"
                name="address"
                type="text"
                maxlength="255"
                required
                placeholder="Nama jalan, nomor bangunan, patokan, atau jam operasional"
                value="<?= e((string) ($formValues['address'] ?? '')) ?>"
                class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['address']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
              <?php if (!empty($errors['address'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['address']) ?></p>
              <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label for="village" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                  Kelurahan / Desa <span class="text-rose-600">*</span>
                </label>
                <input
                  id="village"
                  name="village"
                  type="text"
                  maxlength="100"
                  required
                  placeholder="Contoh: Babura"
                  value="<?= e((string) ($formValues['village'] ?? '')) ?>"
                  class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['village']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
                <?php if (!empty($errors['village'])): ?>
                  <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['village']) ?></p>
                <?php endif; ?>
              </div>

              <div>
                <label for="district" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                  Kecamatan <span class="text-rose-600">*</span>
                </label>
                <input
                  id="district"
                  name="district"
                  type="text"
                  maxlength="100"
                  required
                  placeholder="Contoh: Medan Baru"
                  value="<?= e((string) ($formValues['district'] ?? '')) ?>"
                  class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['district']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
                <?php if (!empty($errors['district'])): ?>
                  <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['district']) ?></p>
                <?php endif; ?>
              </div>

              <div>
                <label for="city" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                  Kota / Kabupaten <span class="text-rose-600">*</span>
                </label>
                <input
                  id="city"
                  name="city"
                  type="text"
                  maxlength="100"
                  required
                  placeholder="Contoh: Kota Medan"
                  value="<?= e((string) ($formValues['city'] ?? '')) ?>"
                  class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['city']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
                <?php if (!empty($errors['city'])): ?>
                  <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['city']) ?></p>
                <?php endif; ?>
              </div>

              <div>
                <label for="province" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                  Provinsi <span class="text-rose-600">*</span>
                </label>
                <input
                  id="province"
                  name="province"
                  type="text"
                  maxlength="100"
                  required
                  placeholder="Contoh: Sumatera Utara"
                  value="<?= e((string) ($formValues['province'] ?? '')) ?>"
                  class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['province']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
                <?php if (!empty($errors['province'])): ?>
                  <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['province']) ?></p>
                <?php endif; ?>
              </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div>
                <label for="postal_code" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                  Kode Pos <span class="text-xs font-normal text-muted">(Opsional)</span>
                </label>
                <input
                  id="postal_code"
                  name="postal_code"
                  type="text"
                  maxlength="10"
                  placeholder="Contoh: 20154"
                  value="<?= e((string) ($formValues['postal_code'] ?? '')) ?>"
                  class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['postal_code']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
                <?php if (!empty($errors['postal_code'])): ?>
                  <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['postal_code']) ?></p>
                <?php endif; ?>
              </div>

              <div>
                <label for="website_url" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                  Website Resmi <span class="text-xs font-normal text-muted">(Opsional)</span>
                </label>
                <input
                  id="website_url"
                  name="website_url"
                  type="url"
                  maxlength="255"
                  placeholder="https://bisnisanda.id"
                  value="<?= e((string) ($formValues['website_url'] ?? '')) ?>"
                  class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['website_url']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
                <?php if (!empty($errors['website_url'])): ?>
                  <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['website_url']) ?></p>
                <?php endif; ?>
              </div>

              <div>
                <label for="social_media_url" class="block text-xs sm:text-sm font-bold text-ink mb-2">
                  Media Sosial <span class="text-xs font-normal text-muted">(Opsional)</span>
                </label>
                <input
                  id="social_media_url"
                  name="social_media_url"
                  type="url"
                  maxlength="255"
                  placeholder="https://instagram.com/bisnisanda"
                  value="<?= e((string) ($formValues['social_media_url'] ?? '')) ?>"
                  class="w-full px-4 py-3 rounded-xl bg-canvas border <?= !empty($errors['social_media_url']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all" />
                <?php if (!empty($errors['social_media_url'])): ?>
                  <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['social_media_url']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Tombol Submit -->
          <div class="pt-5 border-t border-black/6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <p class="text-xs text-muted">
              Setelah dikirim, pengajuan akan masuk antrean verifikasi Admin TerraNova.
            </p>
            <button
              type="submit"
              class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-forest text-white text-sm font-semibold shadow-sm hover:bg-forest-hover transition-all cursor-pointer shrink-0">
              <span><?= $isRejected ? 'Kirim Ulang Pengajuan' : 'Kirim Pengajuan Mitra' ?></span>
              <svg class="w-4 h-4 text-lime-accent" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
              </svg>
            </button>
          </div>
        </form>
      </section>
    <?php endif; ?>
    <?php endif; ?>
  </div>

  <footer
    class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 border-t border-black/5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-muted">
    <span>© 2026 Terranova — Environmental Action Gamification Platform</span>
    <span>Zona Waktu Sistem ditampilkan sesuai Waktu Lokal Kegiatan</span>
  </footer>
</div>
<?php
require __DIR__ . '/../layouts/footer.php';
