<?php

declare(strict_types=1);

// Tampilan utama dasbor Volunteer: profil ringkas, progres level, statistik poin, dan daftar misi aktif.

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
    'current_level_name'     => 'Tunas Hijau',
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
$missions = is_array($activeMissions ?? null) ? $activeMissions : [];

$activeMenu       = 'dashboard';
$topbarTitle      = 'Dasbor Volunteer';
$topbarSubtitle   = 'Selamat datang kembali, ' . ($ov['first_name'] ?? 'Volunteer') . '! Siap melanjutkan aksi lingkungan hari ini?';
$topbarActionHtml = '<a href="/dashboard/volunteer-events.php" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all"><span>Jelajahi Kegiatan</span></a>';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
    <?php if (empty($ov['is_profile_complete'])): ?>
      <div class="p-4 sm:p-5 rounded-2xl bg-white border border-amber-300 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-0.5">
          <div class="text-xs sm:text-sm font-extrabold text-amber-950">Profil Anda Belum Lengkap</div>
          <p class="text-xs text-muted">
            Lengkapi nama lengkap pada profil Anda terlebih dahulu agar dapat mendaftar ke kegiatan lingkungan.
          </p>
        </div>
        <a
          href="/dashboard/volunteer-profile.php"
          class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors shrink-0">
          Lengkapi Profil Sekarang
        </a>
      </div>
    <?php endif; ?>

    <!-- Ringkasan Level & Progress Poin Volunteer -->
    <section aria-label="Ringkasan Level dan Progress Poin">
      <div class="rounded-2xl bg-forest text-white p-6 sm:p-7 border border-forest">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div class="flex items-center gap-4 min-w-0">
            <div class="w-16 h-16 rounded-2xl bg-lime-accent text-ink flex items-center justify-center font-extrabold text-xl shrink-0">
              <?php $heroAvatarUrl = profile_avatar_url(isset($ov['profile_photo']) ? (string) $ov['profile_photo'] : null); ?>
              <?php if ($heroAvatarUrl !== null): ?>
                <img
                  src="<?= e($heroAvatarUrl) ?>"
                  alt="<?= e((string) $ov['display_name']) ?>"
                  data-lightbox-src="<?= e($heroAvatarUrl) ?>"
                  data-lightbox-title="<?= e((string) $ov['display_name']) ?>"
                  class="w-full h-full rounded-2xl object-cover cursor-zoom-in hover:opacity-90 transition" />
              <?php else: ?>
                <?= e((string) $ov['initials']) ?>
              <?php endif; ?>
            </div>

            <div class="min-w-0">
              <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-lime-accent text-ink text-[11px] font-extrabold uppercase tracking-wide">
                  Level <?= (int) $ov['current_level_number'] ?> — <?= e((string) $ov['current_level_name']) ?>
                </span>
                <span class="text-[11px] font-semibold text-white/75">
                  <?= $ov['is_email_verified'] ? 'Email Terverifikasi' : 'Menunggu Verifikasi' ?>
                </span>
              </div>
              <h2 class="mt-1.5 text-xl sm:text-2xl font-extrabold tracking-tight text-white truncate">
                <?= e((string) $ov['display_name']) ?>
              </h2>
              <p class="mt-0.5 text-xs text-white/75">
                Total Akumulasi: <strong class="text-lime-accent font-bold"><?= e(number_format((int) $ov['total_earned_points'], 0, ',', '.')) ?> Poin</strong>
              </p>
            </div>
          </div>

          <div class="lg:w-96 shrink-0 space-y-2.5">
            <div class="flex items-center justify-between text-xs font-bold">
              <span class="text-white/80">
                <?php if ($ov['next_level_name'] !== null): ?>
                  Menuju Level <?= (int) $ov['next_level_number'] ?> (<?= e((string) $ov['next_level_name']) ?>)
                <?php else: ?>
                  Level Maksimum Tercapai
                <?php endif; ?>
              </span>
              <span class="text-lime-accent"><?= (int) $ov['level_progress_pct'] ?>%</span>
            </div>

            <div class="w-full h-2.5 rounded-full bg-white/15 overflow-hidden">
              <div
                class="h-full rounded-full bg-lime-accent transition-all duration-500"
                style="width: <?= (int) $ov['level_progress_pct'] ?>%"
                role="progressbar"
                aria-valuenow="<?= (int) $ov['total_earned_points'] ?>"
                aria-valuemin="0"
                aria-valuemax="<?= (int) ($ov['next_level_min_points'] ?? max(1, (int) $ov['total_earned_points'])) ?>"></div>
            </div>

            <p class="text-[11px] text-white/75">
              <?php if ($ov['next_level_name'] !== null): ?>
                Butuh <strong class="text-white font-semibold"><?= e(number_format((int) $ov['points_to_next_level'], 0, ',', '.')) ?> Poin</strong> lagi untuk naik level.
              <?php else: ?>
                Terus ikuti kegiatan lingkungan untuk menambah saldo poin Anda.
              <?php endif; ?>
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- 4 Kartu KPI Ringkas Volunteer -->
    <section
      aria-label="Ringkasan Statistik Volunteer"
      class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <div class="bg-white rounded-2xl p-5 border border-slate-200">
        <span class="text-xs font-bold uppercase tracking-wider text-muted">Saldo Poin</span>
        <div class="mt-3 text-2xl font-extrabold text-ink tracking-tight">
          <?= e(number_format((int) $ov['points_balance'], 0, ',', '.')) ?> Poin
        </div>
        <p class="mt-1 text-xs text-muted">Siap ditukar di Katalog Reward</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-slate-200">
        <span class="text-xs font-bold uppercase tracking-wider text-muted">Misi Selesai</span>
        <div class="mt-3 text-2xl font-extrabold text-ink tracking-tight">
          <?= e(number_format((int) $ov['completed_missions'], 0, ',', '.')) ?> Kegiatan
        </div>
        <p class="mt-1 text-xs text-muted">Partisipasi terverifikasi</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-slate-200">
        <span class="text-xs font-bold uppercase tracking-wider text-muted">Badge Diraih</span>
        <div class="mt-3 text-2xl font-extrabold text-ink tracking-tight">
          <?= e(number_format((int) $ov['unlocked_badges'], 0, ',', '.')) ?> Badge
        </div>
        <p class="mt-1 text-xs text-muted">Koleksi pencapaian aktif</p>
      </div>

      <div class="bg-white rounded-2xl p-5 border border-slate-200">
        <span class="text-xs font-bold uppercase tracking-wider text-muted">Voucher Aktif</span>
        <div class="mt-3 text-2xl font-extrabold text-ink tracking-tight">
          <?= e(number_format((int) $ov['available_vouchers'], 0, ',', '.')) ?> Kode
        </div>
        <p class="mt-1 text-xs text-muted">Siap dipakai di lokasi mitra / online</p>
      </div>
    </section>

    <section
      aria-label="Misi Lingkungan Aktif dan Akses Cepat"
      class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <div
        class="lg:col-span-8 bg-white rounded-2xl p-6 border border-slate-200 flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-5 border-b border-slate-100">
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
              href="/dashboard/volunteer-my-events.php"
              class="text-xs sm:text-sm font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Lihat Semua Misi
            </a>
          </div>

          <div class="mt-5 space-y-4">
            <?php if (empty($missions)): ?>
              <div class="p-8 rounded-2xl bg-white border border-slate-200 text-center">
                <p class="text-sm font-bold text-ink">Belum ada kegiatan aktif</p>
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
                    : ($isCompleted ? 'bg-bento border border-slate-200' : 'bg-slate-50 border border-slate-200 hover:border-forest/30');
                ?>
                <div class="rounded-2xl p-5 <?= $cardCls ?> transition-all">
                  <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="px-2.5 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-extrabold text-forest uppercase tracking-wide">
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
                      <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full <?= $isRejectedProof ? 'bg-lime-accent text-ink shadow-2xs' : 'bg-bento border border-slate-200 text-forest' ?> text-xs font-extrabold">
                        +<?= e(number_format($pts, 0, ',', '.')) ?> Poin
                      </span>
                    <?php endif; ?>
                  </div>

                  <h3 class="text-base font-extrabold text-ink">
                    <?= e((string) ($mission['title'] ?? '-')) ?>
                  </h3>

                  <?php if ($isRejectedProof): ?>
                    <div class="mt-3 p-3 rounded-xl bg-white border border-rose-200 flex items-start gap-2.5">
                      <svg class="w-4.5 h-4.5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                      </svg>
                      <div class="text-xs leading-snug">
                        <span class="font-extrabold text-rose-800">Bukti Ditolak (Percobaan <?= $attempt ?>/3)</span>
                        <p class="text-rose-700 mt-0.5">
                          <strong class="font-semibold">Alasan:</strong>
                          <?= e((string) ($mission['rejection_reason'] ?? 'Silakan unggah ulang dokumentasi kehadiran Anda.')) ?>
                        </p>
                      </div>
                    </div>
                  <?php elseif ($isPendingProof): ?>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                      <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-100/90 text-amber-900 text-xs font-bold">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                        <span>Menunggu Verifikasi (Percobaan <?= $attempt ?>/3)</span>
                      </span>
                    </div>
                  <?php endif; ?>

                  <div class="mt-4 pt-3 border-t <?= $isRejectedProof ? 'border-rose-200/60' : 'border-slate-200' ?> flex flex-col sm:flex-row sm:items-center justify-between gap-3">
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
                      Status: <?= e(registration_status_label($regStatus)) ?>
                    </span>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div
        class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200 flex flex-col justify-between">
        <div>
          <h2 class="text-base sm:text-lg font-extrabold text-ink tracking-tight pb-4 border-b border-slate-100">
            Pintasan Cepat
          </h2>
          <div class="mt-4 space-y-2.5">
            <a
              href="/dashboard/volunteer-events.php"
              class="flex items-center justify-between p-3.5 rounded-xl bg-white border border-slate-200 hover:bg-bento/40 hover:border-forest/30 transition-colors">
              <div>
                <div class="text-xs font-bold text-ink">Jelajahi Kegiatan</div>
                <div class="text-[11px] text-muted">Temukan aksi lingkungan terbaru</div>
              </div>
              <span class="text-xs font-bold text-forest">&rarr;</span>
            </a>
            <a
              href="/dashboard/volunteer-rewards.php"
              class="flex items-center justify-between p-3.5 rounded-xl bg-white border border-slate-200 hover:bg-bento/40 hover:border-forest/30 transition-colors">
              <div>
                <div class="text-xs font-bold text-ink">Katalog Reward</div>
                <div class="text-[11px] text-muted">Tukarkan <?= e(number_format((int) $ov['points_balance'], 0, ',', '.')) ?> poin Anda</div>
              </div>
              <span class="text-xs font-bold text-forest">&rarr;</span>
            </a>
            <a
              href="/dashboard/volunteer-gamification.php"
              class="flex items-center justify-between p-3.5 rounded-xl bg-white border border-slate-200 hover:bg-bento/40 hover:border-forest/30 transition-colors">
              <div>
                <div class="text-xs font-bold text-ink">Level &amp; Badge</div>
                <div class="text-[11px] text-muted"><?= (int) $ov['unlocked_badges'] ?> badge terbuka saat ini</div>
              </div>
              <span class="text-xs font-bold text-forest">&rarr;</span>
            </a>
            <a
              href="/dashboard/volunteer-points.php"
              class="flex items-center justify-between p-3.5 rounded-xl bg-white border border-slate-200 hover:bg-bento/40 hover:border-forest/30 transition-colors">
              <div>
                <div class="text-xs font-bold text-ink">Riwayat Poin</div>
                <div class="text-[11px] text-muted">Pantau mutasi poin lengkap</div>
              </div>
              <span class="text-xs font-bold text-forest">&rarr;</span>
            </a>
          </div>
        </div>
      </div>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
