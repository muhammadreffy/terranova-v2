<?php

declare(strict_types=1);

// Potongan form isian kegiatan (dipakai bareng sama Admin & Partner) biar nggak nulis ulang HTML yang sama.

$errors      = is_array($fieldErrors ?? null) ? $fieldErrors : [];
$selectedCats = array_map('intval', is_array($eventData['category_ids'] ?? null) ? $eventData['category_ids'] : []);
$currentTz   = (string) ($eventData['timezone'] ?? 'Asia/Jakarta');
?>
<?php if (!empty($isLocked)): ?>
  <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs sm:text-sm text-amber-900" role="alert">
    <strong class="font-bold">Informasi Kegiatan Terkunci:</strong>
    Kegiatan ini sudah memiliki peserta yang mendaftar sehingga judul, deskripsi, gambar, lokasi, kuota, poin, jadwal, dan kategori tidak dapat diubah lagi.
  </div>
<?php endif; ?>

<?php if (!empty($errors)): ?>
  <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm text-rose-900" role="alert">
    <p class="font-bold">Periksa kembali beberapa isian formulir berikut:</p>
    <ul class="mt-1 list-disc list-inside text-xs text-rose-700 space-y-0.5">
      <?php foreach ($errors as $errText): ?>
        <li><?= e((string) $errText) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="<?= e($formActionUrl) ?>" method="POST" enctype="multipart/form-data" class="space-y-6">
  <?= csrf_field() ?>
  <?php if (!empty($isEditMode)): ?>
    <input type="hidden" name="event_id" value="<?= (int) ($eventData['id'] ?? 0) ?>" />
  <?php endif; ?>

  <fieldset <?= !empty($isLocked) ? 'disabled' : '' ?> class="space-y-6">
    <!-- Informasi Dasar & Banner -->
    <div class="grid grid-cols-1 gap-5">
      <div>
        <label for="ev-title" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
          Judul Kegiatan <span class="text-rose-600">*</span>
        </label>
        <input
          id="ev-title"
          name="title"
          type="text"
          maxlength="150"
          required
          placeholder="Contoh: Penanaman 500 Mangrove Pesisir"
          value="<?= e((string) ($eventData['title'] ?? '')) ?>"
          class="w-full px-4 py-3 rounded-xl bg-white border <?= !empty($errors['title']) ? 'border-rose-400' : 'border-slate-200' ?> text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
        <?php if (!empty($errors['title'])): ?>
          <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['title']) ?></p>
        <?php endif; ?>
      </div>

      <div>
        <label for="ev-desc" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
          Deskripsi Kegiatan <span class="text-rose-600">*</span>
        </label>
        <textarea
          id="ev-desc"
          name="description"
          rows="4"
          minlength="20"
          required
          placeholder="Jelaskan tujuan, rangkaian acara, perlengkapan yang perlu dibawa volunteer, dan dampak lingkungannya..."
          class="w-full px-4 py-3 rounded-xl bg-white border <?= !empty($errors['description']) ? 'border-rose-400' : 'border-slate-200' ?> text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e((string) ($eventData['description'] ?? '')) ?></textarea>
        <p class="mt-1 text-[11px] text-muted">Minimal 20 karakter agar calon peserta memahami detail kegiatan.</p>
        <?php if (!empty($errors['description'])): ?>
          <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['description']) ?></p>
        <?php endif; ?>
      </div>

      <div>
        <label for="ev-image" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
          Gambar Utama Kegiatan <?= empty($isEditMode) ? '<span class="text-rose-600">*</span>' : '<span class="text-xs font-normal text-muted">(Opsional saat edit)</span>' ?>
        </label>
        <?php if (!empty($eventData['image'])): ?>
          <div class="mb-3 flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200">
            <img
              src="<?= e(asset((string) $eventData['image'])) ?>"
              alt="Banner kegiatan saat ini"
              class="w-24 h-16 rounded-lg object-cover border border-slate-200 shrink-0" />
            <div class="text-xs text-muted">
              <div class="font-bold text-ink">Gambar saat ini tersimpan</div>
              <div>Unggah file baru jika ingin menggantinya (JPG/PNG/WEBP, maks. 2 MB).</div>
            </div>
          </div>
        <?php endif; ?>
        <input
          id="ev-image"
          name="image"
          type="file"
          accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
          <?= empty($isEditMode) ? 'required' : '' ?>
          class="w-full px-4 py-2.5 rounded-xl bg-white border <?= !empty($errors['image']) ? 'border-rose-400' : 'border-slate-200' ?> text-xs sm:text-sm text-ink file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-bento file:text-forest hover:file:bg-lime-accent/40 cursor-pointer" />
        <p class="mt-1 text-[11px] text-muted">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</p>
        <?php if (!empty($errors['image'])): ?>
          <p class="mt-1 text-xs font-medium text-rose-600"><?= e((string) $errors['image']) ?></p>
        <?php endif; ?>
      </div>

      <div>
        <span class="block text-xs sm:text-sm font-bold text-ink mb-2">
          Kategori Kegiatan <span class="text-rose-600">*</span>
        </span>
        <?php if (empty($activeCategories)): ?>
          <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
            Belum ada kategori kegiatan yang aktif. Hubungi Admin untuk mengaktifkan minimal satu kategori.
          </div>
        <?php else: ?>
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
            <?php foreach ($activeCategories as $cat): ?>
              <?php
              $cid       = (int) ($cat['id'] ?? 0);
              $isChecked = in_array($cid, $selectedCats, true);
              ?>
              <label class="flex items-center gap-2.5 p-3 rounded-xl bg-white border border-slate-200 hover:border-forest/40 cursor-pointer text-xs font-semibold text-ink">
                <input
                  type="checkbox"
                  name="category_ids[]"
                  value="<?= $cid ?>"
                  <?= $isChecked ? 'checked' : '' ?>
                  class="w-4 h-4 rounded border-black/20 text-forest focus:ring-forest" />
                <span><?= e((string) ($cat['name'] ?? '-')) ?></span>
              </label>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
        <?php if (!empty($errors['category_ids'])): ?>
          <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e((string) $errors['category_ids']) ?></p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Lokasi Fisik Kegiatan -->
    <div class="pt-5 border-t border-black/6 space-y-4">
      <h3 class="text-sm font-extrabold text-ink">Lokasi Fisik Kegiatan</h3>

      <div>
        <label for="ev-address" class="block text-xs font-bold text-ink mb-1.5">
          Alamat Lengkap <span class="text-rose-600">*</span>
        </label>
        <input
          id="ev-address"
          name="address"
          type="text"
          maxlength="255"
          required
          placeholder="Nama jalan, titik kumpul, atau patokan lokasi"
          value="<?= e((string) ($eventData['address'] ?? '')) ?>"
          class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['address']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="ev-village" class="block text-xs font-bold text-ink mb-1.5">
            Kelurahan / Desa <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-village"
            name="village"
            type="text"
            maxlength="100"
            required
            value="<?= e((string) ($eventData['village'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['village']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div>
          <label for="ev-district" class="block text-xs font-bold text-ink mb-1.5">
            Kecamatan <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-district"
            name="district"
            type="text"
            maxlength="100"
            required
            value="<?= e((string) ($eventData['district'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['district']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div>
          <label for="ev-city" class="block text-xs font-bold text-ink mb-1.5">
            Kota / Kabupaten <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-city"
            name="city"
            type="text"
            maxlength="100"
            required
            value="<?= e((string) ($eventData['city'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['city']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div>
          <label for="ev-province" class="block text-xs font-bold text-ink mb-1.5">
            Provinsi <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-province"
            name="province"
            type="text"
            maxlength="100"
            required
            value="<?= e((string) ($eventData['province'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['province']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label for="ev-postal" class="block text-xs font-bold text-ink mb-1.5">
            Kode Pos <span class="text-muted font-normal">(Opsional)</span>
          </label>
          <input
            id="ev-postal"
            name="postal_code"
            type="text"
            maxlength="10"
            placeholder="20154"
            value="<?= e((string) ($eventData['postal_code'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['postal_code']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div>
          <label for="ev-quota" class="block text-xs font-bold text-ink mb-1.5">
            Kuota Peserta <span class="text-muted font-normal">(Kosong = Tanpa Batas)</span>
          </label>
          <input
            id="ev-quota"
            name="quota"
            type="number"
            min="1"
            placeholder="Contoh: 50"
            value="<?= e((string) ($eventData['quota'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['quota']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div>
          <label for="ev-points" class="block text-xs font-bold text-ink mb-1.5">
            Poin Reward Kegiatan <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-points"
            name="points"
            type="number"
            min="1"
            required
            placeholder="Contoh: 250"
            value="<?= e((string) ($eventData['points'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['points']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>
      </div>
    </div>

    <!-- Jadwal & Zona Waktu -->
    <div class="pt-5 border-t border-slate-200 space-y-4">
      <div>
        <h3 class="text-sm font-extrabold text-ink">Jadwal &amp; Zona Waktu Lokasi</h3>
        <p class="text-xs text-muted mt-0.5">
          Masukkan jam sesuai zona waktu lokasi kegiatan (WIB/WITA/WIT). Aturan jadwal: Waktu Selesai harus setelah Waktu Mulai, Batas Pendaftaran maksimal sama dengan Waktu Mulai, dan Batas Bukti minimal sama dengan Waktu Mulai.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-3">
          <label for="ev-tz" class="block text-xs font-bold text-ink mb-1.5">
            Zona Waktu Lokasi <span class="text-rose-600">*</span>
          </label>
          <select
            id="ev-tz"
            name="timezone"
            required
            class="w-full sm:w-80 px-4 py-3 rounded-xl bg-slate-50 border border-slate-300 text-sm text-ink focus:outline-none focus:bg-white focus:border-forest">
            <option value="Asia/Jakarta" <?= $currentTz === 'Asia/Jakarta' ? 'selected' : '' ?>>WIB — Asia/Jakarta</option>
            <option value="Asia/Makassar" <?= $currentTz === 'Asia/Makassar' ? 'selected' : '' ?>>WITA — Asia/Makassar</option>
            <option value="Asia/Jayapura" <?= $currentTz === 'Asia/Jayapura' ? 'selected' : '' ?>>WIT — Asia/Jayapura</option>
          </select>
        </div>

        <div>
          <label for="ev-start" class="block text-xs font-bold text-ink mb-1.5">
            Waktu Mulai <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-start"
            name="start_at"
            type="datetime-local"
            required
            value="<?= e((string) ($eventData['start_at'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['start_at']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div>
          <label for="ev-end" class="block text-xs font-bold text-ink mb-1.5">
            Waktu Selesai <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-end"
            name="end_at"
            type="datetime-local"
            required
            value="<?= e((string) ($eventData['end_at'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['end_at']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div>
          <label for="ev-reg-deadline" class="block text-xs font-bold text-ink mb-1.5">
            Batas Pendaftaran <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-reg-deadline"
            name="registration_deadline"
            type="datetime-local"
            required
            value="<?= e((string) ($eventData['registration_deadline'] ?? '')) ?>"
            class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['registration_deadline']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>

        <div class="sm:col-span-3">
          <label for="ev-proof-deadline" class="block text-xs font-bold text-ink mb-1.5">
            Batas Pengumpulan Bukti Kehadiran <span class="text-rose-600">*</span>
          </label>
          <input
            id="ev-proof-deadline"
            name="proof_submission_deadline"
            type="datetime-local"
            required
            value="<?= e((string) ($eventData['proof_submission_deadline'] ?? '')) ?>"
            class="w-full sm:w-80 px-4 py-3 rounded-xl bg-slate-50 border <?= !empty($errors['proof_submission_deadline']) ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest" />
        </div>
      </div>
    </div>
  </fieldset>

  <div class="pt-5 border-t border-black/6 flex flex-wrap items-center justify-between gap-3">
    <a
      href="<?= e($cancelUrl) ?>"
      class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-ink hover:bg-bento transition-colors">
      Kembali
    </a>

    <?php if (empty($isLocked)): ?>
      <div class="flex flex-wrap items-center gap-2.5">
        <button
          type="submit"
          name="submit_mode"
          value="draft"
          class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-bold text-ink hover:bg-bento transition-colors cursor-pointer">
          Simpan sebagai Draf
        </button>

        <?php if ($formRole === 'Admin'): ?>
          <button
            type="submit"
            name="submit_mode"
            value="publish"
            class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
            Publikasikan Kegiatan
          </button>
        <?php else: ?>
          <button
            type="submit"
            name="submit_mode"
            value="submit"
            class="px-5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
            Ajukan ke Tinjauan Admin
          </button>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</form>
