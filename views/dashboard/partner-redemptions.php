<?php

declare(strict_types=1);

// Halaman Mitra untuk mencari dan memverifikasi kode voucher reward milik bisnisnya saat ditukar peserta.

$counts       = is_array($itemCounts ?? null) ? $itemCounts : [];
$items        = is_array($itemsList ?? null) ? $itemsList : [];
$activeFilter = is_string($statusFilter ?? null) ? $statusFilter : 'all';
$search       = is_string($searchCode ?? null) ? $searchCode : '';

$filterTabs = [
    'all'       => ['label' => 'Semua', 'count' => (int) ($counts['total'] ?? 0)],
    'Available' => ['label' => 'Siap Dipakai', 'count' => (int) ($counts['Available'] ?? 0)],
    'Used'      => ['label' => 'Sudah Dipakai', 'count' => (int) ($counts['Used'] ?? 0)],
    'Expired'   => ['label' => 'Kedaluwarsa', 'count' => (int) ($counts['Expired'] ?? 0)],
    'Cancelled' => ['label' => 'Dibatalkan', 'count' => (int) ($counts['Cancelled'] ?? 0)],
];

$activeMenu       = 'redemptions';
$topbarTitle      = 'Verifikasi Kode Reward Mitra';
$topbarSubtitle   = 'Cari dan verifikasi kode voucher milik peserta saat menukarkan hadiah di lokasi mitra Anda.';
$topbarActionHtml = '<a href="/dashboard/partner-rewards.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Reward Saya</a>';

require __DIR__ . '/../partials/dashboard/partner-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/partner.php" class="font-semibold hover:text-forest transition-colors">Dasbor Mitra</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Verifikasi Kode Reward</span>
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

    <!-- Pencarian Kode Penukaran & Filter Status (GET) -->
    <section class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div class="flex flex-wrap items-center gap-2">
        <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
          <?php
          $isActive = $activeFilter === $tabKey;
          $q        = array_filter([
              'status' => $tabKey !== 'all' ? $tabKey : null,
              'code'   => $search !== '' ? $search : null,
          ]);
          $href = '/dashboard/partner-redemptions.php' . (!empty($q) ? '?' . http_build_query($q) : '');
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

      <form action="/dashboard/partner-redemptions.php" method="GET" class="flex flex-wrap items-center gap-2">
        <?php if ($activeFilter !== 'all'): ?>
          <input type="hidden" name="status" value="<?= e($activeFilter) ?>" />
        <?php endif; ?>
        <input
          type="search"
          name="code"
          value="<?= e($search) ?>"
          placeholder="Cari kode (mis. TRN-...) atau nama reward"
          class="w-full sm:w-64 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
        <button
          type="submit"
          class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
          Cari Kode
        </button>
        <?php if ($search !== ''): ?>
          <a
            href="/dashboard/partner-redemptions.php<?= $activeFilter !== 'all' ? '?status=' . urlencode($activeFilter) : '' ?>"
            class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-muted hover:text-ink transition-colors">
            Reset
          </a>
        <?php endif; ?>
      </form>
    </section>

    <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
      <?php if (empty($items)): ?>
        <div class="p-10 text-center">
          <p class="text-sm font-bold text-ink">Belum ada kode voucher pada filter ini</p>
          <p class="mt-1 text-xs text-muted">
            Kode voucher penukaran reward milik bisnis Anda akan muncul di sini.
          </p>
        </div>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                <th class="px-5 py-3.5">Kode Voucher</th>
                <th class="px-5 py-3.5">Reward</th>
                <th class="px-5 py-3.5">Pemilik</th>
                <th class="px-5 py-3.5">Kedaluwarsa</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($items as $it): ?>
                <?php
                $itemId = (int) ($it['item_id'] ?? 0);
                $code   = (string) ($it['code'] ?? '-');
                $status = (string) ($it['item_status'] ?? 'Available');

                $badgeCls = match ($status) {
                    'Available' => 'bg-emerald-100 text-emerald-900',
                    'Used'      => 'bg-sky-100 text-sky-900',
                    'Expired'   => 'bg-amber-100 text-amber-900',
                    'Cancelled' => 'bg-slate-100 text-slate-700',
                    default     => 'bg-bento text-muted',
                };
                ?>
                <tr class="hover:bg-slate-50/70">
                  <td class="px-5 py-4 font-mono font-extrabold text-forest"><?= e($code) ?></td>
                  <td class="px-5 py-4">
                    <div class="font-bold text-ink"><?= e((string) ($it['reward_name_snapshot'] ?? '-')) ?></div>
                    <div class="text-[11px] text-muted"><?= e(reward_type_label((string) ($it['reward_type_snapshot'] ?? 'Physical'))) ?></div>
                  </td>
                  <td class="px-5 py-4">
                    <div class="font-semibold text-ink"><?= e((string) ($it['redeemer_name'] ?? '-')) ?></div>
                    <div class="text-[11px] text-muted"><?= e((string) ($it['redeemer_email'] ?? '-')) ?></div>
                  </td>
                  <td class="px-5 py-4 text-muted"><?= e(reward_format_wib((string) ($it['expires_at'] ?? ''))) ?></td>
                  <td class="px-5 py-4">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $badgeCls ?>">
                      <?= e(redemption_item_status_label($status)) ?>
                    </span>
                  </td>
                  <td class="px-5 py-4 text-right">
                    <?php if ($status === 'Available'): ?>
                      <form
                        action="/dashboard/partner-redemptions.php"
                        method="POST"
                        class="inline"
                        data-delete-confirm
                        data-confirm-title="Verifikasi Kode Voucher?"
                        data-confirm-message="Tandai kode <?= e($code) ?> sebagai sudah dipakai? Aksi ini tidak dapat dibatalkan."
                        data-confirm-button="Ya, Tandai Dipakai">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="verify_code" />
                        <input type="hidden" name="item_id" value="<?= $itemId ?>" />
                        <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                        <input type="hidden" name="return_search" value="<?= e($search) ?>" />
                        <button
                          type="submit"
                          class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
                          Tandai Dipakai
                        </button>
                      </form>
                    <?php else: ?>
                      <span class="text-[11px] text-muted">—</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/partner-shell-end.php';
