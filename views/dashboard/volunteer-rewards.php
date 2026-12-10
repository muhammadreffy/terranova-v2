<?php

declare(strict_types=1);

// Katalog reward aktif untuk Volunteer lengkap dengan info saldo poin, pencarian, dan filter kategori.

$ov         = is_array($volunteerOverview ?? null) ? $volunteerOverview : ['points_balance' => 0];
$rewards    = is_array($rewardsList ?? null) ? $rewardsList : [];
$cats       = is_array($categories ?? null) ? $categories : [];
$q          = is_string($search ?? null) ? $search : '';
$selectedId = is_int($catFilter ?? null) ? $catFilter : 0;
$myPoints   = (int) ($ov['points_balance'] ?? 0);

$activeMenu     = 'rewards';
$topbarTitle    = 'Katalog Reward Lingkungan';
$topbarSubtitle = 'Tukarkan poin kontribusi Anda dengan berbagai hadiah dan voucher ramah lingkungan.';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Katalog Reward</span>
    </nav>

    <!-- Banner Saldo Poin Volunteer -->
    <section class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <div class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Saldo Poin Anda Saat Ini</div>
        <div class="mt-1 text-2xl sm:text-3xl font-extrabold text-forest">
          <?= e(number_format($myPoints, 0, ',', '.')) ?> <span class="text-base font-bold text-ink">Poin</span>
        </div>
        <p class="mt-0.5 text-xs text-muted">
          Kumpulkan lebih banyak poin dengan mengikuti kegiatan lingkungan terverifikasi.
        </p>
      </div>
      <a
        href="/dashboard/volunteer-events.php"
        class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-ink text-xs font-bold hover:bg-bento transition-colors shrink-0">
        Cari Kegiatan Berpoin &rarr;
      </a>
    </section>

    <!-- Form Pencarian & Filter Kategori (GET) -->
    <section class="bg-white rounded-2xl p-5 border border-slate-200">
      <form action="/dashboard/volunteer-rewards.php" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
        <div class="md:col-span-6">
          <label for="reward-search-q" class="sr-only">Cari Reward</label>
          <input
            id="reward-search-q"
            name="q"
            type="text"
            value="<?= e($q) ?>"
            placeholder="Cari nama hadiah, deskripsi, atau nama mitra..."
            class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
        </div>

        <div class="md:col-span-4">
          <label for="reward-filter-cat" class="sr-only">Filter Kategori</label>
          <select
            id="reward-filter-cat"
            name="category_id"
            class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30">
            <option value="">Semua Kategori</option>
            <?php foreach ($cats as $cat): ?>
              <?php $cid = (int) ($cat['id'] ?? 0); ?>
              <option value="<?= $cid ?>" <?= $selectedId === $cid ? 'selected' : '' ?>>
                <?= e((string) ($cat['name'] ?? '-')) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="md:col-span-2 flex items-center gap-2">
          <button
            type="submit"
            class="flex-1 py-2.5 px-4 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
            Cari
          </button>
          <?php if ($q !== '' || $selectedId > 0): ?>
            <a
              href="/dashboard/volunteer-rewards.php"
              class="py-2.5 px-3 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink hover:bg-bento transition-colors">
              Reset
            </a>
          <?php endif; ?>
        </div>
      </form>
    </section>

    <!-- Daftar Reward Active -->
    <section>
      <?php if (empty($rewards)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada reward yang sesuai</p>
          <p class="mt-1 text-xs text-muted">
            <?= ($q !== '' || $selectedId > 0)
                ? 'Coba ubah kata kunci atau pilih kategori lain.'
                : 'Saat ini belum ada reward aktif yang tersedia di katalog.' ?>
          </p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          <?php foreach ($rewards as $rw): ?>
            <?php
            $rwId       = (int) ($rw['id'] ?? 0);
            $price      = (int) ($rw['points_price'] ?? 0);
            $stockQty   = $rw['stock_quantity'] !== null ? (int) $rw['stock_quantity'] : null;
            $isOut      = $stockQty !== null && $stockQty <= 0;
            $isEnough   = $myPoints >= $price;
            $isOfficial = empty($rw['partner_id']);
            ?>
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between">
              <div>
                <?php if (!empty($rw['image'])): ?>
                  <img
                    src="<?= e(asset((string) $rw['image'])) ?>"
                    alt="<?= e((string) ($rw['name'] ?? '-')) ?>"
                    data-lightbox-src="<?= e(asset((string) $rw['image'])) ?>"
                    data-lightbox-title="<?= e((string) ($rw['name'] ?? 'Reward')) ?>"
                    class="w-full h-44 object-cover bg-bento cursor-zoom-in hover:opacity-90 transition" />
                <?php else: ?>
                  <div class="w-full h-44 bg-bento flex items-center justify-center text-xs font-semibold text-muted">
                    Reward Terranova
                  </div>
                <?php endif; ?>

                <div class="p-5 space-y-2.5">
                  <div class="flex flex-wrap items-center gap-1.5">
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase <?= $isOfficial ? 'bg-forest text-lime-accent' : 'bg-sky-50 text-sky-900 border border-sky-200' ?>">
                      <?= $isOfficial ? 'Resmi Terranova' : 'Mitra' ?>
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[10px] font-extrabold uppercase">
                      <?= e((string) ($rw['category_name'] ?? '-')) ?>
                    </span>
                    <?php if (!empty($rw['is_featured'])): ?>
                      <span class="px-2 py-0.5 rounded-md bg-lime-accent text-ink text-[10px] font-extrabold uppercase">
                        Unggulan
                      </span>
                    <?php endif; ?>
                  </div>

                  <h2 class="text-base font-extrabold text-ink line-clamp-2">
                    <a href="/dashboard/volunteer-reward-detail.php?id=<?= $rwId ?>" class="hover:text-forest transition-colors">
                      <?= e((string) ($rw['name'] ?? '-')) ?>
                    </a>
                  </h2>

                  <p class="text-xs text-muted">
                    Penyedia: <strong class="text-ink"><?= e((string) ($rw['provider_name'] ?? '-')) ?></strong>
                  </p>

                  <div class="pt-1 flex items-center justify-between text-xs">
                    <span class="font-extrabold text-forest text-sm">
                      <?= e(number_format($price, 0, ',', '.')) ?> Poin
                    </span>
                    <span class="<?= $isOut ? 'text-rose-600 font-bold' : 'text-muted' ?>">
                      <?= $stockQty === null ? 'Stok Tanpa Batas' : ($isOut ? 'Stok Habis' : "Sisa {$stockQty} Unit") ?>
                    </span>
                  </div>
                </div>
              </div>

              <div class="px-5 pb-5 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                <span class="text-[11px] font-bold <?= $isEnough ? 'text-emerald-700' : 'text-muted' ?>">
                  <?= $isEnough ? 'Poin Mencukupi' : 'Poin Belum Cukup' ?>
                </span>
                <a
                  href="/dashboard/volunteer-reward-detail.php?id=<?= $rwId ?>"
                  class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors">
                  Lihat Detail
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
