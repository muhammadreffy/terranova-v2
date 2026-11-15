<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';
?>
<div
    class="bg-canvas relative overflow-hidden border-b border-black/4">
    <!-- Subtle Square Grid Pattern with Radial Fade -->
    <div
        class="absolute inset-0 hero-grid-bg pointer-events-none"
        aria-hidden="true"></div>

    <header
        class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 pb-4">
        <nav
            class="flex items-center justify-between"
            aria-label="Navigasi Utama">
            <!-- Left: Logo & Nav Links -->
            <div class="flex items-center gap-10">
                <a
                    href="#"
                    class="flex items-center gap-2.5 group focus:outline-none">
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

                <!-- Desktop Links (Updated to Fitur, Cara Kerja, Ekosistem, Reward) -->
                <div
                    class="hidden md:flex items-center gap-7 text-sm font-medium text-ink/85">
                    <a href="#fitur" class="hover:text-forest transition-colors">Fitur</a>
                    <a href="#cara-kerja" class="hover:text-forest transition-colors">Cara Kerja</a>
                    <a href="#ekosistem" class="hover:text-forest transition-colors">Ekosistem</a>
                    <a href="#reward" class="hover:text-forest transition-colors">Reward</a>
                </div>
            </div>

            <!-- Right: Auth Buttons & Mobile Menu Button -->
            <div class="hidden md:flex items-center gap-3">
                <a
                    href="/login.php"
                    class="px-4 py-2.5 rounded-xl bg-surface text-ink text-sm font-semibold border border-black/10 shadow-2xs hover:bg-gray-50 transition-all">
                    Masuk
                </a>
                <a
                    href="/register.php"
                    class="px-4.5 py-2.5 rounded-xl bg-forest text-white text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all">
                    Daftar Sekarang
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button
                id="mobile-menu-btn"
                type="button"
                aria-label="Buka Menu"
                aria-expanded="false"
                class="md:hidden inline-flex items-center justify-center p-2.5 rounded-xl bg-surface border border-black/10 text-ink hover:bg-gray-50">
                <svg
                    id="menu-icon-open"
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg
                    id="menu-icon-close"
                    class="w-5 h-5 hidden"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </nav>

        <!-- Mobile Menu Dropdown -->
        <div
            id="mobile-menu"
            class="hidden md:hidden mt-4 p-4 rounded-2xl bg-surface border border-black/10 shadow-lg space-y-2">
            <a
                href="#fitur"
                class="mobile-nav-link block px-3 py-2 rounded-lg text-sm font-semibold text-ink hover:bg-bento">Fitur</a>
            <a
                href="#cara-kerja"
                class="mobile-nav-link block px-3 py-2 rounded-lg text-sm font-semibold text-ink hover:bg-bento">Cara Kerja</a>
            <a
                href="#ekosistem"
                class="mobile-nav-link block px-3 py-2 rounded-lg text-sm font-semibold text-ink hover:bg-bento">Ekosistem</a>
            <a
                href="#reward"
                class="mobile-nav-link block px-3 py-2 rounded-lg text-sm font-semibold text-ink hover:bg-bento">Reward</a>
            <div class="pt-2 border-t border-gray-100 flex flex-col gap-2">
                <a
                    href="/login.php"
                    class="mobile-nav-link w-full text-center py-2.5 rounded-xl bg-surface text-ink text-sm font-semibold border border-black/10">Masuk</a>
                <a
                    href="/register.php"
                    class="mobile-nav-link w-full text-center py-2.5 rounded-xl bg-forest text-white text-sm font-semibold">Daftar Sekarang</a>
            </div>
        </div>
    </header>

    <!-- 2. HERO SECTION -->
    <section
        class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16 md:pt-16 md:pb-24">
        <div class="relative max-w-4xl mx-auto text-center">
            <!-- Floating Avatar 1: Top-Left -->
            <div
                class="hidden lg:block absolute -left-16 top-2 select-none pointer-events-none"
                aria-hidden="true">
                <div class="relative">
                    <div
                        class="w-16 h-16 rounded-full p-1 bg-surface shadow-md border border-black/5">
                        <img
                            src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80"
                            alt="Relawan Terranova"
                            class="w-full h-full rounded-full object-cover" />
                    </div>
                    <svg
                        class="w-6 h-6 text-forest absolute -bottom-2 -right-3 drop-shadow-xs rotate-25"
                        viewBox="0 0 24 24"
                        fill="currentColor">
                        <path
                            d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                    </svg>
                </div>
            </div>

            <!-- Floating Avatar 2: Top-Right -->
            <div
                class="hidden lg:block absolute -right-14 top-0 select-none pointer-events-none"
                aria-hidden="true">
                <div class="relative">
                    <div
                        class="w-16 h-16 rounded-full p-1 bg-surface shadow-md border border-black/5">
                        <img
                            src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=200&q=80"
                            alt="Mitra Hijau Terranova"
                            class="w-full h-full rounded-full object-cover" />
                    </div>
                    <svg
                        class="w-6 h-6 text-forest absolute -bottom-2 -left-3 drop-shadow-xs rotate-145"
                        viewBox="0 0 24 24"
                        fill="currentColor">
                        <path
                            d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                    </svg>
                </div>
            </div>

            <!-- Floating Avatar 3: Bottom-Left -->
            <div
                class="hidden lg:block absolute -left-8 bottom-2 select-none pointer-events-none"
                aria-hidden="true">
                <div class="relative">
                    <div
                        class="w-16 h-16 rounded-full p-1 bg-surface shadow-md border border-black/5">
                        <img
                            src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=200&q=80"
                            alt="Koordinator Aksi Terranova"
                            class="w-full h-full rounded-full object-cover" />
                    </div>
                    <svg
                        class="w-6 h-6 text-forest absolute -top-2 -right-4 drop-shadow-xs -rotate-25"
                        viewBox="0 0 24 24"
                        fill="currentColor">
                        <path
                            d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                    </svg>
                </div>
            </div>

            <!-- Floating Avatar 4: Bottom-Right -->
            <div
                class="hidden lg:block absolute -right-6 -bottom-2 select-none pointer-events-none"
                aria-hidden="true">
                <div class="relative">
                    <div
                        class="w-16 h-16 rounded-full p-1 bg-surface shadow-md border border-black/5">
                        <img
                            src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80"
                            alt="Volunteer Lingkungan Terranova"
                            class="w-full h-full rounded-full object-cover" />
                    </div>
                    <svg
                        class="w-6 h-6 text-forest absolute -top-3 -left-3 drop-shadow-xs -rotate-135"
                        viewBox="0 0 24 24"
                        fill="currentColor">
                        <path
                            d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                    </svg>
                </div>
            </div>

            <!-- Pill Badge -->
            <div
                class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface border border-black/10 shadow-2xs mb-7">
                <svg
                    class="w-3.5 h-3.5 text-forest"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                    aria-hidden="true">
                    <path
                        fill-rule="evenodd"
                        d="M14.615 1.595a.75.75 0 0 1 .359.852L12.982 9.75h7.268a.75.75 0 0 1 .548 1.262l-10.5 11.25a.75.75 0 0 1-1.272-.71l1.992-7.302H3.75a.75.75 0 0 1-.548-1.262l10.5-11.25a.75.75 0 0 1 .913-.143Z"
                        clip-rule="evenodd" />
                </svg>
                <span
                    class="text-[11px] font-bold tracking-widest uppercase text-forest">ENVIRONMENTAL ACTION GAMIFICATION</span>
            </div>

            <h1
                class="text-4xl sm:text-5xl md:text-[56px] font-extrabold tracking-tight text-ink leading-[1.14] max-w-3xl mx-auto">
                Satu platform untuk
                <span class="relative inline-block z-10">
                    mengubah
                    <span
                        class="absolute left-0 right-0 bottom-1.5 h-3.5 bg-lime-accent -z-10 rounded-xs"
                        aria-hidden="true"></span>
                </span>
                aksi lingkungan jadi apresiasi
            </h1>

            <p
                class="mt-6 text-base sm:text-lg text-muted max-w-2xl mx-auto leading-relaxed font-normal">
                Temukan kegiatan volunteer lingkungan, unggah bukti aksi nyata,
                kumpulkan EcoPoints untuk naik level, dan tukarkan dengan berbagai
                reward menarik dari mitra.
            </p>

            <!-- CTAs -->
            <div
                class="mt-9 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                <a
                    href="/login.php"
                    class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-forest text-white text-sm font-semibold shadow-sm hover:bg-forest-hover transition-all">
                    Mulai Beraksi Gratis
                </a>
                <a
                    href="#reward"
                    class="w-full sm:w-auto px-7 py-3.5 rounded-xl bg-surface text-ink text-sm font-semibold border border-black/10 shadow-2xs hover:bg-gray-50 transition-all">
                    Jelajahi Kegiatan
                </a>
            </div>
        </div>

        <!-- Partner Strip -->
        <div class="mt-20 pt-8 border-t border-black/5 max-w-5xl mx-auto">
            <div
                class="flex flex-col lg:flex-row items-center justify-between gap-8">
                <p
                    class="text-xs sm:text-sm font-semibold text-ink/80 text-center lg:text-left lg:max-w-47.5 leading-snug">
                    Dipercaya oleh 100+ komunitas &amp; mitra hijau
                </p>

                <!-- Monochrome SVG Partner Logos -->
                <div
                    class="flex flex-wrap items-center justify-center lg:justify-end gap-8 sm:gap-11 text-ink/60">
                    <!-- 1. GreenEarth ID -->
                    <div
                        class="flex items-center gap-2 hover:text-ink transition-colors">
                        <svg
                            class="w-5 h-5"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            aria-hidden="true">
                            <path
                                fill-rule="evenodd"
                                d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM6.262 6.072a8.25 8.25 0 1 0 10.562-.766 4.5 4.5 0 0 1-1.318 1.357L14.25 7.5l.165.33a.809.809 0 0 1-1.086 1.085l-.604-.302a1.125 1.125 0 0 0-1.298.21l-.132.131c-.439.44-.439 1.152 0 1.591l.298.298c.256.257.622.374.98.314l1.17-.195c.323-.054.654.036.905.245l1.33 1.108c.32.267.46.694.358 1.1a8.7 8.7 0 0 1-2.288 4.04l-.723.724a1.125 1.125 0 0 1-1.298.21l-.153-.076a1.125 1.125 0 0 1-.622-1.006v-1.089c0-.298-.119-.585-.33-.796l-1.347-1.347a1.125 1.125 0 0 1-.21-1.298L9.75 12l-1.64-1.64a6 6 0 0 1-1.676-3.257l-.172-1.03Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="font-bold text-base tracking-tight">GreenEarth ID</span>
                    </div>

                    <!-- 2. EcoVanguard -->
                    <div
                        class="flex items-center gap-2 hover:text-ink transition-colors">
                        <svg
                            class="w-5 h-5"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            aria-hidden="true">
                            <path
                                fill-rule="evenodd"
                                d="M12.516 2.17a.75.75 0 0 0-1.032 0 11.209 11.209 0 0 1-7.877 3.08.75.75 0 0 0-.722.515A12.74 12.74 0 0 0 2.25 9.75c0 5.942 4.064 10.933 9.563 12.348a.749.749 0 0 0 .374 0c5.499-1.415 9.563-6.406 9.563-12.348 0-1.39-.223-2.73-.635-3.985a.75.75 0 0 0-.722-.516l-.143.001c-2.996 0-5.717-1.17-7.734-3.08Zm3.094 8.016a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 12.22a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="font-bold text-base tracking-tight">EcoVanguard</span>
                    </div>

                    <!-- 3. RimbaNusa -->
                    <div
                        class="flex items-center gap-2 hover:text-ink transition-colors">
                        <svg
                            class="w-5 h-5"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            aria-hidden="true">
                            <path
                                d="M12 2.25a.75.75 0 0 1 .633.347l4.5 7.071a.75.75 0 0 1-.633 1.153h-1.82l3.465 5.198a.75.75 0 0 1-.624 1.166H12.75v4.065a.75.75 0 0 1-1.5 0v-4.065H6.479a.75.75 0 0 1-.624-1.166l3.465-5.198H7.5a.75.75 0 0 1-.633-1.153l4.5-7.071A.75.75 0 0 1 12 2.25Z" />
                        </svg>
                        <span class="font-bold text-base tracking-tight">RimbaNusa</span>
                    </div>

                    <!-- 4. SirkularLab -->
                    <div
                        class="flex items-center gap-2 hover:text-ink transition-colors">
                        <svg
                            class="w-5 h-5"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            aria-hidden="true">
                            <path
                                fill-rule="evenodd"
                                d="M4.755 10.059a7.5 7.5 0 0 1 12.548-3.364l1.903 1.903h-3.183a.75.75 0 1 0 0 1.5h4.992a.75.75 0 0 0 .75-.75V4.356a.75.75 0 0 0-1.5 0v3.18l-1.9-1.9A9 9 0 0 0 3.306 9.67a.75.75 0 1 0 1.45.388Zm15.408 3.352a.75.75 0 0 0-.919.53 7.5 7.5 0 0 1-12.548 3.364l-1.902-1.903h3.183a.75.75 0 0 0 0-1.5H2.984a.75.75 0 0 0-.75.75v4.992a.75.75 0 0 0 1.5 0v-3.18l1.9 1.9a9 9 0 0 0 15.059-4.035.75.75 0 0 0-.53-.918Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="font-bold text-base tracking-tight">SirkularLab</span>
                    </div>

                    <!-- 5. BumiLestari -->
                    <div
                        class="flex items-center gap-2 hover:text-ink transition-colors">
                        <svg
                            class="w-5 h-5"
                            viewBox="0 0 24 24"
                            fill="currentColor"
                            aria-hidden="true">
                            <path
                                fill-rule="evenodd"
                                d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm4.28 10.28a.75.75 0 0 0 0-1.06l-3-3a.75.75 0 1 0-1.06 1.06l1.72 1.72H8.25a.75.75 0 0 0 0 1.5h5.69l-1.72 1.72a.75.75 0 1 0 1.06 1.06l3-3Z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="font-bold text-base tracking-tight">BumiLestari</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- 3. FEATURES -->
<section
    id="fitur"
    class="py-20 md:py-28 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Section Header -->
    <div class="text-center max-w-2xl mx-auto mb-14">
        <div
            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-bento border border-black/10 mb-4">
            <svg
                class="w-3.5 h-3.5 text-forest"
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
            <span
                class="text-[11px] font-bold tracking-widest uppercase text-forest">FITUR UTAMA</span>
        </div>
        <h2
            class="text-3xl sm:text-4xl font-extrabold tracking-tight text-ink leading-tight">
            Sistem gamifikasi lengkap untuk setiap kontribusi hijaumu
        </h2>
        <p class="mt-4 text-sm sm:text-base text-muted leading-relaxed">
            Dari pencarian aksi volunteer hingga verifikasi bukti dan penukaran
            reward dalam satu alur transparan.
        </p>
    </div>

    <div class="space-y-6">
        <div
            class="bg-bento rounded-3xl p-6 sm:p-8 lg:p-10 border border-black/4 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div
                class="lg:col-span-5 flex flex-col justify-between h-full space-y-6">
                <div>
                    <h3
                        class="text-2xl sm:text-3xl font-bold text-ink tracking-tight">
                        Sistem Poin &amp; Level Permanen
                    </h3>
                    <p class="mt-3.5 text-sm sm:text-base text-muted leading-relaxed">
                        Setiap kegiatan lingkungan yang terverifikasi memberikan
                        <strong class="font-semibold text-ink">EcoPoints</strong> yang
                        meningkatkan level dan membuka badge baru secara permanen—level
                        akunmu tidak akan pernah turun meskipun poin ditukarkan dengan
                        berbagai reward mitra.
                    </p>
                </div>
                <div>
                    <a
                        href="#reward"
                        class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-forest text-white text-xs sm:text-sm font-semibold shadow-xs hover:bg-forest-hover transition-all">
                        Lihat Tingkatan Level
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div
                    class="bg-surface rounded-2xl p-5 sm:p-6 shadow-xs border border-black/6">
                    <div
                        class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <button
                            type="button"
                            class="inline-flex items-center gap-1.5 text-sm font-bold text-ink">
                            <span>Perolehan EcoPoints</span>
                            <svg
                                class="w-4 h-4 text-muted"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                                stroke="currentColor">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <!-- Overlapping Mini-Avatars -->
                        <div class="flex items-center -space-x-2">
                            <img
                                class="w-7 h-7 rounded-full ring-2 ring-white object-cover"
                                src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=100&q=80"
                                alt="Volunteer 1" />
                            <img
                                class="w-7 h-7 rounded-full ring-2 ring-white object-cover"
                                src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80"
                                alt="Volunteer 2" />
                            <img
                                class="w-7 h-7 rounded-full ring-2 ring-white object-cover"
                                src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=100&q=80"
                                alt="Volunteer 3" />
                            <img
                                class="w-7 h-7 rounded-full ring-2 ring-white object-cover"
                                src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80"
                                alt="Volunteer 4" />
                        </div>
                    </div>

                    <!-- Bar Chart Area -->
                    <div
                        class="mt-5 relative flex items-end gap-4 sm:gap-6 h-52 pt-4">
                        <!-- Y-Axis Labels -->
                        <div
                            class="flex flex-col justify-between h-full text-[11px] font-medium text-muted select-none pr-1">
                            <span>10K</span>
                            <span>6K</span>
                            <span>2K</span>
                            <span>0</span>
                        </div>

                        <!-- Chart Grid & 9 Bars -->
                        <div
                            class="relative flex-1 h-full flex items-end justify-between gap-2 sm:gap-3.5 pt-2">
                            <!-- Background Horizontal Reference Lines -->
                            <div
                                class="absolute inset-0 flex flex-col justify-between pointer-events-none"
                                aria-hidden="true">
                                <div class="border-b border-gray-100 w-full"></div>
                                <div class="border-b border-gray-100 w-full"></div>
                                <div class="border-b border-gray-100 w-full"></div>
                                <div class="border-b border-gray-100 w-full"></div>
                            </div>

                            <!-- Bar 1 -->
                            <div
                                class="relative z-10 flex-1 bg-sage-bar hover:bg-forest/40 transition-colors rounded-xl h-[48%]"
                                title="Januari: 4.800 EcoPoints"></div>
                            <!-- Bar 2 -->
                            <div
                                class="relative z-10 flex-1 bg-sage-bar hover:bg-forest/40 transition-colors rounded-xl h-[68%]"
                                title="Februari: 6.800 EcoPoints"></div>
                            <!-- Bar 3 -->
                            <div
                                class="relative z-10 flex-1 bg-sage-bar hover:bg-forest/40 transition-colors rounded-xl h-[42%]"
                                title="Maret: 4.200 EcoPoints"></div>
                            <!-- Bar 4 -->
                            <div
                                class="relative z-10 flex-1 bg-sage-bar hover:bg-forest/40 transition-colors rounded-xl h-[30%]"
                                title="April: 3.000 EcoPoints"></div>
                            <!-- Bar 5  -->
                            <div
                                class="relative z-10 flex-1 bg-forest rounded-xl h-[92%] shadow-sm group"
                                title="Mei: 9.450 EcoPoints (Level Guardian)">
                                <span
                                    class="-top-7 left-1/2 -translate-x-1/2 absolute bg-ink text-white text-[10px] font-bold px-2 py-0.5 rounded-md opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap">9.45K Poin</span>
                            </div>
                            <!-- Bar 6 -->
                            <div
                                class="relative z-10 flex-1 bg-sage-bar hover:bg-forest/40 transition-colors rounded-xl h-[44%]"
                                title="Juni: 4.400 EcoPoints"></div>
                            <!-- Bar 7 -->
                            <div
                                class="relative z-10 flex-1 bg-sage-bar hover:bg-forest/40 transition-colors rounded-xl h-[66%]"
                                title="Juli: 6.600 EcoPoints"></div>
                            <!-- Bar 8 -->
                            <div
                                class="relative z-10 flex-1 bg-sage-bar hover:bg-forest/40 transition-colors rounded-xl h-[45%]"
                                title="Agustus: 4.500 EcoPoints"></div>
                            <!-- Bar 9 -->
                            <div
                                class="relative z-10 flex-1 bg-sage-bar hover:bg-forest/40 transition-colors rounded-xl h-[35%]"
                                title="September: 3.500 EcoPoints"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div
                class="bg-bento rounded-3xl p-6 sm:p-8 border border-black/4 flex flex-col justify-between">
                <div class="text-center max-w-md mx-auto mb-7">
                    <h3 class="text-2xl font-bold text-ink tracking-tight">
                        Penukaran Reward &amp; Kode Unik
                    </h3>
                    <p class="mt-2.5 text-sm text-muted leading-relaxed">
                        Tukarkan poin yang terkumpul dengan Physical Reward, voucher
                        diskon, atau produk gratis dari mitra. Setiap penukaran
                        menghasilkan kode reward unik lengkap dengan masa berlaku dan
                        status penggunaan.
                    </p>
                </div>

                <!-- White UI Mockup Card: Riwayat Penukaran Reward -->
                <div
                    class="bg-surface rounded-2xl p-5 sm:p-6 shadow-xs border border-black/6">
                    <div
                        class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <span class="text-sm font-bold text-ink">Riwayat Penukaran Reward</span>
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-canvas border border-black/10 text-xs font-bold text-forest">
                            <svg
                                class="w-3.5 h-3.5 text-forest"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="2"
                                stroke="currentColor"
                                aria-hidden="true">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375m16.5 0v3.75m-16.5-3.75v3.75m16.5 0v3.75C20.25 16.153 16.556 18 12 18s-8.25-1.847-8.25-4.125v-3.75m16.5 0c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125" />
                            </svg>
                            Saldo: 1.250 Poin
                        </span>
                    </div>

                    <!-- Reward Redemption Items -->
                    <div class="mt-4 space-y-3">
                        <!-- Item 1: Tumbler Bambu Eco -->
                        <div
                            class="p-3.5 rounded-xl bg-canvas border border-black/4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-forest/10 text-forest flex items-center justify-center shrink-0">
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="2"
                                            stroke="currentColor">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-ink">
                                            Tumbler Bambu Eco
                                        </div>
                                        <div class="text-[11px] font-medium text-muted">
                                            Physical Reward - 500 Poin
                                        </div>
                                    </div>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full bg-forest text-white text-[10px] font-bold shrink-0">
                                    Aktif
                                </span>
                            </div>
                            <div
                                class="mt-2.5 pt-2.5 border-t border-black/5 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                <div
                                    class="inline-flex items-center gap-1.5 bg-surface px-2.5 py-1 rounded-md border border-black/6">
                                    <span class="text-muted">Kode:</span>
                                    <span class="font-mono font-bold text-ink tracking-tight">TRN-8492-ECO</span>
                                </div>
                                <span class="text-muted font-medium">Berlaku s/d 30 Des 2026</span>
                            </div>
                        </div>

                        <!-- Item 2: Voucher Kopi Organik Gratis -->
                        <div
                            class="p-3.5 rounded-xl bg-canvas border border-black/4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-sage-bar/60 text-muted flex items-center justify-center shrink-0">
                                        <svg
                                            class="w-4 h-4"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke-width="2"
                                            stroke="currentColor">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-xs font-bold text-ink">
                                            Voucher Kopi Organik Gratis
                                        </div>
                                        <div class="text-[11px] font-medium text-muted">
                                            Free Product - 250 Poin
                                        </div>
                                    </div>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full bg-sage-bar/80 text-muted text-[10px] font-bold shrink-0">
                                    Terverifikasi Mitra
                                </span>
                            </div>
                            <div
                                class="mt-2.5 pt-2.5 border-t border-black/5 flex flex-wrap items-center justify-between gap-2 text-[11px]">
                                <div
                                    class="inline-flex items-center gap-1.5 bg-surface px-2.5 py-1 rounded-md border border-black/6">
                                    <span class="text-muted">Kode:</span>
                                    <span
                                        class="font-mono font-bold text-muted tracking-tight">TRN-3104-KOP</span>
                                </div>
                                <span class="text-muted">Telah ditukarkan di gerai mitra</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="bg-bento rounded-3xl p-6 sm:p-8 border border-black/4 flex flex-col justify-between">
                <div class="text-center max-w-md mx-auto mb-7">
                    <h3 class="text-2xl font-bold text-ink tracking-tight">
                        Kolaborasi Volunteer &amp; Mitra
                    </h3>
                    <p class="mt-2.5 text-sm text-muted leading-relaxed">
                        Unggah dokumentasi aksi nyata, dapatkan validasi transparan dari
                        penyelenggara, dan buka apresiasi instan bersama mitra.
                    </p>
                </div>

                <div
                    class="bg-surface rounded-2xl p-5 sm:p-6 shadow-xs border border-black/6">
                    <div
                        class="flex items-center justify-between pb-4 border-b border-gray-100">
                        <span class="text-sm font-bold text-ink">Aktivitas Terbaru</span>
                        <span
                            class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-canvas border border-black/10 text-xs font-semibold text-ink">
                            <svg
                                class="w-3.5 h-3.5 text-forest"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="2.2"
                                stroke="currentColor">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                            Unggah Bukti
                        </span>
                    </div>

                    <!-- 2 Feed Items -->
                    <div class="mt-4 space-y-3">
                        <!-- Feed Item 1: Raka Pratama -->
                        <div
                            class="p-3.5 rounded-xl bg-canvas border border-black/4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <img
                                        src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80"
                                        alt="Raka Pratama"
                                        class="w-6 h-6 rounded-full object-cover" />
                                    <span class="text-xs font-bold text-ink">Raka Pratama</span>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full bg-amber-100/80 text-amber-900 text-[10px] font-bold">
                                    +300 Poin
                                </span>
                            </div>
                            <p class="mt-2 text-xs text-muted leading-relaxed">
                                Mengunggah bukti kegiatan
                                <span class="font-semibold text-ink">Penanaman 500 Mangrove</span>
                                — Menunggu verifikasi +300 Poin
                            </p>
                        </div>

                        <!-- Feed Item 2: EcoMart Indonesia -->
                        <div
                            class="p-3.5 rounded-xl bg-canvas border border-black/4">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5">
                                    <div
                                        class="w-6 h-6 rounded-full bg-forest text-lime-accent flex items-center justify-center text-[11px] font-extrabold">
                                        E
                                    </div>
                                    <span class="text-xs font-bold text-ink">EcoMart Indonesia</span>
                                </div>
                                <span
                                    class="px-2.5 py-0.5 rounded-full bg-forest/10 text-forest text-[10px] font-bold">
                                    Disetujui
                                </span>
                            </div>
                            <div
                                class="mt-2.5 flex items-center gap-2.5 bg-surface px-3 py-2 rounded-lg border border-black/5">
                                <div
                                    class="w-6 h-6 rounded-md bg-lime-accent/40 text-forest flex items-center justify-center shrink-0">
                                    <svg
                                        class="w-4 h-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke-width="2"
                                        stroke="currentColor">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                    </svg>
                                </div>
                                <span class="text-xs font-medium text-ink leading-snug">
                                    Bukti disetujui!
                                    <strong class="font-bold text-forest">+300 EcoPoints</strong>
                                    &amp; Badge
                                    <strong class="font-bold text-forest">Penjaga Pesisir</strong>
                                    terbuka
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. HOW IT WORKS -->
<section
    id="cara-kerja"
    class="bg-canvas py-20 md:py-24 border-y border-black/4 relative overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <div
                class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface border border-black/10 shadow-2xs mb-4">
                <svg
                    class="w-3.5 h-3.5 text-forest"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
                <span
                    class="text-[11px] font-bold tracking-widest uppercase text-forest">CARA KERJA</span>
            </div>
            <h2
                class="text-3xl sm:text-4xl font-extrabold tracking-tight text-ink leading-tight">
                Dari aksi lapangan hingga apresiasi nyata
            </h2>
            <p class="mt-4 text-sm sm:text-base text-muted leading-relaxed">
                Empat langkah terstruktur untuk berpartisipasi dalam kegiatan
                lingkungan, memvalidasi kontribusi, dan menukarkan poin dengan
                reward mitra.
            </p>
        </div>

        <div
            class="relative grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div
                class="hidden lg:block absolute top-1/2 left-8 right-8 h-px bg-black/10 z-0 pointer-events-none"
                aria-hidden="true"></div>

            <!-- Step 01 -->
            <div
                class="relative z-10 bg-surface rounded-2xl p-6 shadow-xs border border-black/6 flex flex-col justify-between hover:border-forest/30 transition-colors">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div
                            class="w-11 h-11 rounded-xl bg-bento text-forest flex items-center justify-center">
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
                                    d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z" />
                            </svg>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-lg bg-lime-accent/50 text-forest text-xs font-extrabold tracking-wider">
                            01
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-ink tracking-tight">
                        Daftar &amp; Verifikasi Akun
                    </h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
                        Buat akun dengan verifikasi email dan lengkapi profil volunteer
                        untuk mulai menjelajahi aksi lingkungan.
                    </p>
                </div>
            </div>

            <!-- Step 02 -->
            <div
                class="relative z-10 bg-surface rounded-2xl p-6 shadow-xs border border-black/6 flex flex-col justify-between hover:border-forest/30 transition-colors">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div
                            class="w-11 h-11 rounded-xl bg-bento text-forest flex items-center justify-center">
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
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                            </svg>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-lg bg-lime-accent/50 text-forest text-xs font-extrabold tracking-wider">
                            02
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-ink tracking-tight">
                        Pilih &amp; Ikuti Kegiatan
                    </h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
                        Temukan kegiatan tanam pohon, bersih-bersih, atau daur ulang
                        sesuai jadwal dan kuota, lalu ikuti aksinya di lapangan.
                    </p>
                </div>
            </div>

            <!-- Step 03 -->
            <div
                class="relative z-10 bg-surface rounded-2xl p-6 shadow-xs border border-black/6 flex flex-col justify-between hover:border-forest/30 transition-colors">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div
                            class="w-11 h-11 rounded-xl bg-bento text-forest flex items-center justify-center">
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
                                    d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                            </svg>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-lg bg-lime-accent/50 text-forest text-xs font-extrabold tracking-wider">
                            03
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-ink tracking-tight">
                        Unggah Bukti &amp; Validasi
                    </h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
                        Unggah bukti keikutsertaan setelah kegiatan selesai.
                        Penyelenggara akan memeriksa bukti (tersedia unggah ulang jika
                        perlu revisi).
                    </p>
                </div>
            </div>

            <!-- Step 04 -->
            <div
                class="relative z-10 bg-surface rounded-2xl p-6 shadow-xs border border-black/6 flex flex-col justify-between hover:border-forest/30 transition-colors">
                <div>
                    <div class="flex items-center justify-between mb-6">
                        <div
                            class="w-11 h-11 rounded-xl bg-forest text-lime-accent flex items-center justify-center shadow-2xs">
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
                                    d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0" />
                            </svg>
                        </div>
                        <span
                            class="px-2.5 py-1 rounded-lg bg-forest text-lime-accent text-xs font-extrabold tracking-wider">
                            04
                        </span>
                    </div>
                    <h3 class="text-lg font-bold text-ink tracking-tight">
                        Raih Poin, Level &amp; Reward
                    </h3>
                    <p class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
                        Setelah bukti disetujui, poin otomatis masuk, level permanen dan
                        badge terbuka, dan poin siap ditukar menjadi kode reward.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. REWARDS SHOWCASE SECTION -->
<section
    id="reward"
    class="pt-20 md:pt-28 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div
        class="relative rounded-3xl bg-showcase text-white py-16 sm:py-20 px-4 sm:px-8 overflow-hidden shadow-xl">
        <!-- Faint Square Grid Lines -->
        <div
            class="absolute inset-0 dark-grid-bg pointer-events-none"
            aria-hidden="true"></div>

        <div class="relative z-10 text-center max-w-xl mx-auto">
            <div
                class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/10 border border-white/15 mb-5">
                <svg
                    class="w-3.5 h-3.5 text-lime-accent"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                </svg>
                <span
                    class="text-[11px] font-bold tracking-widest uppercase text-white/90">EKOSISTEM &amp; REWARD</span>
            </div>

            <h2
                class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                Jangan sekadar peduli. Wujudkan aksinya.
            </h2>
            <p class="mt-3.5 text-sm sm:text-base text-white/75 leading-relaxed">
                Menghubungkan Volunteer, Mitra Bisnis, dan Pengelola dalam satu
                ekosistem berkelanjutan.
            </p>

            <div class="mt-6">
                <a
                    href="#daftar"
                    class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-white underline underline-offset-4 decoration-white/50 hover:text-lime-accent hover:decoration-lime-accent transition-colors">
                    <span>Jelajahi Semua Kategori &amp; Reward</span>
                    <svg
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Grid -->
        <div class="relative z-10 mt-12 space-y-4 sm:space-y-5 overflow-hidden">
            <!-- Row 1 -->
            <div
                class="flex items-center justify-center gap-3.5 sm:gap-5 flex-wrap sm:flex-nowrap">
                <!-- 1. Tanam Pohon -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Kategori: Tanam Pohon">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-emerald-600"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 3v18m0-18L7.5 9.75h9L12 3Zm0 5.25L6 15.75h12L12 8.25Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Tanam Pohon</span>
                </div>

                <!-- 2. Bersih Pantai -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Kategori: Bersih Pantai">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-sky-500"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3 15c2.483 0 4.345-3 4.345-3s1.862 3 4.345 3c2.482 0 4.345-3 4.345-3s1.862 3 4.345 3M3 19.5c2.483 0 4.345-3 4.345-3s1.862 3 4.345 3c2.482 0 4.345-3 4.345-3s1.862 3 4.345 3M12 3v6m0 0-2.25-2.25M12 9l2.25-2.25" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Bersih Pantai</span>
                </div>

                <!-- 3. Pilah Sampah -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Kategori: Pilah Sampah">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-amber-500"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Pilah Sampah</span>
                </div>

                <!-- 4. Daur Ulang -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Kategori: Daur Ulang">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-teal-600"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Daur Ulang</span>
                </div>

                <!-- 5. Pelestarian Alam -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Kategori: Pelestarian Alam">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-forest"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Pelestarian Alam</span>
                </div>

                <!-- 6. Physical Reward -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Tipe Reward: Physical Reward">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-purple-600"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Physical Reward</span>
                </div>

                <!-- 7. Diskon Mitra -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Tipe Reward: Voucher Diskon Mitra">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-orange-500"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 0 1 0 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 0 1 0-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Diskon Mitra</span>
                </div>

                <!-- 8. Layanan Gratis -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Tipe Reward: Layanan Gratis">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-rose-500"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Layanan Gratis</span>
                </div>
            </div>

            <!-- Row 2 -->
            <div
                class="flex items-center justify-center gap-3.5 sm:gap-5 flex-wrap sm:flex-nowrap sm:translate-x-8">
                <!-- 9. Sistem Level -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Gamifikasi: Sistem Level Permanen">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-yellow-500"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Sistem Level</span>
                </div>

                <!-- 10. Koleksi Badge -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Gamifikasi: Koleksi Badge">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-emerald-600"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Koleksi Badge</span>
                </div>

                <!-- 11. Produk Gratis -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Tipe Reward: Produk Gratis">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-lime-600"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Produk Gratis</span>
                </div>

                <!-- 12. Edukasi Hijau -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Kategori: Edukasi Hijau">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-indigo-600"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Edukasi Hijau</span>
                </div>

                <!-- 13. Konservasi Air -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Kategori: Konservasi Air">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-cyan-600"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 3.75c-4.5 5.25-6.75 8.25-6.75 11.25a6.75 6.75 0 1 0 13.5 0c0-3-2.25-6-6.75-11.25Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Konservasi Air</span>
                </div>

                <!-- 14. Aksi Komunitas -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Kategori: Aksi Komunitas">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-green-600"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Aksi Komunitas</span>
                </div>

                <!-- 15. Kode Reward -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Fitur: Kode Reward Unik">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-stone-700"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 3.75 9.375v-4.5ZM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 0 1-1.125-1.125v-4.5ZM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0 1 13.5 9.375v-4.5Z" />
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M6.75 6.75h.75v.75h-.75v-.75ZM6.75 16.5h.75v.75h-.75v-.75ZM16.5 6.75h.75v.75h-.75v-.75ZM13.5 13.5h.75v.75h-.75v-.75ZM13.5 19.5h.75v.75h-.75v-.75ZM19.5 13.5h.75v.75h-.75v-.75ZM19.5 19.5h.75v.75h-.75v-.75ZM16.5 16.5h.75v.75h-.75v-.75Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Kode Reward</span>
                </div>

                <!-- 16. Verifikasi Bukti -->
                <div
                    class="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-surface shadow-md flex flex-col items-center justify-center shrink-0 group hover:-translate-y-1 transition-transform"
                    title="Fitur: Verifikasi Bukti Aksi">
                    <svg
                        class="w-7 h-7 sm:w-8 sm:h-8 text-forest"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.8"
                        stroke="currentColor">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span class="text-[9px] font-bold text-muted mt-1">Verifikasi Bukti</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. ROLES -->
<section
    id="ekosistem"
    class="pt-20 md:pt-28 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-14">
        <div
            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-bento border border-black/10 mb-4">
            <svg
                class="w-3.5 h-3.5 text-forest"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="2"
                stroke="currentColor"
                aria-hidden="true">
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
            </svg>
            <span
                class="text-[11px] font-bold tracking-widest uppercase text-forest">EKOSISTEM KOLABORATIF</span>
        </div>
        <h2
            class="text-3xl sm:text-4xl font-extrabold tracking-tight text-ink leading-tight">
            Tiga peran utama dalam satu ekosistem hijau
        </h2>
        <p class="mt-4 text-sm sm:text-base text-muted leading-relaxed">
            Setiap peran saling terhubung secara transparan untuk memastikan aksi
            lingkungan tercatat valid dan apresiasi tersalurkan tepat sasaran.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div
            class="bg-bento rounded-3xl p-6 sm:p-8 border border-black/4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <div
                        class="w-12 h-12 rounded-2xl bg-surface shadow-2xs border border-black/5 text-forest flex items-center justify-center">
                        <svg
                            class="w-6 h-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.8"
                            stroke="currentColor"
                            aria-hidden="true">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </div>
                    <span
                        class="px-3 py-1 rounded-full bg-surface border border-black/10 text-[11px] font-bold text-forest">
                        Volunteer
                    </span>
                </div>

                <h3 class="text-xl font-bold text-ink tracking-tight">
                    Masyarakat (Volunteer)
                </h3>
                <p class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
                    Menjelajahi dan mendaftar kegiatan sesuai kuota, mengunggah bukti
                    partisipasi, mengumpulkan poin untuk level permanen dan badge,
                    serta menukarkan poin dengan kode reward.
                </p>

                <ul
                    class="mt-6 space-y-2.5 pt-5 border-t border-black/6 text-xs sm:text-sm text-ink/85">
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Daftar kegiatan sesuai jadwal &amp; kuota</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Unggah &amp; revisi bukti partisipasi</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Kumpulkan poin, level permanen &amp; badge</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Tukar poin dengan kode reward unik</span>
                    </li>
                </ul>
            </div>
        </div>

        <div
            class="bg-bento rounded-3xl p-6 sm:p-8 border border-black/4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <div
                        class="w-12 h-12 rounded-2xl bg-surface shadow-2xs border border-black/5 text-forest flex items-center justify-center">
                        <svg
                            class="w-6 h-6"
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
                    <span
                        class="px-3 py-1 rounded-full bg-surface border border-black/10 text-[11px] font-bold text-forest">
                        Partner
                    </span>
                </div>

                <h3 class="text-xl font-bold text-ink tracking-tight">
                    Mitra Bisnis (Partner)
                </h3>
                <p class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
                    Mengajukan kegiatan volunteer dan katalog reward untuk disetujui
                    Admin, memeriksa bukti keikutsertaan peserta pada kegiatannya,
                    serta memverifikasi kode reward miliknya.
                </p>

                <ul
                    class="mt-6 space-y-2.5 pt-5 border-t border-black/6 text-xs sm:text-sm text-ink/85">
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Ajukan kegiatan &amp; katalog reward mitra</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Validasi bukti keikutsertaan peserta</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Verifikasi penukaran kode reward unik</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Pantau statistik partisipasi &amp; klaim</span>
                    </li>
                </ul>
            </div>
        </div>

        <div
            class="bg-bento rounded-3xl p-6 sm:p-8 border border-black/4 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <div
                        class="w-12 h-12 rounded-2xl bg-forest text-lime-accent shadow-2xs flex items-center justify-center">
                        <svg
                            class="w-6 h-6"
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
                    <span
                        class="px-3 py-1 rounded-full bg-forest text-lime-accent text-[11px] font-bold">
                        Admin
                    </span>
                </div>

                <h3 class="text-xl font-bold text-ink tracking-tight">
                    Pengelola Platform (Admin)
                </h3>
                <p class="mt-2.5 text-xs sm:text-sm text-muted leading-relaxed">
                    Meninjau dan menyetujui pendaftaran Partner, kegiatan, serta
                    reward, sekaligus mengelola tingkatan level, syarat badge,
                    kategori, dan pengawasan poin.
                </p>

                <ul
                    class="mt-6 space-y-2.5 pt-5 border-t border-black/6 text-xs sm:text-sm text-ink/85">
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Tinjau &amp; setujui pengajuan Partner</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Kurasi kelayakan kegiatan &amp; reward</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Kelola tingkatan level, badge &amp; kategori</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <svg
                            class="w-4 h-4 text-forest shrink-0 mt-0.5"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2.5"
                            stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        <span>Awasi distribusi poin &amp; riwayat sistem</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- 7. TESTIMONIAL -->
<section
    class="py-20 md:py-28 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
    <div class="flex justify-center mb-6" aria-hidden="true">
        <svg
            class="w-8 h-8 text-forest"
            viewBox="0 0 32 32"
            fill="currentColor">
            <path d="M11.6 6L6 26H12.4L18 6H11.6ZM23.6 6L18 26H24.4L30 6H23.6Z" />
        </svg>
    </div>

    <blockquote
        class="text-xl sm:text-2xl md:text-[28px] font-bold text-ink leading-[1.45] tracking-tight">
        “Terranova mengubah kegiatan volunteer lingkungan yang tadinya terasa
        sesekali menjadi kebiasaan rutin. Proses unggah bukti hingga penukaran
        poin ke reward mitra terasa adil, transparan, dan memotivasi.”
    </blockquote>

    <div class="mt-9 flex flex-col items-center">
        <div class="inline-flex items-center -space-x-2">
            <img
                src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=160&q=80"
                alt="Filda Melani"
                class="w-10 h-10 rounded-full object-cover ring-2 ring-white shadow-xs" />
            <div
                class="w-10 h-10 rounded-full bg-lime-accent ring-2 ring-white flex items-center justify-center text-forest shadow-xs"
                title="Komunitas Hijau Nusantara">
                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                    <path
                        d="M17.657 4.343a1 1 0 0 1 .282.905c-.445 3.116-1.89 5.792-4.293 7.826a11.95 11.95 0 0 1-4.889 2.464l-1.343 1.343a1 1 0 1 1-1.414-1.414l1.39-1.39C6.122 10.618 7.51 6.72 10.757 4.62c1.995-1.29 4.44-1.577 6.9-.277Z" />
                </svg>
            </div>
        </div>
        <div class="mt-3 text-sm font-bold text-ink">Filda Melani</div>
        <div class="text-xs text-muted mt-0.5">
            Koordinator Komunitas Hijau Nusantara
        </div>
    </div>
</section>

<!-- 8. METRICS STRIP  -->
<section class="pb-20 md:pb-24 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div
        class="bg-bento rounded-3xl py-12 px-6 sm:px-12 border border-black/4">
        <div
            class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-black/6">
            <!-- Metric 1 -->
            <div class="pt-4 md:pt-0">
                <div
                    class="text-4xl sm:text-5xl font-extrabold text-ink tracking-tight">
                    2026
                </div>
                <div class="mt-2 text-xs sm:text-sm font-medium text-muted">
                    Tahun Inisiasi Ekosistem
                </div>
            </div>

            <!-- Metric 2 -->
            <div class="pt-8 md:pt-0">
                <div
                    class="text-4xl sm:text-5xl font-extrabold text-ink tracking-tight">
                    50K+
                </div>
                <div class="mt-2 text-xs sm:text-sm font-medium text-muted">
                    Aksi Hijau Tercatat
                </div>
            </div>

            <!-- Metric 3 -->
            <div class="pt-8 md:pt-0">
                <div
                    class="text-4xl sm:text-5xl font-extrabold text-ink tracking-tight">
                    120+
                </div>
                <div class="mt-2 text-xs sm:text-sm font-medium text-muted">
                    Mitra &amp; Penyelenggara Aktif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. PRE-FOOTER CTA BANNER -->
<section id="daftar" class="bg-prefooter text-white py-14 sm:py-16">
    <div
        class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row items-center justify-between gap-8 text-center lg:text-left">
        <h2
            class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight max-w-xl leading-snug">
            Mulai perjalanan aksi hijau bersama
            <span class="relative inline-block z-10">
                Terranova
                <span
                    class="absolute left-0 right-0 -bottom-1 h-2 bg-lime-accent rounded-xs"
                    aria-hidden="true"></span>
            </span>
        </h2>

        <div
            class="flex flex-col sm:flex-row items-center gap-3.5 w-full sm:w-auto justify-center">
            <a
                href="#ekosistem"
                class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-surface text-ink text-sm font-semibold shadow-xs hover:bg-gray-100 transition-all text-center">
                Gabung Sebagai Partner
            </a>
            <a
                href="#cara-kerja"
                class="w-full sm:w-auto px-6 py-3.5 rounded-xl bg-lime-accent text-ink text-sm font-bold shadow-xs hover:bg-lime-hover transition-all text-center">
                Mulai Jadi Volunteer
            </a>
        </div>
    </div>
</section>
<?php
require __DIR__ . '/../layouts/footer.php';
