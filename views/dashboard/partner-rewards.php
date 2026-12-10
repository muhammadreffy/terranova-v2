<?php

declare(strict_types=1);

// Daftar reward milik Mitra lengkap dengan filter status, catatan penolakan, dan tombol aktif/nonaktif.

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
$topbarTitle      = 'Reward Mitra Saya';
$topbarSubtitle   = 'Kelola penawaran reward mitra Anda, pantau tinjauan Admin, serta atur harga poin dan stok.';
$topbarActionHtml = '<a href="/dashboard/partner-reward-form.php" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors"><span>+ Ajukan Reward Baru</span></a>';

require __DIR__ . '/../partials/dashboard/partner-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/partner.php" class="font-semibold hover:text-forest transition-colors">Dasbor Mitra</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Reward Saya</span>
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
        $href     = $tabKey === 'all' ? '/dashboard/partner-rewards.php' : '/dashboard/partner-rewards.php?status=' . urlencode($tabKey);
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
            Mulai ajukan reward pertama bisnis Anda melalui tombol "+ Ajukan Reward Baru".
          </p>
        </div>
      <?php else: ?>
        <?php foreach ($rewards as $rw): ?>
          <?php
          $rwId     = (int) ($rw['id'] ?? 0);
          $rwStatus = (string) ($rw['status'] ?? 'Pending');
          $rwName   = (string) ($rw['name'] ?? '-');
          $stockQty = $rw['stock_quantity'] !== null ? (int) $rw['stock_quantity'] : null;

          $badgeCls = match ($rwStatus) {
              'Active'   => 'bg-emerald-100 text-emerald-900',
              'Pending'  => 'bg-amber-100 text-amber-900',
              'Rejected' => 'bg-rose-100 text-rose-800',
              default    => 'bg-slate-100 text-slate-700',
          };
          ?>
          <article class="bg-white rounded-2xl p-5 border border-slate-200 space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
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
                    <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[10px] font-bold">
                      <?= e((string) ($rw['category_name'] ?? '-')) ?>
                    </span>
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
                  </div>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a
                  href="/dashboard/partner-reward-form.php?id=<?= $rwId ?>"
                  class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">
                  <?= $rwStatus === 'Rejected' ? 'Perbaiki & Ajukan Ulang' : 'Edit / Histori' ?>
                </a>

                <?php if (in_array($rwStatus, ['Active', 'Inactive'], true)): ?>
                  <form
                    action="/dashboard/partner-rewards.php"
                    method="POST"
                    class="inline"
                    data-delete-confirm
                    data-confirm-title="<?= $rwStatus === 'Active' ? 'Nonaktifkan Reward?' : 'Aktifkan Reward?' ?>"
                    data-confirm-message="<?= $rwStatus === 'Active'
                        ? 'Reward ini akan disembunyikan sementara dari Katalog Volunteer (kode voucher yang sudah terbit tetap berlaku).'
                        : 'Reward ini akan ditampilkan kembali di Katalog Volunteer untuk ditukarkan dengan poin.' ?>"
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
                <strong class="font-bold">Catatan Penolakan Admin:</strong> <?= e((string) $rw['latest_rejection_reason']) ?>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/partner-shell-end.php';
