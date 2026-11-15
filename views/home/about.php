<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';
?>
<section class="py-16 sm:py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-flex items-center px-3 py-1 rounded-full bg-bento border border-black/10 text-xs font-bold uppercase tracking-wider text-forest mb-4">
                Documentation
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-ink">
                Hybrid Ringan Architecture
            </h1>
            <p class="mt-3 text-sm sm:text-base text-muted">
                Pemisahan tanggung jawab yang ringkas dan jelas pada <strong><?= e($appName) ?></strong>.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <article class="bg-surface rounded-2xl p-6 border border-black/8 shadow-2xs">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[11px] font-bold uppercase mb-3">Data &amp; Service Layer</span>
                <h3 class="text-lg font-bold text-ink"><code>src/</code></h3>
                <p class="mt-2 text-sm text-muted leading-relaxed">
                    Class OOP mandiri (<code>UserRepository</code>, <code>OtpRepository</code>, <code>MailerService</code>) dengan Constructor Injection PDO &amp; 100% prepared statements.
                </p>
            </article>

            <article class="bg-surface rounded-2xl p-6 border border-black/8 shadow-2xs">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[11px] font-bold uppercase mb-3">Guards &amp; Utilities</span>
                <h3 class="text-lg font-bold text-ink"><code>includes/</code></h3>
                <p class="mt-2 text-sm text-muted leading-relaxed">
                    Inisialisasi terpusat (<code>bootstrap.php</code>), helper prosedural (<code>functions.php</code>), serta proteksi sesi (<code>auth_guard.php</code>, <code>guest_guard.php</code>).
                </p>
            </article>

            <article class="bg-surface rounded-2xl p-6 border border-black/8 shadow-2xs">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[11px] font-bold uppercase mb-3">Entry Point &amp; Views</span>
                <h3 class="text-lg font-bold text-ink"><code>public/</code> &amp; <code>views/</code></h3>
                <p class="mt-2 text-sm text-muted leading-relaxed">
                    Alur logika halaman per file di <code>public/</code> dengan pola Post-Redirect-Get (PRG), terpisah rapi dari markup HTML di <code>views/</code>.
                </p>
            </article>

            <article class="bg-surface rounded-2xl p-6 border border-black/8 shadow-2xs">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[11px] font-bold uppercase mb-3">Styling</span>
                <h3 class="text-lg font-bold text-ink"><code>Tailwind CSS v4 CLI</code></h3>
                <p class="mt-2 text-sm text-muted leading-relaxed">
                    Dikompilasi langsung dari <code>resources/css/app.css</code> ke <code>public/assets/css/app.css</code> tanpa CDN eksternal.
                </p>
            </article>
        </div>

        <div class="mt-10 text-center">
            <a href="/index.php" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/../layouts/footer.php';
