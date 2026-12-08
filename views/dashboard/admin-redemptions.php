<?php

declare(strict_types=1);

// Halaman Admin untuk memverifikasi kode voucher reward resmi dan membatalkan kode dengan pengembalian poin.

$counts       = is_array($itemCounts ?? null) ? $itemCounts : [];
$items        = is_array($itemsList ?? null) ? $itemsList : [];
$activeScope  = is_string($scope ?? null) ? $scope : 'official';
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
$topbarTitle      = 'Verifikasi & Moderasi Kode Reward';
$topbarSubtitle   = 'Verifikasi kode voucher reward resmi Terranova atau batalkan kode (Siap Dipakai / Kedaluwarsa) untuk mengembalikan poin.';
$topbarActionHtml = '<a href="/dashboard/admin-rewards.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Manajemen Reward</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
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

    <!-- Cakupan & Pencarian Kode (GET) -->
    <section class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div class="space-y-1.5">
        <div class="flex flex-wrap items-center gap-2">
          <a
            href="/dashboard/admin-redemptions.php<?= $activeFilter !== 'all' ? '?status=' . urlencode($activeFilter) : '' ?>"
            class="px-3.5 py-2 rounded-xl text-xs transition-colors <?= $activeScope === 'official' ? 'bg-forest text-white font-bold' : 'bg-white border border-slate-200 text-ink font-semibold hover:bg-bento' ?>">
            Reward Resmi Terranova
          </a>
          <a
            href="/dashboard/admin-redemptions.php?scope=all<?= $activeFilter !== 'all' ? '&status=' . urlencode($activeFilter) : '' ?>"
            class="px-3.5 py-2 rounded-xl text-xs transition-colors <?= $activeScope === 'all' ? 'bg-forest text-white font-bold' : 'bg-white border border-slate-200 text-ink font-semibold hover:bg-bento' ?>">
            Moderasi Semua Reward
          </a>
        </div>
        <p class="text-[11px] text-muted">
          <?= $activeScope === 'official' ? 'Menampilkan kode voucher dari reward resmi Terranova.' : 'Menampilkan kode voucher dari seluruh reward (Resmi Terranova &amp; Mitra).' ?>
        </p>
      </div>

      <form action="/dashboard/admin-redemptions.php" method="GET" class="flex flex-wrap items-center gap-2">
        <?php if ($activeScope !== 'official'): ?>
          <input type="hidden" name="scope" value="<?= e($activeScope) ?>" />
        <?php endif; ?>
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
      </form>
    </section>

    <div class="flex flex-wrap items-center gap-2">
      <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
        <?php
        $isActive = $activeFilter === $tabKey;
        $q        = array_filter([
            'scope'  => $activeScope !== 'official' ? $activeScope : null,
            'status' => $tabKey !== 'all' ? $tabKey : null,
            'code'   => $search !== '' ? $search : null,
        ]);
        $href = '/dashboard/admin-redemptions.php' . (!empty($q) ? '?' . http_build_query($q) : '');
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

    <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
      <?php if (empty($items)): ?>
        <div class="p-10 text-center">
          <p class="text-sm font-bold text-ink">Belum ada kode voucher pada filter ini</p>
          <p class="mt-1 text-xs text-muted">
            Kode voucher yang ditukarkan pengguna akan tampil di sini.
          </p>
        </div>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                <th class="px-5 py-3.5">Kode Voucher</th>
                <th class="px-5 py-3.5">Reward &amp; Penyedia</th>
                <th class="px-5 py-3.5">Pemilik</th>
                <th class="px-5 py-3.5">Status</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($items as $it): ?>
                <?php
                $itemId     = (int) ($it['item_id'] ?? 0);
                $code       = (string) ($it['code'] ?? '-');
                $status     = (string) ($it['item_status'] ?? 'Available');
                $isOfficial = (string) ($it['provider_role'] ?? '') === 'Admin';
                $canCancel  = in_array($status, ['Available', 'Expired'], true);

                $badgeCls = match ($status) {
                    'Available' => 'bg-emerald-100 text-emerald-900',
                    'Used'      => 'bg-sky-100 text-sky-900',
                    'Expired'   => 'bg-amber-100 text-amber-900',
                    'Cancelled' => 'bg-slate-100 text-slate-700',
                    default     => 'bg-bento text-muted',
                };
                ?>
                <tr class="hover:bg-slate-50/70">
                  <td class="px-5 py-4">
                    <div class="font-mono font-extrabold text-forest"><?= e($code) ?></div>
                    <div class="text-[11px] text-muted">Berlaku s/d: <?= e(reward_format_wib((string) ($it['expires_at'] ?? ''))) ?></div>
                  </td>
                  <td class="px-5 py-4">
                    <div class="font-bold text-ink"><?= e((string) ($it['reward_name_snapshot'] ?? '-')) ?></div>
                    <div class="text-[11px] text-muted">
                      <?= $isOfficial ? 'Resmi Terranova' : 'Mitra: ' . e((string) ($it['provider_name'] ?? '-')) ?>
                      • <?= number_format((int) ($it['unit_points_snapshot'] ?? 0), 0, ',', '.') ?> Poin
                    </div>
                  </td>
                  <td class="px-5 py-4">
                    <div class="font-semibold text-ink"><?= e((string) ($it['redeemer_name'] ?? '-')) ?></div>
                    <div class="text-[11px] text-muted"><?= e((string) ($it['redeemer_email'] ?? '-')) ?></div>
                  </td>
                  <td class="px-5 py-4">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $badgeCls ?>">
                      <?= e(redemption_item_status_label($status)) ?>
                    </span>
                  </td>
                  <td class="px-5 py-4 text-right">
                    <div class="inline-flex items-center gap-1.5">
                      <?php if ($status === 'Available'): ?>
                        <form
                          action="/dashboard/admin-redemptions.php"
                          method="POST"
                          class="inline"
                          data-delete-confirm
                          data-confirm-title="Verifikasi Kode Voucher?"
                          data-confirm-message="Tandai kode <?= e($code) ?> sebagai sudah dipakai? Aksi ini tidak dapat dibatalkan."
                          data-confirm-button="Ya, Tandai Dipakai">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="verify_code" />
                          <input type="hidden" name="item_id" value="<?= $itemId ?>" />
                          <input type="hidden" name="return_scope" value="<?= e($activeScope) ?>" />
                          <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                          <input type="hidden" name="return_search" value="<?= e($search) ?>" />
                          <button
                            type="submit"
                            class="px-3 py-1.5 rounded-lg bg-forest text-white font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
                            Tandai Dipakai
                          </button>
                        </form>
                      <?php endif; ?>

                      <?php if ($canCancel): ?>
                        <button
                          type="button"
                          class="js-open-cancel-refund px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 font-semibold hover:bg-rose-100 transition-colors cursor-pointer"
                          data-item-id="<?= $itemId ?>"
                          data-item-code="<?= e($code) ?>">
                          Batalkan &amp; Kembalikan Poin
                        </button>
                      <?php elseif ($status !== 'Available'): ?>
                        <span class="text-[11px] text-muted">—</span>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>

<?php ob_start(); ?>
<!-- Modal Pembatalan & Refund Item Penukaran oleh Admin -->
<div
  id="admin-cancel-refund-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="cancel-refund-title"
  class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ink/55 backdrop-blur-sm">
  <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 space-y-4">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h3 id="cancel-refund-title" class="text-base font-extrabold text-ink">Batalkan Kode &amp; Refund Poin</h3>
        <p id="cancel-refund-subtitle" class="text-xs text-muted mt-0.5">
          Poin akan dikembalikan ke saldo pengguna dan stok terbatas akan dipulihkan.
        </p>
      </div>
      <button
        id="cancel-refund-close-x"
        type="button"
        aria-label="Tutup modal"
        class="w-8 h-8 rounded-xl bg-bento text-muted hover:text-ink flex items-center justify-center cursor-pointer">
        &times;
      </button>
    </div>

    <form action="/dashboard/admin-redemptions.php" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="cancel_item" />
      <input type="hidden" name="item_id" id="cancel-refund-item-id" value="" />
      <input type="hidden" name="return_scope" value="<?= e($activeScope) ?>" />
      <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
      <input type="hidden" name="return_search" value="<?= e($search) ?>" />

      <div>
        <label for="cancel-refund-reason" class="block text-xs font-bold text-ink mb-1.5">
          Alasan Pembatalan (min. 5 karakter)
        </label>
        <textarea
          id="cancel-refund-reason"
          name="cancellation_reason"
          rows="3"
          required
          minlength="5"
          maxlength="255"
          placeholder="Contoh: Stok hadiah di mitra sedang kosong dan disepakati refund ke pengguna..."
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"></textarea>
      </div>

      <div class="flex items-center justify-end gap-2">
        <button
          id="cancel-refund-cancel"
          type="button"
          class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink hover:bg-bento cursor-pointer">
          Batal
        </button>
        <button
          type="submit"
          class="px-5 py-2 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 cursor-pointer">
          Konfirmasi Refund
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  (() => {
    const modal = document.getElementById("admin-cancel-refund-modal");
    const idInput = document.getElementById("cancel-refund-item-id");
    const titleEl = document.getElementById("cancel-refund-title");
    const reasonEl = document.getElementById("cancel-refund-reason");
    const closeX = document.getElementById("cancel-refund-close-x");
    const cancelBtn = document.getElementById("cancel-refund-cancel");
    if (!modal || !idInput || !reasonEl) return;

    const closeModal = () => {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
      document.body.classList.remove("overflow-hidden");
    };

    document.querySelectorAll(".js-open-cancel-refund").forEach((btn) => {
      btn.addEventListener("click", () => {
        idInput.value = btn.getAttribute("data-item-id") || "";
        const code = btn.getAttribute("data-item-code") || "";
        if (titleEl) titleEl.textContent = "Batalkan & Refund: " + code;
        reasonEl.value = "";
        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.body.classList.add("overflow-hidden");
        reasonEl.focus();
      });
    });

    if (closeX) closeX.addEventListener("click", closeModal);
    if (cancelBtn) cancelBtn.addEventListener("click", closeModal);
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && !modal.classList.contains("hidden")) closeModal();
    });
  })();
</script>
<?php
$pageModalsHtml = (string) ob_get_clean();
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
