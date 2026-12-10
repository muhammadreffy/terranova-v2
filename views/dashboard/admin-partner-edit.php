<?php

declare(strict_types=1);

$pp     = is_array($partnerProfile ?? null) ? $partnerProfile : [];
$errors = is_array($fieldErrors ?? null) ? $fieldErrors : [];
$old    = is_array($oldInput ?? null) ? $oldInput : [];

$val = static fn (string $key): string => array_key_exists($key, $old)
    ? (string) $old[$key]
    : (string) ($pp[$key] ?? '');

$logoUrl = profile_avatar_url(isset($pp['logo']) ? (string) $pp['logo'] : null);

$activeMenu       = 'users';
$topbarTitle      = 'Edit Profil Bisnis Mitra';
$topbarSubtitle   = 'Perbarui informasi usaha milik Partner terverifikasi (' . (string) ($pp['business_name'] ?? '-') . ').';
$topbarActionHtml = '<a href="/dashboard/admin-users.php?role=Partner" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Kembali ke Daftar Mitra</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
  <div class="max-w-4xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <a href="/dashboard/admin-users.php" class="font-semibold hover:text-forest transition-colors">Pengguna &amp; Partner</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink truncate max-w-xs"><?= e((string) ($pp['business_name'] ?? 'Edit Profil Mitra')) ?></span>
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

    <!-- Info Akun Pemilik Mitra -->
    <section class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-4 min-w-0">
        <?php if ($logoUrl !== null): ?>
          <img
            src="<?= e($logoUrl) ?>"
            alt="<?= e((string) ($pp['business_name'] ?? 'Logo Mitra')) ?>"
            data-lightbox-src="<?= e($logoUrl) ?>"
            data-lightbox-title="<?= e((string) ($pp['business_name'] ?? 'Logo Mitra')) ?>"
            class="w-14 h-14 rounded-2xl object-cover border border-slate-200 shrink-0 cursor-zoom-in hover:opacity-90 transition" />
        <?php else: ?>
          <div class="w-14 h-14 rounded-2xl bg-bento text-forest flex items-center justify-center font-extrabold text-lg shrink-0">
            MT
          </div>
        <?php endif; ?>

        <div class="min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-900 text-[10px] font-extrabold uppercase">
              Role: <?= e((string) ($pp['role_name'] ?? 'Partner')) ?>
            </span>
            <span class="text-xs text-muted">ID User #<?= (int) ($pp['user_id'] ?? 0) ?></span>
          </div>
          <h2 class="mt-1 text-base sm:text-lg font-extrabold text-ink truncate">
            <?= e((string) ($pp['business_name'] ?? '-')) ?>
          </h2>
          <p class="text-xs text-muted truncate">
            Email Akun: <strong class="text-ink"><?= e((string) ($pp['email'] ?? '-')) ?></strong>
            <?= !empty($pp['owner_name']) ? ' • PIC: ' . e((string) $pp['owner_name']) : '' ?>
          </p>
        </div>
      </div>
    </section>

    <!-- Form Edit Profil Bisnis Mitra -->
    <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200">
      <div class="pb-4 border-b border-slate-100 mb-6">
        <h3 class="text-base sm:text-lg font-extrabold text-ink">Informasi Bisnis &amp; Lokasi Mitra</h3>
        <p class="text-xs text-muted mt-0.5">
          Sesuai kebijakan platform, hanya Admin yang berwenang memperbarui profil usaha setelah akun berstatus Partner.
        </p>
      </div>

      <form action="/dashboard/admin-partner-edit.php?id=<?= (int) ($pp['user_id'] ?? 0) ?>" method="POST" enctype="multipart/form-data" class="space-y-5">
        <?= csrf_field() ?>
        <input type="hidden" name="user_id" value="<?= (int) ($pp['user_id'] ?? 0) ?>" />

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="partner-business-name" class="block text-xs font-bold text-ink mb-1.5">
              Nama Bisnis / Organisasi <span class="text-rose-600">*</span>
            </label>
            <input
              id="partner-business-name"
              type="text"
              name="business_name"
              required
              maxlength="150"
              value="<?= e($val('business_name')) ?>"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['business_name']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['business_name'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['business_name']) ?></p>
            <?php endif; ?>
          </div>

          <div>
            <label for="partner-logo" class="block text-xs font-bold text-ink mb-1.5">
              Logo Usaha <span class="text-muted font-normal">(Opsional)</span>
            </label>
            <input
              id="partner-logo"
              type="file"
              name="logo"
              accept=".jpg,.jpeg,.png,.webp"
              data-image-preview-input="admin-partner-logo-preview"
              class="block w-full px-3 py-2 rounded-xl bg-white border <?= isset($errors['logo']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs text-muted file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-bento file:text-forest hover:file:bg-lime-accent/40 cursor-pointer" />
            <?php if (isset($errors['logo'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['logo']) ?></p>
            <?php endif; ?>
            <div
              id="admin-partner-logo-preview"
              data-image-preview-box
              data-initial-src="<?= e((string) ($logoUrl ?? '')) ?>"
              data-initial-alt="<?= e((string) ($pp['business_name'] ?? 'Logo Mitra')) ?>"
              class="hidden"></div>
            <?php if ($logoUrl !== null): ?>
              <label class="mt-2 inline-flex items-center gap-2 text-xs text-rose-700 font-semibold cursor-pointer">
                <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500" />
                <span>Hapus logo saat ini</span>
              </label>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <label for="partner-description" class="block text-xs font-bold text-ink mb-1.5">
            Deskripsi Usaha / Komitmen Lingkungan <span class="text-rose-600">*</span>
          </label>
          <textarea
            id="partner-description"
            name="description"
            rows="4"
            required
            minlength="20"
            class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['description']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e($val('description')) ?></textarea>
          <?php if (isset($errors['description'])): ?>
            <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['description']) ?></p>
          <?php endif; ?>
        </div>

        <div>
          <label for="partner-address" class="block text-xs font-bold text-ink mb-1.5">
            Alamat Lengkap <span class="text-rose-600">*</span>
          </label>
          <input
            id="partner-address"
            type="text"
            name="address"
            required
            maxlength="255"
            value="<?= e($val('address')) ?>"
            class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['address']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
          <?php if (isset($errors['address'])): ?>
            <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['address']) ?></p>
          <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <div>
            <label for="partner-village" class="block text-xs font-bold text-ink mb-1.5">Kelurahan / Desa <span class="text-rose-600">*</span></label>
            <input
              id="partner-village"
              type="text"
              name="village"
              required
              maxlength="100"
              value="<?= e($val('village')) ?>"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['village']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['village'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['village']) ?></p>
            <?php endif; ?>
          </div>

          <div>
            <label for="partner-district" class="block text-xs font-bold text-ink mb-1.5">Kecamatan <span class="text-rose-600">*</span></label>
            <input
              id="partner-district"
              type="text"
              name="district"
              required
              maxlength="100"
              value="<?= e($val('district')) ?>"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['district']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['district'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['district']) ?></p>
            <?php endif; ?>
          </div>

          <div>
            <label for="partner-city" class="block text-xs font-bold text-ink mb-1.5">Kota / Kabupaten <span class="text-rose-600">*</span></label>
            <input
              id="partner-city"
              type="text"
              name="city"
              required
              maxlength="100"
              value="<?= e($val('city')) ?>"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['city']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['city'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['city']) ?></p>
            <?php endif; ?>
          </div>

          <div>
            <label for="partner-province" class="block text-xs font-bold text-ink mb-1.5">Provinsi <span class="text-rose-600">*</span></label>
            <input
              id="partner-province"
              type="text"
              name="province"
              required
              maxlength="100"
              value="<?= e($val('province')) ?>"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['province']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['province'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['province']) ?></p>
            <?php endif; ?>
          </div>

          <div>
            <label for="partner-postal-code" class="block text-xs font-bold text-ink mb-1.5">Kode Pos <span class="text-muted font-normal">(Opsional)</span></label>
            <input
              id="partner-postal-code"
              type="text"
              name="postal_code"
              maxlength="10"
              value="<?= e($val('postal_code')) ?>"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['postal_code']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['postal_code'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['postal_code']) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="partner-website" class="block text-xs font-bold text-ink mb-1.5">Situs Web <span class="text-muted font-normal">(Opsional)</span></label>
            <input
              id="partner-website"
              type="url"
              name="website_url"
              maxlength="255"
              value="<?= e($val('website_url')) ?>"
              placeholder="https://contoh-mitra.id"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['website_url']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['website_url'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['website_url']) ?></p>
            <?php endif; ?>
          </div>

          <div>
            <label for="partner-social" class="block text-xs font-bold text-ink mb-1.5">Media Sosial <span class="text-muted font-normal">(Opsional)</span></label>
            <input
              id="partner-social"
              type="url"
              name="social_media_url"
              maxlength="255"
              value="<?= e($val('social_media_url')) ?>"
              placeholder="https://instagram.com/contohmitra"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['social_media_url']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['social_media_url'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['social_media_url']) ?></p>
            <?php endif; ?>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-end gap-3">
          <a
            href="/dashboard/admin-users.php?role=Partner"
            class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-ink text-xs sm:text-sm font-semibold hover:bg-bento transition-colors">
            Batal
          </a>
          <button
            type="submit"
            class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer shadow-xs">
            Simpan Perubahan Mitra
          </button>
        </div>
      </form>
    </section>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
