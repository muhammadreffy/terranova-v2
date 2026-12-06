<?php

declare(strict_types=1);

$rw        = is_array($reward ?? null) ? $reward : null;
$isEditing = $rw !== null;
$formRole  = 'Admin';

$priceHists = is_array($rw['price_histories'] ?? null) ? $rw['price_histories'] : [];
$stockHists = is_array($rw['stock_histories'] ?? null) ? $rw['stock_histories'] : [];

$activeMenu       = 'rewards';
$topbarTitle      = $isEditing ? 'Detail & Edit Reward' : 'Buat Reward Resmi Terranova';
$topbarSubtitle   = $isEditing
    ? 'Perbarui detail, harga poin, atau stok reward (setiap perubahan harga/stok otomatis tercatat di histori).'
    : 'Buat hadiah resmi platform yang langsung aktif di Katalog Volunteer.';
$topbarActionHtml = '<a href="/dashboard/admin-rewards.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Kembali ke Daftar Reward</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
  <div class="max-w-5xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <a href="/dashboard/admin-rewards.php" class="font-semibold hover:text-forest transition-colors">Manajemen Reward</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink"><?= $isEditing ? e((string) $rw['name']) : 'Buat Reward Resmi' ?></span>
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

    <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200">
      <form
        action="/dashboard/admin-reward-form.php<?= $isEditing ? '?id=' . (int) $rw['id'] : '' ?>"
        method="POST"
        enctype="multipart/form-data"
        class="space-y-5">
        <?= csrf_field() ?>
        <?php if ($isEditing): ?>
          <input type="hidden" name="reward_id" value="<?= (int) $rw['id'] ?>" />
        <?php endif; ?>

        <?php require __DIR__ . '/../partials/dashboard/reward-form-fields.php'; ?>

        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-2">
            <label for="admin-target-status" class="text-xs font-bold text-ink">Status Reward:</label>
            <select
              id="admin-target-status"
              name="target_status"
              class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink">
              <option value="Active" <?= ($rw['status'] ?? 'Active') === 'Active' ? 'selected' : '' ?>>Active (Tampil di Katalog)</option>
              <option value="Inactive" <?= ($rw['status'] ?? '') === 'Inactive' ? 'selected' : '' ?>>Inactive (Disembunyikan)</option>
            </select>
          </div>

          <div class="flex items-center gap-2">
            <a
              href="/dashboard/admin-rewards.php"
              class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-ink text-xs sm:text-sm font-semibold hover:bg-bento transition-colors">
              Batal
            </a>
            <button
              type="submit"
              class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
              <?= $isEditing ? 'Simpan Perubahan' : 'Publikasikan Reward' ?>
            </button>
          </div>
        </div>
      </form>
    </section>

    <?php if ($isEditing): ?>
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Histori Perubahan Harga Poin -->
        <section class="bg-white rounded-2xl p-6 border border-slate-200 space-y-3">
          <h3 class="text-sm font-extrabold text-ink">Histori Perubahan Harga Poin</h3>
          <?php if (empty($priceHists)): ?>
            <p class="text-xs text-muted">Belum ada perubahan harga sejak reward dibuat.</p>
          <?php else: ?>
            <div class="space-y-2.5">
              <?php foreach ($priceHists as $ph): ?>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                  <div class="font-bold text-ink">
                    <?= number_format((int) $ph['old_price'], 0, ',', '.') ?> &rarr;
                    <span class="text-forest"><?= number_format((int) $ph['new_price'], 0, ',', '.') ?> Poin</span>
                  </div>
                  <div class="text-[11px] text-muted mt-0.5">
                    Oleh <?= e((string) ($ph['changer_name'] ?? '-')) ?> • <?= e(reward_format_wib((string) $ph['created_at'])) ?>
                    <?= !empty($ph['reason']) ? ' — ' . e((string) $ph['reason']) : '' ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>

        <!-- Histori Perubahan Stok -->
        <section class="bg-white rounded-2xl p-6 border border-slate-200 space-y-3">
          <h3 class="text-sm font-extrabold text-ink">Histori Perubahan Stok</h3>
          <?php if (empty($stockHists)): ?>
            <p class="text-xs text-muted">Belum ada catatan perubahan stok (stok tanpa batas).</p>
          <?php else: ?>
            <div class="space-y-2.5">
              <?php foreach ($stockHists as $sh): ?>
                <?php
                $oldQ = $sh['old_quantity'] !== null ? number_format((int) $sh['old_quantity'], 0, ',', '.') : 'Tanpa Batas';
                $newQ = $sh['new_quantity'] !== null ? number_format((int) $sh['new_quantity'], 0, ',', '.') : 'Tanpa Batas';
                ?>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs">
                  <div class="font-bold text-ink">
                    <?= $oldQ ?> &rarr; <span class="text-forest"><?= $newQ ?></span>
                    <span class="ml-1.5 px-2 py-0.5 rounded bg-bento text-forest text-[10px]"><?= e((string) $sh['change_source']) ?></span>
                  </div>
                  <div class="text-[11px] text-muted mt-0.5">
                    Oleh <?= e((string) ($sh['changer_name'] ?? 'Sistem')) ?> • <?= e(reward_format_wib((string) $sh['created_at'])) ?>
                    <?= !empty($sh['reason']) ? ' — ' . e((string) $sh['reason']) : '' ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </section>
      </div>
    <?php endif; ?>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
