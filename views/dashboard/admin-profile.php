<?php

declare(strict_types=1);

$prof   = is_array($profile ?? null) ? $profile : [];
$adm    = is_array($adminProfile ?? null) ? $adminProfile : [];
$errors = is_array($fieldErrors ?? null) ? $fieldErrors : [];
$old    = is_array($oldInput ?? null) ? $oldInput : [];

$avatarUrl = profile_avatar_url(isset($prof['profile_photo']) ? (string) $prof['profile_photo'] : null);
$valName   = array_key_exists('full_name', $old) ? (string) $old['full_name'] : (string) ($prof['full_name'] ?? '');
$valPhone  = array_key_exists('phone_number', $old) ? (string) $old['phone_number'] : (string) ($prof['phone_number'] ?? '');

$activeMenu       = 'profile';
$topbarTitle      = 'Profil Pribadi Admin';
$topbarSubtitle   = 'Perbarui nama tampilan, nomor telepon, dan foto profil akun Administrator Anda.';
$topbarActionHtml = '<a href="/dashboard/admin.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Kembali ke Dasbor</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
  <div class="max-w-4xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Profil Admin</span>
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

    <!-- Ringkasan Identitas Admin -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="flex items-center gap-4 min-w-0">
        <?php if ($avatarUrl !== null): ?>
          <img
            src="<?= e($avatarUrl) ?>"
            alt="<?= e((string) ($adm['display_name'] ?? 'Admin')) ?>"
            data-lightbox-src="<?= e($avatarUrl) ?>"
            data-lightbox-title="<?= e((string) ($adm['display_name'] ?? 'Foto Profil Admin')) ?>"
            class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shrink-0 cursor-zoom-in hover:opacity-90 transition" />
        <?php else: ?>
          <div class="w-16 h-16 rounded-2xl bg-forest text-lime-accent flex items-center justify-center font-extrabold text-xl shrink-0">
            <?= e((string) ($adm['initials'] ?? 'AD')) ?>
          </div>
        <?php endif; ?>

        <div class="min-w-0 space-y-1">
          <div class="flex flex-wrap items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-forest text-white text-[11px] font-extrabold uppercase tracking-wide">
              Role: <?= e((string) ($prof['role_name'] ?? 'Admin')) ?>
            </span>
            <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[11px] font-bold">
              Tipe Akun: <?= e((string) ($prof['account_type'] ?? 'admin')) ?>
            </span>
          </div>
          <h2 class="text-lg font-extrabold text-ink truncate">
            <?= e($prof['full_name'] ?? 'Admin Terranova') ?>
          </h2>
          <p class="text-xs text-muted truncate">
            <?= e((string) ($prof['email'] ?? '-')) ?>
          </p>
        </div>
      </div>
    </section>

    <!-- Form Edit Profil Pribadi Admin -->
    <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200">
      <div class="pb-4 border-b border-slate-100 mb-6">
        <h3 class="text-base sm:text-lg font-extrabold text-ink">Edit Informasi Pribadi Admin</h3>
        <p class="text-xs text-muted mt-0.5">
          Perubahan akan langsung memperbarui identitas Anda pada sidebar dan log peninjauan Admin.
        </p>
      </div>

      <form action="/dashboard/admin-profile.php" method="POST" enctype="multipart/form-data" class="space-y-5">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="admin-full-name" class="block text-xs font-bold text-ink mb-1.5">
              Nama Lengkap <span class="text-rose-600">*</span>
            </label>
            <input
              id="admin-full-name"
              type="text"
              name="full_name"
              required
              minlength="2"
              maxlength="150"
              value="<?= e($valName) ?>"
              placeholder="Contoh: Admin Terranova"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['full_name']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['full_name'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['full_name']) ?></p>
            <?php endif; ?>
          </div>

          <div>
            <label for="admin-phone-number" class="block text-xs font-bold text-ink mb-1.5">
              Nomor Telepon <span class="text-muted font-normal">(Opsional)</span>
            </label>
            <input
              id="admin-phone-number"
              type="tel"
              name="phone_number"
              maxlength="20"
              value="<?= e($valPhone) ?>"
              placeholder="Contoh: 081234567890"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['phone_number']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['phone_number'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['phone_number']) ?></p>
            <?php else: ?>
              <p class="mt-1 text-[11px] text-muted">Angka 8–20 karakter, unik di seluruh akun.</p>
            <?php endif; ?>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="admin-email" class="block text-xs font-bold text-ink mb-1.5">
              Email Akun (Terverifikasi)
            </label>
            <input
              id="admin-email"
              type="email"
              value="<?= e((string) ($prof['email'] ?? '')) ?>"
              disabled
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-muted cursor-not-allowed" />
            <p class="mt-1 text-[11px] text-muted">Email akun utama tidak dapat diubah dari halaman ini.</p>
          </div>

          <div>
            <label for="admin-profile-photo" class="block text-xs font-bold text-ink mb-1.5">
              Foto Profil <span class="text-muted font-normal">(Opsional)</span>
            </label>
            <input
              id="admin-profile-photo"
              type="file"
              name="profile_photo"
              accept=".jpg,.jpeg,.png,.webp"
              data-image-preview-input="admin-profile-photo-preview"
              class="block w-full px-3 py-2 rounded-xl bg-white border <?= isset($errors['profile_photo']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs text-muted file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-bento file:text-forest hover:file:bg-lime-accent/40 cursor-pointer" />
            <?php if (isset($errors['profile_photo'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['profile_photo']) ?></p>
            <?php else: ?>
              <p class="mt-1 text-[11px] text-muted">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</p>
            <?php endif; ?>
            <div
              id="admin-profile-photo-preview"
              data-image-preview-box
              data-initial-src="<?= e((string) ($avatarUrl ?? '')) ?>"
              data-initial-alt="Foto profil Admin saat ini"
              class="hidden"></div>

            <?php if ($avatarUrl !== null): ?>
              <label class="mt-2 inline-flex items-center gap-2 text-xs text-rose-700 font-semibold cursor-pointer">
                <input type="checkbox" name="remove_photo" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500" />
                <span>Hapus foto profil saat ini</span>
              </label>
            <?php endif; ?>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-end gap-3">
          <a
            href="/dashboard/admin.php"
            class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-ink text-xs sm:text-sm font-semibold hover:bg-bento transition-colors">
            Batal
          </a>
          <button
            type="submit"
            class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer shadow-xs">
            Simpan Perubahan
          </button>
        </div>
      </form>
    </section>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
