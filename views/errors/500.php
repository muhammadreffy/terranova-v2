<!-- Halaman error 500 kalau ada gangguan di server -->
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Internal Server Error — Terranova</title>
    <link rel="stylesheet" href="/assets/css/app.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="bg-canvas text-ink font-sans antialiased selection:bg-lime-accent selection:text-ink min-h-screen flex items-center justify-center p-6">
    <div class="max-w-md w-full text-center bg-surface border border-black/8 rounded-3xl p-8 sm:p-10 shadow-xs">
        <div class="w-14 h-14 mx-auto mb-5 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
        </div>
        <span class="block text-5xl font-extrabold text-red-600 mb-3">500</span>
        <h1 class="text-xl font-bold text-ink">Terjadi Kesalahan Server</h1>
        <p class="mt-2 text-sm text-muted leading-relaxed">
            Terjadi gangguan saat memproses permintaan Anda. Tim kami telah mencatat kendala ini. Silakan coba beberapa saat lagi.
        </p>
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            <a href="/index.php" class="inline-flex items-center justify-center px-5 py-3 rounded-xl bg-forest text-white text-sm font-semibold hover:bg-forest-hover transition-colors">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>

</html>
