<?php

declare(strict_types=1);

// Halaman utama dasbor Admin: ringkasan metrik ekosistem, antrean tinjauan, dan pintasan operasional.

$counts = is_array($partnerCounts ?? null) ? $partnerCounts : [
    'pending'  => 0,
    'approved' => 0,
    'rejected' => 0,
    'total'    => 0,
];
$flashErr = is_string($flashError ?? null) ? $flashError : null;

$kpi = is_array($kpiSummary ?? null) ? $kpiSummary : [
    'total_users'                  => 0,
    'volunteer_count'              => 0,
    'partner_count'                => 0,
    'admin_count'                  => 0,
    'total_points_balance'         => 0,
    'pending_events'               => 0,
    'published_events'             => 0,
    'total_events'                 => 0,
    'pending_rewards'              => 0,
    'active_rewards'               => 0,
    'pending_official_submissions' => 0,
];

$totalPendingQueue = (int) $counts['pending']
    + (int) $kpi['pending_events']
    + (int) $kpi['pending_rewards']
    + (int) ($kpi['pending_official_submissions'] ?? 0);

$activeMenu       = 'dashboard';
$topbarTitle      = 'Dasbor Admin';
$topbarSubtitle   = 'Pengawasan ekosistem, moderasi kegiatan dan reward, serta manajemen gamifikasi Terranova.';
$topbarActionHtml = '<a href="/dashboard/admin-event-form.php" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all">'
    . '<span>+ Buat Kegiatan Resmi</span></a>'
    . '<a href="/dashboard/admin-reward-form.php" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white text-ink text-xs sm:text-sm font-semibold border border-slate-200 shadow-2xs hover:bg-bento transition-all">'
    . '<span>+ Buat Reward Resmi</span></a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <?php if ($flashErr !== null): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3" role="alert">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <p class="text-xs sm:text-sm font-medium text-rose-900"><?= e($flashErr) ?></p>
      </div>
    <?php endif; ?>
    <?php if (!empty($flashSuccess)): ?>
      <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-medium text-emerald-900" role="status">
        <?= e((string) $flashSuccess) ?>
      </div>
    <?php endif; ?>
    <section
      aria-label="Ringkasan Metrik Ekosistem"
      class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
      <!-- Bagian Kartu Ringkasan KPI -->
      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Total Pengguna Aktif</span>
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
                d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            <?= e(number_format((int) $kpi['total_users'], 0, ',', '.')) ?> Akun
          </div>
          <p class="mt-1 text-xs text-muted">
            <?= e(number_format((int) $kpi['volunteer_count'], 0, ',', '.')) ?> Volunteer • <?= e(number_format((int) $kpi['partner_count'], 0, ',', '.')) ?> Mitra Terverifikasi • <?= e(number_format((int) ($kpi['admin_count'] ?? 0), 0, ',', '.')) ?> Admin
          </p>
        </div>
      </div>

      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Antrean Peninjauan</span>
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
            <?= e(number_format($totalPendingQueue, 0, ',', '.')) ?> Pengajuan
          </div>
          <p class="mt-1 text-xs text-muted">
            <?= (int) $counts['pending'] ?> Mitra, <?= (int) $kpi['pending_events'] ?> Kegiatan, <?= (int) $kpi['pending_rewards'] ?> Reward, <?= (int) ($kpi['pending_official_submissions'] ?? 0) ?> Bukti
          </p>
        </div>
      </div>

      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Kegiatan Terbit</span>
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
                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            <?= e(number_format((int) $kpi['published_events'], 0, ',', '.')) ?> Kegiatan
          </div>
          <p class="mt-1 text-xs text-muted">
            <?= e(number_format((int) $kpi['total_events'], 0, ',', '.')) ?> total kegiatan terdaftar
          </p>
        </div>
      </div>

      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Sirkulasi Poin Ekosistem</span>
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
                d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            <?= e(number_format((int) $kpi['total_points_balance'], 0, ',', '.')) ?> Poin
          </div>
          <p class="mt-1 text-xs text-muted">
            Total saldo poin beredar pengguna
          </p>
        </div>
      </div>
    </section>

    <!-- Bagian Pintasan Cepat Modul Admin -->
    <section
      aria-label="Pintasan Modul Operasional"
      class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
      <a
        href="/dashboard/admin-partner-applications.php"
        class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-forest/30 transition-colors flex items-center justify-between gap-3">
        <div>
          <div class="text-xs font-bold text-ink">Pengajuan Partner</div>
          <div class="text-[11px] text-muted mt-0.5"><?= (int) ($counts['pending'] ?? 0) ?> menunggu verifikasi</div>
        </div>
        <span class="text-xs font-bold text-forest">&rarr;</span>
      </a>
      <a
        href="/dashboard/admin-events.php"
        class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-forest/30 transition-colors flex items-center justify-between gap-3">
        <div>
          <div class="text-xs font-bold text-ink">Manajemen Kegiatan</div>
          <div class="text-[11px] text-muted mt-0.5"><?= (int) $kpi['pending_events'] ?> menunggu moderasi</div>
        </div>
        <span class="text-xs font-bold text-forest">&rarr;</span>
      </a>

      <a
        href="/dashboard/admin-attendance.php"
        class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-forest/30 transition-colors flex items-center justify-between gap-3">
        <div>
          <div class="text-xs font-bold text-ink">Verifikasi Bukti Resmi</div>
          <div class="text-[11px] text-muted mt-0.5"><?= (int) ($kpi['pending_official_submissions'] ?? 0) ?> bukti menunggu tinjauan</div>
        </div>
        <span class="text-xs font-bold text-forest">&rarr;</span>
      </a>

      <a
        href="/dashboard/admin-rewards.php"
        class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-forest/30 transition-colors flex items-center justify-between gap-3">
        <div>
          <div class="text-xs font-bold text-ink">Manajemen Reward</div>
          <div class="text-[11px] text-muted mt-0.5"><?= (int) $kpi['pending_rewards'] ?> menunggu moderasi</div>
        </div>
        <span class="text-xs font-bold text-forest">&rarr;</span>
      </a>

      <a
        href="/dashboard/admin-points.php"
        class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-forest/30 transition-colors flex items-center justify-between gap-3">
        <div>
          <div class="text-xs font-bold text-ink">Ledger &amp; Adjustment Poin</div>
          <div class="text-[11px] text-muted mt-0.5">Pantau mutasi poin ekosistem</div>
        </div>
        <span class="text-xs font-bold text-forest">&rarr;</span>
      </a>

      <a
        href="/dashboard/admin-event-categories.php"
        class="p-4 rounded-2xl bg-white border border-slate-200 hover:border-forest/30 transition-colors flex items-center justify-between gap-3">
        <div>
          <div class="text-xs font-bold text-ink">Kategori Kegiatan</div>
          <div class="text-[11px] text-muted mt-0.5">Kelola master kategori event</div>
        </div>
        <span class="text-xs font-bold text-forest">&rarr;</span>
      </a>
    </section>

<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
