<?php

declare(strict_types=1);

// Tampilan profil bisnis Mitra yang sudah terverifikasi (hanya baca; perubahan lewat Admin).

$pp      = is_array($partnerProfile ?? null) ? $partnerProfile : [];
$logoUrl = profile_avatar_url(isset($pp['logo']) ? (string) $pp['logo'] : null);

// Ambil inisial 2 huruf dari nama bisnis buat fallback avatar kalau belum ada logo
$bizParts = preg_split('/\s+/', trim((string) ($pp['business_name'] ?? ''))) ?: [];
$bizInit  = '';
foreach (array_slice($bizParts, 0, 2) as $part) {
    if ($part !== '') {
        $bizInit .= mb_strtoupper(mb_substr($part, 0, 1));
    }
}
if ($bizInit === '') {
    $bizInit = 'MT';
}

$activeMenu       = 'profile';
$topbarTitle      = 'Profil Bisnis Mitra';
$topbarSubtitle   = 'Identitas usaha terverifikasi yang ditampilkan pada kegiatan dan penawaran reward Anda.';
$topbarActionHtml = '<a href="/dashboard/partner.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Kembali ke Dasbor</a>';

require __DIR__ . '/../partials/dashboard/partner-shell-start.php';
?>
  <div class="max-w-4xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/partner.php" class="font-semibold hover:text-forest transition-colors">Dasbor Mitra</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Profil Bisnis</span>
    </nav>

    <div class="p-4 rounded-2xl bg-white border border-slate-200 text-xs text-muted">
      <strong class="font-bold text-ink">Catatan Kebijakan Mitra:</strong>
      Sesuai aturan platform Terranova, profil bisnis yang telah disetujui dikunci untuk menjaga keaslian identitas mitra. Hubungi Admin jika terdapat perubahan alamat atau nama usaha.
    </div>

    <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200 space-y-6">
      <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
        <?php if ($logoUrl !== null): ?>
          <img
            src="<?= e($logoUrl) ?>"
            alt="<?= e((string) ($pp['business_name'] ?? 'Logo')) ?>"
            data-lightbox-src="<?= e($logoUrl) ?>"
            data-lightbox-title="<?= e((string) ($pp['business_name'] ?? 'Logo Mitra')) ?>"
            class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shrink-0 cursor-zoom-in hover:opacity-90 transition" />
        <?php else: ?>
          <div class="w-16 h-16 rounded-2xl bg-forest text-lime-accent flex items-center justify-center font-extrabold text-xl shrink-0"><?= e($bizInit) ?></div>
        <?php endif; ?>
        <div>
          <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-900 text-[10px] font-extrabold uppercase">Mitra Terverifikasi</span>
          <h2 class="mt-1 text-xl font-extrabold text-ink"><?= e((string) ($pp['business_name'] ?? '-')) ?></h2>
          <p class="text-xs text-muted"><?= e((string) ($pp['email'] ?? '-')) ?></p>
        </div>
      </div>

      <div class="space-y-1">
        <div class="text-[11px] font-bold uppercase text-muted">Deskripsi Usaha</div>
        <p class="text-xs sm:text-sm text-ink leading-relaxed whitespace-pre-line"><?= e((string) ($pp['description'] ?? '-')) ?></p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs sm:text-sm">
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
          <div class="text-[11px] font-bold uppercase text-muted">Alamat Lokasi</div>
          <div class="font-semibold text-ink">
            <?= e((string) ($pp['address'] ?? '-')) ?>, Kel. <?= e((string) ($pp['village'] ?? '-')) ?>,
            Kec. <?= e((string) ($pp['district'] ?? '-')) ?>, <?= e((string) ($pp['city'] ?? '-')) ?>,
            <?= e((string) ($pp['province'] ?? '-')) ?>
            <?= !empty($pp['postal_code']) ? ' (' . e((string) $pp['postal_code']) . ')' : '' ?>
          </div>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
          <div class="text-[11px] font-bold uppercase text-muted">Tautan Resmi</div>
          <div>Web: <strong class="text-ink"><?= !empty($pp['website_url']) ? e((string) $pp['website_url']) : '-' ?></strong></div>
          <div>Sosmed: <strong class="text-ink"><?= !empty($pp['social_media_url']) ? e((string) $pp['social_media_url']) : '-' ?></strong></div>
        </div>
      </div>
    </section>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/partner-shell-end.php';
