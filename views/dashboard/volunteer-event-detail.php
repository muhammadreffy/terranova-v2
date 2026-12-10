<?php

declare(strict_types=1);

// Halaman detail satu kegiatan untuk Volunteer: info lokasi, jadwal lokal, kuota, dan tombol daftar/batal.

$ev           = is_array($event ?? null) ? $event : [];
$categories   = is_array($ev['categories'] ?? null) ? $ev['categories'] : [];
$regCtx       = is_array($regContext ?? null) ? $regContext : [];
$activeReg    = is_array($regCtx['active_registration'] ?? null) ? $regCtx['active_registration'] : null;
$latestReg    = is_array($regCtx['latest_registration'] ?? null) ? $regCtx['latest_registration'] : null;
$participants = (int) ($regCtx['active_participants'] ?? ($ev['participants_count'] ?? 0));
$quota        = $ev['quota'] !== null ? (int) $ev['quota'] : null;
$isFull       = (bool) ($regCtx['is_full'] ?? ($quota !== null && $participants >= $quota));
$usedAttempts = (int) ($regCtx['used_quota_attempts'] ?? 0);
$canRegister  = (bool) ($regCtx['can_register'] ?? false);
$canCancel    = (bool) ($regCtx['can_cancel'] ?? false);
$cannotReason = is_string($regCtx['cannot_register_reason'] ?? null) ? $regCtx['cannot_register_reason'] : null;

$activeMenu       = 'explore_events';
$topbarTitle      = 'Detail Kegiatan Lingkungan';
$topbarSubtitle   = 'Informasi lengkap jadwal, lokasi, dan poin apresiasi kegiatan.';
$topbarActionHtml = '<a href="/dashboard/volunteer-events.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-bold hover:bg-bento transition-colors">Kembali ke Katalog</a>';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
  <div class="max-w-5xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <a href="/dashboard/volunteer-events.php" class="font-semibold hover:text-forest transition-colors">Jelajahi Kegiatan</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink truncate max-w-xs"><?= e((string) ($ev['title'] ?? 'Detail Kegiatan')) ?></span>
    </nav>

    <?php if (!empty($flashError)): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-medium text-rose-900" role="alert">
        <?= e((string) $flashError) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($flashSuccess)): ?>
      <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-medium text-emerald-900" role="status">
        <?= e((string) $flashSuccess) ?>
      </div>
    <?php endif; ?>
    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
      <?php if (!empty($ev['image'])): ?>
        <img
          src="<?= e(asset((string) $ev['image'])) ?>"
          alt="<?= e((string) ($ev['title'] ?? '-')) ?>"
          data-lightbox-src="<?= e(asset((string) $ev['image'])) ?>"
          data-lightbox-title="<?= e((string) ($ev['title'] ?? 'Banner Kegiatan')) ?>"
          class="w-full h-64 sm:h-80 object-cover bg-bento cursor-zoom-in hover:opacity-90 transition" />
      <?php endif; ?>

      <div class="p-6 sm:p-8 space-y-6">
        <?php $isOfficialEv = ((string) ($ev['creator_role'] ?? '')) === 'Admin'; ?>
        <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-slate-100">
          <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-2.5 py-0.5 rounded-md text-[11px] font-extrabold uppercase <?= $isOfficialEv ? 'bg-forest text-lime-accent' : 'bg-sky-50 text-sky-900 border border-sky-200' ?>">
                <?= $isOfficialEv ? 'Resmi Terranova' : 'Kegiatan Mitra' ?>
              </span>
              <?php foreach ($categories as $cat): ?>
                <span class="px-2.5 py-0.5 rounded-md bg-bento text-forest text-[11px] font-extrabold uppercase">
                  <?= e((string) ($cat['name'] ?? '-')) ?>
                </span>
              <?php endforeach; ?>
            </div>

            <h2 class="text-xl sm:text-2xl font-extrabold text-ink tracking-tight">
              <?= e((string) ($ev['title'] ?? '-')) ?>
            </h2>
            <p class="text-xs sm:text-sm text-muted">
              Diselenggarakan oleh <strong class="font-bold text-ink"><?= e((string) ($ev['organizer_name'] ?? '-')) ?></strong>
            </p>
          </div>

          <div class="px-4 py-3 rounded-2xl bg-forest text-white text-center shrink-0">
            <div class="text-[11px] font-bold uppercase tracking-wider text-lime-accent">Apresiasi</div>
            <div class="text-xl font-extrabold">+<?= e(number_format((int) ($ev['points'] ?? 0), 0, ',', '.')) ?> Poin</div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs sm:text-sm">
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="text-[11px] font-bold uppercase text-muted">Jadwal Pelaksanaan (<?= e((string) ($ev['timezone_label'] ?? 'WIB')) ?>)</div>
            <div class="mt-1 font-bold text-ink"><?= e((string) ($ev['start_at_formatted'] ?? '-')) ?></div>
            <div class="text-xs text-muted mt-0.5">s/d <?= e((string) ($ev['end_at_formatted'] ?? '-')) ?></div>
          </div>

          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="text-[11px] font-bold uppercase text-muted">Batas Pendaftaran &amp; Bukti</div>
            <div class="mt-1 font-semibold text-ink">Daftar: <?= e((string) ($ev['registration_deadline_formatted'] ?? '-')) ?></div>
            <div class="text-xs text-muted mt-0.5">Bukti: <?= e((string) ($ev['proof_deadline_formatted'] ?? '-')) ?></div>
          </div>

          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="text-[11px] font-bold uppercase text-muted">Kuota Peserta</div>
            <div class="mt-1 font-bold text-ink">
              <?= $quota !== null ? "{$participants} / {$quota} Terdaftar" : "{$participants} Terdaftar (Tanpa Batas)" ?>
            </div>
            <div class="text-xs text-muted mt-0.5"><?= $isFull ? 'Kuota penuh' : 'Kuota masih tersedia' ?></div>
          </div>
        </div>

        <div class="space-y-2">
          <h3 class="text-sm font-extrabold text-ink">Deskripsi Kegiatan</h3>
          <p class="text-xs sm:text-sm text-ink/90 leading-relaxed whitespace-pre-line">
            <?= e((string) ($ev['description'] ?? '-')) ?>
          </p>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
          <div class="text-[11px] font-bold uppercase text-muted">Lokasi Kegiatan</div>
          <div class="text-xs sm:text-sm font-semibold text-ink">
            <?= e((string) ($ev['address'] ?? '-')) ?>, Kel. <?= e((string) ($ev['village'] ?? '-')) ?>,
            Kec. <?= e((string) ($ev['district'] ?? '-')) ?>, <?= e((string) ($ev['city'] ?? '-')) ?>,
            <?= e((string) ($ev['province'] ?? '-')) ?>
            <?= !empty($ev['postal_code']) ? ' (' . e((string) $ev['postal_code']) . ')' : '' ?>
          </div>
        </div>

        <!-- Panel Pendaftaran & Status Partisipasi Kegiatan -->
        <div class="pt-5 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <?php if ($activeReg !== null): ?>
            <div class="space-y-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-900 text-[11px] font-extrabold uppercase">
                  Terdaftar
                </span>
                <span class="text-xs text-muted">
                  Jatah pendaftaran terpakai: <strong class="font-bold text-ink"><?= $usedAttempts ?>/2</strong>
                </span>
              </div>
              <p class="text-xs text-muted">
                Anda sudah terdaftar pada kegiatan ini. Unggah bukti kehadiran melalui halaman <strong>Kegiatan Saya</strong> setelah acara dimulai.
              </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
              <a
                href="/dashboard/volunteer-my-events.php"
                class="px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors">
                Lihat di Kegiatan Saya
              </a>

              <?php if ($canCancel): ?>
                <form
                  action="/dashboard/volunteer-event-detail.php?id=<?= (int) ($ev['id'] ?? 0) ?>"
                  method="POST"
                  data-delete-confirm
                  data-confirm-title="Batalkan Pendaftaran?"
                  data-confirm-message="Pembatalan sendiri sebelum kegiatan dimulai tetap memakan 1 dari maksimal 2 jatah pendaftaran Anda untuk kegiatan ini. Yakin ingin membatalkan?"
                  data-confirm-button="Ya, Batalkan">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="cancel" />
                  <input type="hidden" name="registration_id" value="<?= (int) $activeReg['id'] ?>" />
                  <button
                    type="submit"
                    class="px-4 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm font-semibold hover:bg-rose-100 transition-colors cursor-pointer">
                    Batalkan Pendaftaran
                  </button>
                </form>
              <?php endif; ?>
            </div>
          <?php elseif ($canRegister): ?>
            <div class="space-y-1">
              <div class="text-xs font-bold text-ink">
                Pendaftaran Kegiatan Dibuka
              </div>
              <p class="text-xs text-muted">
                Jatah pendaftaran Anda untuk kegiatan ini: <strong class="font-bold text-ink"><?= $usedAttempts ?>/2</strong>.
                Pastikan jadwal tidak bertabrakan dengan kegiatan aktif lainnya.
              </p>
            </div>

            <form action="/dashboard/volunteer-event-detail.php?id=<?= (int) ($ev['id'] ?? 0) ?>" method="POST" class="shrink-0">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="register" />
              <button
                type="submit"
                class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer shadow-xs">
                Daftar Kegiatan
              </button>
            </form>
          <?php else: ?>
            <div class="space-y-1">
              <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-bold text-ink">Status Pendaftaran:</span>
                <?php if ($latestReg !== null): ?>
                  <span class="px-2.5 py-0.5 rounded-full bg-bento text-ink text-[11px] font-bold">
                    Riwayat Terakhir: <?= e(registration_status_label((string) $latestReg['status'])) ?>
                  </span>
                <?php endif; ?>
              </div>
              <p class="text-xs text-muted">
                <?= e($cannotReason ?? 'Pendaftaran tidak tersedia saat ini.') ?>
              </p>
            </div>

            <?php if (empty($regCtx['is_profile_complete'])): ?>
              <a
                href="/dashboard/volunteer-profile.php"
                class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors shrink-0">
                Lengkapi Profil Sekarang
              </a>
            <?php else: ?>
              <button
                type="button"
                disabled
                class="px-5 py-2.5 rounded-xl bg-slate-100 text-muted text-xs sm:text-sm font-bold border border-slate-200 cursor-not-allowed shrink-0">
                <?= $isFull ? 'Kuota Penuh' : 'Tidak Dapat Mendaftar' ?>
              </button>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </div>
    </article>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
