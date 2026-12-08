<?php

declare(strict_types=1);

// Halaman Admin untuk memantau seluruh mutasi poin ekosistem dan mencatat penyesuaian saldo Volunteer.

$volList      = is_array($volunteers ?? null) ? $volunteers : [];
$txList       = is_array($transactions ?? null) ? $transactions : [];
$activeType   = is_string($typeFilter ?? null) ? $typeFilter : 'all';
$search       = is_string($searchQuery ?? null) ? $searchQuery : '';
$old          = is_array($oldInput ?? null) ? $oldInput : [];

$filterTabs = [
    'all'        => 'Semua',
    'Earn'       => 'Perolehan Poin',
    'Redeem'     => 'Penukaran Reward',
    'Refund'     => 'Pengembalian Poin',
    'Adjustment' => 'Penyesuaian Admin',
];

$activeMenu       = 'points';
$topbarTitle      = 'Riwayat & Penyesuaian Poin';
$topbarSubtitle   = 'Pantau seluruh mutasi poin ekosistem dan lakukan penyesuaian saldo Volunteer secara tercatat.';
$topbarActionHtml = '<a href="/dashboard/admin-gamification.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Level &amp; Badge</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Riwayat &amp; Penyesuaian Poin</span>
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

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
      <!-- Form Penyesuaian Poin Manual (Adjustment) -->
      <section class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200 h-fit">
        <h2 class="text-base sm:text-lg font-extrabold text-ink">Penyesuaian Poin Manual</h2>
        <p class="mt-1 text-xs text-muted">
          Gunakan angka positif untuk menambah poin, atau angka negatif (mis. <code class="font-mono">-50</code>) untuk mengurangi poin. Nilai <code class="font-mono">0</code> tidak diperbolehkan dan saldo akhir tidak boleh negatif.
        </p>

        <form action="/dashboard/admin-points.php" method="POST" class="mt-5 space-y-4">
          <?= csrf_field() ?>

          <div>
            <label for="adj-user" class="block text-xs font-bold text-ink mb-1.5">
              Pilih Volunteer <span class="text-rose-600">*</span>
            </label>
            <select
              id="adj-user"
              name="user_id"
              required
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30">
              <option value="">-- Pilih Akun Volunteer --</option>
              <?php foreach ($volList as $vol): ?>
                <?php $vid = (int) ($vol['id'] ?? 0); ?>
                <option value="<?= $vid ?>" <?= (int) ($old['user_id'] ?? 0) === $vid ? 'selected' : '' ?>>
                  <?= e((string) ($vol['display_name'] ?? '-')) ?> (Saldo: <?= number_format((int) ($vol['points_balance'] ?? 0), 0, ',', '.') ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div>
            <label for="adj-amount" class="block text-xs font-bold text-ink mb-1.5">
              Jumlah Poin Penyesuaian <span class="text-rose-600">*</span>
            </label>
            <input
              id="adj-amount"
              type="number"
              name="amount"
              required
              value="<?= e((string) ($old['amount'] ?? '')) ?>"
              placeholder="Contoh: 100 atau -50"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
          </div>

          <div>
            <label for="adj-reason" class="block text-xs font-bold text-ink mb-1.5">
              Alasan / Keterangan <span class="text-rose-600">*</span>
            </label>
            <textarea
              id="adj-reason"
              name="reason"
              rows="3"
              required
              minlength="5"
              maxlength="255"
              placeholder="Jelaskan alasan koreksi saldo poin (min. 5 karakter)..."
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e((string) ($old['reason'] ?? '')) ?></textarea>
          </div>

          <button
            type="submit"
            class="w-full py-2.5 px-4 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
            Catat Penyesuaian Poin
          </button>
        </form>
      </section>

      <!-- Ledger Transaksi Poin Global -->
      <section class="lg:col-span-8 space-y-4">
        <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
          <div class="flex flex-wrap items-center gap-1.5">
            <?php foreach ($filterTabs as $tabKey => $tabLabel): ?>
              <?php
              $isActive = $activeType === $tabKey;
              $q        = array_filter([
                  'type' => $tabKey !== 'all' ? $tabKey : null,
                  'q'    => $search !== '' ? $search : null,
              ]);
              $href = '/dashboard/admin-points.php' . (!empty($q) ? '?' . http_build_query($q) : '');
              ?>
              <a
                href="<?= e($href) ?>"
                class="px-3 py-1.5 rounded-xl text-xs transition-colors <?= $isActive ? 'bg-forest text-white font-bold' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
                <?= e($tabLabel) ?>
              </a>
            <?php endforeach; ?>
          </div>

          <form action="/dashboard/admin-points.php" method="GET" class="flex items-center gap-2">
            <?php if ($activeType !== 'all'): ?>
              <input type="hidden" name="type" value="<?= e($activeType) ?>" />
            <?php endif; ?>
            <input
              type="search"
              name="q"
              value="<?= e($search) ?>"
              placeholder="Cari nama/email/keterangan..."
              class="w-full sm:w-52 px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <button
              type="submit"
              class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
              Cari
            </button>
          </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
          <?php if (empty($txList)): ?>
            <div class="p-10 text-center">
              <p class="text-sm font-bold text-ink">Belum ada transaksi poin pada filter ini</p>
              <p class="mt-1 text-xs text-muted">Setiap transaksi Earn, Redeem, Refund, maupun Adjustment akan tercatat permanen di sini.</p>
            </div>
          <?php else: ?>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse text-xs">
                <thead>
                  <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Nominal</th>
                    <th class="px-4 py-3">Saldo</th>
                    <th class="px-4 py-3">Keterangan &amp; Waktu</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <?php foreach ($txList as $tx): ?>
                    <?php
                    $amt    = (int) ($tx['amount'] ?? 0);
                    $txType = (string) ($tx['type'] ?? 'Earn');
                    $typeCls = match ($txType) {
                        'Earn'       => 'bg-emerald-100 text-emerald-900',
                        'Redeem'     => 'bg-rose-100 text-rose-800',
                        'Refund'     => 'bg-sky-100 text-sky-900',
                        'Adjustment' => 'bg-amber-100 text-amber-900',
                        default      => 'bg-bento text-muted',
                    };
                    ?>
                    <tr class="hover:bg-slate-50/70">
                      <td class="px-4 py-3.5">
                        <div class="font-bold text-ink"><?= e((string) ($tx['user_name'] ?? '-')) ?></div>
                        <div class="text-[11px] text-muted"><?= e((string) ($tx['user_email'] ?? '-')) ?></div>
                      </td>
                      <td class="px-4 py-3.5">
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $typeCls ?>">
                          <?= e($txType) ?>
                        </span>
                      </td>
                      <td class="px-4 py-3.5 font-extrabold <?= $amt >= 0 ? 'text-emerald-700' : 'text-rose-700' ?>">
                        <?= $amt >= 0 ? '+' : '' ?><?= number_format($amt, 0, ',', '.') ?>
                      </td>
                      <td class="px-4 py-3.5 text-muted">
                        <?= number_format((int) $tx['balance_before'], 0, ',', '.') ?> &rarr;
                        <strong class="text-ink"><?= number_format((int) $tx['balance_after'], 0, ',', '.') ?></strong>
                      </td>
                      <td class="px-4 py-3.5">
                        <div class="text-ink"><?= e((string) ($tx['description'] ?? '-')) ?></div>
                        <div class="text-[11px] text-muted">
                          <?= e(reward_format_wib((string) ($tx['created_at'] ?? ''))) ?>
                          <?= !empty($tx['adjusted_by_name']) ? ' • Oleh: ' . e((string) $tx['adjusted_by_name']) : '' ?>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </div>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
