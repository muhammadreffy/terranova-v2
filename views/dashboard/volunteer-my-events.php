<?php

declare(strict_types=1);

// Daftar kegiatan yang diikuti Volunteer sekaligus form unggah bukti kehadiran dan riwayat percobaannya.

$counts        = is_array($regCounts ?? null) ? $regCounts : [];
$items         = is_array($registrations ?? null) ? $registrations : [];
$activeFilter  = is_string($statusFilter ?? null) ? $statusFilter : 'all';

$filterTabs = [
    'all'        => ['label' => 'Semua', 'count' => (int) ($counts['total'] ?? 0)],
    'Registered' => ['label' => 'Terdaftar', 'count' => (int) ($counts['Registered'] ?? 0)],
    'Completed'  => ['label' => 'Selesai', 'count' => (int) ($counts['Completed'] ?? 0)],
    'Cancelled'  => ['label' => 'Dibatalkan', 'count' => (int) ($counts['Cancelled'] ?? 0)],
    'Failed'     => ['label' => 'Gagal', 'count' => (int) ($counts['Failed'] ?? 0)],
];

$activeMenu       = $activeFilter === 'Registered' ? 'my_events_proof' : 'my_events';
$topbarTitle      = 'Kegiatan Saya & Bukti Kehadiran';
$topbarSubtitle   = 'Pantau status pendaftaran, unggah dokumentasi kehadiran (maks. 3 kali), dan lihat hasil verifikasi.';
$topbarActionHtml = '<a href="/dashboard/volunteer-events.php" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors"><span>Jelajahi Kegiatan</span></a>';

require __DIR__ . '/../partials/dashboard/volunteer-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/volunteer.php" class="font-semibold hover:text-forest transition-colors">Dasbor Volunteer</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Kegiatan Saya</span>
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

    <div class="flex flex-wrap items-center gap-2">
      <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
        <?php
        $isActive = $activeFilter === $tabKey;
        $href     = $tabKey === 'all' ? '/dashboard/volunteer-my-events.php' : '/dashboard/volunteer-my-events.php?status=' . urlencode($tabKey);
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
      <?php if (empty($items)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada riwayat pendaftaran pada filter ini</p>
          <p class="mt-1 text-xs text-muted">
            Jelajahi katalog kegiatan lingkungan dan daftarkan diri Anda untuk mulai berkontribusi.
          </p>
          <a
            href="/dashboard/volunteer-events.php"
            class="mt-4 inline-flex items-center px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors">
            Jelajahi Kegiatan
          </a>
        </div>
      <?php else: ?>
        <?php foreach ($items as $row): ?>
          <?php
          $regId       = (int) ($row['registration_id'] ?? 0);
          $eventId     = (int) ($row['event_id'] ?? 0);
          $regStatus   = (string) ($row['registration_status'] ?? 'Registered');
          $evTitle     = (string) ($row['title'] ?? '-');
          $subs        = is_array($row['submissions'] ?? null) ? $row['submissions'] : [];
          $latestSub   = is_array($row['latest_submission'] ?? null) ? $row['latest_submission'] : null;
          $attemptCnt  = (int) ($row['attempt_count'] ?? 0);
          $canCancel   = (bool) ($row['can_cancel'] ?? false);
          $canUpload   = (bool) ($row['can_upload_proof'] ?? false);
          $isBefore    = (bool) ($row['is_before_start'] ?? false);
          $isAfterDl   = (bool) ($row['is_after_deadline'] ?? false);
          $latestSt    = $latestSub !== null ? (string) ($latestSub['status'] ?? '') : '';

          $regBadgeCls = match ($regStatus) {
              'Completed' => 'bg-emerald-100 text-emerald-900',
              'Registered' => 'bg-sky-100 text-sky-900',
              'Cancelled' => 'bg-slate-100 text-slate-700',
              'Failed'    => 'bg-rose-100 text-rose-800',
              default     => 'bg-bento text-muted',
          };
          ?>
          <article class="bg-white rounded-2xl p-5 sm:p-6 border border-slate-200 space-y-4">
            <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
              <div class="flex items-start gap-4 min-w-0">
                <?php if (!empty($row['event_image'])): ?>
                  <img
                    src="<?= e(asset((string) $row['event_image'])) ?>"
                    alt="<?= e($evTitle) ?>"
                    data-lightbox-src="<?= e(asset((string) $row['event_image'])) ?>"
                    data-lightbox-title="<?= e($evTitle) ?>"
                    class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0 hidden sm:block cursor-zoom-in hover:opacity-90 transition" />
                <?php endif; ?>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $regBadgeCls ?>">
                      <?= e(registration_status_label($regStatus)) ?>
                    </span>
                    <?php if (!empty($row['category_names'])): ?>
                      <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[10px] font-bold">
                        <?= e((string) $row['category_names']) ?>
                      </span>
                    <?php endif; ?>
                    <span class="px-2 py-0.5 rounded-md bg-lime-accent/50 text-ink text-[10px] font-extrabold">
                      +<?= e(number_format((int) ($row['points'] ?? 0), 0, ',', '.')) ?> Poin
                    </span>
                  </div>

                  <h2 class="mt-1.5 text-base font-extrabold text-ink">
                    <a href="/dashboard/volunteer-event-detail.php?id=<?= $eventId ?>" class="hover:text-forest transition-colors">
                      <?= e($evTitle) ?>
                    </a>
                  </h2>

                  <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                    <span>Oleh <strong class="font-semibold text-ink"><?= e((string) ($row['organizer_name'] ?? '-')) ?></strong></span>
                    <span>•</span>
                    <span><?= e((string) ($row['city'] ?? '-')) ?>, <?= e((string) ($row['province'] ?? '-')) ?></span>
                    <span>•</span>
                    <span>Mulai: <?= e((string) ($row['start_at_formatted'] ?? '-')) ?></span>
                    <span>•</span>
                    <span>Batas Bukti: <?= e((string) ($row['proof_deadline_formatted'] ?? '-')) ?></span>
                  </div>
                </div>
              </div>

              <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a
                  href="/dashboard/volunteer-event-detail.php?id=<?= $eventId ?>"
                  class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">
                  Detail Kegiatan
                </a>

                <?php if ($canCancel): ?>
                  <form
                    action="/dashboard/volunteer-my-events.php"
                    method="POST"
                    class="inline"
                    data-delete-confirm
                    data-confirm-title="Batalkan Pendaftaran?"
                    data-confirm-message="Pembatalan sendiri sebelum kegiatan dimulai tetap memakan 1 dari maksimal 2 jatah pendaftaran Anda. Lanjutkan?"
                    data-confirm-button="Ya, Batalkan">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="cancel" />
                    <input type="hidden" name="registration_id" value="<?= $regId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-3.5 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition-colors cursor-pointer">
                      Batalkan
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

            <!-- Bagian Status Bukti Kehadiran & Form Unggah -->
            <div class="pt-4 border-t border-slate-100 space-y-3">
              <?php if ($regStatus === 'Cancelled'): ?>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs text-muted">
                  <strong class="font-bold text-ink">
                    Dibatalkan oleh <?= ((string) ($row['cancellation_source'] ?? '') === 'System') ? 'Sistem' : 'Anda Sendiri' ?>
                  </strong>
                  <?php if (!empty($row['cancellation_reason'])): ?>
                    — <?= e((string) $row['cancellation_reason']) ?>
                  <?php endif; ?>
                </div>
              <?php elseif ($regStatus === 'Completed'): ?>
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-emerald-900">
                  <div>
                    <strong class="font-extrabold">Partisipasi Selesai &amp; Disetujui!</strong>
                    Poin sebesar <strong>+<?= e(number_format((int) ($row['points'] ?? 0), 0, ',', '.')) ?></strong> telah ditambahkan ke saldo Anda.
                  </div>
                  <?php if ($latestSub !== null): ?>
                    <button
                      type="button"
                      class="js-preview-proof px-3 py-1.5 rounded-lg bg-white border border-emerald-200 text-emerald-900 font-bold hover:bg-emerald-100 transition-colors cursor-pointer self-start sm:self-auto"
                      data-proof-url="<?= e(asset((string) $latestSub['proof_image'])) ?>"
                      data-proof-title="<?= e($evTitle . ' (Percobaan ' . (int) $latestSub['attempt_number'] . '/3)') ?>">
                      Lihat Bukti Disetujui
                    </button>
                  <?php endif; ?>
                </div>
              <?php elseif ($regStatus === 'Failed'): ?>
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900">
                  <strong class="font-extrabold">Partisipasi Gagal.</strong>
                  Anda telah menggunakan seluruh kesempatan unggah bukti (3 kali) atau melewati batas waktu pengumpulan.
                </div>
              <?php else: ?>
                <!-- Status Terdaftar -->
                <?php if ($latestSt === 'Pending'): ?>
                  <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-amber-900">
                    <div>
                      <strong class="font-extrabold">Bukti Menunggu Verifikasi (Percobaan <?= (int) $latestSub['attempt_number'] ?>/3)</strong>
                      <p class="mt-0.5 text-amber-800">Penyelenggara sedang meninjau dokumentasi kehadiran Anda.</p>
                    </div>
                    <button
                      type="button"
                      class="js-preview-proof px-3 py-1.5 rounded-lg bg-white border border-amber-200 text-amber-900 font-bold hover:bg-amber-100 transition-colors cursor-pointer self-start sm:self-auto"
                      data-proof-url="<?= e(asset((string) $latestSub['proof_image'])) ?>"
                      data-proof-title="<?= e($evTitle . ' (Percobaan ' . (int) $latestSub['attempt_number'] . '/3)') ?>">
                      Lihat Lampiran
                    </button>
                  </div>
                <?php elseif ($latestSt === 'Rejected'): ?>
                  <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                      <strong class="font-extrabold">Bukti Ditolak (Percobaan <?= (int) $latestSub['attempt_number'] ?>/3)</strong>
                      <button
                        type="button"
                        class="js-preview-proof px-2.5 py-1 rounded-lg bg-white border border-rose-200 text-rose-800 font-bold hover:bg-rose-100 transition-colors cursor-pointer"
                        data-proof-url="<?= e(asset((string) $latestSub['proof_image'])) ?>"
                        data-proof-title="<?= e($evTitle . ' (Percobaan ' . (int) $latestSub['attempt_number'] . '/3)') ?>">
                        Lihat Bukti Lama
                      </button>
                    </div>
                    <p><strong class="font-semibold">Alasan Penolakan:</strong> <?= e((string) ($latestSub['rejection_reason'] ?? '-')) ?></p>
                  </div>
                <?php endif; ?>

                <?php if ($canUpload): ?>
                  <form
                    action="/dashboard/volunteer-my-events.php"
                    method="POST"
                    enctype="multipart/form-data"
                    class="p-4 rounded-xl bg-white border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="upload_proof" />
                    <input type="hidden" name="registration_id" value="<?= $regId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />

                    <div class="flex-1 min-w-0 space-y-1">
                      <label for="proof-file-<?= $regId ?>" class="block text-xs font-bold text-ink">
                        <?= $latestSt === 'Rejected' ? 'Unggah Ulang Bukti Kehadiran' : 'Unggah Bukti Kehadiran' ?>
                        (Percobaan <?= $attemptCnt + 1 ?>/3)
                      </label>
                      <input
                        id="proof-file-<?= $regId ?>"
                        type="file"
                        name="proof_file"
                        required
                        accept=".jpg,.jpeg,.png,.webp,.pdf"
                        data-image-preview-input="proof-file-preview-<?= $regId ?>"
                        class="block w-full text-xs text-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border file:border-slate-200 file:text-xs file:font-semibold file:bg-bento file:text-forest hover:file:bg-lime-accent/40 cursor-pointer" />
                      <p class="text-[11px] text-muted">Format: JPG, JPEG, PNG, WEBP, atau PDF (Maks. 5 MB).</p>
                      <div
                        id="proof-file-preview-<?= $regId ?>"
                        data-image-preview-box
                        data-initial-src=""
                        data-initial-alt="Pratinjau bukti kehadiran"
                        class="hidden"></div>
                    </div>

                    <button
                      type="submit"
                      class="px-4 py-2.5 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer shrink-0">
                      Kirim Bukti
                    </button>
                  </form>
                <?php elseif ($latestSt !== 'Pending'): ?>
                  <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-muted">
                    <?php if ($isBefore): ?>
                      Pengumpulan bukti kehadiran baru dibuka mulai <strong class="text-ink"><?= e((string) ($row['start_at_formatted'] ?? '-')) ?></strong>.
                    <?php elseif ($isAfterDl): ?>
                      Batas waktu pengumpulan bukti kehadiran (<strong class="text-ink"><?= e((string) ($row['proof_deadline_formatted'] ?? '-')) ?></strong>) sudah berakhir.
                    <?php elseif ($attemptCnt >= 3): ?>
                      Anda sudah mencapai batas maksimal 3 kali pengumpulan bukti kehadiran.
                    <?php endif; ?>
                  </div>
                <?php endif; ?>
              <?php endif; ?>

              <?php if (!empty($subs)): ?>
                <div class="flex flex-wrap items-center gap-2 text-[11px] text-muted">
                  <span class="font-bold text-ink">Riwayat Percobaan:</span>
                  <?php foreach ($subs as $sub): ?>
                    <button
                      type="button"
                      class="js-preview-proof inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-white border border-slate-200 hover:bg-bento transition-colors cursor-pointer"
                      data-proof-url="<?= e(asset((string) $sub['proof_image'])) ?>"
                      data-proof-title="<?= e($evTitle . ' (Percobaan ' . (int) $sub['attempt_number'] . '/3)') ?>">
                      <span class="font-bold text-ink">#<?= (int) $sub['attempt_number'] ?></span>
                      <span><?= e(submission_status_label((string) $sub['status'])) ?></span>
                    </button>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

<?php ob_start(); ?>
<!-- Modal Preview Bukti Kehadiran (di luar body shell dengan z-50) -->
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

<script>
  (() => {
    const modal = document.getElementById("proof-preview-modal");
    const titleEl = document.getElementById("proof-preview-title");
    const bodyEl = document.getElementById("proof-preview-body");
    const closeBtn = document.getElementById("proof-preview-close");
    if (!modal || !titleEl || !bodyEl) return;

    const closeModal = () => {
      modal.classList.add("hidden");
      modal.classList.remove("flex");
      bodyEl.innerHTML = "";
      document.body.classList.remove("overflow-hidden");
    };

    document.querySelectorAll(".js-preview-proof").forEach((btn) => {
      btn.addEventListener("click", () => {
        const url = btn.getAttribute("data-proof-url") || "";
        const title = btn.getAttribute("data-proof-title") || "Pratinjau Bukti Kehadiran";
        titleEl.textContent = title;
        bodyEl.innerHTML = "";

        if (url.toLowerCase().endsWith(".pdf")) {
          const iframe = document.createElement("iframe");
          iframe.src = url;
          iframe.className = "w-full h-[65vh] rounded-xl border border-slate-200 bg-white";
          bodyEl.appendChild(iframe);
        } else {
          const img = document.createElement("img");
          img.src = url;
          img.alt = title;
          img.className = "max-w-full max-h-[65vh] rounded-xl object-contain border border-slate-200 bg-white";
          bodyEl.appendChild(img);
        }

        modal.classList.remove("hidden");
        modal.classList.add("flex");
        document.body.classList.add("overflow-hidden");
      });
    });

    if (closeBtn) closeBtn.addEventListener("click", closeModal);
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
require __DIR__ . '/../partials/dashboard/volunteer-shell-end.php';
