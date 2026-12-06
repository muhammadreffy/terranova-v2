<?php

declare(strict_types=1);

// Partial isian form buat/edit reward yang dipakai bareng oleh Admin dan Partner (biar nggak duplikat markup).

$rw       = is_array($reward ?? null) ? $reward : null;
$isEdit   = $rw !== null;
$isAdmin  = ($formRole ?? 'Partner') === 'Admin';
$errs     = is_array($fieldErrors ?? null) ? $fieldErrors : [];
$old      = is_array($oldInput ?? null) ? $oldInput : [];
$cats     = is_array($categories ?? null) ? $categories : [];
$lvls     = is_array($levels ?? null) ? $levels : [];

$val = static function (string $key, string $default = '') use ($old, $rw): string {
    if (array_key_exists($key, $old)) {
        return (string) $old[$key];
    }
    if ($rw !== null && array_key_exists($key, $rw) && $rw[$key] !== null) {
        return (string) $rw[$key];
    }
    return $default;
};

$valStartsAt = array_key_exists('starts_at', $old)
    ? (string) $old['starts_at']
    : ($isEdit ? reward_utc_to_local_input($rw['starts_at'] ?? null) : '');
$valEndsAt = array_key_exists('ends_at', $old)
    ? (string) $old['ends_at']
    : ($isEdit ? reward_utc_to_local_input($rw['ends_at'] ?? null) : '');
$valFeatured = array_key_exists('is_featured', $old)
    ? (bool) $old['is_featured']
    : ($isEdit && !empty($rw['is_featured']));
?>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
  <div>
    <label for="rw-name" class="block text-xs font-bold text-ink mb-1.5">
      Nama Reward <span class="text-rose-600">*</span>
    </label>
    <input
      id="rw-name"
      type="text"
      name="name"
      required
      maxlength="150"
      value="<?= e($val('name')) ?>"
      placeholder="Contoh: Tumbler Stainless Terranova 500ml"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['name']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    <?php if (isset($errs['name'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['name']) ?></p>
    <?php endif; ?>
  </div>

  <div>
    <label for="rw-category" class="block text-xs font-bold text-ink mb-1.5">
      Kategori Reward <span class="text-rose-600">*</span>
    </label>
    <select
      id="rw-category"
      name="category_id"
      required
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['category_id']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30">
      <option value="">-- Pilih Kategori --</option>
      <?php foreach ($cats as $cat): ?>
        <?php $cid = (int) ($cat['id'] ?? 0); ?>
        <option value="<?= $cid ?>" <?= (int) $val('category_id', '0') === $cid ? 'selected' : '' ?>>
          <?= e((string) ($cat['name'] ?? '-')) ?><?= empty($cat['is_active']) ? ' (Nonaktif)' : '' ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errs['category_id'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['category_id']) ?></p>
    <?php endif; ?>
  </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
  <div>
    <label for="rw-type" class="block text-xs font-bold text-ink mb-1.5">
      Jenis Reward <span class="text-rose-600">*</span>
    </label>
    <select
      id="rw-type"
      name="reward_type"
      required
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['reward_type']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30">
      <?php foreach (RewardRepository::VALID_TYPES as $tp): ?>
        <option value="<?= e($tp) ?>" <?= $val('reward_type', 'Physical') === $tp ? 'selected' : '' ?>>
          <?= e(reward_type_label($tp)) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <?php if (isset($errs['reward_type'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['reward_type']) ?></p>
    <?php endif; ?>
  </div>

  <div>
    <label for="rw-method" class="block text-xs font-bold text-ink mb-1.5">
      Metode Pemenuhan <span class="text-rose-600">*</span>
    </label>
    <?php if ($isAdmin): ?>
      <select
        id="rw-method"
        name="fulfillment_method"
        required
        class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['fulfillment_method']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30">
        <?php foreach (RewardRepository::VALID_FULFILLMENT_METHODS as $m): ?>
          <option value="<?= e($m) ?>" <?= $val('fulfillment_method', 'digital_voucher') === $m ? 'selected' : '' ?>>
            <?= e(reward_fulfillment_label($m)) ?>
          </option>
        <?php endforeach; ?>
      </select>
    <?php else: ?>
      <input type="hidden" name="fulfillment_method" value="partner_location" />
      <input
        id="rw-method"
        type="text"
        value="Ambil / Tukar di Lokasi Mitra (partner_location)"
        disabled
        class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-muted cursor-not-allowed" />
    <?php endif; ?>
  </div>
</div>

<div>
  <label for="rw-desc" class="block text-xs font-bold text-ink mb-1.5">
    Deskripsi Reward <span class="text-rose-600">*</span>
  </label>
  <textarea
    id="rw-desc"
    name="description"
    rows="3"
    required
    minlength="15"
    placeholder="Jelaskan manfaat, spesifikasi, atau detail hadiah..."
    class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['description']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e($val('description')) ?></textarea>
  <?php if (isset($errs['description'])): ?>
    <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['description']) ?></p>
  <?php endif; ?>
</div>

<div>
  <label for="rw-terms" class="block text-xs font-bold text-ink mb-1.5">
    Syarat &amp; Ketentuan Penukaran <span class="text-rose-600">*</span>
  </label>
  <textarea
    id="rw-terms"
    name="terms_conditions"
    rows="3"
    required
    minlength="10"
    placeholder="Contoh: Kode voucher hanya berlaku 1 kali dan wajib ditunjukkan kepada kasir sebelum transaksi..."
    class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['terms_conditions']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e($val('terms_conditions')) ?></textarea>
  <?php if (isset($errs['terms_conditions'])): ?>
    <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['terms_conditions']) ?></p>
  <?php endif; ?>
</div>

<div>
  <label for="rw-instructions" class="block text-xs font-bold text-ink mb-1.5">
    Instruksi Pengambilan / Pemenuhan <span class="text-muted font-normal">(Opsional)</span>
  </label>
  <textarea
    id="rw-instructions"
    name="fulfillment_instructions"
    rows="2"
    placeholder="Panduan lokasi, jam operasional penukaran, atau kontak konfirmasi..."
    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e($val('fulfillment_instructions')) ?></textarea>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  <div>
    <label for="rw-points" class="block text-xs font-bold text-ink mb-1.5">
      Harga Poin <span class="text-rose-600">*</span>
    </label>
    <input
      id="rw-points"
      type="number"
      name="points_price"
      min="1"
      required
      value="<?= e($val('points_price')) ?>"
      placeholder="Contoh: 250"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['points_price']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    <?php if (isset($errs['points_price'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['points_price']) ?></p>
    <?php endif; ?>
  </div>

  <div>
    <label for="rw-stock" class="block text-xs font-bold text-ink mb-1.5">
      Stok Unit <span class="text-muted font-normal">(Kosong = Tanpa Batas)</span>
    </label>
    <input
      id="rw-stock"
      type="number"
      name="stock_quantity"
      min="0"
      value="<?= e($val('stock_quantity')) ?>"
      placeholder="Contoh: 50"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['stock_quantity']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    <?php if (isset($errs['stock_quantity'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['stock_quantity']) ?></p>
    <?php endif; ?>
  </div>

  <div>
    <label for="rw-validity" class="block text-xs font-bold text-ink mb-1.5">
      Masa Berlaku Kode (Hari) <span class="text-rose-600">*</span>
    </label>
    <input
      id="rw-validity"
      type="number"
      name="voucher_validity_days"
      min="1"
      max="3650"
      required
      value="<?= e($val('voucher_validity_days', '30')) ?>"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['voucher_validity_days']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    <?php if (isset($errs['voucher_validity_days'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['voucher_validity_days']) ?></p>
    <?php endif; ?>
  </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  <div>
    <label for="rw-max-user" class="block text-xs font-bold text-ink mb-1.5">
      Maks. Unit per User <span class="text-muted font-normal">(Opsional)</span>
    </label>
    <input
      id="rw-max-user"
      type="number"
      name="max_redemptions_per_user"
      min="1"
      value="<?= e($val('max_redemptions_per_user')) ?>"
      placeholder="Tanpa batas"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['max_redemptions_per_user']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    <?php if (isset($errs['max_redemptions_per_user'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['max_redemptions_per_user']) ?></p>
    <?php endif; ?>
  </div>

  <div>
    <label for="rw-max-tx" class="block text-xs font-bold text-ink mb-1.5">
      Maks. Unit per Transaksi <span class="text-muted font-normal">(Opsional)</span>
    </label>
    <input
      id="rw-max-tx"
      type="number"
      name="max_quantity_per_redemption"
      min="1"
      value="<?= e($val('max_quantity_per_redemption')) ?>"
      placeholder="Tanpa batas"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['max_quantity_per_redemption']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    <?php if (isset($errs['max_quantity_per_redemption'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['max_quantity_per_redemption']) ?></p>
    <?php endif; ?>
  </div>

  <div>
    <label for="rw-min-level" class="block text-xs font-bold text-ink mb-1.5">
      Level Minimum <span class="text-muted font-normal">(Opsional)</span>
    </label>
    <select
      id="rw-min-level"
      name="min_level_id"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['min_level_id']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30">
      <option value="">Semua Level</option>
      <?php foreach ($lvls as $lvl): ?>
        <?php $lid = (int) ($lvl['id'] ?? 0); ?>
        <option value="<?= $lid ?>" <?= (int) $val('min_level_id', '0') === $lid ? 'selected' : '' ?>>
          <?= e((string) ($lvl['name'] ?? '-')) ?> (Min. <?= number_format((int) ($lvl['min_total_points'] ?? 0), 0, ',', '.') ?> Poin)
        </option>
      <?php endforeach; ?>
    </select>
  </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
  <div>
    <label for="rw-starts-at" class="block text-xs font-bold text-ink mb-1.5">
      Mulai Promosi (WIB) <span class="text-muted font-normal">(Opsional)</span>
    </label>
    <input
      id="rw-starts-at"
      type="datetime-local"
      name="starts_at"
      value="<?= e($valStartsAt) ?>"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['starts_at']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    <?php if (isset($errs['starts_at'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['starts_at']) ?></p>
    <?php endif; ?>
  </div>

  <div>
    <label for="rw-ends-at" class="block text-xs font-bold text-ink mb-1.5">
      Berakhir Promosi (WIB) <span class="text-muted font-normal">(Opsional)</span>
    </label>
    <input
      id="rw-ends-at"
      type="datetime-local"
      name="ends_at"
      value="<?= e($valEndsAt) ?>"
      class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errs['ends_at']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    <?php if (isset($errs['ends_at'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['ends_at']) ?></p>
    <?php endif; ?>
  </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
  <div>
    <label for="rw-image" class="block text-xs font-bold text-ink mb-1.5">
      Gambar Utama Reward <?= $isEdit ? '<span class="text-muted font-normal">(Kosongkan jika tidak diganti)</span>' : '<span class="text-rose-600">*</span>' ?>
    </label>
    <input
      id="rw-image"
      type="file"
      name="image"
      <?= $isEdit ? '' : 'required' ?>
      accept=".jpg,.jpeg,.png,.webp"
      class="block w-full px-3 py-2 rounded-xl bg-white border <?= isset($errs['image']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs text-muted file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-bento file:text-forest hover:file:bg-lime-accent/40 cursor-pointer" />
    <?php if (isset($errs['image'])): ?>
      <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errs['image']) ?></p>
    <?php else: ?>
      <p class="mt-1 text-[11px] text-muted">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</p>
    <?php endif; ?>

    <?php if ($isEdit && !empty($rw['image'])): ?>
      <div class="mt-2 flex items-center gap-3">
        <img src="<?= e(asset((string) $rw['image'])) ?>" alt="Preview" class="w-16 h-12 rounded-lg object-cover border border-slate-200" />
        <span class="text-[11px] text-muted">Gambar saat ini</span>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($isEdit): ?>
    <div>
      <label for="rw-change-reason" class="block text-xs font-bold text-ink mb-1.5">
        Alasan Perubahan Harga / Stok <span class="text-muted font-normal">(Opsional)</span>
      </label>
      <input
        id="rw-change-reason"
        type="text"
        name="change_reason"
        maxlength="255"
        value="<?= e($val('change_reason')) ?>"
        placeholder="Dicatat di histori jika harga poin atau stok berubah"
        class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
    </div>
  <?php endif; ?>
</div>

<?php if ($isAdmin): ?>
  <div class="pt-2">
    <label class="inline-flex items-center gap-2 text-xs font-bold text-ink cursor-pointer">
      <input type="checkbox" name="is_featured" value="1" <?= $valFeatured ? 'checked' : '' ?> class="rounded border-slate-300 text-forest focus:ring-forest" />
      <span>Jadikan Reward Unggulan (Featured di Katalog Volunteer)</span>
    </label>
  </div>
<?php endif; ?>
