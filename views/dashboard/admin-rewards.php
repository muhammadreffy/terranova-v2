<?php

declare(strict_types=1);

// Halaman Admin untuk meninjau pengajuan reward Mitra serta mengelola reward resmi Terranova.

$counts       = is_array($rewardCounts ?? null) ? $rewardCounts : [];
$rewards      = is_array($rewardsList ?? null) ? $rewardsList : [];
$activeFilter = is_string($statusFilter ?? null) ? $statusFilter : 'all';

$filterTabs = [
    'all'      => ['label' => 'Semua', 'count' => (int) ($counts['total'] ?? 0)],
    'Pending'  => ['label' => 'Menunggu Tinjauan', 'count' => (int) ($counts['Pending'] ?? 0)],
    'Active'   => ['label' => 'Aktif', 'count' => (int) ($counts['Active'] ?? 0)],
    'Rejected' => ['label' => 'Ditolak', 'count' => (int) ($counts['Rejected'] ?? 0)],
    'Inactive' => ['label' => 'Nonaktif', 'count' => (int) ($counts['Inactive'] ?? 0)],
];

$activeMenu       = 'rewards';
$topbarTitle      = 'Manajemen & Peninjauan Reward';
$topbarSubtitle   = 'Tinjau pengajuan reward Mitra, kelola reward resmi Terranova, serta atur status aktifnya.';
$topbarActionHtml = '<a href="/dashboard/admin-reward-categories.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Kategori Reward</a>'
    . '<a href="/dashboard/admin-reward-form.php" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors"><span>+ Buat Reward Resmi</span></a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Manajemen Reward</span>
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
        $href     = $tabKey === 'all' ? '/dashboard/admin-rewards.php' : '/dashboard/admin-rewards.php?status=' . urlencode($tabKey);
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
      <?php if (empty($rewards)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada reward pada filter ini</p>
          <p class="mt-1 text-xs text-muted">
            Reward resmi maupun pengajuan dari Mitra akan muncul di daftar ini.
          </p>
        </div>
      <?php else: ?>
        <?php foreach ($rewards as $rw): ?>
          <?php
          $rwId       = (int) ($rw['id'] ?? 0);
          $rwStatus   = (string) ($rw['status'] ?? 'Pending');
          $rwName     = (string) ($rw['name'] ?? '-');
          $isOfficial = (string) ($rw['provider_role'] ?? '') === 'Admin';
          $stockQty   = $rw['stock_quantity'] !== null ? (int) $rw['stock_quantity'] : null;

          $badgeCls = match ($rwStatus) {
              'Active'   => 'bg-emerald-100 text-emerald-900',
              'Pending'  => 'bg-amber-100 text-amber-900',
              'Rejected' => 'bg-rose-100 text-rose-800',
              default    => 'bg-slate-100 text-slate-700',
          };
          ?>
          <article class="bg-white rounded-2xl p-5 border border-slate-200 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
              <div class="flex items-start gap-4 min-w-0">
                <?php if (!empty($rw['image'])): ?>
                  <img
                    src="<?= e(asset((string) $rw['image'])) ?>"
                    alt="<?= e($rwName) ?>"
                    data-lightbox-src="<?= e(asset((string) $rw['image'])) ?>"
                    data-lightbox-title="<?= e($rwName) ?>"
                    class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0 hidden sm:block cursor-zoom-in hover:opacity-90 transition" />
                <?php endif; ?>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $badgeCls ?>">
                      <?= e(reward_status_label($rwStatus)) ?>
                    </span>
                    <span class="px-2 py-0.5 rounded-md <?= $isOfficial ? 'bg-forest text-white' : 'bg-bento text-forest' ?> text-[10px] font-bold">
                      <?= $isOfficial ? 'Resmi Terranova' : 'Mitra: ' . e((string) ($rw['provider_name'] ?? '-')) ?>
                    </span>
                    <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-ink text-[10px] font-bold">
                      <?= e((string) ($rw['category_name'] ?? '-')) ?>
                    </span>
                    <?php if (!empty($rw['is_featured'])): ?>
                      <span class="px-2 py-0.5 rounded-md bg-lime-accent text-ink text-[10px] font-extrabold">Unggulan</span>
                    <?php endif; ?>
                  </div>

                  <h2 class="mt-1.5 text-base font-extrabold text-ink truncate">
                    <?= e($rwName) ?>
                  </h2>

                  <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                    <span class="font-bold text-forest"><?= e(number_format((int) ($rw['points_price'] ?? 0), 0, ',', '.')) ?> Poin</span>
                    <span>•</span>
                    <span>Stok: <strong class="text-ink"><?= $stockQty !== null ? number_format($stockQty, 0, ',', '.') . ' Unit' : 'Tanpa Batas' ?></strong></span>
                    <span>•</span>
                    <span><?= e(reward_type_label((string) ($rw['reward_type'] ?? 'Physical'))) ?></span>
                    <span>•</span>
                    <span>Berlaku <?= (int) ($rw['voucher_validity_days'] ?? 30) ?> Hari</span>
                  </div>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a
                  href="/dashboard/admin-reward-form.php?id=<?= $rwId ?>"
                  class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">
                  Detail &amp; Edit
                </a>

                <?php if ($rwStatus === 'Pending'): ?>
                  <form action="/dashboard/admin-rewards.php" method="POST" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="approve" />
                    <input type="hidden" name="reward_id" value="<?= $rwId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
                      Setujui &amp; Aktifkan
                    </button>
                  </form>

                  <button
                    type="button"
                    class="js-open-reject-reward px-3.5 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition-colors cursor-pointer"
                    data-reward-id="<?= $rwId ?>"
                    data-reward-name="<?= e($rwName) ?>">
                    Tolak
                  </button>
                <?php elseif (in_array($rwStatus, ['Active', 'Inactive'], true)): ?>
                  <form
                    action="/dashboard/admin-rewards.php"
                    method="POST"
                    class="inline"
                    data-delete-confirm
                    data-confirm-title="<?= $rwStatus === 'Active' ? 'Nonaktifkan Reward?' : 'Aktifkan Reward?' ?>"
                    data-confirm-message="<?= $rwStatus === 'Active'
                        ? 'Reward ini akan disembunyikan dari Katalog Volunteer (voucher yang sudah terbit tetap berlaku).'
                        : 'Reward ini akan ditampilkan kembali di Katalog Volunteer.' ?>"
                    data-confirm-button="<?= $rwStatus === 'Active' ? 'Ya, Nonaktifkan' : 'Ya, Aktifkan' ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle_active" />
                    <input type="hidden" name="reward_id" value="<?= $rwId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors cursor-pointer">
                      <?= $rwStatus === 'Active' ? 'Nonaktifkan' : 'Aktifkan' ?>
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

            <?php if ($rwStatus === 'Rejected' && !empty($rw['latest_rejection_reason'])): ?>
              <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
                <strong class="font-bold">Alasan Penolakan:</strong> <?= e((string) $rw['latest_rejection_reason']) ?>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

<?php ob_start(); ?>
<!-- Modal Alasan Penolakan Reward Partner -->
<div
  id="admin-reject-reward-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="reject-reward-title"
  class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ink/55 backdrop-blur-sm">
  <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 space-y-4">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h3 id="reject-reward-title" class="text-base font-extrabold text-ink">Tolak Pengajuan Reward</h3>
        <p id="reject-reward-subtitle" class="text-xs text-muted mt-0.5">
          Berikan catatan perbaikan agar Partner dapat merevisi dan mengajukan ulang.
        </p>
      </div>
      <button
        id="reject-reward-close-x"
        type="button"
        aria-label="Tutup modal"
        class="w-8 h-8 rounded-xl bg-bento text-muted hover:text-ink flex items-center justify-center cursor-pointer">
        &times;
      </button>
    </div>

    <form action="/dashboard/admin-rewards.php" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="reject" />
      <input type="hidden" name="reward_id" id="reject-reward-id" value="" />
      <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />

      <div>
        <label for="reject-reward-reason" class="block text-xs font-bold text-ink mb-1.5">
          Alasan Penolakan (min. 10 karakter)
        </label>
        <textarea
          id="reject-reward-reason"
          name="rejection_reason"
          rows="4"
          required
          minlength="10"
          maxlength="2000"
          placeholder="Contoh: Syarat & ketentuan penukaran belum mencantumkan lokasi cabang yang berlaku..."
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"></textarea>
      </div>

      <div class="flex items-center justify-end gap-2">
        <button
          id="reject-reward-cancel"
          type="button"
          class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink hover:bg-bento cursor-pointer">
          Batal
        </button>
        <button
          type="submit"
          class="px-5 py-2 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 cursor-pointer">
          Tolak Reward
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  (() => {
    const modal = document.getElementById("admin-reject-reward-modal");
    const idInput = document.getElementById("reject-reward-id");
    const titleEl = document.getElementById("reject-reward-title");
    const reasonEl = document.getElementById("reject-reward-reason");
    const closeX = document.getElementById("reject-reward-close-x");
    const cancelBtn = document.getElementById("reject-reward-cancel");
    if (!modal || !idInput || !reasonEl) return;

    const closeModal = () => {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
      document.body.classList.remove("overflow-hidden");
    };

    document.querySelectorAll(".js-open-reject-reward").forEach((btn) => {
      btn.addEventListener("click", () => {
        idInput.value = btn.getAttribute("data-reward-id") || "";
        const rwName = btn.getAttribute("data-reward-name") || "Reward";
        if (titleEl) titleEl.textContent = "Tolak Reward: " + rwName;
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
