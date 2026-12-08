<?php

declare(strict_types=1);

// Riwayat dan mutasi poin Volunteer lengkap dengan filter jenis transaksi.

$ov         = is_array($volunteerOverview ?? null) ? $volunteerOverview : ['points_balance' => 0];
$summary    = is_array($pointsSummary ?? null) ? $pointsSummary : [];
$txList     = is_array($transactions ?? null) ? $transactions : [];
$activeType = is_string($typeFilter ?? null) ? $typeFilter : 'all';

$filterTabs = [
    'all'        => 'Semua Mutasi',
    'Earn'       => 'Perolehan Poin',
    'Redeem'     => 'Penukaran Reward',
    'Refund'     => 'Pengembalian Poin',
    'Adjustment' => 'Penyesuaian Admin',
];

$activeMenu       = 'points';
$topbarTitle      = 'Riwayat & Mutasi Poin';
$topbarSubtitle   = 'Pantau seluruh poin yang diperoleh dari kegiatan, penukaran reward, pengembalian poin, dan penyesuaian.';
$topbarActionHtml = '<a href="/dashboard/volunteer-rewards.php" class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors">Tukarkan di Katalog Reward</a>';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Riwayat Poin</span>
    </nav>

    <!-- Ringkasan Poin Volunteer -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
      <div class="bg-white rounded-2xl p-5 border border-slate-200">
        <span class="text-xs font-bold uppercase tracking-wider text-muted">Saldo Aktif</span>
        <div class="mt-2 text-2xl font-extrabold text-forest"><?= number_format((int) ($ov['points_balance'] ?? 0), 0, ',', '.') ?> Poin</div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-slate-200">
        <span class="text-xs font-bold uppercase tracking-wider text-muted">Total Diperoleh</span>
        <div class="mt-2 text-2xl font-extrabold text-emerald-700">+<?= number_format((int) ($summary['total_earn'] ?? 0), 0, ',', '.') ?></div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-slate-200">
        <span class="text-xs font-bold uppercase tracking-wider text-muted">Total Ditukar</span>
        <div class="mt-2 text-2xl font-extrabold text-rose-700">-<?= number_format((int) ($summary['total_redeem'] ?? 0), 0, ',', '.') ?></div>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-slate-200">
        <span class="text-xs font-bold uppercase tracking-wider text-muted">Total Pengembalian</span>
        <div class="mt-2 text-2xl font-extrabold text-sky-700">+<?= number_format((int) ($summary['total_refund'] ?? 0), 0, ',', '.') ?></div>
      </div>
    </section>

    <div class="flex flex-wrap items-center gap-2">
      <?php foreach ($filterTabs as $tabKey => $tabLabel): ?>
        <?php
        $isActive = $activeType === $tabKey;
        $href     = $tabKey === 'all' ? '/dashboard/volunteer-points.php' : '/dashboard/volunteer-points.php?type=' . urlencode($tabKey);
        ?>
        <a
          href="<?= e($href) ?>"
          class="px-3.5 py-1.5 rounded-xl text-xs transition-colors <?= $isActive ? 'bg-forest text-white font-bold' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
          <?= e($tabLabel) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
      <?php if (empty($txList)): ?>
        <div class="p-10 text-center">
          <p class="text-sm font-bold text-ink">Belum ada mutasi poin pada filter ini</p>
          <p class="mt-1 text-xs text-muted">Ikuti kegiatan lingkungan untuk mulai mengumpulkan poin.</p>
        </div>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                <th class="px-5 py-3.5">Jenis</th>
                <th class="px-5 py-3.5">Keterangan</th>
                <th class="px-5 py-3.5">Nominal</th>
                <th class="px-5 py-3.5">Saldo Akhir</th>
                <th class="px-5 py-3.5">Waktu</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($txList as $tx): ?>
                <?php
                $amt     = (int) ($tx['amount'] ?? 0);
                $txType  = (string) ($tx['type'] ?? 'Earn');
                $typeCls = match ($txType) {
                    'Earn'       => 'bg-emerald-100 text-emerald-900',
                    'Redeem'     => 'bg-rose-100 text-rose-800',
                    'Refund'     => 'bg-sky-100 text-sky-900',
                    'Adjustment' => 'bg-amber-100 text-amber-900',
                    default      => 'bg-bento text-muted',
                };
                ?>
                <tr class="hover:bg-slate-50/70">
                  <td class="px-5 py-3.5">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $typeCls ?>">
                      <?= e(point_tx_type_label($txType)) ?>
                    </span>
                  </td>
                  <td class="px-5 py-3.5 font-medium text-ink"><?= e((string) ($tx['description'] ?? '-')) ?></td>
                  <td class="px-5 py-3.5 font-extrabold <?= $amt >= 0 ? 'text-emerald-700' : 'text-rose-700' ?>">
                    <?= $amt >= 0 ? '+' : '' ?><?= number_format($amt, 0, ',', '.') ?>
                  </td>
                  <td class="px-5 py-3.5 font-bold text-ink"><?= number_format((int) $tx['balance_after'], 0, ',', '.') ?></td>
                  <td class="px-5 py-3.5 text-muted"><?= e(reward_format_wib((string) ($tx['created_at'] ?? ''))) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
