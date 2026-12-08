<?php

declare(strict_types=1);

// Halaman utama Mitra: tampilkan dasbor operasional kalau sudah disetujui, atau form pendaftaran mitra kalau belum.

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
    : ($isApproved ? 'Mitra Terranova' : 'Calon Mitra Bisnis');

$pStats = is_array($partnerStats ?? null) ? $partnerStats : [
    'total_events'              => 0,
    'published_events'          => 0,
    'pending_events'            => 0,
    'completed_events'          => 0,
    'pending_submissions_count' => 0,
    'active_rewards_count'      => 0,
    'used_reward_items_count'   => 0,
];
$myEvents = is_array($partnerEvents ?? null) ? $partnerEvents : [];

$activeMenu       = 'dashboard';
$topbarTitle      = $isApproved ? 'Dasbor Mitra' : 'Pendaftaran Mitra Terranova';
$topbarSubtitle   = $isApproved
    ? 'Kelola kegiatan lingkungan, verifikasi bukti kehadiran, dan kode voucher mitra.'
    : 'Lengkapi profil bisnis dan pantau verifikasi pengajuan sebelum mengelola kegiatan dan reward.';
$topbarActionHtml = $isApproved
    ? '<a href="/dashboard/partner-event-form.php" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all"><span>+ Ajukan Kegiatan Baru</span></a>'
    : '';

require __DIR__ . '/../partials/dashboard/partner-shell-start.php';
?>
    <?php if (!empty($flashError) && empty($errors)): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3" role="alert">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <p class="text-xs sm:text-sm font-medium text-rose-900"><?= e((string) $flashError) ?></p>
      </div>
    <?php endif; ?>
    <?php if (!empty($flashSuccess)): ?>
      <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-medium text-emerald-900" role="status">
        <?= e((string) $flashSuccess) ?>
      </div>
    <?php endif; ?>
    <?php if ($isApproved): ?>
    <section aria-label="Identitas Profil Bisnis Mitra">
      <div
        class="bg-white rounded-2xl p-4 sm:px-6 border border-slate-200 shadow-2xs flex flex-col md:flex-row md:items-center justify-between gap-3.5">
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
          href="/dashboard/partner-profile.php"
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
      <!-- Bagian Kartu Ringkasan Mitra -->
      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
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
            <?= e(number_format((int) $pStats['total_events'], 0, ',', '.')) ?> Kegiatan
          </div>
          <p class="mt-1 text-xs text-muted">
            <?= (int) $pStats['published_events'] ?> Published, <?= (int) $pStats['pending_events'] ?> Pending Admin, <?= (int) $pStats['completed_events'] ?> Completed
          </p>
        </div>
      </div>

      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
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
            <?= e(number_format((int) $pStats['pending_submissions_count'], 0, ',', '.')) ?> Bukti
          </div>
          <p class="mt-1 text-xs text-muted">
            Perlu pemeriksaan pada kegiatan mitra
          </p>
        </div>
      </div>

      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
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
            <?= e(number_format((int) $pStats['active_rewards_count'], 0, ',', '.')) ?> Reward
          </div>
          <p class="mt-1 text-xs text-muted">
            Tersedia di katalog penukaran
          </p>
        </div>
      </div>

      <div
        class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 shadow-2xs flex flex-col justify-between">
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
            <?= e(number_format((int) $pStats['used_reward_items_count'], 0, ',', '.')) ?> Unit
          </div>
          <p class="mt-1 text-xs text-muted">Sudah ditukar di lokasi mitra</p>
        </div>
      </div>
    </section>

    <section
      aria-label="Ringkasan Kegiatan dan Pintasan Mitra"
      class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div
        class="lg:col-span-8 bg-white rounded-2xl p-6 border border-slate-200 flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-4 border-b border-slate-100">
            <div>
              <h2 class="text-base sm:text-lg font-extrabold text-ink tracking-tight">
                Kegiatan Lingkungan Terbaru
              </h2>
              <p class="text-xs text-muted mt-0.5">
                Status publikasi dan keterisian kuota peserta
              </p>
            </div>
            <a
              href="/dashboard/partner-events.php"
              class="text-xs font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Kelola Kegiatan
            </a>
          </div>

          <div class="mt-4 space-y-3">
            <?php if (empty($myEvents)): ?>
              <div class="p-8 rounded-2xl bg-white border border-slate-200 text-center">
                <p class="text-sm font-bold text-ink">Belum ada kegiatan lingkungan</p>
                <p class="mt-1 text-xs text-muted">
                  Ajukan kegiatan lingkungan pertama Anda agar volunteer dapat mendaftar dan berpartisipasi.
                </p>
              </div>
            <?php else: ?>
              <?php foreach ($myEvents as $ev): ?>
                <?php
                $evStatus = (string) ($ev['status'] ?? 'Pending');
                $evBadge  = match ($evStatus) {
                    'Published', 'Completed' => 'bg-forest text-white',
                    'Rejected', 'Cancelled'  => 'bg-rose-100 text-rose-800',
                    'Pending'                => 'bg-amber-100 text-amber-900',
                    default                  => 'bg-bento text-ink',
                };
                $evQuota = $ev['quota'] !== null ? (int) $ev['quota'] : null;
                $evCount = (int) ($ev['participants_count'] ?? 0);
                ?>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                  <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                      <div class="text-xs sm:text-sm font-bold text-ink">
                        <?= e((string) ($ev['title'] ?? '-')) ?>
                      </div>
                      <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-muted">
                        <span><?= e((string) ($ev['start_at_formatted'] ?? '-')) ?></span>
                        <span>•</span>
                        <span class="font-semibold text-ink">
                          <?= $evQuota !== null ? $evCount . '/' . $evQuota . ' Peserta' : $evCount . ' Peserta' ?>
                        </span>
                      </div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold shrink-0 <?= $evBadge ?>">
                      <?= e(event_status_label($evStatus)) ?>
                    </span>
                  </div>
                  <?php if ($evStatus === 'Rejected' && !empty($ev['rejection_reason'])): ?>
                    <div class="mt-2.5 text-xs text-rose-700 bg-rose-50/80 px-3 py-1.5 rounded-xl border border-rose-200/60 leading-snug">
                      <strong class="font-bold">Catatan:</strong> <?= e((string) $ev['rejection_reason']) ?>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div
        class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200 flex flex-col justify-between">
        <div>
          <h2 class="text-base sm:text-lg font-extrabold text-ink tracking-tight pb-4 border-b border-gray-100">
            Pintasan Operasional
          </h2>
          <div class="mt-4 space-y-2.5">
            <a
              href="/dashboard/partner-attendance.php"
              class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 border border-slate-200 hover:border-forest/30 transition-colors">
              <div>
                <div class="text-xs font-bold text-ink">Peserta &amp; Bukti Hadir</div>
                <div class="text-[11px] text-muted"><?= (int) $pStats['pending_submissions_count'] ?> bukti menunggu verifikasi</div>
              </div>
              <span class="text-xs font-bold text-forest">&rarr;</span>
            </a>
            <a
              href="/dashboard/partner-rewards.php"
              class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 border border-slate-200 hover:border-forest/30 transition-colors">
              <div>
                <div class="text-xs font-bold text-ink">Reward Saya</div>
                <div class="text-[11px] text-muted"><?= (int) $pStats['active_rewards_count'] ?> reward aktif di katalog</div>
              </div>
              <span class="text-xs font-bold text-forest">&rarr;</span>
            </a>
            <a
              href="/dashboard/partner-redemptions.php"
              class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 border border-slate-200 hover:border-forest/30 transition-colors">
              <div>
                <div class="text-xs font-bold text-ink">Verifikasi Kode Reward</div>
                <div class="text-[11px] text-muted"><?= (int) $pStats['used_reward_items_count'] ?> unit telah diverifikasi</div>
              </div>
              <span class="text-xs font-bold text-forest">&rarr;</span>
            </a>
            <a
              href="/dashboard/partner-profile.php"
              class="flex items-center justify-between p-3.5 rounded-xl bg-slate-50 border border-slate-200 hover:border-forest/30 transition-colors">
              <div>
                <div class="text-xs font-bold text-ink">Profil Bisnis</div>
                <div class="text-[11px] text-muted">Lihat identitas &amp; lokasi mitra</div>
              </div>
              <span class="text-xs font-bold text-forest">&rarr;</span>
            </a>
          </div>
        </div>
      </div>
    </section>
    <?php else: ?>
    <!-- Bagian Pendaftaran Mitra (kalau belum daftar, masih pending, atau ditolak) -->
    <?php if ($isPending): ?>
      <!-- Tampilan Status Menunggu Review Admin -->
      <section aria-label="Pelacak Status Verifikasi Mitra" class="space-y-6">
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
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
            <div class="px-4 py-3 rounded-2xl bg-bento border border-slate-200 text-xs text-muted shrink-0">
              <div class="font-bold text-ink">Estimasi Proses</div>
              <div class="mt-0.5 font-semibold text-forest">1 – 3 Hari Kerja</div>
            </div>
          </div>

          <!-- Indikator progres 4 tahap pendaftaran mitra -->
          <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" aria-label="Tahapan Verifikasi Mitra">
            <div class="p-4 rounded-2xl bg-bento border border-forest/20">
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

            <div class="p-4 rounded-2xl bg-bento border border-forest/20">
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

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 opacity-75">
              <div class="flex items-center justify-between">
                <span class="w-8 h-8 rounded-full bg-white border border-black/15 text-muted flex items-center justify-center text-xs font-extrabold">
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
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs">
          <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-200">
            <div>
              <h3 class="text-base sm:text-lg font-extrabold text-ink">Ringkasan Proposal &amp; Profil Terkirim</h3>
              <p class="text-xs text-muted mt-0.5">Data berikut sedang ditinjau oleh tim Admin TerraNova dan belum dapat diubah selama proses verifikasi.</p>
            </div>
          </div>

          <dl class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-5 text-xs sm:text-sm">
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Nama Organisasi / Bisnis</dt>
              <dd class="mt-1 font-bold text-ink"><?= e((string) ($appData['business_name'] ?? '-')) ?></dd>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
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

            <div class="md:col-span-2 p-4 rounded-2xl bg-slate-50 border border-slate-200">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Deskripsi Bisnis &amp; Ide Program Hijau</dt>
              <dd class="mt-1.5 text-ink leading-relaxed"><?= e((string) ($appData['description'] ?? '-')) ?></dd>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Website Resmi</dt>
              <dd class="mt-1 font-medium text-forest break-all">
                <?= !empty($appData['website_url']) ? e((string) $appData['website_url']) : '<span class="text-muted">Tidak dicantumkan</span>' ?>
              </dd>
            </div>

            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
              <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Media Sosial</dt>
              <dd class="mt-1 font-medium text-forest break-all">
                <?= !empty($appData['social_media_url']) ? e((string) $appData['social_media_url']) : '<span class="text-muted">Tidak dicantumkan</span>' ?>
              </dd>
            </div>
          </dl>
        </div>
      </section>

    <?php else: ?>
      <!-- Tampilan Form Pengajuan Mitra (belum daftar atau daftar ulang setelah ditolak) -->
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
        <section aria-label="Selamat Datang Mitra TerraNova" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs">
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
            <div class="p-4 rounded-2xl bg-bento border border-slate-200 flex items-start gap-3">
              <span class="w-7 h-7 rounded-lg bg-forest text-lime-accent text-xs font-extrabold flex items-center justify-center shrink-0">1</span>
              <div>
                <div class="text-xs sm:text-sm font-bold text-ink">Lengkapi Profil &amp; Ide</div>
                <p class="mt-0.5 text-xs text-muted">Isi identitas bisnis, lokasi mitra, serta gagasan program hijau.</p>
              </div>
            </div>

            <div class="p-4 rounded-2xl bg-bento border border-slate-200 flex items-start gap-3">
              <span class="w-7 h-7 rounded-lg bg-white border border-black/10 text-forest text-xs font-extrabold flex items-center justify-center shrink-0">2</span>
              <div>
                <div class="text-xs sm:text-sm font-bold text-ink">Verifikasi oleh Admin</div>
                <p class="mt-0.5 text-xs text-muted">Tim TerraNova meninjau kelayakan dan kesesuaian misi lingkungan.</p>
              </div>
            </div>

            <div class="p-4 rounded-2xl bg-bento border border-slate-200 flex items-start gap-3">
              <span class="w-7 h-7 rounded-lg bg-white border border-black/10 text-forest text-xs font-extrabold flex items-center justify-center shrink-0">3</span>
              <div>
                <div class="text-xs sm:text-sm font-bold text-ink">Akses Dasbor Penuh</div>
                <p class="mt-0.5 text-xs text-muted">Kelola kegiatan, verifikasi peserta, dan penukaran kode reward.</p>
              </div>
            </div>
          </div>
        </section>
      <?php endif; ?>

      <!-- Bagian Formulir Pengajuan Ide & Profil Mitra -->
      <?php
      // Isi awal form: pakai input lama kalau habis gagal validasi, atau data lama kalau statusnya ditolak
      $formValues = !empty($oldValues) ? $oldValues : ($isRejected ? $appData : []);
      ?>
      <section aria-label="Formulir Pengajuan Mitra" class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-2xs">
        <div class="pb-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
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
                class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['business_name']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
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
                minlength="30"
                required
                placeholder="Jelaskan profil singkat bisnis/komunitas Anda beserta rencana kegiatan lingkungan atau reward yang ingin dikolaborasikan di Terranova..."
                class="w-full px-4 py-3 rounded-xl bg-white border <?= !empty($errors['description']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-200 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:ring-3 transition-all"><?= e((string) ($formValues['description'] ?? '')) ?></textarea>
              <?php if (!empty($errors['description'])): ?>
                <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['description']) ?></p>
              <?php else: ?>
                <p class="mt-1.5 text-[11px] text-muted">Minimal 30 karakter. Sertakan gambaran bentuk kegiatan lingkungan atau mekanisme penukaran reward di lokasi mitra.</p>
              <?php endif; ?>
            </div>
          </div>

          <!-- Alamat & Lokasi Mitra -->
          <div class="pt-4 border-t border-slate-200 space-y-5">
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
                class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['address']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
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
                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['village']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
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
                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['district']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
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
                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['city']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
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
                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['province']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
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
                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['postal_code']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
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
                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['website_url']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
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
                  class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['social_media_url']) ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-slate-300 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-white focus:ring-3 transition-all" />
                <?php if (!empty($errors['social_media_url'])): ?>
                  <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['social_media_url']) ?></p>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <!-- Tombol Submit -->
          <div class="pt-5 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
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
<?php
require __DIR__ . '/../partials/dashboard/partner-shell-end.php';
