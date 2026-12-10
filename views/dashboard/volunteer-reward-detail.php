<?php

declare(strict_types=1);

// Halaman detail satu reward untuk Volunteer: info syarat penukaran, stok, metode ambil, dan form tukar poin.

$rw       = is_array($reward ?? null) ? $reward : [];
$ov       = is_array($volunteerOverview ?? null) ? $volunteerOverview : ['points_balance' => 0];
$myPoints = (int) ($ov['points_balance'] ?? 0);
$price    = (int) ($rw['points_price'] ?? 0);
$stockQty = $rw['stock_quantity'] !== null ? (int) $rw['stock_quantity'] : null;
$isOut    = $stockQty !== null && $stockQty <= 0;

$activeMenu       = 'rewards';
$topbarTitle      = 'Detail Reward';
$topbarSubtitle   = 'Informasi lengkap syarat penukaran, metode pemenuhan, dan sisa stok reward.';
$topbarActionHtml = '<a href="/dashboard/volunteer-rewards.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-bold hover:bg-bento transition-colors">Kembali ke Katalog</a>';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
  <div class="max-w-5xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <a href="/dashboard/volunteer-rewards.php" class="font-semibold hover:text-forest transition-colors">Katalog Reward</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink truncate max-w-xs"><?= e((string) ($rw['name'] ?? 'Detail Reward')) ?></span>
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
      <?php if (!empty($rw['image'])): ?>
        <img
          src="<?= e(asset((string) $rw['image'])) ?>"
          alt="<?= e((string) ($rw['name'] ?? '-')) ?>"
          data-lightbox-src="<?= e(asset((string) $rw['image'])) ?>"
          data-lightbox-title="<?= e((string) ($rw['name'] ?? 'Foto Reward')) ?>"
          class="w-full h-64 sm:h-80 object-cover bg-bento cursor-zoom-in hover:opacity-90 transition" />
      <?php endif; ?>

      <div class="p-6 sm:p-8 space-y-6">
        <?php $isOfficialRw = empty($rw['partner_id']); ?>
        <div class="flex flex-wrap items-start justify-between gap-4 pb-5 border-b border-slate-100">
          <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2">
              <span class="px-2.5 py-0.5 rounded-md text-[11px] font-extrabold uppercase <?= $isOfficialRw ? 'bg-forest text-lime-accent' : 'bg-sky-50 text-sky-900 border border-sky-200' ?>">
                <?= $isOfficialRw ? 'Resmi Terranova' : 'Reward Mitra' ?>
              </span>
              <span class="px-2.5 py-0.5 rounded-md bg-bento text-forest text-[11px] font-extrabold uppercase">
                <?= e((string) ($rw['category_name'] ?? '-')) ?>
              </span>
              <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-900 text-[11px] font-bold">
                <?= e(reward_type_label((string) ($rw['reward_type'] ?? 'Physical'))) ?>
              </span>
              <?php if (!empty($rw['is_featured'])): ?>
                <span class="px-2.5 py-0.5 rounded-full bg-lime-accent text-ink text-[11px] font-extrabold">Unggulan</span>
              <?php endif; ?>
            </div>

            <h2 class="text-xl sm:text-2xl font-extrabold text-ink tracking-tight">
              <?= e((string) ($rw['name'] ?? '-')) ?>
            </h2>
            <p class="text-xs sm:text-sm text-muted">
              Disediakan oleh <strong class="font-bold text-ink"><?= e((string) ($rw['provider_name'] ?? '-')) ?></strong>
              <?php if (!empty($rw['provider_city'])): ?>
                (<?= e((string) $rw['provider_city']) ?>, <?= e((string) ($rw['provider_province'] ?? '')) ?>)
              <?php endif; ?>
            </p>
          </div>

          <div class="px-5 py-3 rounded-2xl bg-forest text-white text-center shrink-0">
            <div class="text-[11px] font-bold uppercase tracking-wider text-lime-accent">Harga Tukar</div>
            <div class="text-xl font-extrabold"><?= e(number_format($price, 0, ',', '.')) ?> Poin</div>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs sm:text-sm">
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="text-[11px] font-bold uppercase text-muted">Sisa Stok</div>
            <div class="mt-1 font-bold text-ink">
              <?= $stockQty === null ? 'Tanpa Batas' : ($isOut ? 'Stok Habis (0 Unit)' : number_format($stockQty, 0, ',', '.') . ' Unit Tersedia') ?>
            </div>
            <div class="text-xs text-muted mt-0.5">
              Masa berlaku kode: <?= (int) ($rw['voucher_validity_days'] ?? 30) ?> hari
            </div>
          </div>

          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="text-[11px] font-bold uppercase text-muted">Metode Pemenuhan</div>
            <div class="mt-1 font-bold text-ink">
              <?= e(reward_fulfillment_label((string) ($rw['fulfillment_method'] ?? 'partner_location'))) ?>
            </div>
            <div class="text-xs text-muted mt-0.5">
              <?= !empty($rw['min_level_name']) ? 'Min. Level: ' . e((string) $rw['min_level_name']) : 'Berlaku untuk semua level' ?>
            </div>
          </div>

          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
            <div class="text-[11px] font-bold uppercase text-muted">Periode &amp; Batas</div>
            <div class="mt-1 font-semibold text-ink">
              <?= (!empty($rw['starts_at']) || !empty($rw['ends_at']))
                  ? e(reward_format_wib($rw['starts_at'] ?? null)) . ' s/d ' . e(reward_format_wib($rw['ends_at'] ?? null))
                  : 'Berlaku Setiap Saat' ?>
            </div>
            <div class="text-xs text-muted mt-0.5">
              <?= $rw['max_redemptions_per_user'] !== null ? 'Maks. ' . (int) $rw['max_redemptions_per_user'] . ' unit/user' : 'Tanpa batas per user' ?>
            </div>
          </div>
        </div>

        <div class="space-y-2">
          <h3 class="text-sm font-extrabold text-ink">Deskripsi Reward</h3>
          <p class="text-xs sm:text-sm text-ink/90 leading-relaxed whitespace-pre-line">
            <?= e((string) ($rw['description'] ?? '-')) ?>
          </p>
        </div>

        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
          <h3 class="text-xs font-extrabold uppercase text-muted">Syarat &amp; Ketentuan Penukaran</h3>
          <p class="text-xs sm:text-sm text-ink leading-relaxed whitespace-pre-line">
            <?= e((string) ($rw['terms_conditions'] ?? '-')) ?>
          </p>
        </div>

        <?php if (!empty($rw['fulfillment_instructions']) || !empty($rw['provider_address'])): ?>
          <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
            <h3 class="text-xs font-extrabold uppercase text-muted">Instruksi Pengambilan / Lokasi</h3>
            <?php if (!empty($rw['fulfillment_instructions'])): ?>
              <p class="text-xs sm:text-sm text-ink leading-relaxed whitespace-pre-line">
                <?= e((string) $rw['fulfillment_instructions']) ?>
              </p>
            <?php endif; ?>
            <?php if (!empty($rw['provider_address'])): ?>
              <p class="text-xs text-muted">
                Alamat Mitra: <strong class="text-ink"><?= e((string) $rw['provider_address']) ?>, <?= e((string) ($rw['provider_city'] ?? '')) ?></strong>
              </p>
            <?php endif; ?>
          </div>
        <?php endif; ?>

        <!-- Form Penukaran Reward (Redeem) -->
        <?php
        $maxUnit = 100;
        if ($stockQty !== null) {
            $maxUnit = min($maxUnit, $stockQty);
        }
        if ($rw['max_quantity_per_redemption'] !== null) {
            $maxUnit = min($maxUnit, (int) $rw['max_quantity_per_redemption']);
        }
        $canRedeem = !$isOut && $myPoints >= $price && $maxUnit >= 1;
        ?>
        <div class="pt-5 border-t border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
          <div class="text-xs text-muted space-y-0.5">
            <div>
              Saldo Anda: <strong class="text-ink"><?= e(number_format($myPoints, 0, ',', '.')) ?> Poin</strong> •
              <?= $myPoints >= $price
                  ? '<span class="text-emerald-700 font-bold">Saldo poin mencukupi untuk menukarkan hadiah ini.</span>'
                  : '<span class="text-rose-700 font-bold">Butuh ' . number_format($price - $myPoints, 0, ',', '.') . ' poin lagi.</span>' ?>
            </div>
            <div>
              Kode voucher berlaku <strong><?= (int) ($rw['voucher_validity_days'] ?? 30) ?> hari</strong> setelah penukaran berhasil.
              <?php if ($rw['max_quantity_per_redemption'] !== null): ?>
                Maksimal <strong><?= (int) $rw['max_quantity_per_redemption'] ?> unit</strong> per transaksi.
              <?php endif; ?>
            </div>
          </div>

          <?php if ($canRedeem): ?>
            <form action="/dashboard/volunteer-reward-detail.php?id=<?= (int) ($rw['id'] ?? 0) ?>" method="POST" class="flex flex-wrap items-center gap-2.5 shrink-0">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="redeem" />
              <label for="redeem-qty" class="text-xs font-bold text-ink">Jumlah Unit:</label>
              <input
                id="redeem-qty"
                type="number"
                name="quantity"
                value="1"
                min="1"
                max="<?= $maxUnit ?>"
                required
                class="w-20 px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-bold text-ink text-center focus:outline-none focus:ring-2 focus:ring-forest/30" />
              <button
                type="submit"
                class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer shadow-xs">
                Tukarkan Poin
              </button>
            </form>
          <?php else: ?>
            <button
              type="button"
              disabled
              class="px-5 py-2.5 rounded-xl bg-slate-100 text-muted text-xs sm:text-sm font-bold border border-slate-200 cursor-not-allowed shrink-0">
              <?= $isOut ? 'Stok Habis' : 'Saldo Poin Belum Cukup' ?>
            </button>
          <?php endif; ?>
        </div>
      </div>
    </article>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
