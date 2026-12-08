<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';
?>
<section class="py-16 sm:py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-bento border border-slate-200 text-xs font-bold uppercase tracking-wider text-forest mb-4">
                Tentang Platform
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-ink">
                Mengubah Aksi Lingkungan Jadi Dampak Nyata
            </h1>
            <p class="mt-3 text-sm sm:text-base text-muted leading-relaxed">
                <strong><?= e($appName) ?></strong> menghubungkan Volunteer, Mitra Bisnis, dan komunitas hijau dalam satu ekosistem aksi lingkungan yang transparan, terverifikasi, dan penuh apresiasi.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <article class="bg-white rounded-2xl p-6 border border-slate-200 shadow-2xs">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[11px] font-bold uppercase mb-3">Untuk Volunteer</span>
                <h2 class="text-lg font-bold text-ink">Ikuti Kegiatan &amp; Kumpulkan Poin</h2>
                <p class="mt-2 text-sm text-muted leading-relaxed">
                    Daftar kegiatan lingkungan di sekitar Anda, unggah bukti kehadiran setelah kegiatan dimulai, lalu raih poin, naik level, dan buka koleksi badge pencapaian.
                </p>
            </article>

            <article class="bg-white rounded-2xl p-6 border border-slate-200 shadow-2xs">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[11px] font-bold uppercase mb-3">Untuk Mitra Bisnis</span>
                <h2 class="text-lg font-bold text-ink">Selenggarakan Aksi &amp; Katalog Reward</h2>
                <p class="mt-2 text-sm text-muted leading-relaxed">
                    Ajukan kegiatan lingkungan resmi dari bisnis atau komunitas Anda, verifikasi kehadiran peserta, dan hadirkan reward ramah lingkungan yang bisa ditukar dengan poin.
                </p>
            </article>

            <article class="bg-white rounded-2xl p-6 border border-slate-200 shadow-2xs">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[11px] font-bold uppercase mb-3">Verifikasi Terpercaya</span>
                <h2 class="text-lg font-bold text-ink">Transparan &amp; Anti-Manipulasi</h2>
                <p class="mt-2 text-sm text-muted leading-relaxed">
                    Setiap bukti kehadiran diperiksa oleh penyelenggara hingga maksimal 3 kali percobaan, dan setiap mutasi poin tercatat rapi di riwayat poin.
                </p>
            </article>

            <article class="bg-white rounded-2xl p-6 border border-slate-200 shadow-2xs">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[11px] font-bold uppercase mb-3">Keamanan Akun</span>
                <h2 class="text-lg font-bold text-ink">Masuk Mudah Tanpa Kata Sandi</h2>
                <p class="mt-2 text-sm text-muted leading-relaxed">
                    Akses akun menggunakan kode OTP 6 digit yang dikirim langsung ke email terdaftar, sehingga lebih praktis dan aman dari kebocoran kata sandi.
                </p>
            </article>
        </div>

        <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
            <a href="/register.php" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
                Daftar Sekarang
            </a>
            <a href="/index.php" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white border border-slate-200 text-ink text-sm font-semibold hover:bg-bento transition-colors">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/../layouts/footer.php';
