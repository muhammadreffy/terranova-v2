<?php

declare(strict_types=1);

// Daftar kode voucher hasil penukaran poin Volunteer (bisa disalin atau dibatalkan untuk pengembalian poin).

$counts       = is_array($itemCounts ?? null) ? $itemCounts : [];
$items        = is_array($itemsList ?? null) ? $itemsList : [];
$activeFilter = is_string($statusFilter ?? null) ? $statusFilter : 'all';

$filterTabs = [
    'all'       => ['label' => 'Semua Kode', 'count' => (int) ($counts['total'] ?? 0)],
    'Available' => ['label' => 'Siap Dipakai', 'count' => (int) ($counts['Available'] ?? 0)],
    'Used'      => ['label' => 'Sudah Dipakai', 'count' => (int) ($counts['Used'] ?? 0)],
    'Expired'   => ['label' => 'Kedaluwarsa', 'count' => (int) ($counts['Expired'] ?? 0)],
    'Cancelled' => ['label' => 'Dibatalkan', 'count' => (int) ($counts['Cancelled'] ?? 0)],
];

$activeMenu       = 'redemptions';
$topbarTitle      = 'Penukaran & Kode Voucher Saya';
$topbarSubtitle   = 'Tunjukkan kode unik kepada mitra atau penyelenggara saat menukarkan hadiah. Kode yang belum dipakai atau kedaluwarsa bisa dibatalkan untuk mengembalikan poin.';
$topbarActionHtml = '<a href="/dashboard/volunteer-rewards.php" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors"><span>Katalog Reward</span></a>';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Penukaran &amp; Kode Saya</span>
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

    <div class="flex flex-wrap items-center gap-2">
      <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
        <?php
        $isActive = $activeFilter === $tabKey;
        $href     = $tabKey === 'all' ? '/dashboard/volunteer-redemptions.php' : '/dashboard/volunteer-redemptions.php?status=' . urlencode($tabKey);
        ?>
        <a
          href="<?= e($href) ?>"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs transition-colors <?= $isActive ? 'bg-forest text-white font-bold' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
          <span><?= e($tabMeta['label']) ?></span>
          <span class="px-1.5 py-0.5 rounded-md text-[10px] font-extrabold <?= $isActive ? 'bg-lime-accent text-ink' : 'bg-bento text-forest' ?>">
            <?= (int) $tabMeta['count'] ?>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <section class="space-y-4">
      <?php if (empty($items)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada kode voucher pada filter ini</p>
          <p class="mt-1 text-xs text-muted">
            Tukarkan poin Anda di Katalog Reward untuk mendapatkan kode penukaran unik.
          </p>
          <a
            href="/dashboard/volunteer-rewards.php"
            class="mt-4 inline-flex items-center px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors">
            Jelajahi Katalog Reward
          </a>
        </div>
      <?php else: ?>
        <?php foreach ($items as $it): ?>
          <?php
          $itemId     = (int) ($it['item_id'] ?? 0);
          $status     = (string) ($it['item_status'] ?? 'Available');
          $code       = (string) ($it['code'] ?? '-');
          $rwName     = (string) ($it['reward_name_snapshot'] ?? '-');
          $unitPoints = (int) ($it['unit_points_snapshot'] ?? 0);
          $canCancel  = in_array($status, ['Available', 'Expired'], true);

          $badgeCls = match ($status) {
              'Available' => 'bg-emerald-100 text-emerald-900',
              'Used'      => 'bg-sky-100 text-sky-900',
              'Expired'   => 'bg-amber-100 text-amber-900',
              'Cancelled' => 'bg-slate-100 text-slate-700',
              default     => 'bg-bento text-muted',
          };
          ?>
          <article class="bg-white rounded-2xl p-5 border border-slate-200 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
              <div class="flex items-start gap-4 min-w-0">
                <?php if (!empty($it['reward_image_snapshot'])): ?>
                  <img
                    src="<?= e(asset((string) $it['reward_image_snapshot'])) ?>"
                    alt="<?= e($rwName) ?>"
                    data-lightbox-src="<?= e(asset((string) $it['reward_image_snapshot'])) ?>"
                    data-lightbox-title="<?= e($rwName) ?>"
                    class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0 hidden sm:block cursor-zoom-in hover:opacity-90 transition" />
                <?php endif; ?>

                <div class="min-w-0 space-y-1">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $badgeCls ?>">
                      <?= e(redemption_item_status_label($status)) ?>
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[10px] font-bold">
                      <?= e(reward_type_label((string) ($it['reward_type_snapshot'] ?? 'Physical'))) ?>
                    </span>
                    <span class="text-xs font-bold text-ink">
                      Nilai: <?= e(number_format($unitPoints, 0, ',', '.')) ?> Poin
                    </span>
                  </div>

                  <h2 class="text-base font-extrabold text-ink truncate">
                    <?= e($rwName) ?>
                  </h2>

                  <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                    <span>Penyedia: <strong class="text-ink"><?= e((string) ($it['provider_name'] ?? '-')) ?></strong></span>
                    <span>•</span>
                    <span>Berlaku s/d: <strong class="text-ink"><?= e(reward_format_wib((string) ($it['expires_at'] ?? ''))) ?></strong></span>
                  </div>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-3 shrink-0">
                <div class="px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-center">
                  <div class="text-[10px] font-bold uppercase tracking-wider text-muted">Kode Penukaran</div>
                  <div class="font-mono text-sm sm:text-base font-extrabold tracking-wider text-forest select-all">
                    <?= e($code) ?>
                  </div>
                </div>

                <?php if ($canCancel): ?>
                  <form
                    action="/dashboard/volunteer-redemptions.php"
                    method="POST"
                    class="inline"
                    data-delete-confirm
                    data-confirm-title="Batalkan Kode & Kembalikan Poin?"
                    data-confirm-message="Kode <?= e($code) ?> akan dibatalkan dan poin sebesar <?= number_format($unitPoints, 0, ',', '.') ?> akan dikembalikan ke saldo Anda. Lanjutkan?"
                    data-confirm-button="Ya, Batalkan">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="cancel_item" />
                    <input type="hidden" name="item_id" value="<?= $itemId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-3.5 py-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition-colors cursor-pointer">
                      Batalkan &amp; Kembalikan Poin
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

            <?php if (!empty($it['fulfillment_instructions_snapshot'])): ?>
              <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-muted">
                <strong class="font-bold text-ink">Instruksi Pemenuhan:</strong>
                <?= e((string) $it['fulfillment_instructions_snapshot']) ?>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
