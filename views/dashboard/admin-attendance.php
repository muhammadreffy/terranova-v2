<?php

declare(strict_types=1);

// Halaman Admin untuk verifikasi bukti kehadiran kegiatan resmi Terranova maupun moderasi lintas kegiatan.

$counts       = is_array($submissionCounts ?? null) ? $submissionCounts : [];
$subList      = is_array($submissions ?? null) ? $submissions : [];
$activeScope  = is_string($scope ?? null) ? $scope : 'official';
$activeFilter = is_string($statusFilter ?? null) ? $statusFilter : 'all';

$filterTabs = [
    'all'       => ['label' => 'Semua Bukti', 'count' => (int) ($counts['total'] ?? 0)],
    'Pending'   => ['label' => 'Menunggu', 'count' => (int) ($counts['Pending'] ?? 0)],
    'Approved'  => ['label' => 'Disetujui', 'count' => (int) ($counts['Approved'] ?? 0)],
    'Rejected'  => ['label' => 'Ditolak', 'count' => (int) ($counts['Rejected'] ?? 0)],
    'Cancelled' => ['label' => 'Dibatalkan', 'count' => (int) ($counts['Cancelled'] ?? 0)],
];

$activeMenu       = 'attendance';
$topbarTitle      = 'Verifikasi Bukti Kehadiran';
$topbarSubtitle   = 'Periksa bukti partisipasi kegiatan resmi Terranova dan lakukan moderasi lintas kegiatan.';
$topbarActionHtml = '<a href="/dashboard/admin-events.php" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Manajemen Kegiatan</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Verifikasi Bukti Resmi</span>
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

    <!-- Pilihan Cakupan: Event Resmi Terranova vs Moderasi Lintas Kegiatan -->
    <section class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 flex flex-wrap items-center justify-between gap-3">
      <div class="flex flex-wrap items-center gap-2">
        <a
          href="/dashboard/admin-attendance.php<?= $activeFilter !== 'all' ? '?status=' . urlencode($activeFilter) : '' ?>"
          class="px-3.5 py-2 rounded-xl text-xs transition-colors <?= $activeScope === 'official' ? 'bg-forest text-white font-bold' : 'bg-white border border-slate-200 text-ink font-semibold hover:bg-bento' ?>">
          Kegiatan Resmi Terranova
        </a>
        <a
          href="/dashboard/admin-attendance.php?scope=all<?= $activeFilter !== 'all' ? '&status=' . urlencode($activeFilter) : '' ?>"
          class="px-3.5 py-2 rounded-xl text-xs transition-colors <?= $activeScope === 'all' ? 'bg-forest text-white font-bold' : 'bg-white border border-slate-200 text-ink font-semibold hover:bg-bento' ?>">
          Moderasi Lintas Kegiatan
        </a>
      </div>
      <span class="text-xs text-muted">
        <?= $activeScope === 'official' ? 'Menampilkan bukti kehadiran dari kegiatan resmi yang dibuat Admin.' : 'Menampilkan bukti kehadiran dari seluruh kegiatan (Resmi Terranova &amp; Mitra).' ?>
      </span>
    </section>

    <div class="flex flex-wrap items-center gap-2">
      <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
        <?php
        $isActive = $activeFilter === $tabKey;
        $q        = array_filter([
            'scope'  => $activeScope !== 'official' ? $activeScope : null,
            'status' => $tabKey !== 'all' ? $tabKey : null,
        ]);
        $href = '/dashboard/admin-attendance.php' . (!empty($q) ? '?' . http_build_query($q) : '');
        ?>
        <a
          href="<?= e($href) ?>"
          class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs transition-colors <?= $isActive ? 'bg-forest text-white font-bold' : 'bg-white text-ink/80 border border-slate-200 font-semibold hover:bg-bento' ?>">
          <span><?= e($tabMeta['label']) ?></span>
          <span class="px-1.5 py-0.5 rounded-md text-[10px] font-extrabold <?= $isActive ? 'bg-lime-accent text-ink' : 'bg-bento text-forest' ?>">
            <?= (int) $tabMeta['count'] ?>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <section class="space-y-4">
      <?php if (empty($subList)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada bukti kehadiran pada filter ini</p>
          <p class="mt-1 text-xs text-muted">
            Bukti kehadiran peserta yang perlu diverifikasi akan muncul secara otomatis di sini.
          </p>
        </div>
      <?php else: ?>
        <?php foreach ($subList as $sub): ?>
          <?php
          $subId     = (int) ($sub['submission_id'] ?? 0);
          $subStatus = (string) ($sub['submission_status'] ?? 'Pending');
          $evTitle   = (string) ($sub['event_title'] ?? '-');
          $partName  = (string) ($sub['participant_name'] ?? '-');
          $isOfficial = (string) ($sub['organizer_role'] ?? '') === 'Admin';

          $badgeCls = match ($subStatus) {
              'Pending'   => 'bg-amber-100 text-amber-900',
              'Approved'  => 'bg-emerald-100 text-emerald-900',
              'Rejected'  => 'bg-rose-100 text-rose-800',
              'Cancelled' => 'bg-slate-100 text-slate-700',
              default     => 'bg-bento text-muted',
          };
          ?>
          <article class="bg-white rounded-2xl p-5 border border-slate-200 space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div class="space-y-1.5 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $badgeCls ?>">
                    <?= e(submission_status_label($subStatus)) ?>
                  </span>
                  <span class="px-2 py-0.5 rounded-md <?= $isOfficial ? 'bg-forest text-white' : 'bg-bento text-forest' ?> text-[10px] font-bold">
                    <?= $isOfficial ? 'Resmi Terranova' : 'Mitra: ' . e((string) ($sub['organizer_name'] ?? '-')) ?>
                  </span>
                  <span class="px-2 py-0.5 rounded-md bg-bento text-ink text-[10px] font-bold">
                    Percobaan <?= (int) ($sub['attempt_number'] ?? 1) ?>/3
                  </span>
                  <span class="text-xs font-bold text-forest">
                    +<?= e(number_format((int) ($sub['event_points'] ?? 0), 0, ',', '.')) ?> Poin
                  </span>
                </div>

                <h2 class="text-base font-extrabold text-ink truncate">
                  <?= e($partName) ?>
                  <span class="text-xs font-medium text-muted">(<?= e((string) ($sub['participant_email'] ?? '-')) ?>)</span>
                </h2>

                <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                  <span>Kegiatan: <strong class="font-semibold text-ink"><?= e($evTitle) ?></strong></span>
                  <span>•</span>
                  <span>Dikirim: <?= e((string) ($sub['submitted_at_formatted'] ?? '-')) ?></span>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-2 shrink-0">
                <button
                  type="button"
                  class="js-preview-proof px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors cursor-pointer"
                  data-proof-url="<?= e(asset((string) $sub['proof_image'])) ?>"
                  data-proof-title="<?= e($partName . ' — ' . $evTitle) ?>">
                  Lihat Bukti
                </button>

                <?php if ($subStatus === 'Pending'): ?>
                  <form
                    action="/dashboard/admin-attendance.php"
                    method="POST"
                    class="inline"
                    data-delete-confirm
                    data-confirm-title="Setujui Bukti Kehadiran?"
                    data-confirm-message="Bukti kehadiran milik <?= e($partName) ?> akan disetujui dan poin kegiatan (+<?= number_format((int) ($sub['event_points'] ?? 0), 0, ',', '.') ?> Poin) langsung diberikan secara permanen. Lanjutkan?"
                    data-confirm-button="Ya, Setujui">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="approve" />
                    <input type="hidden" name="submission_id" value="<?= $subId ?>" />
                    <input type="hidden" name="return_scope" value="<?= e($activeScope) ?>" />
                    <input type="hidden" name="return_status" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
                      Setujui
                    </button>
                  </form>

                  <button
                    type="button"
                    class="js-open-reject-modal px-4 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition-colors cursor-pointer"
                    data-submission-id="<?= $subId ?>"
                    data-participant-name="<?= e($partName) ?>">
                    Tolak
                  </button>
                <?php endif; ?>
              </div>
            </div>

            <?php if ($subStatus === 'Rejected' && !empty($sub['rejection_reason'])): ?>
              <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
                <strong class="font-bold">Alasan Penolakan:</strong> <?= e((string) $sub['rejection_reason']) ?>
              </div>
            <?php elseif ($subStatus === 'Approved' && !empty($sub['reviewed_at_formatted'])): ?>
              <div class="text-[11px] text-muted">
                Disetujui oleh <strong class="text-ink"><?= e((string) ($sub['reviewer_name'] ?? 'Admin')) ?></strong>
                pada <?= e((string) $sub['reviewed_at_formatted']) ?>.
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

<?php ob_start(); ?>
<!-- Modal Preview Bukti Kehadiran -->
<div
  id="proof-preview-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="proof-preview-title"
  class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ink/55 backdrop-blur-sm">
  <div class="relative w-full max-w-2xl rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-3">
      <h3 id="proof-preview-title" class="text-sm sm:text-base font-extrabold text-ink truncate">
        Pratinjau Bukti Kehadiran
      </h3>
      <button
        id="proof-preview-close"
        type="button"
        aria-label="Tutup pratinjau"
        class="w-8 h-8 rounded-xl bg-bento text-muted hover:text-ink flex items-center justify-center cursor-pointer">
        &times;
      </button>
    </div>
    <div id="proof-preview-body" class="p-5 bg-slate-50 flex items-center justify-center min-h-[260px] max-h-[75vh] overflow-auto">
    </div>
  </div>
</div>

<!-- Modal Alasan Penolakan Bukti Kehadiran -->
<div
  id="reject-submission-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="reject-modal-title"
  class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-ink/55 backdrop-blur-sm">
  <div class="w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 space-y-4">
    <div class="flex items-start justify-between gap-3">
      <div>
        <h3 id="reject-modal-title" class="text-base font-extrabold text-ink">Tolak Bukti Kehadiran</h3>
        <p id="reject-modal-subtitle" class="text-xs text-muted mt-0.5">
          Peserta dapat mengunggah ulang bukti jika masih memiliki sisa percobaan.
        </p>
      </div>
      <button
        id="reject-modal-close-x"
        type="button"
        aria-label="Tutup modal"
        class="w-8 h-8 rounded-xl bg-bento text-muted hover:text-ink flex items-center justify-center cursor-pointer">
        &times;
      </button>
    </div>

    <form action="/dashboard/admin-attendance.php" method="POST" class="space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="reject" />
      <input type="hidden" name="submission_id" id="reject-modal-sub-id" value="" />
      <input type="hidden" name="return_scope" value="<?= e($activeScope) ?>" />
      <input type="hidden" name="return_status" value="<?= e($activeFilter) ?>" />

      <div>
        <label for="reject-modal-reason" class="block text-xs font-bold text-ink mb-1.5">
          Alasan Penolakan (min. 10 karakter)
        </label>
        <textarea
          id="reject-modal-reason"
          name="rejection_reason"
          rows="4"
          required
          minlength="10"
          maxlength="2000"
          placeholder="Contoh: Foto tidak memperlihatkan aktivitas atau wajah peserta tidak terlihat jelas..."
          class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm text-ink focus:outline-none focus:ring-2 focus:ring-forest/30"></textarea>
      </div>

      <div class="flex items-center justify-end gap-2">
        <button
          id="reject-modal-cancel"
          type="button"
          class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-ink hover:bg-bento cursor-pointer">
          Batal
        </button>
        <button
          type="submit"
          class="px-5 py-2 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 cursor-pointer">
          Tolak Bukti
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  (() => {
    const previewModal = document.getElementById("proof-preview-modal");
    const previewTitle = document.getElementById("proof-preview-title");
    const previewBody = document.getElementById("proof-preview-body");
    const previewClose = document.getElementById("proof-preview-close");

    const closePreview = () => {
      if (!previewModal || !previewBody) return;
      previewModal.classList.add("hidden");
      previewModal.classList.remove("flex");
      previewBody.innerHTML = "";
      document.body.classList.remove("overflow-hidden");
    };

    document.querySelectorAll(".js-preview-proof").forEach((btn) => {
      btn.addEventListener("click", () => {
        if (!previewModal || !previewTitle || !previewBody) return;
        const url = btn.getAttribute("data-proof-url") || "";
        const title = btn.getAttribute("data-proof-title") || "Pratinjau Bukti Kehadiran";
        previewTitle.textContent = title;
        previewBody.innerHTML = "";

        if (url.toLowerCase().endsWith(".pdf")) {
          const iframe = document.createElement("iframe");
          iframe.src = url;
          iframe.className = "w-full h-[65vh] rounded-xl border border-slate-200 bg-white";
          previewBody.appendChild(iframe);
        } else {
          const img = document.createElement("img");
          img.src = url;
          img.alt = title;
          img.className = "max-w-full max-h-[65vh] rounded-xl object-contain border border-slate-200 bg-white";
          previewBody.appendChild(img);
        }

        previewModal.classList.remove("hidden");
        previewModal.classList.add("flex");
        document.body.classList.add("overflow-hidden");
      });
    });

    if (previewClose) previewClose.addEventListener("click", closePreview);
    if (previewModal) {
      previewModal.addEventListener("click", (e) => {
        if (e.target === previewModal) closePreview();
      });
    }

    const rejectModal = document.getElementById("reject-submission-modal");
    const rejectSubId = document.getElementById("reject-modal-sub-id");
    const rejectSubtitle = document.getElementById("reject-modal-subtitle");
    const rejectReason = document.getElementById("reject-modal-reason");
    const rejectCloseX = document.getElementById("reject-modal-close-x");
    const rejectCancel = document.getElementById("reject-modal-cancel");

    const closeReject = () => {
      if (!rejectModal) return;
      rejectModal.classList.add("hidden");
      rejectModal.classList.remove("flex");
      document.body.classList.remove("overflow-hidden");
    };

    document.querySelectorAll(".js-open-reject-modal").forEach((btn) => {
      btn.addEventListener("click", () => {
        if (!rejectModal || !rejectSubId || !rejectReason) return;
        const subId = btn.getAttribute("data-submission-id") || "";
        const name = btn.getAttribute("data-participant-name") || "Peserta";
        rejectSubId.value = subId;
        rejectReason.value = "";
        if (rejectSubtitle) {
          rejectSubtitle.textContent = "Berikan alasan penolakan yang jelas untuk " + name + ". Peserta dapat mengunggah ulang bukti jika masih memiliki sisa percobaan.";
        }
        rejectModal.classList.remove("hidden");
        rejectModal.classList.add("flex");
        document.body.classList.add("overflow-hidden");
        rejectReason.focus();
      });
    });

    if (rejectCloseX) rejectCloseX.addEventListener("click", closeReject);
    if (rejectCancel) rejectCancel.addEventListener("click", closeReject);
    if (rejectModal) {
      rejectModal.addEventListener("click", (e) => {
        if (e.target === rejectModal) closeReject();
      });
    }

    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape") {
        if (previewModal && !previewModal.classList.contains("hidden")) closePreview();
        if (rejectModal && !rejectModal.classList.contains("hidden")) closeReject();
      }
    });
  })();
</script>
<?php
$pageModalsHtml = (string) ob_get_clean();
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
