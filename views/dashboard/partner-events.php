<?php

declare(strict_types=1);

$counts       = is_array($eventCounts ?? null) ? $eventCounts : [];
$events       = is_array($eventsList ?? null) ? $eventsList : [];
$activeFilter = is_string($statusFilter ?? null) ? $statusFilter : 'all';

$filterTabs = [
    'all'       => ['label' => 'Semua', 'count' => (int) ($counts['total'] ?? 0)],
    'Draft'     => ['label' => 'Draft', 'count' => (int) ($counts['Draft'] ?? 0)],
    'Pending'   => ['label' => 'Pending', 'count' => (int) ($counts['Pending'] ?? 0)],
    'Published' => ['label' => 'Published', 'count' => (int) ($counts['Published'] ?? 0)],
    'Rejected'  => ['label' => 'Rejected', 'count' => (int) ($counts['Rejected'] ?? 0)],
    'Completed' => ['label' => 'Completed', 'count' => (int) ($counts['Completed'] ?? 0)],
    'Archived'  => ['label' => 'Archived', 'count' => (int) ($counts['Archived'] ?? 0)],
];

$activeMenu       = 'events';
$topbarTitle      = 'Kegiatan Lingkungan Saya';
$topbarSubtitle   = 'Kelola draf, pengajuan tinjauan Admin, dan kegiatan terpublikasi milik mitra Anda.';
$topbarActionHtml = '<a href="/dashboard/partner-event-form.php" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold hover:bg-forest-hover transition-colors"><span>+ Ajukan Kegiatan Baru</span></a>';

require __DIR__ . '/../partials/dashboard/partner-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/partner.php" class="font-semibold hover:text-forest transition-colors">Dasbor Partner</a>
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
        $href     = $tabKey === 'all' ? '/dashboard/partner-events.php' : '/dashboard/partner-events.php?status=' . urlencode($tabKey);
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
      <?php if (empty($events)): ?>
        <div class="p-10 rounded-2xl bg-white border border-slate-200 text-center">
          <p class="text-sm font-bold text-ink">Belum ada kegiatan pada filter ini</p>
          <p class="mt-1 text-xs text-muted">
            Mulai ajukan kegiatan lingkungan pertama Anda melalui tombol "+ Ajukan Kegiatan Baru".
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
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div class="flex items-start gap-4 min-w-0">
                <?php if (!empty($ev['image'])): ?>
                  <img
                    src="<?= e(asset((string) $ev['image'])) ?>"
                    alt="<?= e($evTitle) ?>"
                    class="w-20 h-16 rounded-xl object-cover border border-black/8 shrink-0 hidden sm:block" />
                <?php endif; ?>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $badgeCls ?>">
                      <?= e($evStatus === 'Pending' ? 'Pending Tinjauan Admin' : $evStatus) ?>
                    </span>
                    <?php if (!empty($ev['category_names'])): ?>
                      <span class="px-2 py-0.5 rounded-md bg-bento text-forest text-[10px] font-bold">
                        <?= e((string) $ev['category_names']) ?>
                      </span>
                    <?php endif; ?>
                  </div>

                  <h2 class="mt-1.5 text-base font-extrabold text-ink truncate">
                    <?= e($evTitle) ?>
                  </h2>

                  <div class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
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
                <?php if (in_array($evStatus, ['Published', 'Completed'], true)): ?>
                  <a
                    href="/dashboard/partner-attendance.php?event_id=<?= $evId ?>"
                    class="px-3.5 py-2 rounded-xl bg-bento text-forest text-xs font-bold hover:bg-lime-accent/40 transition-colors">
                    Peserta &amp; Bukti
                  </a>
                <?php endif; ?>

                <?php if (in_array($evStatus, ['Draft', 'Rejected', 'Pending'], true) && !$isLocked): ?>
                  <a
                    href="/dashboard/partner-event-form.php?id=<?= $evId ?>"
                    class="px-3.5 py-2 rounded-xl bg-bento text-ink text-xs font-semibold hover:bg-lime-accent/40 transition-colors">
                    Edit
                  </a>
                <?php endif; ?>

                <?php if (in_array($evStatus, ['Draft', 'Rejected'], true)): ?>
                  <form action="/dashboard/partner-events.php" method="POST" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="submit_review" />
                    <input type="hidden" name="event_id" value="<?= $evId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
                      <?= $evStatus === 'Rejected' ? 'Ajukan Ulang' : 'Ajukan Review' ?>
                    </button>
                  </form>
                <?php endif; ?>

                <?php if (in_array($evStatus, ['Draft', 'Rejected'], true) && !($evStatus === 'Draft' && $isLocked)): ?>
                  <form action="/dashboard/partner-events.php" method="POST" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="archive" />
                    <input type="hidden" name="event_id" value="<?= $evId ?>" />
                    <input type="hidden" name="return_filter" value="<?= e($activeFilter) ?>" />
                    <button
                      type="submit"
                      class="px-3.5 py-2 rounded-xl bg-surface border border-black/10 text-muted text-xs font-semibold hover:bg-bento transition-colors cursor-pointer">
                      Arsipkan
                    </button>
                  </form>
                <?php endif; ?>
              </div>
            </div>

            <?php if ($evStatus === 'Rejected' && !empty($ev['latest_rejection_reason'])): ?>
              <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 leading-relaxed">
                <strong class="font-bold">Catatan Penolakan Admin:</strong>
                <?= e((string) $ev['latest_rejection_reason']) ?>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/partner-shell-end.php';
