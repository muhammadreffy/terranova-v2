<?php

declare(strict_types=1);

// Halaman progres level, kronologi kenaikan level, dan galeri koleksi badge Volunteer.

$ov         = is_array($volunteerOverview ?? null) ? $volunteerOverview : [];
$levels     = is_array($ov['levels'] ?? null) ? $ov['levels'] : [];
$histories  = is_array($levelHistories ?? null) ? $levelHistories : [];
$cats       = is_array($badgeCategories ?? null) ? $badgeCategories : [];
$badges     = is_array($badgesCatalog ?? null) ? $badgesCatalog : [];
$selectedId = is_int($catFilter ?? null) ? $catFilter : 0;

$criteriaText = static function (array $c): string {
    $type = (string) ($c['criteria_type'] ?? '');
    $thr  = number_format((int) ($c['threshold'] ?? 0), 0, ',', '.');
    return match ($type) {
        'completed_events'             => "Selesaikan {$thr} kegiatan",
        'total_earned_points'          => "Kumpulkan {$thr} Poin",
        'completed_events_in_category' => "Selesaikan {$thr} kegiatan kategori " . (string) ($c['event_category_name'] ?? '-'),
        default                        => $type,
    };
};

$activeMenu       = 'gamification';
$topbarTitle      = 'Progres Level & Koleksi Badge';
$topbarSubtitle   = 'Pantau perjalanan kontribusi Anda, tingkatan level, serta seluruh badge pencapaian.';
$topbarActionHtml = '<a href="/dashboard/volunteer-events.php" class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors">Ikuti Kegiatan</a>';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Level &amp; Badge</span>
    </nav>

    <!-- Progres Level Saat Ini + Daftar Tingkatan Level -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <section class="lg:col-span-7 bg-white rounded-2xl p-6 border border-slate-200 space-y-4">
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
          <div>
            <h2 class="text-base sm:text-lg font-extrabold text-ink">Tingkatan Level Terranova</h2>
            <p class="text-xs text-muted">
              Total Akumulasi Poin Anda: <strong class="text-forest"><?= number_format((int) ($ov['total_earned_points'] ?? 0), 0, ',', '.') ?> Poin</strong>
            </p>
          </div>
          <span class="px-3 py-1 rounded-full bg-forest text-lime-accent text-xs font-extrabold">
            Level <?= (int) ($ov['current_level_number'] ?? 1) ?>: <?= e((string) ($ov['current_level_name'] ?? 'Tunas Hijau')) ?>
          </span>
        </div>

        <div class="space-y-2.5">
          <?php foreach ($levels as $idx => $lvl): ?>
            <?php
            $isCurrent = (int) ($lvl['id'] ?? 0) === (int) ($ov['current_level_id'] ?? 0);
            $isReached = (int) ($ov['total_earned_points'] ?? 0) >= (int) ($lvl['min_total_points'] ?? 0);
            ?>
            <div class="p-3.5 rounded-xl border flex items-center justify-between gap-3 <?= $isCurrent ? 'bg-bento border-forest' : 'bg-white border-slate-200' ?>">
              <div>
                <div class="text-xs font-extrabold text-ink">
                  Level <?= $idx + 1 ?> — <?= e((string) ($lvl['name'] ?? '-')) ?>
                  <?php if ($isCurrent): ?>
                    <span class="ml-1.5 px-2 py-0.5 rounded bg-forest text-white text-[10px]">Saat Ini</span>
                  <?php endif; ?>
                </div>
                <?php if (!empty($lvl['description'])): ?>
                  <div class="text-[11px] text-muted mt-0.5"><?= e((string) $lvl['description']) ?></div>
                <?php endif; ?>
              </div>
              <div class="text-right shrink-0">
                <div class="text-xs font-extrabold <?= $isReached ? 'text-emerald-700' : 'text-muted' ?>">
                  Min. <?= number_format((int) ($lvl['min_total_points'] ?? 0), 0, ',', '.') ?> Poin
                </div>
                <div class="text-[10px] font-bold <?= $isReached ? 'text-emerald-700' : 'text-muted' ?>">
                  <?= $isReached ? 'Tercapai' : 'Terkunci' ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200 space-y-4">
        <div class="pb-3 border-b border-slate-100">
          <h2 class="text-base sm:text-lg font-extrabold text-ink">Kronologi Kenaikan Level</h2>
          <p class="text-xs text-muted">Riwayat permanen seluruh level yang pernah Anda capai.</p>
        </div>

        <?php if (empty($histories)): ?>
          <div class="p-6 rounded-xl bg-white border border-slate-200 text-center text-xs text-muted">
            Belum ada catatan riwayat kenaikan level.
          </div>
        <?php else: ?>
          <div class="space-y-2.5">
            <?php foreach ($histories as $h): ?>
              <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                <div class="font-extrabold text-ink"><?= e((string) ($h['level_name'] ?? '-')) ?></div>
                <div class="text-[11px] text-muted mt-0.5">
                  Dicapai: <?= e(reward_format_wib((string) ($h['achieved_at'] ?? ''))) ?>
                </div>
                <?php if (!empty($h['source_description'])): ?>
                  <div class="text-[11px] text-forest mt-0.5"><?= e((string) $h['source_description']) ?></div>
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </section>
    </div>

    <!-- Galeri Koleksi Badge (Filter Kategori GET) -->
    <section class="space-y-4">
      <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
          <h2 class="text-base sm:text-lg font-extrabold text-ink">Galeri Koleksi Badge</h2>
          <p class="text-xs text-muted">Badge otomatis terbuka ketika syarat kriteria terpenuhi dari penyelesaian kegiatan.</p>
        </div>

        <form action="/dashboard/volunteer-gamification.php" method="GET" class="flex items-center gap-2">
          <select name="category_id" class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink">
            <option value="0">Semua Kategori Badge</option>
            <?php foreach ($cats as $cat): ?>
              <?php $cid = (int) ($cat['id'] ?? 0); ?>
              <option value="<?= $cid ?>" <?= $selectedId === $cid ? 'selected' : '' ?>>
                <?= e((string) ($cat['name'] ?? '-')) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover cursor-pointer">
            Filter
          </button>
        </form>
      </div>

      <?php if (empty($badges)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center text-xs text-muted">
          Belum ada badge aktif pada kategori ini.
        </div>
      <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <?php foreach ($badges as $b): ?>
            <?php $isUnlocked = !empty($b['awarded_at']); ?>
            <article class="bg-white rounded-2xl p-5 border <?= $isUnlocked ? 'border-emerald-300' : 'border-slate-200 opacity-85' ?> flex flex-col justify-between gap-3">
              <div class="space-y-2">
                <div class="flex items-center justify-between gap-2">
                  <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[10px] font-bold">
                    <?= e((string) ($b['category_name'] ?? '-')) ?>
                  </span>
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $isUnlocked ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-600' ?>">
                    <?= $isUnlocked ? 'Diraih' : 'Belum Diraih' ?>
                  </span>
                </div>
                <h3 class="text-base font-extrabold text-ink"><?= e((string) ($b['name'] ?? '-')) ?></h3>
                <p class="text-xs text-muted"><?= e((string) ($b['description'] ?? '-')) ?></p>
              </div>

              <div class="pt-3 border-t border-slate-100 space-y-1 text-[11px]">
                <?php if ($isUnlocked): ?>
                  <div class="font-bold text-emerald-700">
                    Diraih pada <?= e(reward_format_wib((string) $b['awarded_at'])) ?>
                  </div>
                <?php endif; ?>
                <div class="text-muted">
                  <strong class="text-ink">
                    <?= ((string) ($b['criteria_logic'] ?? 'AND')) === 'OR' ? 'Salah satu syarat:' : 'Semua syarat:' ?>
                  </strong>
                  <?php
                  $critTexts = array_map($criteriaText, is_array($b['criteria'] ?? null) ? $b['criteria'] : []);
                  echo e(!empty($critTexts) ? implode(', ', $critTexts) : '-');
                  ?>
                </div>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
