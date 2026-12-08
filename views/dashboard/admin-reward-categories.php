<?php

declare(strict_types=1);

// Halaman Admin untuk mengelola master kategori reward.

$cats      = is_array($categories ?? null) ? $categories : [];
$editCat   = is_array($editingCategory ?? null) ? $editingCategory : null;
$old       = is_array($oldInput ?? null) ? $oldInput : [];
$isEditing = $editCat !== null;

$formName   = !empty($old) ? (string) ($old['name'] ?? '') : ($isEditing ? (string) ($editCat['name'] ?? '') : '');
$formDesc   = !empty($old) ? (string) ($old['description'] ?? '') : ($isEditing ? (string) ($editCat['description'] ?? '') : '');
$formActive = !empty($old)
    ? ((string) ($old['is_active'] ?? '1') === '1')
    : ($isEditing ? ((int) ($editCat['is_active'] ?? 1) === 1) : true);

$activeMenu       = 'reward_categories';
$topbarTitle      = 'Kategori Reward';
$topbarSubtitle   = 'Kelola master kategori untuk pengelompokan hadiah di platform Terranova.';
$topbarActionHtml = '<a href="/dashboard/admin-rewards.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Kembali ke Manajemen Reward</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <a href="/dashboard/admin-rewards.php" class="font-semibold hover:text-forest transition-colors">Manajemen Reward</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Kategori Reward</span>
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
      <!-- Form Tambah / Edit Kategori Reward -->
      <section class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200 h-fit">
        <h2 class="text-base sm:text-lg font-extrabold text-ink">
          <?= $isEditing ? 'Edit Kategori Reward' : 'Tambah Kategori Baru' ?>
        </h2>
        <p class="mt-1 text-xs text-muted">
          Kategori nonaktif tidak dapat dipilih untuk reward baru, namun reward lama tetap mempertahankan kategorinya.
        </p>

        <form action="/dashboard/admin-reward-categories.php" method="POST" class="mt-5 space-y-4">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>" />
          <?php if ($isEditing): ?>
            <input type="hidden" name="category_id" value="<?= (int) $editCat['id'] ?>" />
          <?php endif; ?>

          <div>
            <label for="reward-cat-name" class="block text-xs font-bold text-ink mb-1.5">
              Nama Kategori <span class="text-rose-600">*</span>
            </label>
            <input
              id="reward-cat-name"
              name="name"
              type="text"
              maxlength="100"
              required
              placeholder="Contoh: Produk Ramah Lingkungan"
              value="<?= e($formName) ?>"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
          </div>

          <div>
            <label for="reward-cat-desc" class="block text-xs font-bold text-ink mb-1.5">
              Deskripsi <span class="text-muted font-normal">(Opsional)</span>
            </label>
            <textarea
              id="reward-cat-desc"
              name="description"
              rows="3"
              maxlength="255"
              placeholder="Penjelasan singkat jenis reward dalam kategori ini..."
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e($formDesc) ?></textarea>
          </div>

          <div>
            <label for="reward-cat-active" class="block text-xs font-bold text-ink mb-1.5">Status</label>
            <select
              id="reward-cat-active"
              name="is_active"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30">
              <option value="1" <?= $formActive ? 'selected' : '' ?>>Aktif (Dapat dipilih)</option>
              <option value="0" <?= !$formActive ? 'selected' : '' ?>>Nonaktif</option>
            </select>
          </div>

          <div class="pt-2 flex items-center gap-2">
            <button
              type="submit"
              class="flex-1 py-2.5 px-4 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
              <?= $isEditing ? 'Simpan Perubahan' : 'Tambah Kategori' ?>
            </button>
            <?php if ($isEditing): ?>
              <a
                href="/dashboard/admin-reward-categories.php"
                class="py-2.5 px-4 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-ink hover:bg-bento transition-colors">
                Batal
              </a>
            <?php endif; ?>
          </div>
        </form>
      </section>

      <!-- Tabel Daftar Kategori Reward -->
      <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex items-center justify-between gap-2">
          <div>
            <h2 class="text-base sm:text-lg font-extrabold text-ink">Daftar Kategori Reward</h2>
            <p class="text-xs text-muted mt-0.5">Total <?= count($cats) ?> kategori terdaftar di sistem.</p>
          </div>
        </div>

        <?php if (empty($cats)): ?>
          <div class="p-10 text-center">
            <p class="text-sm font-bold text-ink">Belum ada kategori reward</p>
            <p class="mt-1 text-xs text-muted">Tambahkan kategori reward pertama melalui formulir di samping.</p>
          </div>
        <?php else: ?>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                  <th class="px-5 py-3.5">Kategori</th>
                  <th class="px-5 py-3.5">Status</th>
                  <th class="px-5 py-3.5">Dipakai</th>
                  <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <?php foreach ($cats as $cat): ?>
                  <?php
                  $cid        = (int) ($cat['id'] ?? 0);
                  $isActive   = ((int) ($cat['is_active'] ?? 1)) === 1;
                  $usedCount  = (int) ($cat['rewards_count'] ?? 0);
                  ?>
                  <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-4">
                      <div class="font-extrabold text-ink"><?= e((string) ($cat['name'] ?? '-')) ?></div>
                      <?php if (!empty($cat['description'])): ?>
                        <div class="text-[11px] text-muted mt-0.5"><?= e((string) $cat['description']) ?></div>
                      <?php endif; ?>
                    </td>
                    <td class="px-5 py-4">
                      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $isActive ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-700' ?>">
                        <?= $isActive ? 'Aktif' : 'Nonaktif' ?>
                      </span>
                    </td>
                    <td class="px-5 py-4 font-semibold text-ink"><?= $usedCount ?> Reward</td>
                    <td class="px-5 py-4 text-right">
                      <div class="inline-flex items-center gap-1.5">
                        <a
                          href="/dashboard/admin-reward-categories.php?edit=<?= $cid ?>"
                          class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-ink font-semibold hover:bg-bento transition-colors">
                          Edit
                        </a>

                        <form action="/dashboard/admin-reward-categories.php" method="POST" class="inline">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="toggle" />
                          <input type="hidden" name="category_id" value="<?= $cid ?>" />
                          <button
                            type="submit"
                            class="px-2.5 py-1.5 rounded-lg bg-bento text-forest font-semibold hover:bg-lime-accent/40 transition-colors cursor-pointer">
                            <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                          </button>
                        </form>

                        <?php if ($usedCount === 0): ?>
                          <form
                            action="/dashboard/admin-reward-categories.php"
                            method="POST"
                            class="inline"
                            data-delete-confirm
                            data-confirm-title="Hapus Kategori Reward?"
                            data-confirm-message="Kategori '<?= e((string) ($cat['name'] ?? '')) ?>' akan dihapus permanen. Lanjutkan?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete" />
                            <input type="hidden" name="category_id" value="<?= $cid ?>" />
                            <button
                              type="submit"
                              class="px-2.5 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 font-semibold hover:bg-rose-100 transition-colors cursor-pointer">
                              Hapus
                            </button>
                          </form>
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
    </div>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
