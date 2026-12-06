<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';

$ov = is_array($volunteerOverview ?? null) ? $volunteerOverview : [
    'email'                  => '',
    'full_name'              => '',
    'display_name'           => 'Volunteer',
    'first_name'             => 'Volunteer',
    'initials'               => 'VL',
    'profile_photo'          => null,
    'account_type'           => 'personal',
    'is_email_verified'      => true,
    'is_profile_complete'    => false,
    'points_balance'         => 0,
    'total_earned_points'    => 0,
    'current_level_number'   => 1,
    'current_level_id'       => 1,
    'current_level_name'     => 'Seedling',
    'next_level_number'      => null,
    'next_level_name'        => null,
    'next_level_min_points'  => null,
    'level_progress_pct'     => 100,
    'points_to_next_level'   => 0,
    'levels'                 => [],
    'completed_missions'     => 0,
    'unlocked_badges'        => 0,
    'rejected_submissions'   => 0,
    'available_vouchers'     => 0,
];
$missions       = is_array($activeMissions ?? null) ? $activeMissions : [];
$badgeData      = is_array($badgeShowcase ?? null) ? $badgeShowcase : ['unlocked' => [], 'locked_targets' => []];
$badgesUnlocked = is_array($badgeData['unlocked'] ?? null) ? $badgeData['unlocked'] : [];
$badgesLocked   = is_array($badgeData['locked_targets'] ?? null) ? $badgeData['locked_targets'] : [];
$vouchers       = is_array($availableVouchers ?? null) ? $availableVouchers : [];
$txList         = is_array($recentPointsTransactions ?? null) ? $recentPointsTransactions : [];
$accountLabel   = ($ov['account_type'] ?? 'personal') === 'business' ? 'Akun Bisnis' : 'Akun Personal';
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
      aria-label="Menu Volunteer">
      <div
        class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Menu Utama
      </div>

      <a
        href="/dashboard/volunteer.php"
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
            d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
        </svg>
        <span>Jelajahi Kegiatan</span>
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
              d="M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316Z" />
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0ZM18.75 10.5h.008v.008h-.008V10.5Z" />
          </svg>
          <span>Bukti Partisipasi</span>
        </div>
        <?php if ((int) $ov['rejected_submissions'] > 0): ?>
          <span
            class="px-2 py-0.5 rounded-full bg-rose-100 text-rose-800 text-[10px] font-extrabold">
            <?= (int) $ov['rejected_submissions'] ?> Revisi
          </span>
        <?php endif; ?>
      </a>

      <div
        class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Apresiasi &amp; Gamifikasi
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
        <span>Katalog Reward</span>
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
              d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
          </svg>
          <span>Penukaran &amp; Kode Saya</span>
        </div>
        <span
          class="px-2 py-0.5 rounded-full bg-bento border border-black/6 text-forest text-[10px] font-bold">
          <?= (int) $ov['available_vouchers'] ?> Aktif
        </span>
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
            d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <span>Riwayat Poin</span>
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
            d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
        </svg>
        <span>Level &amp; Badge</span>
      </a>

      <div
        class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Pengaturan Akun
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
            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
        </svg>
        <span>Profil Saya</span>
      </a>
    </nav>
  </div>

  <div class="p-4 border-t border-black/6 bg-canvas/60">
    <div
      class="p-3 rounded-2xl bg-surface border border-black/6 shadow-2xs">
      <div class="flex items-center gap-3">
        <?php if (!empty($ov['profile_photo'])): ?>
          <img
            src="<?= e((string) $ov['profile_photo']) ?>"
            alt="<?= e((string) $ov['display_name']) ?>"
            class="w-10 h-10 rounded-full object-cover ring-2 ring-lime-accent shrink-0" />
        <?php else: ?>
          <div
            class="w-10 h-10 rounded-full bg-forest text-lime-accent flex items-center justify-center font-extrabold text-sm ring-2 ring-lime-accent shrink-0">
            <?= e((string) $ov['initials']) ?>
          </div>
        <?php endif; ?>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-ink truncate">
            <?= e((string) $ov['display_name']) ?>
          </div>
          <div class="text-[11px] font-medium text-muted truncate">
            <?= e($accountLabel) ?> • Level <?= (int) $ov['current_level_number'] ?>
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
            Dasbor Volunteer
          </h1>
          <p class="text-xs text-muted truncate">
            Selamat datang kembali,
            <strong class="font-semibold text-ink"><?= e((string) $ov['first_name']) ?>!</strong> Siap
            melanjutkan misi hijaumu hari ini?
          </p>
        </div>
      </div>

      <div class="flex items-center gap-3 shrink-0">
        <div
          class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-bento border border-black/8">
          <span class="w-2 h-2 rounded-full bg-forest"></span>
          <span class="text-xs font-bold text-forest tracking-wide">Volunteer</span>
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
              d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
          </svg>
          <span>Jelajahi Kegiatan</span>
        </a>
      </div>
    </div>
  </header>


  <div
    class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
    <section aria-label="Profil Player dan Dompet EcoPoints">
      <div
        class="relative rounded-3xl bg-showcase text-white p-6 sm:p-8 lg:p-9 overflow-hidden shadow-xl border border-white/10">
        <div
          class="absolute inset-0 dark-grid-bg pointer-events-none"
          aria-hidden="true"></div>

        <div
          class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <div class="lg:col-span-7 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
              <div class="relative self-start sm:self-center shrink-0">
                <div
                  class="w-20 h-20 sm:w-22 sm:h-22 rounded-full p-1 bg-linear-to-tr from-lime-accent via-lime-accent to-emerald-400 shadow-lg">
                  <?php if (!empty($ov['profile_photo'])): ?>
                    <img
                      src="<?= e((string) $ov['profile_photo']) ?>"
                      alt="<?= e((string) $ov['display_name']) ?>"
                      class="w-full h-full rounded-full object-cover border-2 border-showcase" />
                  <?php else: ?>
                    <div class="w-full h-full rounded-full bg-forest text-lime-accent flex items-center justify-center font-extrabold text-2xl border-2 border-showcase">
                      <?= e((string) $ov['initials']) ?>
                    </div>
                  <?php endif; ?>
                </div>
                <span
                  class="absolute -bottom-2 left-1/2 -translate-x-1/2 px-2.5 py-0.5 rounded-full bg-lime-accent text-ink text-[11px] font-extrabold tracking-wide shadow-sm whitespace-nowrap">
                  LEVEL <?= (int) $ov['current_level_number'] ?>
                </span>
              </div>

              <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                  <span
                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-bold text-lime-accent">
                    <svg
                      class="w-3.5 h-3.5 text-lime-accent shrink-0"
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
                    <span>
                      <?= $ov['is_email_verified'] ? 'Email Terverifikasi' : 'Menunggu Verifikasi' ?>
                      •
                      <?= $ov['is_profile_complete'] ? 'Profil Lengkap' : 'Profil Belum Lengkap' ?>
                    </span>
                  </span>
                </div>

                <h2
                  class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                  <?= e((string) $ov['display_name']) ?>
                </h2>

                <div class="flex flex-wrap items-center gap-2">
                  <span
                    class="text-sm sm:text-base font-bold text-white/90">
                    Level <?= (int) $ov['current_level_number'] ?> — <?= e((string) $ov['current_level_name']) ?>
                  </span>
                  <span
                    class="px-2 py-0.5 rounded-md bg-lime-accent/20 border border-lime-accent/40 text-lime-accent text-[10px] font-extrabold uppercase tracking-wider">
                    Permanen
                  </span>
                </div>
              </div>
            </div>

            <div
              class="p-4 sm:p-5 rounded-2xl bg-white/6 border border-white/12 backdrop-blur-xs">
              <div
                class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                <div class="flex items-center gap-2">
                  <span
                    class="text-xs font-extrabold uppercase tracking-wider text-lime-accent">
                    Total Akumulasi Poin Earn
                  </span>
                </div>
                <div class="text-xs sm:text-sm font-extrabold text-white">
                  <?php if ($ov['next_level_min_points'] !== null): ?>
                    <?= e(number_format((int) $ov['total_earned_points'], 0, ',', '.')) ?> / <?= e(number_format((int) $ov['next_level_min_points'], 0, ',', '.')) ?> Poin Earn
                    <span class="text-lime-accent ml-1">(<?= (int) $ov['level_progress_pct'] ?>%)</span>
                  <?php else: ?>
                    <?= e(number_format((int) $ov['total_earned_points'], 0, ',', '.')) ?> Poin Earn
                    <span class="text-lime-accent ml-1">(Level Maksimum)</span>
                  <?php endif; ?>
                </div>
              </div>

              <div
                class="w-full h-3.5 rounded-full bg-charcoal/80 p-0.5 overflow-hidden border border-white/10">
                <div
                  class="h-full rounded-full bg-lime-accent transition-all duration-500"
                  style="width: <?= (int) $ov['level_progress_pct'] ?>%"
                  role="progressbar"
                  aria-valuenow="<?= (int) $ov['total_earned_points'] ?>"
                  aria-valuemin="0"
                  aria-valuemax="<?= (int) ($ov['next_level_min_points'] ?? max(1, (int) $ov['total_earned_points'])) ?>"></div>
              </div>

              <div
                class="mt-3 flex items-center justify-between gap-2 text-xs text-white/80">
                <span class="inline-flex items-center gap-1.5 font-medium">
                  <svg
                    class="w-4 h-4 text-lime-accent shrink-0"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                  </svg>
                  <?php if ($ov['next_level_name'] !== null): ?>
                    <span>Kumpulkan
                      <strong class="font-bold text-lime-accent"><?= e(number_format((int) $ov['points_to_next_level'], 0, ',', '.')) ?> Poin Earn</strong>
                      lagi untuk membuka
                      <strong class="font-bold text-white">Level <?= (int) $ov['next_level_number'] ?>: <?= e((string) $ov['next_level_name']) ?></strong></span>
                  <?php else: ?>
                    <span>Kamu telah mencapai level tertinggi yang tersedia saat ini. Terus lanjutkan aksi hijaumu!</span>
                  <?php endif; ?>
                </span>
              </div>
            </div>
          </div>

          <div class="lg:col-span-5">
            <div
              class="rounded-2xl bg-white/8 border border-white/15 p-5 sm:p-6 backdrop-blur-xs flex flex-col justify-between space-y-5">
              <div class="flex items-start justify-between gap-4">
                <div>
                  <span
                    class="text-xs font-bold uppercase tracking-wider text-white/70 block">
                    Saldo Poin Bisa Ditukar
                  </span>
                  <div class="mt-1.5 flex items-baseline gap-2">
                    <span
                      class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight"><?= e(number_format((int) $ov['points_balance'], 0, ',', '.')) ?></span>
                    <span
                      class="text-sm font-extrabold text-lime-accent uppercase">Poin</span>
                  </div>
                </div>

                <div
                  class="w-12 h-12 rounded-2xl bg-lime-accent text-ink flex items-center justify-center shrink-0 shadow-md">
                  <svg
                    class="w-6 h-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                  </svg>
                </div>
              </div>

              <div
                class="grid grid-cols-2 gap-3 pt-4 border-t border-white/10">
                <div
                  class="px-3.5 py-2.5 rounded-xl bg-white/6 border border-white/10 flex items-center gap-2.5">
                  <svg
                    class="w-4.5 h-4.5 text-lime-accent shrink-0"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                  </svg>
                  <span class="text-xs font-bold text-white"><?= (int) $ov['completed_missions'] ?> Misi Selesai</span>
                </div>

                <div
                  class="px-3.5 py-2.5 rounded-xl bg-white/6 border border-white/10 flex items-center gap-2.5">
                  <svg
                    class="w-4.5 h-4.5 text-lime-accent shrink-0"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                  </svg>
                  <span class="text-xs font-bold text-white"><?= (int) $ov['unlocked_badges'] ?> Badge Terbuka</span>
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <a
                  href="#"
                  class="py-3 px-4 rounded-xl bg-lime-accent hover:bg-lime-hover text-ink text-xs sm:text-sm font-extrabold text-center shadow-sm transition-all flex items-center justify-center gap-1.5">
                  <svg
                    class="w-4 h-4 shrink-0"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2.2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                  </svg>
                  <span>Tukar Reward</span>
                </a>

                <a
                  href="#"
                  class="py-3 px-4 rounded-xl bg-white/10 hover:bg-white/15 text-white border border-white/20 text-xs sm:text-sm font-semibold text-center transition-all flex items-center justify-center gap-1.5">
                  <span>Cari Misi Baru</span>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section aria-label="Jalur Tingkatan Level Permanen">
      <div
        class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs">
        <div
          class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-6 border-b border-gray-100">
          <div>
            <h2
              class="text-lg sm:text-xl font-extrabold text-ink tracking-tight">
              Jalur Tingkatan Level (Permanen)
            </h2>
            <p class="text-xs sm:text-sm text-muted mt-0.5">
              Level dihitung dari total poin Earn dan tidak akan turun saat
              poin ditukar reward.
            </p>
          </div>
          <span
            class="self-start sm:self-auto inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-bento border border-black/6 text-xs font-bold text-forest shrink-0">
            <span>Akumulasi Saat Ini: <?= e(number_format((int) $ov['total_earned_points'], 0, ',', '.')) ?> Poin Earn</span>
          </span>
        </div>

        <div class="mt-6 overflow-x-auto pb-2 -mx-2 px-2">
          <?php
          $levelList   = is_array($ov['levels'] ?? null) ? $ov['levels'] : [];
          $earnedTotal = (int) $ov['total_earned_points'];
          $curLvlId    = (int) $ov['current_level_id'];
          $curLvlIdx   = (int) $ov['current_level_number'] - 1;
          ?>
          <?php if (empty($levelList)): ?>
            <div class="p-6 rounded-2xl bg-canvas border border-black/6 text-center text-xs text-muted">
              Konfigurasi tingkatan level belum tersedia.
            </div>
          <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 relative">
              <?php foreach ($levelList as $idx => $lvl): ?>
                <?php
                $lvlNumber = $idx + 1;
                $lvlMin    = (int) ($lvl['min_total_points'] ?? 0);
                $isCurrent = (int) ($lvl['id'] ?? 0) === $curLvlId;
                $isPassed  = !$isCurrent && $idx < $curLvlIdx;
                $isNext    = !$isCurrent && $idx === ($curLvlIdx + 1);
                $lvlPct    = $lvlMin > 0 ? (int) min(100, max(0, round(($earnedTotal / $lvlMin) * 100))) : 100;
                ?>
                <?php if ($isCurrent): ?>
                  <div class="rounded-2xl p-4 bg-forest text-white border-2 border-lime-accent shadow-md flex flex-col justify-between relative">
                    <div>
                      <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-lime-accent">Level <?= $lvlNumber ?></span>
                        <span class="px-2 py-0.5 rounded-full bg-lime-accent text-ink text-[10px] font-extrabold uppercase">Saat Ini</span>
                      </div>
                      <div class="text-sm font-extrabold text-white"><?= e((string) ($lvl['name'] ?? '-')) ?></div>
                      <div class="text-xs font-medium text-white/75 mt-0.5">Min. <?= e(number_format($lvlMin, 0, ',', '.')) ?> Poin</div>
                    </div>
                    <div class="mt-4 pt-2.5 border-t border-white/15 flex items-center justify-between text-[11px] font-bold text-lime-accent">
                      <span>Level Aktif</span>
                      <span>Permanen</span>
                    </div>
                  </div>
                <?php elseif ($isPassed): ?>
                  <div class="rounded-2xl p-4 bg-bento/70 border border-forest/20 flex flex-col justify-between">
                    <div>
                      <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-forest">Level <?= $lvlNumber ?></span>
                        <span class="w-6 h-6 rounded-full bg-forest text-lime-accent flex items-center justify-center shadow-2xs">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                          </svg>
                        </span>
                      </div>
                      <div class="text-sm font-extrabold text-ink"><?= e((string) ($lvl['name'] ?? '-')) ?></div>
                      <div class="text-xs font-semibold text-muted mt-0.5">Min. <?= e(number_format($lvlMin, 0, ',', '.')) ?> Poin</div>
                    </div>
                    <div class="mt-4 pt-2.5 border-t border-black/6 flex items-center justify-between text-[11px] font-bold text-forest">
                      <span>Tercapai</span>
                      <span>100%</span>
                    </div>
                  </div>
                <?php elseif ($isNext): ?>
                  <div class="rounded-2xl p-4 bg-canvas border-2 border-dashed border-forest/35 flex flex-col justify-between">
                    <div>
                      <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-forest">Level <?= $lvlNumber ?></span>
                        <span class="w-6 h-6 rounded-full bg-bento text-forest flex items-center justify-center">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                          </svg>
                        </span>
                      </div>
                      <div class="text-sm font-extrabold text-ink"><?= e((string) ($lvl['name'] ?? '-')) ?></div>
                      <div class="text-xs font-semibold text-muted mt-0.5">Min. <?= e(number_format($lvlMin, 0, ',', '.')) ?> Poin</div>
                    </div>
                    <div class="mt-4">
                      <div class="flex items-center justify-between text-[10px] font-bold text-forest mb-1">
                        <span>Target Berikutnya</span>
                        <span><?= (int) $ov['level_progress_pct'] ?>%</span>
                      </div>
                      <div class="w-full h-1.5 rounded-full bg-sage-bar overflow-hidden">
                        <div class="h-full bg-forest rounded-full" style="width: <?= (int) $ov['level_progress_pct'] ?>%"></div>
                      </div>
                    </div>
                  </div>
                <?php else: ?>
                  <div class="rounded-2xl p-4 bg-canvas/70 border border-black/6 opacity-75 flex flex-col justify-between">
                    <div>
                      <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Level <?= $lvlNumber ?></span>
                        <span class="w-6 h-6 rounded-full bg-sage-bar/70 text-muted flex items-center justify-center">
                          <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                          </svg>
                        </span>
                      </div>
                      <div class="text-sm font-extrabold text-ink"><?= e((string) ($lvl['name'] ?? '-')) ?></div>
                      <div class="text-xs font-medium text-muted mt-0.5">Min. <?= e(number_format($lvlMin, 0, ',', '.')) ?> Poin</div>
                    </div>
                    <div class="mt-4 pt-2.5 border-t border-black/5 flex items-center justify-between text-[11px] font-semibold text-muted">
                      <span>Terkunci</span>
                      <span><?= $lvlPct ?>%</span>
                    </div>
                  </div>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section
      aria-label="Misi Lingkungan Aktif dan Etalase Badge"
      class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div
        class="lg:col-span-7 bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
              <div
                class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-forest mb-1">
                <svg
                  class="w-3.5 h-3.5 text-forest"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="2.2"
                  stroke="currentColor"
                  aria-hidden="true">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M15.362 5.214A8.252 8.252 0 0 1 12 21 8.25 8.25 0 0 1 6.038 7.047 8.287 8.287 0 0 0 9 9.601a8.983 8.983 0 0 1 3.361-6.867 8.21 8.21 0 0 0 3 2.48Z" />
                </svg>
                <span>Log Misi Lapangan</span>
              </div>
              <h2
                class="text-lg sm:text-xl font-extrabold text-ink tracking-tight">
                Misi Lingkungan Aktif
              </h2>
            </div>
            <a
              href="#"
              class="text-xs sm:text-sm font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Lihat Semua Misi
            </a>
          </div>

          <div class="mt-5 space-y-4">
            <?php if (empty($missions)): ?>
              <div class="p-8 rounded-2xl bg-canvas border border-black/5 text-center">
                <p class="text-sm font-bold text-ink">Belum ada misi lingkungan aktif</p>
                <p class="mt-1 text-xs text-muted">
                  Daftar pada kegiatan lingkungan yang tersedia untuk mulai mengumpulkan poin dan badge.
                </p>
              </div>
            <?php else: ?>
              <?php foreach ($missions as $mission): ?>
                <?php
                $regStatus = (string) ($mission['registration_status'] ?? 'Registered');
                $subStatus = $mission['submission_status'] !== null ? (string) $mission['submission_status'] : null;
                $attempt   = $mission['attempt_number'] !== null ? (int) $mission['attempt_number'] : 0;
                $catLabel  = trim((string) ($mission['category_names'] ?? '')) !== '' ? (string) $mission['category_names'] : 'Aksi Lingkungan';
                $pts       = (int) ($mission['points'] ?? 0);

                $isRejectedProof = $regStatus === 'Registered' && $subStatus === 'Rejected';
                $isPendingProof  = $regStatus === 'Registered' && $subStatus === 'Pending';
                $isCompleted     = $regStatus === 'Completed';

                $cardCls = $isRejectedProof
                    ? 'bg-rose-50/40 border-2 border-rose-200/90'
                    : ($isCompleted ? 'bg-bento/55 border border-black/5' : 'bg-canvas border border-black/6 hover:border-forest/30');
                ?>
                <div class="rounded-2xl p-5 <?= $cardCls ?> transition-all">
                  <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="px-2.5 py-0.5 rounded-md bg-surface border border-black/8 text-[10px] font-extrabold text-forest uppercase tracking-wide">
                        <?= e($catLabel) ?>
                      </span>
                      <span class="text-xs font-medium text-muted">
                        <?= e((string) ($mission['start_at_formatted'] ?? '-')) ?>
                      </span>
                    </div>

                    <?php if ($isCompleted): ?>
                      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-lime-accent/65 text-forest text-xs font-extrabold">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
                          <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Misi Selesai • +<?= e(number_format($pts, 0, ',', '.')) ?> Poin Diterima</span>
                      </span>
                    <?php else: ?>
                      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full <?= $isRejectedProof ? 'bg-lime-accent text-ink shadow-2xs' : 'bg-bento border border-black/8 text-forest' ?> text-xs font-extrabold">
                        +<?= e(number_format($pts, 0, ',', '.')) ?> Poin
                      </span>
                    <?php endif; ?>
                  </div>

                  <h3 class="text-base font-extrabold text-ink">
                    <?= e((string) ($mission['title'] ?? '-')) ?>
                  </h3>

                  <?php if ($isRejectedProof): ?>
                    <div class="mt-3 p-3 rounded-xl bg-surface border border-rose-200 flex items-start gap-2.5">
                      <svg class="w-4.5 h-4.5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                      </svg>
                      <div class="text-xs leading-snug">
                        <span class="font-extrabold text-rose-800">Bukti Ditolak (Percobaan <?= $attempt ?>/3 • Rejected)</span>
                        <p class="text-rose-700 mt-0.5">
                          <strong class="font-semibold">Alasan:</strong>
                          <?= e((string) ($mission['rejection_reason'] ?? 'Silakan unggah ulang dokumentasi kehadiranmu.')) ?>
                        </p>
                      </div>
                    </div>
                  <?php elseif ($isPendingProof): ?>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100/90 text-amber-900 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                        <span>Menunggu Verifikasi (Percobaan <?= $attempt ?>/3 • Pending)</span>
                      </span>
                    </div>
                  <?php endif; ?>

                  <div class="mt-4 pt-3 border-t <?= $isRejectedProof ? 'border-rose-200/60' : 'border-black/5' ?> flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                      <div class="flex items-center gap-1" aria-hidden="true">
                        <?php for ($dot = 1; $dot <= 3; $dot++): ?>
                          <?php
                          $dotColor = 'bg-sage-bar';
                          if ($dot <= $attempt) {
                              if ($isCompleted && $dot === $attempt) {
                                  $dotColor = 'bg-forest';
                              } elseif ($isPendingProof && $dot === $attempt) {
                                  $dotColor = 'bg-amber-500';
                              } else {
                                  $dotColor = 'bg-rose-600';
                              }
                          }
                          ?>
                          <span class="w-2.5 h-2.5 rounded-full <?= $dotColor ?>"></span>
                        <?php endfor; ?>
                      </div>
                      <span class="text-xs font-bold <?= $isRejectedProof ? 'text-ink' : 'text-muted' ?>">
                        <?= $isCompleted ? "Disetujui pada Percobaan {$attempt}/3" : "Percobaan Bukti {$attempt}/3" ?>
                      </span>
                    </div>
                    <span class="text-xs font-bold text-forest">
                      Status: <?= e($regStatus) ?>
                    </span>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div
        class="lg:col-span-5 bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
              <div
                class="inline-flex items-center gap-1.5 text-[11px] font-extrabold uppercase tracking-wider text-forest mb-1">
                <svg
                  class="w-3.5 h-3.5 text-forest"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="2.2"
                  stroke="currentColor"
                  aria-hidden="true">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
                <span>Koleksi Pencapaian</span>
              </div>
              <h2
                class="text-lg sm:text-xl font-extrabold text-ink tracking-tight">
                Etalase Badge (<?= (int) $ov['unlocked_badges'] ?> Terbuka)
              </h2>
            </div>
            <a
              href="#"
              class="text-xs sm:text-sm font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Semua Badge
            </a>
          </div>

          <?php if (empty($badgesUnlocked)): ?>
            <div class="mt-5 p-6 rounded-2xl bg-canvas border border-black/5 text-center">
              <p class="text-xs sm:text-sm font-bold text-ink">Belum ada badge yang terbuka</p>
              <p class="mt-1 text-xs text-muted">
                Selesaikan misi lingkungan pertamamu untuk membuka koleksi badge pencapaian.
              </p>
            </div>
          <?php else: ?>
            <div class="mt-5 grid grid-cols-2 gap-3">
              <?php foreach ($badgesUnlocked as $badge): ?>
                <div
                  class="p-3.5 rounded-2xl bg-bento/75 border border-forest/15 flex flex-col items-center text-center group hover:border-forest transition-colors">
                  <div
                    class="w-12 h-12 rounded-2xl bg-forest text-lime-accent flex items-center justify-center shadow-xs mb-2.5 group-hover:scale-105 transition-transform">
                    <svg
                      class="w-6 h-6"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="2"
                      stroke="currentColor"
                      aria-hidden="true">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                  </div>
                  <div class="text-xs font-extrabold text-ink">
                    <?= e((string) ($badge['name'] ?? '-')) ?>
                  </div>
                  <div class="text-[11px] font-medium text-muted mt-0.5">
                    <?= e((string) ($badge['category_name'] ?? 'Badge')) ?>
                  </div>
                  <span
                    class="mt-2 px-2 py-0.5 rounded-md bg-surface text-[10px] font-bold text-forest border border-black/5">
                    <?= e((string) ($badge['awarded_at_formatted'] ?? '-')) ?>
                  </span>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <div class="mt-6 pt-5 border-t border-gray-100">
            <div class="flex items-center justify-between mb-3.5">
              <h3
                class="text-xs font-extrabold uppercase tracking-wider text-muted">
                Target Badge Terdekat
              </h3>
              <span class="text-[11px] font-semibold text-forest"><?= count($badgesLocked) ?> Terkunci</span>
            </div>

            <?php if (empty($badgesLocked)): ?>
              <div class="p-4 rounded-2xl bg-canvas border border-black/6 text-center text-xs text-muted">
                Belum ada target badge terkunci yang tersedia saat ini.
              </div>
            <?php else: ?>
              <div class="space-y-3">
                <?php foreach ($badgesLocked as $target): ?>
                  <div
                    class="p-3.5 rounded-2xl bg-canvas border border-black/6">
                    <div class="flex items-center justify-between gap-2 mb-2">
                      <div class="flex items-center gap-2.5 min-w-0">
                        <div
                          class="w-8 h-8 rounded-xl bg-sage-bar/70 text-muted flex items-center justify-center shrink-0">
                          <svg
                            class="w-4 h-4"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor"
                            aria-hidden="true">
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                          </svg>
                        </div>
                        <div class="min-w-0">
                          <div class="text-xs font-extrabold text-ink truncate">
                            <?= e((string) ($target['name'] ?? '-')) ?>
                          </div>
                          <div
                            class="text-[10px] font-mono text-muted truncate">
                            Kriteria: <?= e((string) ($target['criteria_type'] ?? '-')) ?>
                          </div>
                        </div>
                      </div>
                      <span class="text-xs font-extrabold text-forest shrink-0">
                        <?= e(number_format((int) ($target['current'] ?? 0), 0, ',', '.')) ?> / <?= e(number_format((int) ($target['threshold'] ?? 0), 0, ',', '.')) ?> (<?= (int) ($target['progress_pct'] ?? 0) ?>%)
                      </span>
                    </div>

                    <div
                      class="w-full h-2 rounded-full bg-sage-bar overflow-hidden">
                      <div
                        class="h-full bg-forest rounded-full"
                        style="width: <?= (int) ($target['progress_pct'] ?? 0) ?>%"></div>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <section
      aria-label="Dompet Kode Reward dan Log Aktivitas Poin"
      class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div
        class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
              <h2 class="text-lg font-extrabold text-ink tracking-tight">
                Dompet Kode Reward Aktif
              </h2>
              <p class="text-xs text-muted mt-0.5">
                Tiket kode penukaran berstatus Available untuk ditunjukkan
                ke mitra
              </p>
            </div>
            <a
              href="#"
              class="text-xs font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Semua Kode
            </a>
          </div>

          <div class="mt-5 space-y-4">
            <?php if (empty($vouchers)): ?>
              <div class="p-8 rounded-2xl bg-canvas border border-black/5 text-center">
                <p class="text-sm font-bold text-ink">Belum ada kode reward aktif</p>
                <p class="mt-1 text-xs text-muted">
                  Tukarkan poinmu di Katalog Reward untuk mendapatkan kode voucher atau hadiah ramah lingkungan.
                </p>
              </div>
            <?php else: ?>
              <?php foreach ($vouchers as $voucher): ?>
                <?php $vCode = (string) ($voucher['code'] ?? '-'); ?>
                <div
                  class="relative rounded-2xl bg-canvas border border-black/8 overflow-hidden">
                  <div
                    class="inset-y-0 left-0 w-1.5 bg-forest absolute"
                    aria-hidden="true"></div>

                  <div class="p-4 pl-5">
                    <div class="flex items-start justify-between gap-2">
                      <div class="flex items-center gap-3">
                        <div
                          class="w-10 h-10 rounded-xl bg-forest text-lime-accent flex items-center justify-center shrink-0">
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
                        <div>
                          <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-extrabold text-ink"><?= e((string) ($voucher['reward_name_snapshot'] ?? '-')) ?></span>
                            <span
                              class="px-2 py-0.5 rounded-md bg-bento border border-black/6 text-[10px] font-bold text-forest">
                              <?= e((string) ($voucher['reward_type_snapshot'] ?? '-')) ?>
                            </span>
                          </div>
                          <div class="text-xs text-muted mt-0.5">
                            <?= e((string) ($voucher['fulfillment_method_snapshot'] ?? '-')) ?>
                          </div>
                        </div>
                      </div>

                      <span
                        class="px-2.5 py-0.5 rounded-full bg-forest text-white text-[10px] font-bold shrink-0">
                        <?= e((string) ($voucher['status'] ?? 'Available')) ?>
                      </span>
                    </div>

                    <div
                      class="my-3.5 border-t border-dashed border-black/15"></div>

                    <div
                      class="flex flex-wrap items-center justify-between gap-2">
                      <div
                        class="inline-flex items-center gap-1.5 bg-surface px-3 py-1.5 rounded-xl border border-black/8 shadow-2xs">
                        <span class="text-[11px] text-muted">Kode:</span>
                        <span
                          class="font-mono text-xs font-extrabold text-ink tracking-tight"><?= e($vCode) ?></span>
                        <button
                          type="button"
                          data-copy="<?= e($vCode) ?>"
                          aria-label="Salin Kode <?= e($vCode) ?>"
                          class="copy-code-btn ml-1 p-1 rounded-md text-muted hover:text-forest hover:bg-bento transition-colors cursor-pointer">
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
                              d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" />
                          </svg>
                        </button>
                      </div>
                      <span class="text-[11px] font-medium text-muted">Berlaku s/d <?= e((string) ($voucher['expires_at_formatted'] ?? '-')) ?></span>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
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
                Log Aktivitas Poin Terbaru
              </h2>
              <p class="text-xs text-muted mt-0.5">
                Catatan mutasi perolehan, penukaran, dan pengembalian poin
              </p>
            </div>
            <a
              href="#"
              class="text-xs font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Riwayat Lengkap
            </a>
          </div>

          <div class="mt-5 space-y-3.5">
            <?php if (empty($txList)): ?>
              <div class="p-8 rounded-2xl bg-canvas border border-black/5 text-center">
                <p class="text-sm font-bold text-ink">Belum ada aktivitas poin</p>
                <p class="mt-1 text-xs text-muted">
                  Mutasi perolehan poin dari misi maupun penukaran reward akan tercatat di sini.
                </p>
              </div>
            <?php else: ?>
              <?php foreach ($txList as $tx): ?>
                <?php
                $txType   = (string) ($tx['type'] ?? 'Earn');
                $txAmount = (int) ($tx['amount'] ?? 0);
                $txMeta   = match ($txType) {
                    'Redeem' => [
                        'icon_bg'    => 'bg-amber-100 text-amber-900',
                        'badge_bg'   => 'bg-amber-100 text-amber-900',
                        'amount_cls' => 'text-amber-800',
                        'icon_path'  => 'M19.5 4.5l-15 15m0 0h11.25m-11.25 0V8.25',
                    ],
                    'Refund' => [
                        'icon_bg'    => 'bg-sky-100 text-sky-800',
                        'badge_bg'   => 'bg-sky-100 text-sky-900',
                        'amount_cls' => 'text-sky-800',
                        'icon_path'  => 'M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3',
                    ],
                    'Adjustment' => [
                        'icon_bg'    => 'bg-purple-100 text-purple-800',
                        'badge_bg'   => 'bg-purple-100 text-purple-900',
                        'amount_cls' => 'text-purple-800',
                        'icon_path'  => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75',
                    ],
                    default => [
                        'icon_bg'    => 'bg-emerald-100 text-emerald-800',
                        'badge_bg'   => 'bg-emerald-100/90 text-emerald-900',
                        'amount_cls' => 'text-forest',
                        'icon_path'  => 'M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25',
                    ],
                };
                $prefix = $txAmount > 0 ? '+' : '';
                ?>
                <div
                  class="p-4 rounded-2xl bg-canvas border border-black/5 flex items-center justify-between gap-3">
                  <div class="flex items-start gap-3 min-w-0">
                    <div
                      class="w-10 h-10 rounded-xl <?= $txMeta['icon_bg'] ?> flex items-center justify-center shrink-0 mt-0.5">
                      <svg
                        class="w-5 h-5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2.2"
                        stroke="currentColor"
                        aria-hidden="true">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="<?= $txMeta['icon_path'] ?>" />
                      </svg>
                    </div>
                    <div class="min-w-0">
                      <div class="flex items-center gap-2">
                        <span
                          class="px-2 py-0.5 rounded-md <?= $txMeta['badge_bg'] ?> text-[10px] font-extrabold uppercase">
                          <?= e($txType) ?>
                        </span>
                        <span
                          class="text-xs sm:text-sm font-bold text-ink truncate">
                          <?= e((string) ($tx['description'] ?? '-')) ?>
                        </span>
                      </div>
                      <div class="text-xs text-muted mt-1">
                        Saldo:
                        <strong class="font-semibold text-ink"><?= e(number_format((int) ($tx['balance_after'] ?? 0), 0, ',', '.')) ?> Poin</strong>
                        • <?= e((string) ($tx['created_at_formatted'] ?? '-')) ?>
                      </div>
                    </div>
                  </div>

                  <div class="text-right shrink-0">
                    <span class="text-sm font-extrabold <?= $txMeta['amount_cls'] ?>">
                      <?= e($prefix . number_format($txAmount, 0, ',', '.')) ?> Poin
                    </span>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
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
