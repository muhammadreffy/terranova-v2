<?php

declare(strict_types=1);

// Formulir buat/edit kegiatan resmi untuk Admin.

$formRole      = 'Admin';
$formActionUrl = '/dashboard/admin-event-form.php';
$cancelUrl     = '/dashboard/admin-events.php';

$activeMenu       = 'events';
$topbarTitle      = !empty($isEditMode) ? 'Edit Kegiatan Lingkungan' : 'Buat Kegiatan Resmi Terranova';
$topbarSubtitle   = 'Kegiatan resmi yang dibuat Admin dapat disimpan sebagai Draf atau langsung diterbitkan ke Volunteer.';
$topbarActionHtml = '<a href="/dashboard/admin-events.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Kembali ke Daftar</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
  <div class="max-w-4xl space-y-6">
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <a href="/dashboard/admin-events.php" class="font-semibold hover:text-forest transition-colors">Manajemen Kegiatan</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink"><?= !empty($isEditMode) ? 'Edit Kegiatan' : 'Buat Kegiatan Resmi' ?></span>
    </nav>
    <?php if (!empty($flashError) && empty($fieldErrors)): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-medium text-rose-900" role="alert">
        <?= e((string) $flashError) ?>
      </div>
    <?php endif; ?>

    <section class="bg-white rounded-2xl p-6 sm:p-8 border border-slate-200">
      <?php require __DIR__ . '/../partials/event-form-fields.php'; ?>
    </section>
  </div>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
