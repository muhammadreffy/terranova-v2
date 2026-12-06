<?php

declare(strict_types=1);

$counts       = is_array($roleCounts ?? null) ? $roleCounts : [];
$users        = is_array($usersList ?? null) ? $usersList : [];
$activeRole   = is_string($roleFilter ?? null) ? $roleFilter : 'all';
$search       = is_string($searchQuery ?? null) ? $searchQuery : '';

$filterTabs = [
    'all'     => ['label' => 'Semua Akun', 'count' => (int) ($counts['total'] ?? 0)],
    'User'    => ['label' => 'Volunteer (User)', 'count' => (int) ($counts['User'] ?? 0)],
    'Partner' => ['label' => 'Partner', 'count' => (int) ($counts['Partner'] ?? 0)],
];

$activeMenu       = 'users';
$topbarTitle      = 'Manajemen Pengguna & Partner';
$topbarSubtitle   = 'Pantau seluruh akun terdaftar dan kelola pembaruan profil bisnis Partner terverifikasi.';
$topbarActionHtml = '<a href="/dashboard/admin.php#partner-applications-section" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-ink text-xs font-semibold hover:bg-bento transition-colors">Antrean Pengajuan Mitra</a>';

require __DIR__ . '/../partials/dashboard/admin-shell-start.php';
?>
    <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs text-muted">
      <a href="/dashboard/admin.php" class="font-semibold hover:text-forest transition-colors">Dasbor Admin</a>
      <span aria-hidden="true">/</span>
      <span class="font-semibold text-ink">Pengguna &amp; Partner</span>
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

    <!-- Filter Role & Pencarian Kata Kunci (GET) -->
    <section class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
      <div class="flex flex-wrap items-center gap-2">
        <?php foreach ($filterTabs as $tabKey => $tabMeta): ?>
          <?php
          $isActive = $activeRole === $tabKey;
          $q        = array_filter([
              'role' => $tabKey !== 'all' ? $tabKey : null,
              'q'    => $search !== '' ? $search : null,
          ]);
          $href = '/dashboard/admin-users.php' . (!empty($q) ? '?' . http_build_query($q) : '');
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

      <form action="/dashboard/admin-users.php" method="GET" class="flex flex-wrap items-center gap-2">
        <?php if ($activeRole !== 'all'): ?>
          <input type="hidden" name="role" value="<?= e($activeRole) ?>" />
        <?php endif; ?>
        <input
          type="search"
          name="q"
          value="<?= e($search) ?>"
          placeholder="Cari nama, email, atau nama usaha..."
          class="w-full sm:w-64 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs text-ink focus:outline-none focus:ring-2 focus:ring-forest/30" />
        <button
          type="submit"
          class="px-4 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors cursor-pointer">
          Cari
        </button>
        <?php if ($search !== ''): ?>
          <a
            href="/dashboard/admin-users.php<?= $activeRole !== 'all' ? '?role=' . urlencode($activeRole) : '' ?>"
            class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-muted hover:text-ink transition-colors">
            Reset
          </a>
        <?php endif; ?>
      </form>
    </section>

    <!-- Tabel Daftar Pengguna & Partner -->
    <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
      <?php if (empty($users)): ?>
        <div class="p-10 text-center">
          <p class="text-sm font-bold text-ink">Tidak ada akun yang cocok dengan filter</p>
          <p class="mt-1 text-xs text-muted">
            Coba ubah filter role atau kata kunci pencarian Anda.
          </p>
        </div>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse text-xs">
            <thead>
              <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-muted">
                <th class="px-5 py-3.5">Pengguna</th>
                <th class="px-5 py-3.5">Role &amp; Tipe Akun</th>
                <th class="px-5 py-3.5">Ringkasan Profil / Bisnis</th>
                <th class="px-5 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <?php foreach ($users as $u): ?>
                <?php
                $uid         = (int) ($u['id'] ?? 0);
                $roleName    = (string) ($u['role_name'] ?? 'User');
                $accountType = (string) ($u['account_type'] ?? 'personal');
                $fullName    = trim((string) ($u['full_name'] ?? ''));
                $bizName     = trim((string) ($u['business_name'] ?? ''));
                $displayName = $fullName !== '' ? $fullName : ($bizName !== '' ? $bizName : (string) ($u['email'] ?? '-'));
                $hasPartnerProfile = $bizName !== '';
                $appStatus   = $u['partner_application_status'] !== null ? (string) $u['partner_application_status'] : null;

                $roleBadgeCls = match ($roleName) {
                    'Admin'   => 'bg-forest text-white',
                    'Partner' => 'bg-emerald-100 text-emerald-900',
                    default   => 'bg-bento text-forest',
                };
                ?>
                <tr class="hover:bg-slate-50/70">
                  <td class="px-5 py-4">
                    <div class="font-extrabold text-ink"><?= e($displayName) ?></div>
                    <div class="text-[11px] text-muted"><?= e((string) ($u['email'] ?? '-')) ?></div>
                    <?php if (!empty($u['phone_number'])): ?>
                      <div class="text-[11px] text-muted"><?= e((string) $u['phone_number']) ?></div>
                    <?php endif; ?>
                  </td>

                  <td class="px-5 py-4">
                    <div class="flex flex-wrap items-center gap-1.5">
                      <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide <?= $roleBadgeCls ?>">
                        <?= e($roleName) ?>
                      </span>
                      <span class="px-2 py-0.5 rounded-md bg-white border border-slate-200 text-[10px] font-semibold text-muted">
                        <?= e($accountType) ?>
                      </span>
                    </div>
                  </td>

                  <td class="px-5 py-4">
                    <?php if ($roleName === 'Partner' || $accountType === 'business'): ?>
                      <?php if ($hasPartnerProfile): ?>
                        <div class="font-bold text-ink"><?= e($bizName) ?></div>
                        <div class="text-[11px] text-muted">
                          <?= e((string) ($u['partner_city'] ?? '-')) ?>, <?= e((string) ($u['partner_province'] ?? '-')) ?>
                          <?php if ($appStatus !== null): ?>
                            • Status Mitra: <strong class="text-ink"><?= e($appStatus) ?></strong>
                          <?php endif; ?>
                        </div>
                      <?php else: ?>
                        <span class="text-muted">Belum melengkapi profil bisnis</span>
                      <?php endif; ?>
                    <?php elseif ($roleName === 'Admin'): ?>
                      <div class="font-semibold text-ink">Administrator Platform</div>
                      <div class="text-[11px] text-muted">
                        <?= $fullName !== '' ? 'Nama profil terisi' : 'Nama profil belum diisi' ?>
                      </div>
                    <?php else: ?>
                      <div class="font-bold text-forest">
                        <?= e(number_format((int) ($u['points_balance'] ?? 0), 0, ',', '.')) ?> Poin • <?= e((string) ($u['level_name'] ?? 'Seedling')) ?>
                      </div>
                      <div class="text-[11px] text-muted">
                        <?= $fullName !== '' ? 'Profil lengkap' : 'Profil belum lengkap' ?>
                      </div>
                    <?php endif; ?>
                  </td>

                  <td class="px-5 py-4 text-right">
                    <?php if ($roleName === 'Partner' && $hasPartnerProfile): ?>
                      <a
                        href="/dashboard/admin-partner-edit.php?id=<?= $uid ?>"
                        class="inline-flex items-center px-3.5 py-2 rounded-xl bg-forest text-white text-xs font-semibold hover:bg-forest-hover transition-colors">
                        Edit Profil Mitra
                      </a>
                    <?php else: ?>
                      <span class="text-[11px] text-muted">—</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </section>
<?php
require __DIR__ . '/../partials/dashboard/admin-shell-end.php';
