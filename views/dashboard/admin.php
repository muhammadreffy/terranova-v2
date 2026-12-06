<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';

$counts = is_array($partnerCounts ?? null) ? $partnerCounts : [
    'pending'  => 0,
    'approved' => 0,
    'rejected' => 0,
    'total'    => 0,
];
$applications     = is_array($partnerApplications ?? null) ? $partnerApplications : [];
$pendingApps      = is_array($pendingPartnerApplications ?? null) ? $pendingPartnerApplications : [];
$statusFilter     = is_string($partnerStatusFilter ?? null) ? $partnerStatusFilter : 'all';
$flashErr         = is_string($flashError ?? null) ? $flashError : null;
$rejectErr        = is_string($rejectError ?? null) ? $rejectError : null;
$rejectAppId      = is_int($rejectApplicationId ?? null) ? $rejectApplicationId : 0;
$oldRejectReason  = is_string($oldRejectionReason ?? null) ? $oldRejectionReason : '';

$admin = is_array($adminProfile ?? null) ? $adminProfile : [
    'display_name' => 'Admin Terranova',
    'email'        => 'admin@terranova.id',
    'role_name'    => 'Admin',
    'initials'     => 'AT',
];
$kpi = is_array($kpiSummary ?? null) ? $kpiSummary : [
    'total_users'          => 0,
    'volunteer_count'      => 0,
    'partner_count'        => 0,
    'total_points_balance' => 0,
    'pending_events'       => 0,
    'published_events'     => 0,
    'total_events'         => 0,
    'pending_rewards'      => 0,
    'active_rewards'       => 0,
];
$gamification = is_array($gamificationSummary ?? null) ? $gamificationSummary : [
    'active_levels_count'            => 0,
    'base_level_label'               => 'Belum ada level aktif',
    'active_badges_count'            => 0,
    'active_event_categories_count'  => 0,
    'event_categories_preview'       => 'Belum ada kategori kegiatan aktif',
    'active_reward_categories_count' => 0,
    'reward_categories_preview'      => 'Belum ada kategori reward aktif',
];
$pendingEvts = is_array($pendingEvents ?? null) ? $pendingEvents : [];
$pendingRwds = is_array($pendingRewards ?? null) ? $pendingRewards : [];
$recentTx    = is_array($recentTransactions ?? null) ? $recentTransactions : [];

$totalPendingQueue = (int) $counts['pending'] + (int) $kpi['pending_events'] + (int) $kpi['pending_rewards'];

$rejectTargetName = '';
if ($rejectAppId > 0) {
    foreach ($applications as $appItem) {
        if ((int) ($appItem['id'] ?? 0) === $rejectAppId) {
            $rejectTargetName = (string) ($appItem['business_name'] ?? '');
            break;
        }
    }
}
?>
<?php if (!empty($authModal)): ?>
  <?php require __DIR__ . '/../partials/auth-status-modal.php'; ?>
<?php endif; ?>

<div
  class="fixed inset-0 hero-grid-bg pointer-events-none z-0"
  aria-hidden="true"></div>

<!-- MOBILE SIDEBAR OVERLAY -->
<div
  id="sidebar-backdrop"
  class="fixed inset-0 bg-ink/45 backdrop-blur-xs z-40 hidden lg:hidden transition-opacity"
  aria-hidden="true">
</div>

<aside
  id="sidebar"
  aria-label="Navigasi Samping Dasbor"
  class="fixed inset-y-0 left-0 z-50 w-64 bg-surface border-r border-black/6 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-in-out">
  <div class="flex-1 flex flex-col min-h-0">
    <div
      class="h-20 px-6 flex items-center justify-between border-b border-black/5 shrink-0">
      <a
        href="/index.php"
        class="inline-flex items-center gap-2.5 group focus:outline-none">
        <div
          class="w-9 h-9 rounded-xl bg-forest flex items-center justify-center shadow-xs group-hover:bg-forest-hover transition-colors">
          <svg
            class="w-5 h-5 text-lime-accent"
            viewBox="0 0 24 24"
            fill="currentColor"
            aria-hidden="true">
            <path
              d="M17.657 4.343a1 1 0 0 1 .282.905c-.445 3.116-1.89 5.792-4.293 7.826a11.95 11.95 0 0 1-4.889 2.464l-1.343 1.343a1 1 0 1 1-1.414-1.414l1.39-1.39C6.122 10.618 7.51 6.72 10.757 4.62c1.995-1.29 4.44-1.577 6.9-.277ZM11.83 6.302c-2.31 1.494-3.368 4.19-2.592 6.817a9.957 9.957 0 0 0 3.12-1.768c1.9-1.608 3.105-3.733 3.553-6.212-1.454-.216-2.856.37-4.08 1.163Z" />
            <path
              d="M13.5 18.75a.75.75 0 0 0 0-1.5H9.75a.75.75 0 0 0 0 1.5h3.75Z" />
          </svg>
        </div>
        <span class="text-xl font-extrabold tracking-tight text-ink">Terranova</span>
      </a>

      <!-- Close Button (Mobile Only) -->
      <button
        id="sidebar-close-btn"
        type="button"
        aria-label="Tutup Menu Samping"
        class="lg:hidden p-2 rounded-xl text-muted hover:text-ink hover:bg-bento transition-colors cursor-pointer">
        <svg
          class="w-5 h-5"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="2"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M6 18 18 6M6 6l12 12" />
        </svg>
      </button>
    </div>

    <nav
      class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto"
      aria-label="Menu Administrator">
      <div
        class="px-3 pb-2 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Menu Utama
      </div>

      <a
        href="/dashboard/admin.php"
        aria-current="page"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold shadow-2xs transition-all">
        <svg
          class="w-5 h-5 text-lime-accent shrink-0"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="2"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
        </svg>
        <span>Dasbor</span>
      </a>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
        </svg>
        <span>Pengguna &amp; Partner</span>
      </a>

      <a
        href="#partner-applications-section"
        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <div class="flex items-center gap-3">
          <svg
            class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.8"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
          </svg>
          <span>Pengajuan Partner</span>
        </div>
        <span
          class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
          <?= (int) $counts['pending'] ?>
        </span>
      </a>

      <div
        class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Operasional &amp; Moderasi
      </div>

      <a
        href="#"
        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <div class="flex items-center gap-3">
          <svg
            class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.8"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
          </svg>
          <span>Manajemen Kegiatan</span>
        </div>
        <span
          class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
          <?= (int) $kpi['pending_events'] ?>
        </span>
      </a>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
        </svg>
        <span>Verifikasi Bukti Resmi</span>
      </a>

      <a
        href="#"
        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <div class="flex items-center gap-3">
          <svg
            class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.8"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
          </svg>
          <span>Manajemen Reward</span>
        </div>
        <span
          class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-900 text-[10px] font-extrabold">
          <?= (int) $kpi['pending_rewards'] ?>
        </span>
      </a>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
        </svg>
        <span>Verifikasi Kode Resmi</span>
      </a>

      <div
        class="pt-4 pb-2 px-3 text-[10px] font-extrabold uppercase tracking-widest text-muted/80">
        Sistem &amp; Gamifikasi
      </div>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
        </svg>
        <span>Ledger &amp; Adjustment Poin</span>
      </a>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
        </svg>
        <span>Level &amp; Badge</span>
      </a>

      <a
        href="#"
        class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-ink/80 hover:text-ink hover:bg-bento text-sm font-medium transition-colors group">
        <svg
          class="w-5 h-5 text-muted group-hover:text-forest shrink-0 transition-colors"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.8"
          stroke="currentColor"
          aria-hidden="true">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M6 6h.008v.008H6V6Z" />
        </svg>
        <span>Kategori Sistem</span>
      </a>
    </nav>
  </div>

  <div class="p-4 border-t border-black/6 bg-canvas/60">
    <div
      class="p-3 rounded-2xl bg-surface border border-black/6 shadow-2xs">
      <div class="flex items-center gap-3">
        <div
          class="w-10 h-10 rounded-full bg-forest text-lime-accent flex items-center justify-center font-extrabold text-sm ring-2 ring-lime-accent shrink-0">
          <?= e((string) $admin['initials']) ?>
        </div>
        <div class="min-w-0 flex-1">
          <div class="text-xs font-extrabold text-ink truncate">
            <?= e((string) $admin['display_name']) ?>
          </div>
          <div class="text-[11px] font-medium text-muted truncate">
            <?= e((string) $admin['email']) ?>
          </div>
        </div>
      </div>

      <div
        class="mt-3 pt-2.5 border-t border-gray-100 flex items-center justify-between">
        <span
          class="inline-flex items-center gap-1 text-[10px] font-bold text-forest">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
          OTP Terverifikasi
        </span>
        <form action="/logout.php" method="POST" class="inline">
          <?= csrf_field() ?>
          <button
            type="submit"
            class="inline-flex items-center gap-1 text-xs font-bold text-muted hover:text-rose-600 transition-colors cursor-pointer">
            <svg
              class="w-3.5 h-3.5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="2"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
            </svg>
            <span>Keluar</span>
          </button>
        </form>
      </div>
    </div>
  </div>
</aside>


<div class="flex-1 flex flex-col lg:pl-64 min-w-0 relative z-10">
  <header
    class="sticky top-0 z-30 bg-surface/85 backdrop-blur-md border-b border-black/6">
    <div
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3.5 min-w-0">
        <button
          id="sidebar-open-btn"
          type="button"
          aria-label="Buka Menu Samping"
          aria-expanded="false"
          class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-xl bg-canvas border border-black/10 text-ink hover:bg-bento transition-colors shrink-0 cursor-pointer">
          <svg
            class="w-5 h-5"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="2"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
          </svg>
        </button>

        <div class="min-w-0">
          <h1
            class="text-lg sm:text-xl font-extrabold tracking-tight text-ink truncate">
            Dasbor Admin
          </h1>
          <p class="text-xs text-muted truncate">
            Pengawasan ekosistem, peninjauan pengajuan mitra, dan manajemen
            gamifikasi Terranova.
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2.5 shrink-0">
        <div
          class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-bento border border-black/8">
          <span class="w-2 h-2 rounded-full bg-forest"></span>
          <span class="text-xs font-bold text-forest tracking-wide">Admin</span>
        </div>

        <a
          href="#"
          class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all">
          <svg
            class="w-4 h-4 text-lime-accent shrink-0"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="2.2"
            stroke="currentColor"
            aria-hidden="true">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M12 4.5v15m7.5-7.5h-15" />
          </svg>
          <span>+ Buat Event Resmi</span>
        </a>

        <a
          href="#"
          class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-surface text-ink text-xs sm:text-sm font-semibold border border-black/10 shadow-2xs hover:bg-bento transition-all">
          <span>+ Buat Reward Resmi</span>
        </a>
      </div>
    </div>
  </header>

  <div
    class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 space-y-6 sm:space-y-8">
    <?php if ($flashErr !== null && $rejectAppId === 0): ?>
      <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 flex items-start gap-3" role="alert">
        <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
        </svg>
        <p class="text-xs sm:text-sm font-medium text-rose-900"><?= e($flashErr) ?></p>
      </div>
    <?php endif; ?>
    <section
      aria-label="Ringkasan Metrik Ekosistem"
      class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
      <!-- Card 1: Total Pengguna Aktif -->
      <div
        class="bg-surface rounded-2xl p-5 sm:p-6 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Total Pengguna Aktif</span>
          <div
            class="w-9 h-9 rounded-xl bg-forest text-lime-accent flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.8"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            <?= e(number_format((int) $kpi['total_users'], 0, ',', '.')) ?> Akun
          </div>
          <p class="mt-1 text-xs text-muted">
            <?= e(number_format((int) $kpi['volunteer_count'], 0, ',', '.')) ?> Volunteer • <?= e(number_format((int) $kpi['partner_count'], 0, ',', '.')) ?> Partner Terverifikasi
          </p>
        </div>
      </div>

      <!-- Card 2: Antrean Peninjauan -->
      <div
        class="bg-surface rounded-2xl p-5 sm:p-6 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Antrean Peninjauan</span>
          <div
            class="w-9 h-9 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.8"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            <?= e(number_format($totalPendingQueue, 0, ',', '.')) ?> Pengajuan
          </div>
          <p class="mt-1 text-xs text-muted">
            <?= (int) $counts['pending'] ?> Partner, <?= (int) $kpi['pending_events'] ?> Event, <?= (int) $kpi['pending_rewards'] ?> Reward Pending
          </p>
        </div>
      </div>

      <!-- Card 3: Kegiatan Published -->
      <div
        class="bg-surface rounded-2xl p-5 sm:p-6 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Kegiatan Published</span>
          <div
            class="w-9 h-9 rounded-xl bg-bento text-forest flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.8"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            <?= e(number_format((int) $kpi['published_events'], 0, ',', '.')) ?> Kegiatan
          </div>
          <p class="mt-1 text-xs text-muted">
            <?= e(number_format((int) $kpi['total_events'], 0, ',', '.')) ?> total kegiatan terdaftar
          </p>
        </div>
      </div>

      <!-- Card 4: Sirkulasi Poin Ekosistem -->
      <div
        class="bg-surface rounded-2xl p-5 sm:p-6 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div class="flex items-center justify-between gap-2">
          <span
            class="text-xs font-bold uppercase tracking-wider text-muted">Sirkulasi Poin Ekosistem</span>
          <div
            class="w-9 h-9 rounded-xl bg-lime-accent/55 text-forest flex items-center justify-center shrink-0">
            <svg
              class="w-5 h-5"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.8"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
            </svg>
          </div>
        </div>
        <div class="mt-4">
          <div
            class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
            <?= e(number_format((int) $kpi['total_points_balance'], 0, ',', '.')) ?> Poin
          </div>
          <p class="mt-1 text-xs text-muted">
            Total saldo poin beredar pengguna
          </p>
        </div>
      </div>
    </section>

    <section aria-label="Pusat Peninjauan dan Persetujuan Admin">
      <div
        class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs">
        <div
          class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-gray-100">
          <div>
            <h2
              class="text-lg sm:text-xl font-extrabold text-ink tracking-tight">
              Pusat Peninjauan &amp; Persetujuan (Pending)
            </h2>
            <p class="text-xs sm:text-sm text-muted mt-0.5">
              Tinjau kelayakan akun mitra bisnis, pengajuan kegiatan
              lingkungan, serta katalog reward baru.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2">
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-forest text-white text-xs font-bold shadow-2xs">
              <span>Semua</span>
              <span
                class="px-1.5 py-0.2 rounded-md bg-lime-accent text-ink text-[10px] font-extrabold"><?= (int) $totalPendingQueue ?></span>
            </span>
            <a
              href="#partner-applications-section"
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-bento text-ink/80 border border-black/5 text-xs font-semibold hover:bg-lime-accent/30 transition-colors">
              <span>Pengajuan Partner</span>
              <span class="text-[11px] font-bold text-forest"><?= (int) $counts['pending'] ?></span>
            </a>
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-bento text-ink/80 border border-black/5 text-xs font-semibold">
              <span>Event Partner</span>
              <span class="text-[11px] font-bold text-forest"><?= (int) $kpi['pending_events'] ?></span>
            </span>
            <span
              class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-bento text-ink/80 border border-black/5 text-xs font-semibold">
              <span>Reward Partner</span>
              <span class="text-[11px] font-bold text-forest"><?= (int) $kpi['pending_rewards'] ?></span>
            </span>
          </div>
        </div>

        <div class="mt-5 space-y-3.5">
          <?php foreach ($pendingApps as $pendingApp): ?>
            <?php
            $pAppId       = (int) ($pendingApp['id'] ?? 0);
            $pBizName     = (string) ($pendingApp['business_name'] ?? 'Calon Mitra');
            $pCity        = trim((string) ($pendingApp['city'] ?? ''));
            $pProvince    = trim((string) ($pendingApp['province'] ?? ''));
            $pLocation    = trim($pCity . ($pCity !== '' && $pProvince !== '' ? ', ' : '') . $pProvince);
            $pEmail       = (string) ($pendingApp['applicant_email'] ?? '-');
            $pSubmittedAt = (string) ($pendingApp['submitted_at_formatted'] ?? '-');
            ?>
            <div
              class="p-4 sm:p-5 rounded-2xl bg-canvas border border-black/5 flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div class="flex items-start gap-3.5 min-w-0">
                <div
                  class="w-11 h-11 rounded-xl bg-sky-100 text-sky-800 flex items-center justify-center shrink-0 mt-0.5">
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                  </svg>
                </div>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span
                      class="px-2.5 py-0.5 rounded-md bg-sky-100 text-sky-900 text-[10px] font-extrabold uppercase tracking-wide">
                      Pengajuan Partner
                    </span>
                    <span class="text-sm font-extrabold text-ink">
                      <?= e($pBizName) ?>
                    </span>
                  </div>
                  <div
                    class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                    <span><?= e($pEmail) ?></span>
                    <?php if ($pLocation !== ''): ?>
                      <span>•</span>
                      <span><?= e($pLocation) ?></span>
                    <?php endif; ?>
                    <span>•</span>
                    <span><?= e($pSubmittedAt) ?></span>
                    <span>•</span>
                    <span class="font-bold text-amber-800">Status: Pending</span>
                  </div>
                </div>
              </div>

              <div
                class="flex items-center gap-2 shrink-0 self-end md:self-center">
                <a
                  href="#partner-app-<?= $pAppId ?>"
                  class="px-3.5 py-2 rounded-xl bg-bento text-ink text-xs font-semibold hover:bg-lime-accent/40 transition-colors">
                  Detail
                </a>
                <form action="/dashboard/admin.php" method="POST" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="approve" />
                  <input type="hidden" name="application_id" value="<?= $pAppId ?>" />
                  <input type="hidden" name="return_filter" value="<?= e($statusFilter) ?>" />
                  <button
                    type="submit"
                    class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors shadow-2xs cursor-pointer">
                    Setujui
                  </button>
                </form>
                <button
                  type="button"
                  data-application-id="<?= $pAppId ?>"
                  data-business-name="<?= e($pBizName) ?>"
                  class="js-open-reject-modal px-4 py-2 rounded-xl bg-surface border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-colors cursor-pointer">
                  Tolak
                </button>
              </div>
            </div>
          <?php endforeach; ?>

          <?php foreach ($pendingEvts as $pendingEvent): ?>
            <div
              class="p-4 sm:p-5 rounded-2xl bg-canvas border border-black/5 flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div class="flex items-start gap-3.5 min-w-0">
                <div
                  class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0 mt-0.5">
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                  </svg>
                </div>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span
                      class="px-2.5 py-0.5 rounded-md bg-emerald-100 text-emerald-900 text-[10px] font-extrabold uppercase tracking-wide">
                      Event Partner
                    </span>
                    <span class="text-sm font-extrabold text-ink">
                      <?= e((string) ($pendingEvent['title'] ?? '-')) ?>
                    </span>
                  </div>
                  <div
                    class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                    <span>Oleh
                      <strong class="font-semibold text-ink"><?= e((string) ($pendingEvent['organizer_name'] ?? '-')) ?></strong></span>
                    <span>•</span>
                    <span class="font-bold text-forest"><?= e(number_format((int) ($pendingEvent['points'] ?? 0), 0, ',', '.')) ?> Poin</span>
                    <span>•</span>
                    <span><?= $pendingEvent['quota'] !== null ? 'Kuota ' . (int) $pendingEvent['quota'] : 'Tanpa Batas Kuota' ?></span>
                    <span>•</span>
                    <span><?= e((string) ($pendingEvent['start_at_formatted'] ?? '-')) ?></span>
                    <span>•</span>
                    <span class="font-bold text-amber-800">Status: Pending</span>
                  </div>
                </div>
              </div>

              <div class="shrink-0 self-end md:self-center">
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-bento text-xs font-semibold text-muted">
                  Menunggu Moderasi Event
                </span>
              </div>
            </div>
          <?php endforeach; ?>

          <?php foreach ($pendingRwds as $pendingReward): ?>
            <div
              class="p-4 sm:p-5 rounded-2xl bg-canvas border border-black/5 flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div class="flex items-start gap-3.5 min-w-0">
                <div
                  class="w-11 h-11 rounded-xl bg-amber-100 text-amber-900 flex items-center justify-center shrink-0 mt-0.5">
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                  </svg>
                </div>

                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span
                      class="px-2.5 py-0.5 rounded-md bg-amber-100 text-amber-900 text-[10px] font-extrabold uppercase tracking-wide">
                      Reward Partner
                    </span>
                    <span class="text-sm font-extrabold text-ink">
                      <?= e((string) ($pendingReward['name'] ?? '-')) ?>
                    </span>
                  </div>
                  <div
                    class="mt-1.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-muted">
                    <span>Oleh
                      <strong class="font-semibold text-ink"><?= e((string) ($pendingReward['provider_name'] ?? '-')) ?></strong></span>
                    <span>•</span>
                    <span>Tipe:
                      <strong class="font-semibold text-ink"><?= e((string) ($pendingReward['reward_type'] ?? '-')) ?></strong></span>
                    <span>•</span>
                    <span class="font-bold text-forest"><?= e(number_format((int) ($pendingReward['points_price'] ?? 0), 0, ',', '.')) ?> Poin</span>
                    <span>•</span>
                    <span><?= e((string) ($pendingReward['fulfillment_method'] ?? '-')) ?></span>
                    <span>•</span>
                    <span class="font-bold text-amber-800">Status: Pending</span>
                  </div>
                </div>
              </div>

              <div class="shrink-0 self-end md:self-center">
                <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-bento text-xs font-semibold text-muted">
                  Menunggu Moderasi Reward
                </span>
              </div>
            </div>
          <?php endforeach; ?>

          <?php if (empty($pendingApps) && empty($pendingEvts) && empty($pendingRwds)): ?>
            <div class="p-8 rounded-2xl bg-canvas border border-black/5 text-center">
              <p class="text-sm font-bold text-ink">Semua antrean peninjauan bersih</p>
              <p class="mt-1 text-xs text-muted">
                Saat ini belum ada pengajuan Partner, Event, maupun Reward baru yang berstatus Pending.
              </p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <section
      id="partner-applications-section"
      aria-label="Verifikasi dan Riwayat Pengajuan Mitra">
      <div
        class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs">
        <div
          class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-6 border-b border-gray-100">
          <div>
            <h2
              class="text-lg sm:text-xl font-extrabold text-ink tracking-tight">
              Verifikasi Pengajuan Mitra Bisnis
            </h2>
            <p class="text-xs sm:text-sm text-muted mt-0.5">
              Periksa detail profil usaha, lokasi operasional, dan ide kolaborasi sebelum menyetujui atau menolak pengajuan mitra.
            </p>
          </div>

          <div class="flex flex-wrap items-center gap-2">
            <?php
            $filterTabs = [
                'all'      => ['label' => 'Semua', 'count' => (int) $counts['total']],
                'pending'  => ['label' => 'Pending', 'count' => (int) $counts['pending']],
                'approved' => ['label' => 'Approved', 'count' => (int) $counts['approved']],
                'rejected' => ['label' => 'Rejected', 'count' => (int) $counts['rejected']],
            ];
            ?>
            <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
              <?php
              $isTabActive = $statusFilter === $tabKey;
              $tabHref     = $tabKey === 'all'
                  ? '/dashboard/admin.php#partner-applications-section'
                  : '/dashboard/admin.php?partner_status=' . $tabKey . '#partner-applications-section';
              ?>
              <a
                href="<?= e($tabHref) ?>"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs transition-colors <?= $isTabActive ? 'bg-forest text-white font-bold shadow-2xs' : 'bg-bento text-ink/80 border border-black/5 font-semibold hover:bg-lime-accent/30' ?>">
                <span><?= e($tabMeta['label']) ?></span>
                <span
                  class="px-1.5 py-0.5 rounded-md text-[10px] font-extrabold <?= $isTabActive ? 'bg-lime-accent text-ink' : 'bg-surface text-forest' ?>">
                  <?= (int) $tabMeta['count'] ?>
                </span>
              </a>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="mt-5 space-y-4">
          <?php if (empty($applications)): ?>
            <div class="p-8 rounded-2xl bg-canvas border border-black/5 text-center">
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
              <article
                id="partner-app-<?= $appId ?>"
                class="p-4 sm:p-5 rounded-2xl bg-canvas border border-black/6 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                  <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $badgeClass ?>">
                        <?= e($appStatus) ?>
                      </span>
                      <h3 class="text-sm sm:text-base font-extrabold text-ink truncate">
                        <?= e($bizName) ?>
                      </h3>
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
                      <form action="/dashboard/admin.php" method="POST" class="inline">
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
                        class="js-open-reject-modal px-4 py-2 rounded-xl bg-surface border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-colors cursor-pointer">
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

                <details class="group rounded-xl bg-surface border border-black/6 p-3.5">
                  <summary class="cursor-pointer list-none flex items-center justify-between text-xs font-bold text-forest select-none">
                    <span>Lihat Detail Profil Usaha &amp; Proposal Kolaborasi</span>
                    <span class="text-muted group-open:rotate-180 transition-transform">▾</span>
                  </summary>

                  <dl class="mt-4 pt-4 border-t border-black/6 grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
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
        </div>
      </div>
    </section>

    <section
      aria-label="Pengawasan Ledger dan Konfigurasi Gamifikasi"
      class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <div
        class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/6 shadow-2xs flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
              <h2 class="text-lg font-extrabold text-ink tracking-tight">
                Ledger Poin Ekosistem Terbaru
              </h2>
              <p class="text-xs text-muted mt-0.5">
                Pengawasan mutasi poin seluruh pengguna secara real-time
              </p>
            </div>
            <a
              href="#"
              class="text-xs font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Lihat Semua Ledger
            </a>
          </div>

          <div class="mt-5 space-y-3.5">
            <?php if (empty($recentTx)): ?>
              <div class="p-8 rounded-2xl bg-canvas border border-black/5 text-center">
                <p class="text-sm font-bold text-ink">Belum ada mutasi poin</p>
                <p class="mt-1 text-xs text-muted">
                  Riwayat transaksi poin Earn, Redeem, Refund, maupun Adjustment akan tampil di sini.
                </p>
              </div>
            <?php else: ?>
              <?php foreach ($recentTx as $tx): ?>
                <?php
                $txType   = (string) ($tx['type'] ?? 'Earn');
                $txAmount = (int) ($tx['amount'] ?? 0);
                $txMeta   = match ($txType) {
                    'Adjustment' => [
                        'icon_bg'    => 'bg-purple-100 text-purple-800',
                        'badge_bg'   => 'bg-purple-100 text-purple-900',
                        'amount_cls' => 'text-purple-800',
                        'icon_path'  => 'M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75',
                    ],
                    'Redeem' => [
                        'icon_bg'    => 'bg-amber-100 text-amber-900',
                        'badge_bg'   => 'bg-amber-100 text-amber-900',
                        'amount_cls' => 'text-amber-800',
                        'icon_path'  => 'M5 12h14',
                    ],
                    'Refund' => [
                        'icon_bg'    => 'bg-sky-100 text-sky-800',
                        'badge_bg'   => 'bg-sky-100 text-sky-900',
                        'amount_cls' => 'text-sky-800',
                        'icon_path'  => 'M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3',
                    ],
                    default => [
                        'icon_bg'    => 'bg-emerald-100 text-emerald-800',
                        'badge_bg'   => 'bg-emerald-100 text-emerald-900',
                        'amount_cls' => 'text-forest',
                        'icon_path'  => 'M12 4.5v15m7.5-7.5h-15',
                    ],
                };
                $amountPrefix = $txAmount > 0 ? '+' : '';
                ?>
                <div
                  class="p-4 rounded-2xl bg-canvas border border-black/5 flex items-center justify-between gap-3">
                  <div class="flex items-start gap-3 min-w-0">
                    <div
                      class="w-9 h-9 rounded-xl <?= $txMeta['icon_bg'] ?> flex items-center justify-center shrink-0 mt-0.5">
                      <svg
                        class="w-4.5 h-4.5"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2.2"
                        stroke="currentColor"
                        aria-hidden="true">
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="<?= $txMeta['icon_path'] ?>" />
                      </svg>
                    </div>
                    <div class="min-w-0">
                      <div class="flex flex-wrap items-center gap-2">
                        <span
                          class="px-2 py-0.5 rounded-md <?= $txMeta['badge_bg'] ?> text-[10px] font-extrabold uppercase">
                          <?= e($txType) ?>
                        </span>
                        <span
                          class="text-xs sm:text-sm font-bold text-ink truncate">
                          <?= e((string) ($tx['user_display_name'] ?? '-')) ?>
                        </span>
                      </div>
                      <div class="text-xs text-muted mt-1 truncate">
                        <?= e((string) ($tx['description'] ?? '-')) ?>
                      </div>
                      <div class="text-[11px] font-medium text-muted mt-0.5">
                        Saldo:
                        <strong class="font-semibold text-ink"><?= e(number_format((int) ($tx['balance_before'] ?? 0), 0, ',', '.')) ?> &rarr; <?= e(number_format((int) ($tx['balance_after'] ?? 0), 0, ',', '.')) ?> Poin</strong>
                        • <?= e((string) ($tx['created_at_formatted'] ?? '-')) ?>
                      </div>
                    </div>
                  </div>

                  <div class="text-right shrink-0">
                    <span class="text-sm font-extrabold <?= $txMeta['amount_cls'] ?>">
                      <?= e($amountPrefix . number_format($txAmount, 0, ',', '.')) ?> Poin
                    </span>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <div
        class="bg-surface rounded-3xl p-6 sm:p-8 border border-black/5 shadow-2xs flex flex-col justify-between">
        <div>
          <div
            class="flex items-center justify-between gap-2 pb-5 border-b border-gray-100">
            <div>
              <h2 class="text-lg font-extrabold text-ink tracking-tight">
                Konfigurasi Gamifikasi &amp; Kategori
              </h2>
              <p class="text-xs text-muted mt-0.5">
                Parameter aturan level permanen, kriteria badge, dan master
                kategori
              </p>
            </div>
            <a
              href="#"
              class="text-xs font-bold text-forest hover:text-forest-hover underline underline-offset-4 shrink-0">
              Kelola Sistem
            </a>
          </div>

          <div class="mt-5 space-y-3">
            <div
              class="p-3.5 sm:p-4 rounded-2xl bg-canvas border border-black/5 flex items-center justify-between gap-3">
              <div class="flex items-center gap-3.5 min-w-0">
                <div
                  class="w-10 h-10 rounded-xl bg-forest text-lime-accent flex items-center justify-center shrink-0">
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <div class="text-xs sm:text-sm font-bold text-ink">
                    Tingkatan Level
                  </div>
                  <div class="text-xs text-muted truncate mt-0.5">
                    <?= e((string) $gamification['base_level_label']) ?>
                  </div>
                </div>
              </div>
              <span
                class="px-2.5 py-1 rounded-full bg-bento border border-black/5 text-forest text-xs font-bold shrink-0">
                <?= (int) $gamification['active_levels_count'] ?> Level Aktif
              </span>
            </div>

            <div
              class="p-3.5 sm:p-4 rounded-2xl bg-canvas border border-black/5 flex items-center justify-between gap-3">
              <div class="flex items-center gap-3.5 min-w-0">
                <div
                  class="w-10 h-10 rounded-xl bg-lime-accent/60 text-forest flex items-center justify-center shrink-0">
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <div class="text-xs sm:text-sm font-bold text-ink">
                    Koleksi &amp; Kriteria Badge
                  </div>
                  <div class="text-xs text-muted truncate mt-0.5">
                    Mendukung logika kriteria AND / OR
                  </div>
                </div>
              </div>
              <span
                class="px-2.5 py-1 rounded-full bg-bento border border-black/5 text-forest text-xs font-bold shrink-0">
                <?= (int) $gamification['active_badges_count'] ?> Badge Aktif
              </span>
            </div>

            <div
              class="p-3.5 sm:p-4 rounded-2xl bg-canvas border border-black/5 flex items-center justify-between gap-3">
              <div class="flex items-center gap-3.5 min-w-0">
                <div
                  class="w-10 h-10 rounded-xl bg-bento text-forest flex items-center justify-center shrink-0">
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 3v18m0-18L7.5 9.75h9L12 3Zm0 5.25L6 15.75h12L12 8.25Z" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <div class="text-xs sm:text-sm font-bold text-ink">
                    Kategori Kegiatan
                  </div>
                  <div class="text-xs text-muted truncate mt-0.5">
                    <?= e((string) $gamification['event_categories_preview']) ?>
                  </div>
                </div>
              </div>
              <span
                class="px-2.5 py-1 rounded-full bg-bento border border-black/5 text-forest text-xs font-bold shrink-0">
                <?= (int) $gamification['active_event_categories_count'] ?> Kategori Aktif
              </span>
            </div>

            <div
              class="p-3.5 sm:p-4 rounded-2xl bg-canvas border border-black/5 flex items-center justify-between gap-3">
              <div class="flex items-center gap-3.5 min-w-0">
                <div
                  class="w-10 h-10 rounded-xl bg-bento text-forest flex items-center justify-center shrink-0">
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M6 6h.008v.008H6V6Z" />
                  </svg>
                </div>
                <div class="min-w-0">
                  <div class="text-xs sm:text-sm font-bold text-ink">
                    Kategori Reward
                  </div>
                  <div class="text-xs text-muted truncate mt-0.5">
                    <?= e((string) $gamification['reward_categories_preview']) ?>
                  </div>
                </div>
              </div>
              <span
                class="px-2.5 py-1 rounded-full bg-bento border border-black/5 text-forest text-xs font-bold shrink-0">
                <?= (int) $gamification['active_reward_categories_count'] ?> Kategori Aktif
              </span>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <footer
    class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 border-t border-black/5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-muted">
    <span>© 2026 Terranova — Environmental Action Gamification Platform</span>
    <span>Zona Waktu Sistem ditampilkan sesuai Waktu Lokal Kegiatan</span>
  </footer>
</div>

<!-- Modal Alasan Penolakan Pengajuan Mitra -->
<div
  id="reject-partner-modal"
  role="dialog"
  aria-modal="true"
  aria-labelledby="reject-modal-title"
  class="fixed inset-0 z-60 <?= $rejectAppId > 0 ? 'flex' : 'hidden' ?> items-center justify-center p-4 bg-ink/50 backdrop-blur-md">
  <div
    class="relative w-full max-w-lg rounded-3xl bg-surface border border-black/8 shadow-2xl p-6 sm:p-8">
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

    <form action="/dashboard/admin.php" method="POST" class="mt-5 space-y-4">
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
          class="w-full px-4 py-3 rounded-xl bg-canvas border <?= $rejectErr !== null ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/15' : 'border-black/10 focus:border-forest focus:ring-forest/10' ?> text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:ring-3 transition-all"><?= e($oldRejectReason) ?></textarea>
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
          class="px-4 py-2.5 rounded-xl bg-surface border border-black/10 text-ink text-xs sm:text-sm font-semibold hover:bg-bento transition-colors cursor-pointer">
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
  // Buka-tutup modal penolakan pengajuan mitra (submit tetap POST standar + PRG)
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
      if (bizNameEl) {
        bizNameEl.textContent = bizName || "calon mitra";
      }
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
        const appId = btn.getAttribute("data-application-id") || "";
        const bizName = btn.getAttribute("data-business-name") || "calon mitra";
        openModal(appId, bizName);
      });
    });

    if (closeX) closeX.addEventListener("click", closeModal);
    if (cancelBtn) cancelBtn.addEventListener("click", closeModal);
    modal.addEventListener("click", (e) => {
      if (e.target === modal) closeModal();
    });
    document.addEventListener("keydown", (e) => {
      if (e.key === "Escape" && !modal.classList.contains("hidden")) {
        closeModal();
      }
    });
  })();
</script>
<?php
require __DIR__ . '/../layouts/footer.php';
