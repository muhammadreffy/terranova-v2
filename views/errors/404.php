<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';
?>
<section class="py-24 px-4">
    <div class="max-w-md mx-auto text-center bg-surface border border-black/8 rounded-3xl p-8 shadow-xs">
        <span class="block text-5xl font-extrabold text-forest mb-3">404</span>
        <h1 class="text-xl font-bold text-ink">Halaman Tidak Ditemukan</h1>
        <p class="mt-2 text-sm text-muted leading-relaxed">
            Halaman yang Anda cari tidak tersedia atau telah dipindahkan.
        </p>
        <a href="/index.php" class="mt-6 inline-flex items-center justify-center px-5 py-3 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
            Kembali ke Beranda
        </a>
    </div>
</section>
<?php
require __DIR__ . '/../layouts/footer.php';
