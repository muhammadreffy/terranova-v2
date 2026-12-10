<?php

declare(strict_types=1);

// Halaman pengaturan profil pribadi Volunteer (nama lengkap wajib diisi sebelum daftar kegiatan).

$prof       = is_array($profile ?? null) ? $profile : [];
$ov         = is_array($volunteerOverview ?? null) ? $volunteerOverview : [];
$errors     = is_array($fieldErrors ?? null) ? $fieldErrors : [];
$old        = is_array($oldInput ?? null) ? $oldInput : [];

$isComplete = (bool) ($prof['is_profile_complete'] ?? false);
$avatarUrl  = profile_avatar_url(isset($prof['profile_photo']) ? (string) $prof['profile_photo'] : null);
$valName    = array_key_exists('full_name', $old) ? (string) $old['full_name'] : (string) ($prof['full_name'] ?? '');
$valPhone   = array_key_exists('phone_number', $old) ? (string) $old['phone_number'] : (string) ($prof['phone_number'] ?? '');

$activeMenu       = 'profile';
$topbarTitle      = 'Profil Saya';
$topbarSubtitle   = 'Kelola identitas pribadi dan kelengkapan profil agar dapat mendaftar ke kegiatan lingkungan.';
$topbarActionHtml = '<a href="/dashboard/volunteer-events.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-bold hover:bg-bento transition-colors">Jelajahi Kegiatan</a>';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
  <div class="max-w-4xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Profil Saya</span>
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

    <!-- Kartu Ringkasan Identitas & Status Kelengkapan Profil -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-5">
      <div class="flex items-center gap-4 min-w-0">
        <?php if ($avatarUrl !== null): ?>
          <img
            src="<?= e($avatarUrl) ?>"
            alt="<?= e((string) ($ov['display_name'] ?? 'Volunteer')) ?>"
            data-lightbox-src="<?= e($avatarUrl) ?>"
            data-lightbox-title="<?= e((string) ($ov['display_name'] ?? 'Foto Profil Volunteer')) ?>"
            class="w-16 h-16 rounded-2xl object-cover border border-slate-200 shrink-0 cursor-zoom-in hover:opacity-90 transition" />
        <?php else: ?>
          <div class="w-16 h-16 rounded-2xl bg-forest text-lime-accent flex items-center justify-center font-extrabold text-xl shrink-0">
            <?= e((string) ($ov['initials'] ?? 'VL')) ?>
          </div>
        <?php endif; ?>

        <div class="min-w-0 space-y-1">
          <div class="flex flex-wrap items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase tracking-wide <?= $isComplete ? 'bg-emerald-100 text-emerald-900' : 'bg-amber-100 text-amber-900' ?>">
              <?= $isComplete ? 'Profil Lengkap' : 'Profil Belum Lengkap' ?>
            </span>
            <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[11px] font-bold">
              Level <?= (int) ($ov['current_level_number'] ?? 1) ?> • <?= e((string) ($prof['level_name'] ?? 'Tunas Hijau')) ?>
            </span>
          </div>

          <h2 class="text-lg font-extrabold text-ink truncate">
            <?= e($prof['full_name'] ?? 'Nama Lengkap Belum Diisi') ?>
          </h2>
          <p class="text-xs text-muted truncate">
            <?= e((string) ($prof['email'] ?? '-')) ?> •
            <?= ((string) ($prof['account_type'] ?? 'personal')) === 'business' ? 'Akun Bisnis' : 'Akun Personal' ?>
          </p>
        </div>
      </div>

      <?php if (!$isComplete): ?>
        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900 sm:max-w-xs">
          <strong class="font-bold">Syarat Daftar Kegiatan:</strong>
          Isi <strong>Nama Lengkap</strong> Anda pada formulir di bawah agar bisa mendaftar ke kegiatan lingkungan.
        </div>
      <?php endif; ?>
    </section>

    <!-- Formulir Edit Profil Volunteer -->
    <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200">
      <div class="pb-4 border-b border-slate-100 mb-6">
        <h3 class="text-base sm:text-lg font-extrabold text-ink">Informasi Pribadi Volunteer</h3>
        <p class="text-xs text-muted mt-0.5">
          Perbarui nama lengkap, nomor telepon, dan foto profil Anda. Email terdaftar tidak dapat diubah.
        </p>
      </div>

      <form action="/dashboard/volunteer-profile.php" method="POST" enctype="multipart/form-data" class="space-y-5">
        <?= csrf_field() ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="profile-full-name" class="block text-xs font-bold text-ink mb-1.5">
              Nama Lengkap <span class="text-rose-600">*</span>
            </label>
            <input
              id="profile-full-name"
              type="text"
              name="full_name"
              required
              minlength="2"
              maxlength="150"
              value="<?= e($valName) ?>"
              placeholder="Contoh: Budi Santoso"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['full_name']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['full_name'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['full_name']) ?></p>
            <?php else: ?>
              <p class="mt-1 text-[11px] text-muted">Wajib diisi sebagai syarat kelengkapan pendaftaran kegiatan.</p>
            <?php endif; ?>
          </div>

          <div>
            <label for="profile-phone-number" class="block text-xs font-bold text-ink mb-1.5">
              Nomor Telepon / WhatsApp <span class="text-muted font-normal">(Opsional)</span>
            </label>
            <input
              id="profile-phone-number"
              type="tel"
              name="phone_number"
              maxlength="20"
              value="<?= e($valPhone) ?>"
              placeholder="Contoh: 081234567890"
              class="w-full px-3.5 py-2.5 rounded-xl bg-white border <?= isset($errors['phone_number']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
            <?php if (isset($errors['phone_number'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['phone_number']) ?></p>
            <?php else: ?>
              <p class="mt-1 text-[11px] text-muted">Gunakan angka 8–20 karakter (boleh diawali +62 atau 08).</p>
            <?php endif; ?>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <label for="profile-email" class="block text-xs font-bold text-ink mb-1.5">
              Email Akun (Terverifikasi)
            </label>
            <input
              id="profile-email"
              type="email"
              value="<?= e((string) ($prof['email'] ?? '')) ?>"
              disabled
              class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs sm:text-sm text-muted cursor-not-allowed" />
            <p class="mt-1 text-[11px] text-muted">Alamat email akun utama tidak dapat diubah.</p>
          </div>

          <div>
            <label for="profile-photo" class="block text-xs font-bold text-ink mb-1.5">
              Foto Profil / Avatar <span class="text-muted font-normal">(Opsional)</span>
            </label>
            <input
              id="profile-photo"
              type="file"
              name="profile_photo"
              accept=".jpg,.jpeg,.png,.webp"
              data-image-preview-input="volunteer-profile-photo-preview"
              class="block w-full px-3 py-2 rounded-xl bg-white border <?= isset($errors['profile_photo']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs text-muted file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-bento file:text-forest hover:file:bg-lime-accent/40 cursor-pointer" />
            <?php if (isset($errors['profile_photo'])): ?>
              <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['profile_photo']) ?></p>
            <?php else: ?>
              <p class="mt-1 text-[11px] text-muted">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</p>
            <?php endif; ?>
            <div
              id="volunteer-profile-photo-preview"
              data-image-preview-box
              data-initial-src="<?= e((string) ($avatarUrl ?? '')) ?>"
              data-initial-alt="Foto profil saat ini"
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
            href="/dashboard/volunteer.php"
            class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-ink text-xs sm:text-sm font-semibold hover:bg-bento transition-colors">
            Kembali ke Dasbor
          </a>
          <button
            type="submit"
            class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer shadow-xs">
            Simpan Perubahan Profil
          </button>
        </div>
      </form>
    </section>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
