<?php

declare(strict_types=1);

// Ambil nama file halaman yang lagi dibuka biar menu navbar yang aktif bisa ditandai
$currentScript = basename((string) ($_SERVER['SCRIPT_NAME'] ?? 'index.php'));
?>
<aside
    class="bg-brand-dark text-emerald-100 text-xs py-2 px-4 border-b border-emerald-950/40 shrink-0">
    <div class="max-w-7xl mx-auto flex items-center justify-between">
        <div
            class="flex items-center gap-2 font-medium text-[11px] sm:text-xs mx-auto sm:mx-0">
            <span
                class="flex h-2 w-2 rounded-full bg-brand-lime animate-pulse"></span>
            <span>Raih Apresiasi dari Setiap Aksi Nyata untuk Bumi</span>
        </div>
        <div class="hidden sm:flex items-center gap-4 text-emerald-300">
            <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors" aria-label="Instagram Terranova">Instagram</a>
            <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors" aria-label="Twitter Terranova">Twitter</a>
            <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors" aria-label="TikTok Terranova">TikTok</a>
        </div>
    </div>
</aside>

<header
    class="w-full bg-white/80 backdrop-blur-md sticky top-0 z-40 border-b border-emerald-100/60 shrink-0">
    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-18 flex items-center justify-between">
        <a href="/index.php" class="flex items-center gap-2 group">
            <div
                class="w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-forest flex items-center justify-center text-white shadow-md shadow-emerald-900/10 group-hover:scale-105 transition-transform">
                <svg class="w-5 h-5 text-lime-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M17.657 4.343a1 1 0 0 1 .282.905c-.445 3.116-1.89 5.792-4.293 7.826a11.95 11.95 0 0 1-4.889 2.464l-1.343 1.343a1 1 0 1 1-1.414-1.414l1.39-1.39C6.122 10.618 7.51 6.72 10.757 4.62c1.995-1.29 4.44-1.577 6.9-.277Z" />
                </svg>
            </div>
            <span class="text-xl font-extrabold tracking-tight text-ink">
                Terra<span class="text-forest">nova</span>
            </span>
        </a>

        <nav
            class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
            <a
                href="/index.php"
                class="<?= $currentScript === 'index.php' ? 'text-forest font-bold' : '' ?> hover:text-forest transition-colors">Beranda</a>
            <a
                href="/about.php"
                class="<?= $currentScript === 'about.php' ? 'text-forest font-bold' : '' ?> hover:text-forest transition-colors">Tentang</a>
            <a href="/index.php#cara-kerja" class="hover:text-forest transition-colors">Cara Kerja</a>
            <a href="/index.php#fitur" class="hover:text-forest transition-colors">Fitur</a>
            <a href="/index.php#ekosistem" class="hover:text-forest transition-colors">Ekosistem</a>
        </nav>

        <div class="flex items-center gap-3">
            <a
                href="/login.php"
                class="inline-flex items-center justify-center px-4 sm:px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider text-forest border-2 border-forest hover:bg-forest hover:text-white transition-all shadow-sm">
                Masuk
            </a>
        </div>
    </div>
</header>