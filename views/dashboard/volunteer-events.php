<?php

declare(strict_types=1);

$events     = is_array($eventsList ?? null) ? $eventsList : [];
$cats       = is_array($categories ?? null) ? $categories : [];
$q          = is_string($search ?? null) ? $search : '';
$selectedId = is_int($catFilter ?? null) ? $catFilter : 0;

$activeMenu     = 'explore_events';
$topbarTitle    = 'Jelajahi Kegiatan Lingkungan';
$topbarSubtitle = 'Temukan aksi lingkungan terverifikasi dan kumpulkan poin serta badge pencapaian.';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Jelajahi Kegiatan</span>
    </nav>
    <!-- Form Pencarian & Filter Kategori (GET) -->
    <section class="bg-white rounded-2xl p-5 border border-slate-200">
      <form action="/dashboard/volunteer-events.php" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3">
        <div class="md:col-span-6">
          <label for="search-q" class="sr-only">Cari Kegiatan</label>
          <input
            id="search-q"
            name="q"
            type="text"
            value="<?= e($q) ?>"
            placeholder="Cari judul kegiatan, kota, atau provinsi..."
            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div class="md:col-span-4">
          <label for="filter-cat" class="sr-only">Filter Kategori</label>
          <select
            id="filter-cat"
            name="category_id"
            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm text-ink focus:outline-none focus:bg-white focus:border-forest">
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
              href="/dashboard/volunteer-events.php"
              class="py-2.5 px-3 rounded-xl bg-bento text-xs font-semibold text-ink hover:bg-lime-accent/40 transition-colors">
              Reset
            </a>
          <?php endif; ?>
        </div>
      </form>
    </section>

    <!-- Katalog Kegiatan Published -->
    <section>
      <?php if (empty($events)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada kegiatan yang tersedia</p>
          <p class="mt-1 text-xs text-muted">
            <?= ($q !== '' || $selectedId > 0)
                ? 'Tidak ditemukan kegiatan yang sesuai dengan kata kunci atau kategori yang dipilih.'
                : 'Saat ini belum ada kegiatan lingkungan berstatus Published. Silakan cek kembali nanti.' ?>
          </p>
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          <?php foreach ($events as $ev): ?>
            <?php
            $evId         = (int) ($ev['id'] ?? 0);
            $evTitle      = (string) ($ev['title'] ?? '-');
            $participants = (int) ($ev['participants_count'] ?? 0);
            $quota        = $ev['quota'] !== null ? (int) $ev['quota'] : null;
            ?>
            <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col justify-between">
              <div>
                <?php if (!empty($ev['image'])): ?>
                  <img
                    src="<?= e(asset((string) $ev['image'])) ?>"
                    alt="<?= e($evTitle) ?>"
                    class="w-full h-44 object-cover bg-bento" />
                <?php else: ?>
                  <div class="w-full h-44 bg-bento flex items-center justify-center text-xs font-semibold text-muted">
                    Terranova Event
                  </div>
                <?php endif; ?>

                <div class="p-5 space-y-2.5">
                  <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-0.5 rounded-md bg-bento text-forest text-[10px] font-extrabold uppercase truncate">
                      <?= e((string) ($ev['category_names'] ?? 'Aksi Lingkungan')) ?>
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full bg-lime-accent text-ink text-xs font-extrabold shrink-0">
                      +<?= e(number_format((int) ($ev['points'] ?? 0), 0, ',', '.')) ?> Poin
                    </span>
                  </div>

                  <h2 class="text-base font-extrabold text-ink line-clamp-2">
                    <?= e($evTitle) ?>
                  </h2>

                  <div class="text-xs text-muted space-y-1">
                    <div>Oleh <strong class="font-semibold text-ink"><?= e((string) ($ev['organizer_name'] ?? '-')) ?></strong></div>
                    <div><?= e((string) ($ev['city'] ?? '-')) ?>, <?= e((string) ($ev['province'] ?? '-')) ?></div>
                    <div><?= e((string) ($ev['start_at_formatted'] ?? '-')) ?></div>
                  </div>
                </div>
              </div>

              <div class="px-5 pb-5 pt-3 border-t border-black/5 flex items-center justify-between gap-2">
                <span class="text-xs font-semibold text-muted">
                  <?= $quota !== null ? "{$participants}/{$quota} Peserta" : "{$participants} Peserta" ?>
                </span>
                <a
                  href="/dashboard/volunteer-event-detail.php?id=<?= $evId ?>"
                  class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors">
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
