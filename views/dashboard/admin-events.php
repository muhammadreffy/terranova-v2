<?php

declare(strict_types=1);

// Halaman Admin untuk mengelola seluruh kegiatan (resmi Terranova maupun pengajuan Mitra).

$counts       = is_array($eventCounts ?? null) ? $eventCounts : [];
$events       = is_array($eventsList ?? null) ? $eventsList : [];
$activeFilter = is_string($statusFilter ?? null) ? $statusFilter : 'all';
$mType        = is_string($modalType ?? null) ? $modalType : '';
$mEventId     = is_int($modalEventId ?? null) ? $modalEventId : 0;
$mError       = is_string($modalError ?? null) ? $modalError : null;
$mOldReason   = is_string($modalOldReason ?? null) ? $modalOldReason : '';

$filterTabs = [
    'all'       => ['label' => 'Semua', 'count' => (int) ($counts['total'] ?? 0)],
    'Pending'   => ['label' => 'Menunggu Tinjauan', 'count' => (int) ($counts['Pending'] ?? 0)],
    'Published' => ['label' => 'Terbit', 'count' => (int) ($counts['Published'] ?? 0)],
    'Rejected'  => ['label' => 'Ditolak', 'count' => (int) ($counts['Rejected'] ?? 0)],
    'Draft'     => ['label' => 'Draf', 'count' => (int) ($counts['Draft'] ?? 0)],
    'Completed' => ['label' => 'Selesai', 'count' => (int) ($counts['Completed'] ?? 0)],
    'Cancelled' => ['label' => 'Dibatalkan', 'count' => (int) ($counts['Cancelled'] ?? 0)],
    'Archived'  => ['label' => 'Diarsipkan', 'count' => (int) ($counts['Archived'] ?? 0)],
];

$activeMenu       = 'events';
$topbarTitle      = 'Manajemen & Peninjauan Kegiatan';
$topbarSubtitle   = 'Tinjau pengajuan kegiatan Mitra, buat kegiatan resmi Terranova, atau kelola status publikasi.';
$topbarActionHtml = '<div class="flex items-center gap-2">'
    . '<a href="/dashboard/admin-event-categories.php" class="hidden sm:inline-flex px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Kategori Kegiatan</a>'
    . '<a href="/dashboard/admin-event-form.php" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors"><span>+ Buat Kegiatan Resmi</span></a>'
    . '</div>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Manajemen Kegiatan</span>
    </nav>
    <?php if (!empty($flashError) && $mEventId === 0): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs sm:text-sm font-medium text-rose-900" role="alert">
        <?= e((string) $flashError) ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($flashSuccess)): ?>
      <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs sm:text-sm font-medium text-emerald-900" role="status">
        <?= e((string) $flashSuccess) ?>
      </div>
    <?php endif; ?>

    <!-- Filter Status -->
    <div class="flex flex-wrap items-center gap-2">
      <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
        <?php
        $isActive = $activeFilter === $tabKey;
        $href     = $tabKey === 'all' ? '/dashboard/admin-events.php' : '/dashboard/admin-events.php?status=' . urlencode($tabKey);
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

    <!-- Daftar Event -->
    <section class="space-y-4">
      <?php if (empty($events)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada kegiatan pada filter ini</p>
          <p class="mt-1 text-xs text-muted">
            Buat kegiatan resmi baru atau tunggu pengajuan kegiatan dari Mitra.
          </p>
        </div>
      <?php else: ?>
        <?php foreach ($events as $ev): ?>
          <?php
          $evId        = (int) ($ev['id'] ?? 0);
          $evStatus    = (string) ($ev['status'] ?? 'Draft');
          $evTitle     = (string) ($ev['title'] ?? '-');
          $isLocked    = ((int) ($ev['total_registrations_count'] ?? 0)) > 0;
          $participants = (int) ($ev['participants_count'] ?? 0);
          $quota       = $ev['quota'] !== null ? (int) $ev['quota'] : null;

          $badgeCls = match ($evStatus) {
              'Published' => 'bg-emerald-100 text-emerald-900',
              'Pending'   => 'bg-amber-100 text-amber-900',
              'Rejected'  => 'bg-rose-100 text-rose-800',
              'Completed' => 'bg-sky-100 text-sky-900',
              'Cancelled' => 'bg-rose-100 text-rose-900',
              default     => 'bg-bento text-muted',
          };
          ?>
          <article class="bg-white rounded-2xl p-5 border border-slate-200 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
              <div class="flex items-start gap-4 min-w-0">
                <?php if (!empty($ev['image'])): ?>
                  <img
                    src="<?= e(asset((string) $ev['image'])) ?>"
                    alt="<?= e($evTitle) ?>"
                    data-lightbox-src="<?= e(asset((string) $ev['image'])) ?>"
                    data-lightbox-title="<?= e($evTitle) ?>"
                    class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0 hidden sm:block cursor-zoom-in hover:opacity-90 transition" />
                <?php endif; ?>

                <div class="min-w-0">
                  <?php $isOfficialEv = ((string) ($ev['organizer_role'] ?? '')) === 'Admin'; ?>
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $badgeCls ?>">
                      <?= e(event_status_label($evStatus)) ?>
                    </span>
                    <span class="px-2 py-0.5 rounded-md <?= $isOfficialEv ? 'bg-forest text-white' : 'bg-bento text-forest' ?> text-[10px] font-bold">
                      <?= $isOfficialEv ? 'Resmi Terranova' : 'Mitra' ?>
                    </span>
                    <?php if ($isLocked): ?>
                      <span class="px-2 py-0.5 rounded-md bg-slate-100 border border-slate-200 text-[10px] font-semibold text-muted">
                        Terkunci (Ada Pendaftar)
                      </span>
                    <?php endif; ?>
                  </div>

                  <h2 class="mt-1.5 text-base font-extrabold text-ink truncate">
                    <?= e($evTitle) ?>
                  </h2>

                  <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                    <span>Oleh <strong class="font-semibold text-ink"><?= e((string) ($ev['organizer_name'] ?? '-')) ?></strong></span>
                    <span>•</span>
                    <span><?= e((string) ($ev['city'] ?? '-')) ?>, <?= e((string) ($ev['province'] ?? '-')) ?></span>
                    <span>•</span>
                    <span><?= e((string) ($ev['start_at_formatted'] ?? '-')) ?></span>
                    <span>•</span>
                    <span class="font-bold text-forest">+<?= e(number_format((int) ($ev['points'] ?? 0), 0, ',', '.')) ?> Poin</span>
                    <span>•</span>
                    <span><?= $quota !== null ? "{$participants}/{$quota} Peserta" : "{$participants} Peserta" ?></span>
                  </div>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-2 shrink-0">
                <?php if ($evStatus === 'Pending'): ?>
                  <form action="/dashboard/admin-events.php" method="POST" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="approve" />
                    <input type="hidden" name="event_id" value="<?= $evId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
                      Setujui &amp; Terbitkan
                    </button>
                  </form>
                  <button
                    type="button"
                    data-modal-type="reject"
                    data-event-id="<?= $evId ?>"
                    data-event-title="<?= e($evTitle) ?>"
                    class="js-open-event-modal px-3.5 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition-colors cursor-pointer">
                    Tolak
                  </button>
                <?php endif; ?>

                <?php if (in_array($evStatus, ['Draft', 'Rejected', 'Pending', 'Published'], true) && !$isLocked): ?>
                  <a
                    href="/dashboard/admin-event-form.php?id=<?= $evId ?>"
                    class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">
                    Edit
                  </a>
                <?php endif; ?>

                <?php if ($evStatus === 'Published'): ?>
                  <button
                    type="button"
                    data-modal-type="cancel"
                    data-event-id="<?= $evId ?>"
                    data-event-title="<?= e($evTitle) ?>"
                    class="js-open-event-modal px-3.5 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition-colors cursor-pointer">
                    Batalkan
                  </button>
                <?php endif; ?>

                <?php if (in_array($evStatus, ['Draft', 'Rejected', 'Completed'], true) && !($evStatus === 'Draft' && $isLocked)): ?>
                  <form
                    action="/dashboard/admin-events.php"
                    method="POST"
                    class="inline"
                    data-delete-confirm
                    data-confirm-title="Arsipkan Kegiatan?"
                    data-confirm-message="Kegiatan '<?= e($evTitle) ?>' akan dipindahkan ke arsip. Lanjutkan?"
                    data-confirm-button="Ya, Arsipkan">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="archive" />
                    <input type="hidden" name="event_id" value="<?= $evId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-muted text-xs font-semibold hover:bg-bento hover:text-ink transition-colors cursor-pointer">
                      Arsipkan
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

            <?php if ($evStatus === 'Rejected' && !empty($ev['latest_rejection_reason'])): ?>
              <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
                <strong class="font-bold">Catatan Penolakan Terakhir:</strong>
                <?= e((string) $ev['latest_rejection_reason']) ?>
              </div>
            <?php endif; ?>

            <?php if ($evStatus === 'Cancelled' && !empty($ev['cancellation_reason'])): ?>
              <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
                <strong class="font-bold">Alasan Pembatalan:</strong>
                <?= e((string) $ev['cancellation_reason']) ?>
              </div>
            <?php endif; ?>

            <details class="group rounded-xl bg-slate-50 border border-slate-200 p-3.5">
              <summary class="cursor-pointer list-none flex items-center justify-between text-xs font-bold text-forest select-none">
                <span>Lihat Detail Lokasi, Jadwal &amp; Kategori</span>
                <span class="text-muted group-open:rotate-180 transition-transform">▾</span>
              </summary>
              <dl class="mt-3 pt-3 border-t border-black/6 grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
                <div class="md:col-span-2">
                  <dt class="text-[11px] font-bold uppercase text-muted">Deskripsi</dt>
                  <dd class="mt-1 text-ink whitespace-pre-line"><?= e((string) ($ev['description'] ?? '-')) ?></dd>
                </div>
                <div>
                  <dt class="text-[11px] font-bold uppercase text-muted">Kategori</dt>
                  <dd class="mt-1 text-ink font-semibold"><?= e((string) ($ev['category_names'] ?? '-')) ?></dd>
                </div>
                <div>
                  <dt class="text-[11px] font-bold uppercase text-muted">Alamat Lengkap</dt>
                  <dd class="mt-1 text-ink">
                    <?= e((string) ($ev['address'] ?? '-')) ?>, Kel. <?= e((string) ($ev['village'] ?? '-')) ?>,
                    Kec. <?= e((string) ($ev['district'] ?? '-')) ?>, <?= e((string) ($ev['city'] ?? '-')) ?>,
                    <?= e((string) ($ev['province'] ?? '-')) ?>
                    <?= !empty($ev['postal_code']) ? ' (' . e((string) $ev['postal_code']) . ')' : '' ?>
                  </dd>
                </div>
                <div>
                  <dt class="text-[11px] font-bold uppercase text-muted">Jadwal Pelaksanaan</dt>
                  <dd class="mt-1 text-ink">
                    <?= e((string) ($ev['start_at_formatted'] ?? '-')) ?> s/d <?= e((string) ($ev['end_at_formatted'] ?? '-')) ?>
                  </dd>
                </div>
                <div>
                  <dt class="text-[11px] font-bold uppercase text-muted">Batas Pendaftaran &amp; Bukti</dt>
                  <dd class="mt-1 text-ink">
                    Daftar: <?= e((string) ($ev['registration_deadline_formatted'] ?? '-')) ?> •
                    Bukti: <?= e((string) ($ev['proof_deadline_formatted'] ?? '-')) ?>
                  </dd>
                </div>
              </dl>
            </details>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

<?php ob_start(); ?>
<!-- Modal Tolak / Batalkan Kegiatan -->
<div
  id="admin-event-modal"
  role="dialog"
  aria-modal="true"
  class="fixed inset-0 z-50 <?= $mEventId > 0 ? 'flex' : 'hidden' ?> items-center justify-center p-4 bg-ink/50 backdrop-blur-md">
  <div class="relative w-full max-w-lg rounded-3xl bg-white border border-slate-200 shadow-2xl p-6 sm:p-8">
    <button
      id="event-modal-close-x"
      type="button"
      aria-label="Tutup modal"
      class="absolute top-4 right-4 w-9 h-9 rounded-xl bg-bento/80 hover:bg-bento text-muted hover:text-ink flex items-center justify-center cursor-pointer">
      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
      </svg>
    </button>

    <h2 id="event-modal-title" class="text-lg font-extrabold text-ink">
      <?= $mType === 'cancel' ? 'Batalkan Kegiatan Published' : 'Tolak Pengajuan Kegiatan' ?>
    </h2>
    <p id="event-modal-subtitle" class="mt-1 text-xs text-muted">
      <?= $mType === 'cancel'
          ? 'Seluruh pendaftaran aktif akan otomatis dibatalkan oleh sistem.'
          : 'Berikan catatan perbaikan agar Partner dapat merevisi dan mengajukan ulang kegiatan ini.' ?>
    </p>

    <form action="/dashboard/admin-events.php" method="POST" class="mt-5 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="action" id="event-modal-action" value="<?= e($mType === 'cancel' ? 'cancel' : 'reject') ?>" />
      <input type="hidden" name="event_id" id="event-modal-id" value="<?= $mEventId > 0 ? $mEventId : '' ?>" />
      <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />

      <div>
        <label for="event-modal-reason" class="block text-xs font-bold text-ink mb-1.5">
          Alasan / Catatan <span class="text-rose-600">*</span>
        </label>
        <textarea
          id="event-modal-reason"
          name="<?= $mType === 'cancel' ? 'cancellation_reason' : 'rejection_reason' ?>"
          rows="4"
          required
          minlength="10"
          maxlength="2000"
          placeholder="Minimal 10 karakter..."
          class="w-full px-4 py-3 rounded-xl bg-slate-50 border <?= $mError !== null ? 'border-rose-400' : 'border-slate-300' ?> text-sm text-ink focus:outline-none focus:bg-white focus:border-forest"><?= e($mOldReason) ?></textarea>
        <?php if ($mError !== null): ?>
          <p class="mt-1.5 text-xs font-medium text-rose-600"><?= e($mError) ?></p>
        <?php endif; ?>
      </div>

      <div class="pt-2 flex items-center justify-end gap-2.5">
        <button
          id="event-modal-cancel-btn"
          type="button"
          class="px-4 py-2 rounded-xl bg-surface border border-black/10 text-xs font-semibold text-ink hover:bg-bento cursor-pointer">
          Batal
        </button>
        <button
          type="submit"
          class="px-5 py-2 rounded-xl bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700 cursor-pointer">
          Konfirmasi
        </button>
      </div>
    </form>
  </div>
</div>

<script>
  (() => {
    const modal = document.getElementById("admin-event-modal");
    const actionInput = document.getElementById("event-modal-action");
    const idInput = document.getElementById("event-modal-id");
    const titleEl = document.getElementById("event-modal-title");
    const subEl = document.getElementById("event-modal-subtitle");
    const reasonEl = document.getElementById("event-modal-reason");
    const closeX = document.getElementById("event-modal-close-x");
    const cancelBtn = document.getElementById("event-modal-cancel-btn");

    if (!modal || !actionInput || !idInput || !reasonEl) return;

    const closeModal = () => {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
      document.body.classList.remove("overflow-hidden");
    };

    document.querySelectorAll(".js-open-event-modal").forEach((btn) => {
      btn.addEventListener("click", () => {
        const type = btn.getAttribute("data-modal-type") || "reject";
        const evId = btn.getAttribute("data-event-id") || "";
        const evTitle = btn.getAttribute("data-event-title") || "";

        actionInput.value = type;
        idInput.value = evId;
        reasonEl.name = type === "cancel" ? "cancellation_reason" : "rejection_reason";

        if (titleEl) {
          titleEl.textContent = (type === "cancel" ? "Batalkan Kegiatan: " : "Tolak Kegiatan: ") + evTitle;
        }
        if (subEl) {
          subEl.textContent = type === "cancel"
            ? "Seluruh pendaftaran aktif pada kegiatan ini akan otomatis dibatalkan oleh sistem."
            : "Berikan catatan perbaikan agar Partner dapat merevisi dan mengajukan ulang.";
        }

        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.body.classList.add("overflow-hidden");
        reasonEl.focus();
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
