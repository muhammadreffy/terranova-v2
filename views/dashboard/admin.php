<?php

declare(strict_types=1);

$counts = is_array($partnerCounts ?? null) ? $partnerCounts : [
    'pending'  => 0,
    'approved' => 0,
    'rejected' => 0,
    'total'    => 0,
];
$applications     = is_array($partnerApplications ?? null) ? $partnerApplications : [];
$statusFilter     = is_string($partnerStatusFilter ?? null) ? $partnerStatusFilter : 'all';
$flashErr         = is_string($flashError ?? null) ? $flashError : null;
$rejectErr        = is_string($rejectError ?? null) ? $rejectError : null;
$rejectAppId      = is_int($rejectApplicationId ?? null) ? $rejectApplicationId : 0;
$oldRejectReason  = is_string($oldRejectionReason ?? null) ? $oldRejectionReason : '';

$kpi = is_array($kpiSummary ?? null) ? $kpiSummary : [
    'total_users'          => 0,
    'volunteer_count'      => 0,
    'partner_count'        => 0,
    'total_points_balance' => 0,
    'pending_events'       => 0,
    'published_events'     => 0,
    'total_events'         => 0,
    'pending_rewards'      => 0,
    'active_rewards'       => 0,
];

$totalPendingQueue = (int) $counts['pending'] + (int) $kpi['pending_events'] + (int) $kpi['pending_rewards'];

$rejectTargetName = '';
if ($rejectAppId > 0) {
    foreach ($applications as $appItem) {
        if ((int) ($appItem['id'] ?? 0) === $rejectAppId) {
            $rejectTargetName = (string) ($appItem['business_name'] ?? '');
            break;
        }
    }
}

$activeMenu       = 'dashboard';
$topbarTitle      = 'Dasbor Admin';
$topbarSubtitle   = 'Pengawasan ekosistem, peninjauan pengajuan mitra, dan manajemen gamifikasi Terranova.';
$topbarActionHtml = '<a href="/dashboard/admin-event-form.php" class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all">'
    . '<span>+ Buat Event Resmi</span></a>'
    . '<a href="/dashboard/admin-reward-form.php" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-white text-ink text-xs sm:text-sm font-semibold border border-slate-200 shadow-2xs hover:bg-bento transition-all">'
    . '<span>+ Buat Reward Resmi</span></a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <?php if ($flashErr !== null && $rejectAppId === 0): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3" role="alert">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <p class="text-xs sm:text-sm font-medium text-rose-900"><?= e($flashErr) ?></p>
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
            <?= e(number_format((int) $kpi['volunteer_count'], 0, ',', '.')) ?> Volunteer • <?= e(number_format((int) $kpi['partner_count'], 0, ',', '.')) ?> Partner Terverifikasi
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
            <?= (int) $counts['pending'] ?> Partner, <?= (int) $kpi['pending_events'] ?> Event, <?= (int) $kpi['pending_rewards'] ?> Reward Pending
          </p>
        </div>
      </div>

      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Kegiatan Published</span>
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

    <section
      id="partner-applications-section"
      aria-label="Verifikasi dan Riwayat Pengajuan Mitra">
      <div
        class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs">
        <div
          class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-gray-100">
          <div>
            <h2
              class="text-lg sm:text-xl font-extrabold text-ink tracking-tight">
              Verifikasi Pengajuan Mitra Bisnis
            </h2>
            <p class="text-xs sm:text-sm text-muted mt-0.5">
              Periksa detail profil usaha, lokasi operasional, dan ide kolaborasi sebelum menyetujui atau menolak pengajuan mitra.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2">
            <?php
            $filterTabs = [
                'all'      => ['label' => 'Semua', 'count' => (int) $counts['total']],
                'pending'  => ['label' => 'Pending', 'count' => (int) $counts['pending']],
                'approved' => ['label' => 'Approved', 'count' => (int) $counts['approved']],
                'rejected' => ['label' => 'Rejected', 'count' => (int) $counts['rejected']],
            ];
            ?>
            <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
              <?php
              $isTabActive = $statusFilter === $tabKey;
              $tabHref     = $tabKey === 'all'
                  ? '/dashboard/admin.php#partner-applications-section'
                  : '/dashboard/admin.php?partner_status=' . $tabKey . '#partner-applications-section';
              ?>
              <a
                href="<?= e($tabHref) ?>"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs transition-colors <?= $isTabActive ? 'bg-forest text-white font-bold shadow-2xs' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
                <span><?= e($tabMeta['label']) ?></span>
                <span
                  class="px-1.5 py-0.5 rounded-md text-[10px] font-extrabold <?= $isTabActive ? 'bg-lime-accent text-ink' : 'bg-white text-forest' ?>">
                  <?= (int) $tabMeta['count'] ?>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="mt-5 space-y-4">
          <?php if (empty($applications)): ?>
            <div class="p-8 rounded-2xl bg-slate-50 border border-slate-200 text-center">
              <p class="text-sm font-bold text-ink">Belum ada data pengajuan mitra</p>
              <p class="mt-1 text-xs text-muted">
                Tidak ada pengajuan mitra yang cocok dengan filter status saat ini.
              </p>
            </div>
          <?php else: ?>
            <?php foreach ($applications as $app): ?>
              <?php
              $appId         = (int) ($app['id'] ?? 0);
              $appStatus     = (string) ($app['status'] ?? 'Pending');
              $bizName       = trim((string) ($app['business_name'] ?? '')) !== '' ? (string) $app['business_name'] : 'Profil Bisnis Belum Lengkap';
              $applicantName = trim((string) ($app['applicant_name'] ?? ''));
              $applicantMail = (string) ($app['applicant_email'] ?? '-');
              $city          = trim((string) ($app['city'] ?? ''));
              $province      = trim((string) ($app['province'] ?? ''));
              $locationShort = trim($city . ($city !== '' && $province !== '' ? ', ' : '') . $province);
              $submittedAt   = (string) ($app['submitted_at_formatted'] ?? '-');
              $reviewedAt    = (string) ($app['reviewed_at_formatted'] ?? '-');
              $reviewerName  = trim((string) ($app['reviewer_name'] ?? ''));
              $reviewerEmail = trim((string) ($app['reviewer_email'] ?? ''));
              $reviewerLabel = $reviewerName !== '' ? $reviewerName : ($reviewerEmail !== '' ? $reviewerEmail : 'Admin');

              $badgeClass = match ($appStatus) {
                  'Approved' => 'bg-emerald-100 text-emerald-900',
                  'Rejected' => 'bg-rose-100 text-rose-800',
                  default    => 'bg-amber-100 text-amber-900',
              };
              ?>
              <article
                id="partner-app-<?= $appId ?>"
                class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                  <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $badgeClass ?>">
                        <?= e($appStatus) ?>
                      </span>
                      <h3 class="text-sm sm:text-base font-extrabold text-ink truncate">
                        <?= e($bizName) ?>
                      </h3>
                    </div>

                    <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                      <span>
                        Pemohon:
                        <strong class="font-semibold text-ink">
                          <?= e($applicantName !== '' ? $applicantName . ' (' . $applicantMail . ')' : $applicantMail) ?>
                        </strong>
                      </span>
                      <?php if ($locationShort !== ''): ?>
                        <span>•</span>
                        <span><?= e($locationShort) ?></span>
                      <?php endif; ?>
                      <span>•</span>
                      <span>Diajukan: <?= e($submittedAt) ?></span>
                    </div>
                  </div>

                  <?php if ($appStatus === 'Pending'): ?>
                    <div class="flex items-center gap-2 shrink-0 self-end md:self-center">
                      <form action="/dashboard/admin.php" method="POST" class="inline">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="approve" />
                        <input type="hidden" name="application_id" value="<?= $appId ?>" />
                        <input type="hidden" name="return_filter" value="<?= e($statusFilter) ?>" />
                        <button
                          type="submit"
                          class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors shadow-2xs cursor-pointer">
                          Setujui
                        </button>
                      </form>
                      <button
                        type="button"
                        data-application-id="<?= $appId ?>"
                        data-business-name="<?= e($bizName) ?>"
                        class="js-open-reject-modal px-4 py-2 rounded-xl bg-white border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-colors cursor-pointer">
                        Tolak
                      </button>
                    </div>
                  <?php else: ?>
                    <div class="text-xs text-muted shrink-0">
                      Ditinjau oleh <strong class="font-semibold text-ink"><?= e($reviewerLabel) ?></strong>
                      pada <?= e($reviewedAt) ?>
                    </div>
                  <?php endif; ?>
                </div>

                <?php if ($appStatus === 'Rejected' && trim((string) ($app['rejection_reason'] ?? '')) !== ''): ?>
                  <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 leading-relaxed">
                    <strong class="font-bold">Alasan Penolakan:</strong>
                    <?= e((string) $app['rejection_reason']) ?>
                  </div>
                <?php endif; ?>

                <details class="group rounded-xl bg-white border border-slate-200 p-3.5">
                  <summary class="cursor-pointer list-none flex items-center justify-between text-xs font-bold text-forest select-none">
                    <span>Lihat Detail Profil Usaha &amp; Proposal Kolaborasi</span>
                    <span class="text-muted group-open:rotate-180 transition-transform">▾</span>
                  </summary>

                  <dl class="mt-4 pt-4 border-t border-slate-200 grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="md:col-span-2">
                      <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Deskripsi Bisnis &amp; Ide Program Hijau</dt>
                      <dd class="mt-1 text-ink leading-relaxed whitespace-pre-line"><?= e((string) ($app['description'] ?? '-')) ?></dd>
                    </div>

                    <div class="md:col-span-2">
                      <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Alamat Lengkap</dt>
                      <dd class="mt-1 text-ink">
                        <?= e((string) ($app['address'] ?? '-')) ?>,
                        Kel. <?= e((string) ($app['village'] ?? '-')) ?>,
                        Kec. <?= e((string) ($app['district'] ?? '-')) ?>,
                        <?= e((string) ($app['city'] ?? '-')) ?>,
                        <?= e((string) ($app['province'] ?? '-')) ?>
                        <?= !empty($app['postal_code']) ? ' (' . e((string) $app['postal_code']) . ')' : '' ?>
                      </dd>
                    </div>

                    <div>
                      <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Website Resmi</dt>
                      <dd class="mt-1 font-medium text-forest break-all">
                        <?php if (!empty($app['website_url'])): ?>
                          <a href="<?= e((string) $app['website_url']) ?>" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">
                            <?= e((string) $app['website_url']) ?>
                          </a>
                        <?php else: ?>
                          <span class="text-muted">Tidak dicantumkan</span>
                        <?php endif; ?>
                      </dd>
                    </div>

                    <div>
                      <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Media Sosial</dt>
                      <dd class="mt-1 font-medium text-forest break-all">
                        <?php if (!empty($app['social_media_url'])): ?>
                          <a href="<?= e((string) $app['social_media_url']) ?>" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">
                            <?= e((string) $app['social_media_url']) ?>
                          </a>
                        <?php else: ?>
                          <span class="text-muted">Tidak dicantumkan</span>
                        <?php endif; ?>
                      </dd>
                    </div>
                  </dl>
                </details>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- Bagian Pintasan Cepat Modul Admin -->
    <section
      aria-label="Pintasan Modul Operasional"
      class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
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

<?php ob_start(); ?>
<!-- Modal Alasan Penolakan Pengajuan Mitra -->
<div
  id="reject-partner-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="reject-modal-title"
  class="fixed inset-0 z-50 <?= $rejectAppId > 0 ? 'flex' : 'hidden' ?> items-center justify-center p-4 bg-ink/50 backdrop-blur-md">
  <div
    class="relative w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 sm:p-8">
    <button
      id="reject-modal-close-x"
      type="button"
      aria-label="Tutup modal penolakan"
      class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-bento/80 hover:bg-bento text-muted hover:text-ink flex items-center justify-center transition-colors cursor-pointer">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
      </svg>
    </button>

    <h2 id="reject-modal-title" class="text-lg sm:text-xl font-extrabold tracking-tight text-ink">
      Tolak Pengajuan Mitra
    </h2>
    <p class="mt-1 text-xs sm:text-sm text-muted">
      Berikan catatan perbaikan untuk
      <strong id="reject-business-name" class="font-bold text-ink"><?= e($rejectTargetName !== '' ? $rejectTargetName : 'calon mitra') ?></strong>
      agar dapat memperbarui profilnya dan mengajukan ulang.
    </p>

    <form action="/dashboard/admin.php" method="POST" class="mt-5 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="reject" />
      <input type="hidden" name="application_id" id="reject-application-id" value="<?= $rejectAppId > 0 ? $rejectAppId : '' ?>" />
      <input type="hidden" name="return_filter" value="<?= e($statusFilter) ?>" />

      <div>
        <label for="reject-reason-input" class="block text-xs sm:text-sm font-bold text-ink mb-2">
          Alasan Penolakan <span class="text-rose-600">*</span>
        </label>
        <textarea
          id="reject-reason-input"
          name="rejection_reason"
          rows="4"
          required
          minlength="10"
          maxlength="2000"
          placeholder="Contoh: Mohon lengkapi deskripsi program kolaborasi lingkungan dan detail jam operasional lokasi penukaran reward."
          class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= $rejectErr !== null ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-200 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all"><?= e($oldRejectReason) ?></textarea>
        <?php if ($rejectErr !== null): ?>
          <p id="reject-reason-error" class="mt-1.5 text-xs font-medium text-rose-600"><?= e($rejectErr) ?></p>
        <?php else: ?>
          <p class="mt-1.5 text-[11px] text-muted">Minimal 10 karakter agar calon mitra memahami alasan penolakan dengan jelas.</p>
        <?php endif; ?>
      </div>

      <div class="pt-2 flex items-center justify-end gap-2.5">
        <button
          id="reject-modal-cancel"
          type="button"
          class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-ink text-xs sm:text-sm font-semibold hover:bg-bento transition-colors cursor-pointer">
          Batal
        </button>
        <button
          type="submit"
          class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-rose-700 transition-colors cursor-pointer">
          Kirim Penolakan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  // Buka dan tutup modal penolakan pengajuan mitra (kirimnya tetap pakai form POST biasa)
  (() => {
    const modal = document.getElementById("reject-partner-modal");
    const appIdInput = document.getElementById("reject-application-id");
    const bizNameEl = document.getElementById("reject-business-name");
    const reasonInput = document.getElementById("reject-reason-input");
    const closeX = document.getElementById("reject-modal-close-x");
    const cancelBtn = document.getElementById("reject-modal-cancel");

    if (!modal || !appIdInput) return;

    const openModal = (appId, bizName) => {
      appIdInput.value = appId;
      if (bizNameEl) {
        bizNameEl.textContent = bizName || "calon mitra";
      }
      modal.classList.remove("hidden");
      modal.classList.add("flex");
      document.body.classList.add("overflow-hidden");
      if (reasonInput) reasonInput.focus();
    };

    const closeModal = () => {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
      document.body.classList.remove("overflow-hidden");
    };

    document.querySelectorAll(".js-open-reject-modal").forEach((btn) => {
      btn.addEventListener("click", () => {
        const appId = btn.getAttribute("data-application-id") || "";
        const bizName = btn.getAttribute("data-business-name") || "calon mitra";
        openModal(appId, bizName);
      });
    });

    if (closeX) closeX.addEventListener("click", closeModal);
    if (cancelBtn) cancelBtn.addEventListener("click", closeModal);
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && !modal.classList.contains("hidden")) {
        closeModal();
      }
    });
  })();
</script>
<?php
$pageModalsHtml = (string) ob_get_clean();
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
