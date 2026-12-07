<?php

declare(strict_types=1);

$counts           = is_array($partnerCounts ?? null) ? $partnerCounts : ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
$applications     = is_array($partnerApplications ?? null) ? $partnerApplications : [];
$statusFilter     = is_string($partnerStatusFilter ?? null) ? $partnerStatusFilter : 'all';
$flashErr         = isset($flashError) && is_string($flashError) ? $flashError : null;
$rejectErr        = isset($rejectError) && is_string($rejectError) ? $rejectError : null;
$rejectAppId      = isset($rejectApplicationId) ? (int) $rejectApplicationId : 0;
$oldRejectReason  = isset($oldRejectionReason) && is_string($oldRejectionReason) ? $oldRejectionReason : '';

$rejectTargetName = '';
if ($rejectAppId > 0) {
    foreach ($applications as $item) {
        if ((int) ($item['id'] ?? 0) === $rejectAppId) {
            $rejectTargetName = (string) ($item['business_name'] ?? $item['applicant_email'] ?? '');
            break;
        }
    }
}

$filterTabs = [
    'all'      => ['label' => 'Semua', 'count' => (int) ($counts['total'] ?? 0)],
    'pending'  => ['label' => 'Pending', 'count' => (int) ($counts['pending'] ?? 0)],
    'approved' => ['label' => 'Approved', 'count' => (int) ($counts['approved'] ?? 0)],
    'rejected' => ['label' => 'Rejected', 'count' => (int) ($counts['rejected'] ?? 0)],
];

$activeMenu       = 'partner_applications';
$topbarTitle      = 'Verifikasi Pengajuan Mitra Bisnis';
$topbarSubtitle   = 'Periksa detail profil usaha, lokasi operasional, dan proposal kolaborasi sebelum menyetujui mitra.';
$topbarActionHtml = '<a href="/dashboard/admin-users.php?role=Partner" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Daftar Partner Aktif</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Pengajuan Partner</span>
    </nav>

    <?php if ($flashErr !== null && $rejectAppId === 0): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-medium text-rose-900" role="alert">
        <?= e($flashErr) ?>
      </div>
    <?php endif; ?>

    <div class="flex flex-wrap items-center gap-2">
      <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
        <?php
        $isTabActive = $statusFilter === $tabKey;
        $tabHref     = $tabKey === 'all'
            ? '/dashboard/admin-partner-applications.php'
            : '/dashboard/admin-partner-applications.php?partner_status=' . urlencode($tabKey);
        ?>
        <a
          href="<?= e($tabHref) ?>"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs transition-colors <?= $isTabActive ? 'bg-forest text-white font-bold shadow-2xs' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
          <span><?= e($tabMeta['label']) ?></span>
          <span class="px-1.5 py-0.5 rounded-md text-[10px] font-extrabold <?= $isTabActive ? 'bg-lime-accent text-ink' : 'bg-bento text-forest' ?>">
            <?= (int) $tabMeta['count'] ?>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <section class="space-y-4">
      <?php if (empty($applications)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada data pengajuan mitra</p>
          <p class="mt-1 text-xs text-muted">
            Tidak ada pengajuan mitra yang cocok dengan filter status saat ini.
          </p>
        </div>
      <?php else: ?>
        <?php foreach ($applications as $app): ?>
          <?php
          $appId         = (int) ($app['id'] ?? 0);
          $appStatus     = (string) ($app['status'] ?? 'Pending');
          $bizName       = trim((string) ($app['business_name'] ?? '')) !== '' ? (string) $app['business_name'] : 'Profil Bisnis Belum Lengkap';
          $applicantName = trim((string) ($app['applicant_name'] ?? ''));
          $applicantMail = (string) ($app['applicant_email'] ?? '-');
          $city          = trim((string) ($app['city'] ?? ''));
          $province      = trim((string) ($app['province'] ?? ''));
          $locationShort = trim($city . ($city !== '' && $province !== '' ? ', ' : '') . $province);
          $submittedAt   = (string) ($app['submitted_at_formatted'] ?? '-');
          $reviewedAt    = (string) ($app['reviewed_at_formatted'] ?? '-');
          $reviewerName  = trim((string) ($app['reviewer_name'] ?? ''));
          $reviewerEmail = trim((string) ($app['reviewer_email'] ?? ''));
          $reviewerLabel = $reviewerName !== '' ? $reviewerName : ($reviewerEmail !== '' ? $reviewerEmail : 'Admin');

          $badgeClass = match ($appStatus) {
              'Approved' => 'bg-emerald-100 text-emerald-900',
              'Rejected' => 'bg-rose-100 text-rose-800',
              default    => 'bg-amber-100 text-amber-900',
          };
          ?>
          <article id="partner-app-<?= $appId ?>" class="p-5 sm:p-6 rounded-2xl bg-white border border-slate-200 space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $badgeClass ?>">
                    <?= e($appStatus) ?>
                  </span>
                  <h2 class="text-sm sm:text-base font-extrabold text-ink truncate">
                    <?= e($bizName) ?>
                  </h2>
                </div>

                <div class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                  <span>
                    Pemohon:
                    <strong class="font-semibold text-ink">
                      <?= e($applicantName !== '' ? $applicantName . ' (' . $applicantMail . ')' : $applicantMail) ?>
                    </strong>
                  </span>
                  <?php if ($locationShort !== ''): ?>
                    <span>•</span>
                    <span><?= e($locationShort) ?></span>
                  <?php endif; ?>
                  <span>•</span>
                  <span>Diajukan: <?= e($submittedAt) ?></span>
                </div>
              </div>

              <?php if ($appStatus === 'Pending'): ?>
                <div class="flex items-center gap-2 shrink-0 self-end md:self-center">
                  <form action="/dashboard/admin-partner-applications.php" method="POST" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="approve" />
                    <input type="hidden" name="application_id" value="<?= $appId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($statusFilter) ?>" />
                    <button
                      type="submit"
                      class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors shadow-2xs cursor-pointer">
                      Setujui
                    </button>
                  </form>
                  <button
                    type="button"
                    data-application-id="<?= $appId ?>"
                    data-business-name="<?= e($bizName) ?>"
                    class="js-open-reject-modal px-4 py-2 rounded-xl bg-white border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-colors cursor-pointer">
                    Tolak
                  </button>
                </div>
              <?php else: ?>
                <div class="text-xs text-muted shrink-0">
                  Ditinjau oleh <strong class="font-semibold text-ink"><?= e($reviewerLabel) ?></strong>
                  pada <?= e($reviewedAt) ?>
                </div>
              <?php endif; ?>
            </div>

            <?php if ($appStatus === 'Rejected' && trim((string) ($app['rejection_reason'] ?? '')) !== ''): ?>
              <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 leading-relaxed">
                <strong class="font-bold">Alasan Penolakan:</strong>
                <?= e((string) $app['rejection_reason']) ?>
              </div>
            <?php endif; ?>

            <details class="group rounded-xl bg-slate-50 border border-slate-200 p-3.5">
              <summary class="cursor-pointer list-none flex items-center justify-between text-xs font-bold text-forest select-none">
                <span>Lihat Detail Profil Usaha &amp; Proposal Kolaborasi</span>
                <span class="text-muted group-open:rotate-180 transition-transform">▾</span>
              </summary>

              <dl class="mt-4 pt-4 border-t border-slate-200 grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="md:col-span-2">
                  <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Deskripsi Bisnis &amp; Ide Program Hijau</dt>
                  <dd class="mt-1 text-ink leading-relaxed whitespace-pre-line"><?= e((string) ($app['description'] ?? '-')) ?></dd>
                </div>

                <div class="md:col-span-2">
                  <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Alamat Lengkap</dt>
                  <dd class="mt-1 text-ink">
                    <?= e((string) ($app['address'] ?? '-')) ?>,
                    Kel. <?= e((string) ($app['village'] ?? '-')) ?>,
                    Kec. <?= e((string) ($app['district'] ?? '-')) ?>,
                    <?= e((string) ($app['city'] ?? '-')) ?>,
                    <?= e((string) ($app['province'] ?? '-')) ?>
                    <?= !empty($app['postal_code']) ? ' (' . e((string) $app['postal_code']) . ')' : '' ?>
                  </dd>
                </div>

                <div>
                  <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Website Resmi</dt>
                  <dd class="mt-1 font-medium text-forest break-all">
                    <?php if (!empty($app['website_url'])): ?>
                      <a href="<?= e((string) $app['website_url']) ?>" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">
                        <?= e((string) $app['website_url']) ?>
                      </a>
                    <?php else: ?>
                      <span class="text-muted">Tidak dicantumkan</span>
                    <?php endif; ?>
                  </dd>
                </div>

                <div>
                  <dt class="text-[11px] font-bold uppercase tracking-wider text-muted">Media Sosial</dt>
                  <dd class="mt-1 font-medium text-forest break-all">
                    <?php if (!empty($app['social_media_url'])): ?>
                      <a href="<?= e((string) $app['social_media_url']) ?>" target="_blank" rel="noopener noreferrer" class="underline underline-offset-2">
                        <?= e((string) $app['social_media_url']) ?>
                      </a>
                    <?php else: ?>
                      <span class="text-muted">Tidak dicantumkan</span>
                    <?php endif; ?>
                  </dd>
                </div>
              </dl>
            </details>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

<?php ob_start(); ?>
<!-- Modal Alasan Penolakan Pengajuan Mitra -->
<div
  id="reject-partner-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="reject-modal-title"
  class="fixed inset-0 z-50 <?= $rejectAppId > 0 ? 'flex' : 'hidden' ?> items-center justify-center p-4 bg-ink/50 backdrop-blur-md">
  <div class="relative w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 sm:p-8">
    <button
      id="reject-modal-close-x"
      type="button"
      aria-label="Tutup modal penolakan"
      class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-bento/80 hover:bg-bento text-muted hover:text-ink flex items-center justify-center transition-colors cursor-pointer">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
      </svg>
    </button>

    <h2 id="reject-modal-title" class="text-lg sm:text-xl font-extrabold tracking-tight text-ink">
      Tolak Pengajuan Mitra
    </h2>
    <p class="mt-1 text-xs sm:text-sm text-muted">
      Berikan catatan perbaikan untuk
      <strong id="reject-business-name" class="font-bold text-ink"><?= e($rejectTargetName !== '' ? $rejectTargetName : 'calon mitra') ?></strong>
      agar dapat memperbarui profilnya dan mengajukan ulang.
    </p>

    <form action="/dashboard/admin-partner-applications.php" method="POST" class="mt-5 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="reject" />
      <input type="hidden" name="application_id" id="reject-application-id" value="<?= $rejectAppId > 0 ? $rejectAppId : '' ?>" />
      <input type="hidden" name="return_filter" value="<?= e($statusFilter) ?>" />

      <div>
        <label for="reject-reason-input" class="block text-xs sm:text-sm font-bold text-ink mb-2">
          Alasan Penolakan <span class="text-rose-600">*</span>
        </label>
        <textarea
          id="reject-reason-input"
          name="rejection_reason"
          rows="4"
          required
          minlength="10"
          maxlength="2000"
          placeholder="Contoh: Mohon lengkapi deskripsi program kolaborasi lingkungan dan detail jam operasional lokasi penukaran reward."
          class="w-full px-4 py-3 rounded-xl bg-white border <?= $rejectErr !== null ? 'border-rose-400' : 'border-slate-200' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:ring-2 focus:ring-forest/30"><?= e($oldRejectReason) ?></textarea>
        <?php if ($rejectErr !== null): ?>
          <p id="reject-reason-error" class="mt-1.5 text-xs font-medium text-rose-600"><?= e($rejectErr) ?></p>
        <?php else: ?>
          <p class="mt-1.5 text-[11px] text-muted">Minimal 10 karakter agar calon mitra memahami alasan penolakan dengan jelas.</p>
        <?php endif; ?>
      </div>

      <div class="pt-2 flex items-center justify-end gap-2.5">
        <button
          id="reject-modal-cancel"
          type="button"
          class="px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-ink text-xs sm:text-sm font-semibold hover:bg-bento transition-colors cursor-pointer">
          Batal
        </button>
        <button
          type="submit"
          class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-rose-700 transition-colors cursor-pointer">
          Kirim Penolakan
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  (() => {
    const modal = document.getElementById("reject-partner-modal");
    const appIdInput = document.getElementById("reject-application-id");
    const bizNameEl = document.getElementById("reject-business-name");
    const reasonInput = document.getElementById("reject-reason-input");
    const closeX = document.getElementById("reject-modal-close-x");
    const cancelBtn = document.getElementById("reject-modal-cancel");

    if (!modal || !appIdInput) return;

    const openModal = (appId, bizName) => {
      appIdInput.value = appId;
      if (bizNameEl) bizNameEl.textContent = bizName || "calon mitra";
      modal.classList.remove("hidden");
      modal.classList.add("flex");
      document.body.classList.add("overflow-hidden");
      if (reasonInput) reasonInput.focus();
    };

    const closeModal = () => {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
      document.body.classList.remove("overflow-hidden");
    };

    document.querySelectorAll(".js-open-reject-modal").forEach((btn) => {
      btn.addEventListener("click", () => {
        openModal(
          btn.getAttribute("data-application-id") || "",
          btn.getAttribute("data-business-name") || "calon mitra"
        );
      });
    });

    if (closeX) closeX.addEventListener("click", closeModal);
    if (cancelBtn) cancelBtn.addEventListener("click", closeModal);
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && !modal.classList.contains("hidden")) closeModal();
    });
  })();
</script>
<?php
$pageModalsHtml = (string) ob_get_clean();
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
