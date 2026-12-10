<?php

declare(strict_types=1);

$tab         = is_string($activeTab ?? null) ? $activeTab : 'levels';
$levels      = is_array($levelsList ?? null) ? $levelsList : [];
$badgeCats   = is_array($badgeCategories ?? null) ? $badgeCategories : [];
$badges      = is_array($badgesList ?? null) ? $badgesList : [];
$evCats      = is_array($eventCategories ?? null) ? $eventCategories : [];
$editLvl     = is_array($editingLevel ?? null) ? $editingLevel : null;
$editCat     = is_array($editingCat ?? null) ? $editingCat : null;
$editBdg     = is_array($editingBadge ?? null) ? $editingBadge : null;

$criteriaLabel = static function (array $c): string {
    $type = (string) ($c['criteria_type'] ?? '');
    $thr  = number_format((int) ($c['threshold'] ?? 0), 0, ',', '.');
    return match ($type) {
        'completed_events'             => "Selesaikan {$thr} kegiatan",
        'total_earned_points'          => "Kumpulkan {$thr} Poin Earn",
        'completed_events_in_category' => "Selesaikan {$thr} kegiatan kategori " . (string) ($c['event_category_name'] ?? '-'),
        default                        => $type,
    };
};

$activeMenu       = 'gamification';
$topbarTitle      = 'Manajemen Level & Badge';
$topbarSubtitle   = 'Atur tingkatan level, kategori badge, ikon, serta kriteria pembukaan badge Volunteer.';
$topbarActionHtml = '<a href="/dashboard/admin-points.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Ledger &amp; Adjustment Poin</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Level &amp; Badge</span>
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

    <!-- Sub-navigasi Tab -->
    <div class="flex flex-wrap items-center gap-2">
      <a
        href="/dashboard/admin-gamification.php?tab=levels"
        class="px-4 py-2 rounded-xl text-xs transition-colors <?= $tab === 'levels' ? 'bg-forest text-white font-bold' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
        Master Level (<?= count($levels) ?>)
      </a>
      <a
        href="/dashboard/admin-gamification.php?tab=badge_categories"
        class="px-4 py-2 rounded-xl text-xs transition-colors <?= $tab === 'badge_categories' ? 'bg-forest text-white font-bold' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
        Kategori Badge (<?= count($badgeCats) ?>)
      </a>
      <a
        href="/dashboard/admin-gamification.php?tab=badges"
        class="px-4 py-2 rounded-xl text-xs transition-colors <?= $tab === 'badges' ? 'bg-forest text-white font-bold' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
        Badge &amp; Kriteria (<?= count($badges) ?>)
      </a>
    </div>

    <?php if ($tab === 'levels'): ?>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200 h-fit">
          <h2 class="text-base sm:text-lg font-extrabold text-ink">
            <?= $editLvl !== null ? 'Edit Level' : 'Tambah Level Baru' ?>
          </h2>
          <p class="mt-1 text-xs text-muted">
            Level dievaluasi otomatis dari total akumulasi poin Earn pengguna. Level 1 (0 poin) wajib selalu aktif.
          </p>

          <form action="/dashboard/admin-gamification.php" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="return_tab" value="levels" />
            <input type="hidden" name="action" value="<?= $editLvl !== null ? 'update_level' : 'create_level' ?>" />
            <?php if ($editLvl !== null): ?>
              <input type="hidden" name="level_id" value="<?= (int) $editLvl['id'] ?>" />
            <?php endif; ?>

            <div>
              <label for="lvl-name" class="block text-xs font-bold text-ink mb-1.5">Nama Level <span class="text-rose-600">*</span></label>
              <input
                id="lvl-name"
                type="text"
                name="name"
                required
                maxlength="100"
                value="<?= e($editLvl['name'] ?? '') ?>"
                placeholder="Contoh: Sapling"
                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            </div>

            <div>
              <label for="lvl-points" class="block text-xs font-bold text-ink mb-1.5">Minimum Poin Earn <span class="text-rose-600">*</span></label>
              <input
                id="lvl-points"
                type="number"
                name="min_total_points"
                min="0"
                required
                value="<?= e((string) ($editLvl['min_total_points'] ?? '')) ?>"
                placeholder="Contoh: 500"
                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            </div>

            <div>
              <label for="lvl-desc" class="block text-xs font-bold text-ink mb-1.5">Deskripsi</label>
              <textarea
                id="lvl-desc"
                name="description"
                rows="2"
                maxlength="255"
                class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e($editLvl['description'] ?? '') ?></textarea>
            </div>

            <div>
              <label for="lvl-img" class="block text-xs font-bold text-ink mb-1.5">Ikon Level <span class="text-muted font-normal">(Opsional)</span></label>
              <input
                id="lvl-img"
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
                data-image-preview-input="lvl-img-preview"
                class="block w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-muted file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-bento file:text-forest cursor-pointer" />
              <div
                id="lvl-img-preview"
                data-image-preview-box
                data-initial-src="<?= !empty($editLvl['image']) ? e(asset((string) $editLvl['image'])) : '' ?>"
                data-initial-alt="Ikon level saat ini"
                class="hidden"></div>
            </div>

            <div>
              <label for="lvl-active" class="block text-xs font-bold text-ink mb-1.5">Status</label>
              <select id="lvl-active" name="is_active" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink">
                <option value="1" <?= ($editLvl === null || !empty($editLvl['is_active'])) ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= ($editLvl !== null && empty($editLvl['is_active'])) ? 'selected' : '' ?>>Nonaktif</option>
              </select>
            </div>

            <div class="pt-2 flex items-center gap-2">
              <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover cursor-pointer">
                <?= $editLvl !== null ? 'Simpan Level' : 'Tambah Level' ?>
              </button>
              <?php if ($editLvl !== null): ?>
                <a href="/dashboard/admin-gamification.php?tab=levels" class="py-2.5 px-4 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink">Batal</a>
              <?php endif; ?>
            </div>
          </form>
        </section>

        <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden">
          <div class="p-5 border-b border-slate-100">
            <h2 class="text-base font-extrabold text-ink">Daftar Master Level</h2>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                  <th class="px-5 py-3">Level</th>
                  <th class="px-5 py-3">Min. Poin Earn</th>
                  <th class="px-5 py-3">Volunteer</th>
                  <th class="px-5 py-3">Status</th>
                  <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                <?php foreach ($levels as $lvl): ?>
                  <?php
                  $lid    = (int) ($lvl['id'] ?? 0);
                  $isAct  = ((int) ($lvl['is_active'] ?? 1)) === 1;
                  $minPts = (int) ($lvl['min_total_points'] ?? 0);
                  $uCnt   = (int) ($lvl['users_count'] ?? 0);
                  $hCnt   = (int) ($lvl['histories_count'] ?? 0);
                  ?>
                  <tr class="hover:bg-slate-50/70">
                    <td class="px-5 py-3.5">
                      <div class="font-extrabold text-ink"><?= e((string) ($lvl['name'] ?? '-')) ?></div>
                      <?php if (!empty($lvl['description'])): ?>
                        <div class="text-[11px] text-muted"><?= e((string) $lvl['description']) ?></div>
                      <?php endif; ?>
                    </td>
                    <td class="px-5 py-3.5 font-bold text-forest"><?= number_format($minPts, 0, ',', '.') ?> Poin</td>
                    <td class="px-5 py-3.5 text-ink"><?= number_format($uCnt, 0, ',', '.') ?> Akun</td>
                    <td class="px-5 py-3.5">
                      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $isAct ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-700' ?>">
                        <?= $isAct ? 'Aktif' : 'Nonaktif' ?>
                      </span>
                    </td>
                    <td class="px-5 py-3.5 text-right">
                      <div class="inline-flex items-center gap-1.5">
                        <a href="/dashboard/admin-gamification.php?tab=levels&edit_level=<?= $lid ?>" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-ink font-semibold hover:bg-bento">Edit</a>
                        <?php if ($minPts > 0 && $uCnt === 0 && $hCnt === 0): ?>
                          <form
                            action="/dashboard/admin-gamification.php"
                            method="POST"
                            class="inline"
                            data-delete-confirm
                            data-confirm-title="Hapus Level?"
                            data-confirm-message="Level '<?= e((string) ($lvl['name'] ?? '')) ?>' akan dihapus permanen. Lanjutkan?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="return_tab" value="levels" />
                            <input type="hidden" name="action" value="delete_level" />
                            <input type="hidden" name="level_id" value="<?= $lid ?>" />
                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 font-semibold hover:bg-rose-100 cursor-pointer">Hapus</button>
                          </form>
                        <?php endif; ?>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </section>
      </div>

    <?php elseif ($tab === 'badge_categories'): ?>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-4 bg-white rounded-2xl p-6 border border-slate-200 h-fit">
          <h2 class="text-base sm:text-lg font-extrabold text-ink">
            <?= $editCat !== null ? 'Edit Kategori Badge' : 'Tambah Kategori Badge' ?>
          </h2>
          <form action="/dashboard/admin-gamification.php" method="POST" class="mt-5 space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="return_tab" value="badge_categories" />
            <input type="hidden" name="action" value="<?= $editCat !== null ? 'update_badge_cat' : 'create_badge_cat' ?>" />
            <?php if ($editCat !== null): ?>
              <input type="hidden" name="category_id" value="<?= (int) $editCat['id'] ?>" />
            <?php endif; ?>

            <div>
              <label for="bc-name" class="block text-xs font-bold text-ink mb-1.5">Nama Kategori <span class="text-rose-600">*</span></label>
              <input id="bc-name" type="text" name="name" required maxlength="100" value="<?= e($editCat['name'] ?? '') ?>" placeholder="Contoh: Konsistensi Aksi" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink" />
            </div>

            <div>
              <label for="bc-desc" class="block text-xs font-bold text-ink mb-1.5">Deskripsi</label>
              <textarea id="bc-desc" name="description" rows="2" maxlength="255" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink"><?= e($editCat['description'] ?? '') ?></textarea>
            </div>

            <div>
              <label for="bc-active" class="block text-xs font-bold text-ink mb-1.5">Status</label>
              <select id="bc-active" name="is_active" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink">
                <option value="1" <?= ($editCat === null || !empty($editCat['is_active'])) ? 'selected' : '' ?>>Aktif</option>
                <option value="0" <?= ($editCat !== null && empty($editCat['is_active'])) ? 'selected' : '' ?>>Nonaktif</option>
              </select>
            </div>

            <div class="pt-2 flex items-center gap-2">
              <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover cursor-pointer">
                <?= $editCat !== null ? 'Simpan Kategori' : 'Tambah Kategori' ?>
              </button>
              <?php if ($editCat !== null): ?>
                <a href="/dashboard/admin-gamification.php?tab=badge_categories" class="py-2.5 px-4 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink">Batal</a>
              <?php endif; ?>
            </div>
          </form>
        </section>

        <section class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden">
          <div class="p-5 border-b border-slate-100">
            <h2 class="text-base font-extrabold text-ink">Daftar Kategori Badge</h2>
          </div>
          <?php if (empty($badgeCats)): ?>
            <div class="p-10 text-center text-xs text-muted">Belum ada kategori badge terdaftar.</div>
          <?php else: ?>
            <div class="overflow-x-auto">
              <table class="w-full text-left border-collapse text-xs">
                <thead>
                  <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Dipakai</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                  <?php foreach ($badgeCats as $bc): ?>
                    <?php
                    $bcid  = (int) ($bc['id'] ?? 0);
                    $bCnt  = (int) ($bc['badges_count'] ?? 0);
                    $isAct = ((int) ($bc['is_active'] ?? 1)) === 1;
                    ?>
                    <tr class="hover:bg-slate-50/70">
                      <td class="px-5 py-3.5">
                        <div class="font-extrabold text-ink"><?= e((string) $bc['name']) ?></div>
                        <?php if (!empty($bc['description'])): ?>
                          <div class="text-[11px] text-muted"><?= e((string) $bc['description']) ?></div>
                        <?php endif; ?>
                      </td>
                      <td class="px-5 py-3.5 text-ink"><?= $bCnt ?> Badge</td>
                      <td class="px-5 py-3.5">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $isAct ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-700' ?>">
                          <?= $isAct ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                      </td>
                      <td class="px-5 py-3.5 text-right">
                        <div class="inline-flex items-center gap-1.5">
                          <a href="/dashboard/admin-gamification.php?tab=badge_categories&edit_cat=<?= $bcid ?>" class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-ink font-semibold hover:bg-bento">Edit</a>
                          <?php if ($bCnt === 0): ?>
                            <form
                              action="/dashboard/admin-gamification.php"
                              method="POST"
                              class="inline"
                              data-delete-confirm
                              data-confirm-title="Hapus Kategori Badge?"
                              data-confirm-message="Kategori '<?= e((string) $bc['name']) ?>' akan dihapus permanen. Lanjutkan?">
                              <?= csrf_field() ?>
                              <input type="hidden" name="return_tab" value="badge_categories" />
                              <input type="hidden" name="action" value="delete_badge_cat" />
                              <input type="hidden" name="category_id" value="<?= $bcid ?>" />
                              <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 font-semibold hover:bg-rose-100 cursor-pointer">Hapus</button>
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

    <?php else: ?>
      <!-- Tab Badge & Kriteria -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section class="lg:col-span-5 bg-white rounded-2xl p-6 border border-slate-200 h-fit space-y-5">
          <div>
            <h2 class="text-base sm:text-lg font-extrabold text-ink">
              <?= $editBdg !== null ? 'Edit Badge: ' . e((string) $editBdg['name']) : 'Buat Badge Baru' ?>
            </h2>
            <p class="mt-1 text-xs text-muted">
              Badge aktif wajib memiliki minimal 1 kriteria pencapaian agar dapat dievaluasi otomatis oleh sistem.
            </p>
          </div>

          <form action="/dashboard/admin-gamification.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="return_tab" value="badges" />
            <input type="hidden" name="action" value="<?= $editBdg !== null ? 'update_badge' : 'create_badge' ?>" />
            <?php if ($editBdg !== null): ?>
              <input type="hidden" name="badge_id" value="<?= (int) $editBdg['id'] ?>" />
            <?php endif; ?>

            <div>
              <label for="bdg-cat" class="block text-xs font-bold text-ink mb-1.5">Kategori Badge <span class="text-rose-600">*</span></label>
              <select id="bdg-cat" name="category_id" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink">
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($badgeCats as $bc): ?>
                  <?php $bcid = (int) $bc['id']; ?>
                  <option value="<?= $bcid ?>" <?= ($editBdg !== null && (int) $editBdg['category_id'] === $bcid) ? 'selected' : '' ?>>
                    <?= e((string) $bc['name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div>
              <label for="bdg-name" class="block text-xs font-bold text-ink mb-1.5">Nama Badge <span class="text-rose-600">*</span></label>
              <input id="bdg-name" type="text" name="name" required maxlength="150" value="<?= e($editBdg['name'] ?? '') ?>" placeholder="Contoh: Penjaga Hutan" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink" />
            </div>

            <div>
              <label for="bdg-desc" class="block text-xs font-bold text-ink mb-1.5">Deskripsi <span class="text-rose-600">*</span></label>
              <textarea id="bdg-desc" name="description" rows="2" required class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink"><?= e($editBdg['description'] ?? '') ?></textarea>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div>
                <label for="bdg-logic" class="block text-xs font-bold text-ink mb-1.5">Logika Kriteria</label>
                <select id="bdg-logic" name="criteria_logic" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink">
                  <option value="AND" <?= ($editBdg['criteria_logic'] ?? 'AND') === 'AND' ? 'selected' : '' ?>>AND (Semua)</option>
                  <option value="OR" <?= ($editBdg['criteria_logic'] ?? '') === 'OR' ? 'selected' : '' ?>>OR (Salah satu)</option>
                </select>
              </div>
              <div>
                <label for="bdg-active" class="block text-xs font-bold text-ink mb-1.5">Status</label>
                <select id="bdg-active" name="is_active" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink">
                  <option value="1" <?= ($editBdg === null || !empty($editBdg['is_active'])) ? 'selected' : '' ?>>Aktif</option>
                  <option value="0" <?= ($editBdg !== null && empty($editBdg['is_active'])) ? 'selected' : '' ?>>Nonaktif</option>
                </select>
              </div>
            </div>

            <div>
              <label for="bdg-img" class="block text-xs font-bold text-ink mb-1.5">Ikon Badge <span class="text-muted font-normal">(Opsional)</span></label>
              <input
                id="bdg-img"
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
                data-image-preview-input="bdg-img-preview"
                class="block w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-muted file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-bento file:text-forest cursor-pointer" />
              <div
                id="bdg-img-preview"
                data-image-preview-box
                data-initial-src="<?= !empty($editBdg['image']) ? e(asset((string) $editBdg['image'])) : '' ?>"
                data-initial-alt="Ikon badge saat ini"
                class="hidden"></div>
            </div>

            <?php if ($editBdg === null): ?>
              <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
                <div class="text-xs font-extrabold text-ink">Kriteria Awal Badge</div>
                <div>
                  <label for="init-crit-type" class="block text-[11px] font-bold text-ink mb-1">Jenis Kriteria</label>
                  <select id="init-crit-type" name="criteria_type" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink">
                    <option value="completed_events">Jumlah Kegiatan Selesai (completed_events)</option>
                    <option value="total_earned_points">Total Poin Earn (total_earned_points)</option>
                    <option value="completed_events_in_category">Kegiatan Selesai per Kategori (completed_events_in_category)</option>
                  </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                  <div>
                    <label for="init-crit-thr" class="block text-[11px] font-bold text-ink mb-1">Target Angka <span class="text-rose-600">*</span></label>
                    <input id="init-crit-thr" type="number" name="threshold" min="1" required placeholder="Mis. 5" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink" />
                  </div>
                  <div>
                    <label for="init-crit-evcat" class="block text-[11px] font-bold text-ink mb-1">Kategori Event (Jika per kategori)</label>
                    <select id="init-crit-evcat" name="event_category_id" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink">
                      <option value="">-- Opsional --</option>
                      <?php foreach ($evCats as $ec): ?>
                        <option value="<?= (int) $ec['id'] ?>"><?= e((string) $ec['name']) ?></option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <div class="pt-1 flex items-center gap-2">
              <button type="submit" class="flex-1 py-2.5 px-4 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover cursor-pointer">
                <?= $editBdg !== null ? 'Simpan Badge' : 'Buat Badge' ?>
              </button>
              <?php if ($editBdg !== null): ?>
                <a href="/dashboard/admin-gamification.php?tab=badges" class="py-2.5 px-4 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink">Batal</a>
              <?php endif; ?>
            </div>
          </form>

          <?php if ($editBdg !== null): ?>
            <!-- Kelola Kriteria Tambahan saat Edit Badge -->
            <div class="pt-5 border-t border-slate-200 space-y-3">
              <h3 class="text-xs font-extrabold uppercase tracking-wider text-ink">Kriteria Terpasang (<?= e((string) $editBdg['criteria_logic']) ?>)</h3>
              <?php foreach ($editBdg['criteria'] as $c): ?>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between gap-2 text-xs">
                  <span class="font-semibold text-ink"><?= e($criteriaLabel($c)) ?></span>
                  <form
                    action="/dashboard/admin-gamification.php"
                    method="POST"
                    class="inline"
                    data-delete-confirm
                    data-confirm-title="Hapus Kriteria Badge?"
                    data-confirm-message="Kriteria '<?= e($criteriaLabel($c)) ?>' akan dihapus dari badge ini. Lanjutkan?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="return_tab" value="badges" />
                    <input type="hidden" name="action" value="delete_criterion" />
                    <input type="hidden" name="badge_id" value="<?= (int) $editBdg['id'] ?>" />
                    <input type="hidden" name="criterion_id" value="<?= (int) $c['id'] ?>" />
                    <button type="submit" class="text-rose-600 font-bold hover:underline cursor-pointer">Hapus</button>
                  </form>
                </div>
              <?php endforeach; ?>

              <form action="/dashboard/admin-gamification.php" method="POST" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                <?= csrf_field() ?>
                <input type="hidden" name="return_tab" value="badges" />
                <input type="hidden" name="action" value="add_criterion" />
                <input type="hidden" name="badge_id" value="<?= (int) $editBdg['id'] ?>" />
                <div class="text-[11px] font-bold text-ink">+ Tambah Kriteria Baru</div>
                <select name="criteria_type" class="w-full px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink">
                  <option value="completed_events">Jumlah Kegiatan Selesai</option>
                  <option value="total_earned_points">Total Poin Diperoleh</option>
                  <option value="completed_events_in_category">Kegiatan Selesai di Kategori Tertentu</option>
                </select>
                <div class="grid grid-cols-2 gap-2">
                  <input type="number" name="threshold" min="1" required placeholder="Target (>0)" class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink" />
                  <select name="event_category_id" class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink">
                    <option value="">-- Kategori Kegiatan (khusus kriteria kategori) --</option>
                    <?php foreach ($evCats as $ec): ?>
                      <option value="<?= (int) $ec['id'] ?>"><?= e((string) $ec['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <button type="submit" class="w-full py-2 rounded-xl bg-bento text-forest text-xs font-bold hover:bg-lime-accent/40 cursor-pointer">
                  Tambah Kriteria
                </button>
              </form>
            </div>
          <?php endif; ?>
        </section>

        <section class="lg:col-span-7 space-y-4">
          <?php if (empty($badges)): ?>
            <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center text-xs text-muted">
              Belum ada badge terdaftar. Buat kategori badge terlebih dahulu lalu tambahkan badge baru.
            </div>
          <?php else: ?>
            <?php foreach ($badges as $b): ?>
              <?php
              $bid    = (int) ($b['id'] ?? 0);
              $isAct  = ((int) ($b['is_active'] ?? 1)) === 1;
              $owners = (int) ($b['owners_count'] ?? 0);
              ?>
              <article class="bg-white rounded-2xl p-5 border border-slate-200 space-y-3">
                <div class="flex items-start justify-between gap-3">
                  <div class="space-y-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase <?= $isAct ? 'bg-emerald-100 text-emerald-900' : 'bg-slate-100 text-slate-700' ?>">
                        <?= $isAct ? 'Aktif' : 'Nonaktif' ?>
                      </span>
                      <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[10px] font-bold">
                        <?= e((string) ($b['category_name'] ?? '-')) ?>
                      </span>
                      <span class="text-[11px] font-semibold text-muted">Diraih: <?= $owners ?> Volunteer</span>
                    </div>
                    <h3 class="text-base font-extrabold text-ink"><?= e((string) $b['name']) ?></h3>
                    <p class="text-xs text-muted"><?= e((string) $b['description']) ?></p>
                  </div>

                  <div class="flex items-center gap-1.5 shrink-0">
                    <a href="/dashboard/admin-gamification.php?tab=badges&edit_badge=<?= $bid ?>" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs font-semibold text-ink hover:bg-bento">Edit &amp; Kriteria</a>
                    <?php if ($owners === 0): ?>
                      <form
                        action="/dashboard/admin-gamification.php"
                        method="POST"
                        class="inline"
                        data-delete-confirm
                        data-confirm-title="Hapus Badge?"
                        data-confirm-message="Badge '<?= e((string) $b['name']) ?>' akan dihapus permanen. Lanjutkan?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="return_tab" value="badges" />
                        <input type="hidden" name="action" value="delete_badge" />
                        <input type="hidden" name="badge_id" value="<?= $bid ?>" />
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-xs font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer">Hapus</button>
                      </form>
                    <?php endif; ?>
                  </div>
                </div>

                <div class="pt-2 border-t border-slate-100 flex flex-wrap items-center gap-1.5 text-[11px]">
                  <span class="font-bold text-ink">Syarat (<?= e((string) $b['criteria_logic']) ?>):</span>
                  <?php foreach ($b['criteria'] as $c): ?>
                    <span class="px-2 py-0.5 rounded-md bg-slate-50 border border-slate-200 text-ink">
                      <?= e($criteriaLabel($c)) ?>
                    </span>
                  <?php endforeach; ?>
                </div>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </section>
      </div>
    <?php endif; ?>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
