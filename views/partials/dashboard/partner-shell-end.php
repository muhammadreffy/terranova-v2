<?php

declare(strict_types=1);
?>
  </main>

  <footer class="mt-auto max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-muted">
    <span>© 2026 Terranova — Environmental Action Gamification Platform</span>
    <span>Zona Waktu Sistem ditampilkan sesuai Waktu Lokal Kegiatan</span>
  </footer>
</div>
<?php
if (!empty($pageModalsHtml)) {
    echo $pageModalsHtml;
}
require __DIR__ . '/delete-confirm-modal.php';
require __DIR__ . '/image-lightbox-modal.php';
if (!empty($authModal)) {
    require __DIR__ . '/../auth-status-modal.php';
}
require __DIR__ . '/../../layouts/footer.php';
