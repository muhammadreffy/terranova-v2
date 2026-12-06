<?php

declare(strict_types=1);

$cats      = is_array($categories ?? null) ? $categories : [];
$editCat   = is_array($editingCategory ?? null) ? $editingCategory : null;
$old       = is_array($oldInput ?? null) ? $oldInput : [];
$isEditing = $editCat !== null;

$formName   = !empty($old) ? (string) ($old['name'] ?? '') : ($isEditing ? (string) ($editCat['name'] ?? '') : '');
$formDesc   = !empty($old) ? (string) ($old['description'] ?? '') : ($isEditing ? (string) ($editCat['description'] ?? '') : '');
$formActive = !empty($old)
    ? ((string) ($old['is_active'] ?? '1') === '1')
    : ($isEditing ? ((int) ($editCat['is_active'] ?? 1) === 1) : true);

$activeMenu       = 'categories';
$topbarTitle      = 'Kategori Kegiatan Lingkungan';
$topbarSubtitle   = 'Kelola master kategori untuk pengelompokan kegiatan di platform Terranova.';
$topbarActionHtml = '<a href="/dashboard/admin-events.php" class="px-3.5 py-2 rounded-xl bg-bento text-forest text-xs font-bold hover:bg-lime-accent/40 transition-colors">Manajemen Kegiatan</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Kategori Kegiatan</span>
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
      <!-- Form Tambah / Edit Kategori -->
      <section class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200 h-fit">
        <h2 class="text-base sm:text-lg font-extrabold text-ink">
          <?= $isEditing ? 'Edit Kategori Kegiatan' : 'Tambah Kategori Baru' ?>
        </h2>
        <p class="mt-1 text-xs text-muted">
          Kategori nonaktif tidak dapat dipilih untuk kegiatan baru, namun relasi pada kegiatan lama tetap aman.
        </p>

        <form action="/dashboard/admin-event-categories.php" method="POST" class="mt-5 space-y-4">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>" />
          <?php if ($isEditing): ?>
            <input type="hidden" name="category_id" value="<?= (int) $editCat['id'] ?>" />
          <?php endif; ?>

          <div>
            <label for="cat-name" class="block text-xs font-bold text-ink mb-1.5">
              Nama Kategori <span class="text-rose-600">*</span>
            </label>
            <input
              id="cat-name"
              name="name"
              type="text"
              maxlength="100"
              required
              placeholder="Contoh: Tanam Pohon"
              value="<?= e($formName) ?>"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
          </div>

          <div>
            <label for="cat-desc" class="block text-xs font-bold text-ink mb-1.5">
              Deskripsi <span class="text-muted font-normal">(Opsional)</span>
            </label>
            <textarea
              id="cat-desc"
              name="description"
              rows="3"
              maxlength="255"
              placeholder="Penjelasan singkat ruang lingkup kategori..."
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm text-ink focus:outline-none focus:bg-white focus:border-forest"><?= e($formDesc) ?></textarea>
          </div>

          <div>
            <label for="cat-active" class="block text-xs font-bold text-ink mb-1.5">Status</label>
            <select
              id="cat-active"
              name="is_active"
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-300 text-sm text-ink focus:outline-none focus:bg-white focus:border-forest">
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
                href="/dashboard/admin-event-categories.php"
                class="py-2.5 px-4 rounded-xl bg-surface border border-black/10 text-xs sm:text-sm font-semibold text-ink hover:bg-bento transition-colors">
                Batal
              </a>
            <?php endif; ?>
          </div>
        </form>
      </section>

      <!-- Daftar Kategori -->
      <section class="lg:col-span-8 bg-white rounded-2xl p-6 border border-slate-200">
        <div class="flex items-center justify-between gap-2 pb-4 border-b border-gray-100">
          <div>
            <h2 class="text-base sm:text-lg font-extrabold text-ink">Daftar Kategori (<?= count($cats) ?>)</h2>
            <p class="text-xs text-muted mt-0.5">Kelola status aktif atau perbarui deskripsi kategori kegiatan.</p>
          </div>
        </div>

        <div class="mt-4 space-y-3">
          <?php if (empty($cats)): ?>
            <div class="p-8 rounded-2xl bg-slate-50 border border-slate-200 text-center">
              <p class="text-sm font-bold text-ink">Belum ada kategori kegiatan</p>
              <p class="mt-1 text-xs text-muted">Tambahkan kategori pertama melalui formulir di samping agar Admin dan Partner dapat membuat kegiatan.</p>
            </div>
          <?php else: ?>
            <?php foreach ($cats as $cat): ?>
              <?php
              $cId       = (int) ($cat['id'] ?? 0);
              $isAct     = ((int) ($cat['is_active'] ?? 0)) === 1;
              $usedCount = (int) ($cat['events_count'] ?? 0);
              ?>
              <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $isAct ? 'bg-emerald-100 text-emerald-900' : 'bg-bento text-muted' ?>">
                      <?= $isAct ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                    <span class="text-sm font-extrabold text-ink"><?= e((string) ($cat['name'] ?? '-')) ?></span>
                    <span class="text-[11px] text-muted">• <?= $usedCount ?> kegiatan</span>
                  </div>
                  <?php if (!empty($cat['description'])): ?>
                    <p class="mt-1 text-xs text-muted"><?= e((string) $cat['description']) ?></p>
                  <?php endif; ?>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                  <a
                    href="/dashboard/admin-event-categories.php?edit=<?= $cId ?>"
                    class="px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink hover:bg-bento transition-colors">
                    Edit
                  </a>

                  <form action="/dashboard/admin-event-categories.php" method="POST" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle" />
                    <input type="hidden" name="category_id" value="<?= $cId ?>" />
                    <button
                      type="submit"
                      class="px-3 py-1.5 rounded-xl bg-bento text-xs font-semibold text-forest hover:bg-lime-accent/40 transition-colors cursor-pointer">
                      <?= $isAct ? 'Nonaktifkan' : 'Aktifkan' ?>
                    </button>
                  </form>

                  <?php if ($usedCount === 0): ?>
                    <form
                      action="/dashboard/admin-event-categories.php"
                      method="POST"
                      class="inline"
                      data-delete-confirm
                      data-confirm-title="Hapus Kategori Kegiatan"
                      data-confirm-message="Apakah Anda yakin ingin menghapus kategori &quot;<?= e((string) ($cat['name'] ?? '-')) ?>&quot;? Tindakan ini tidak dapat dibatalkan.">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete" />
                      <input type="hidden" name="category_id" value="<?= $cId ?>" />
                      <button
                        type="submit"
                        class="px-3 py-1.5 rounded-xl bg-surface border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors cursor-pointer">
                        Hapus
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </section>
    </div>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
