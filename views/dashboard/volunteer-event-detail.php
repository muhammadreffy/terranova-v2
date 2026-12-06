<?php

declare(strict_types=1);

$ev           = is_array($event ?? null) ? $event : [];
$categories   = is_array($ev['categories'] ?? null) ? $ev['categories'] : [];
$participants = (int) ($ev['participants_count'] ?? 0);
$quota        = $ev['quota'] !== null ? (int) $ev['quota'] : null;
$isFull       = $quota !== null && $participants >= $quota;

$activeMenu       = 'explore_events';
$topbarTitle      = 'Detail Kegiatan Lingkungan';
$topbarSubtitle   = 'Informasi lengkap jadwal, lokasi, dan poin apresiasi kegiatan.';
$topbarActionHtml = '<a href="/dashboard/volunteer-events.php" class="px-3.5 py-2 rounded-xl bg-bento text-forest text-xs font-bold hover:bg-lime-accent/40 transition-colors">Kembali ke Katalog</a>';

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
    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
      <?php if (!empty($ev['image'])): ?>
        <img
          src="<?= e(asset((string) $ev['image'])) ?>"
          alt="<?= e((string) ($ev['title'] ?? '-')) ?>"
          class="w-full h-64 sm:h-80 object-cover bg-bento" />
      <?php endif; ?>

      <div class="p-6 sm:p-8 space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-gray-100">
          <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2">
              <?php foreach ($categories as $cat): ?>
                <span class="px-2.5 py-0.5 rounded-md bg-bento text-forest text-[11px] font-extrabold uppercase">
                  <?= e((string) ($cat['name'] ?? '-')) ?>
                </span>
              <?php endforeach; ?>
              <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-900 text-[11px] font-bold">
                Published
              </span>
            </div>

            <h2 class="text-xl sm:text-2xl font-extrabold text-ink tracking-tight">
              <?= e((string) ($ev['title'] ?? '-')) ?>
            </h2>
            <p class="text-xs sm:text-sm text-muted">
              Diselenggarakan oleh <strong class="font-bold text-ink"><?= e((string) ($ev['organizer_name'] ?? '-')) ?></strong>
            </p>
          </div>

          <div class="px-4 py-3 rounded-2xl bg-forest text-white text-center shrink-0">
            <div class="text-[11px] font-bold uppercase tracking-wider text-lime-accent">Reward</div>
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

        <!-- Placeholder Pendaftaran Kegiatan (akan disambungkan pada Modul 4) -->
        <div class="pt-4 border-t border-black/6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div class="text-xs text-muted">
            <strong class="font-bold text-ink">Pendaftaran Kegiatan:</strong>
            Fitur pendaftaran &amp; unggah bukti partisipasi akan segera aktif di Modul Registrasi Kegiatan.
          </div>
          <button
            type="button"
            disabled
            class="px-5 py-2.5 rounded-xl bg-bento text-muted text-xs sm:text-sm font-bold border border-black/8 cursor-not-allowed shrink-0">
            <?= $isFull ? 'Kuota Penuh' : 'Pendaftaran Segera Hadir' ?>
          </button>
        </div>
      </div>
    </article>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
