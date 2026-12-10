<?php

declare(strict_types=1);

// Helper khusus profil Volunteer: upload foto profil (avatar), hapus foto lama, dan bikin URL avatar yang aman.

if (!function_exists('profile_avatar_url')) {
    // Ubah path relatif foto profil di DB jadi URL lengkap aset
    function profile_avatar_url(?string $path): ?string
    {
        if ($path === null || trim($path) === '') {
            return null;
        }

        $clean = trim($path);
        // Kalau udah berupa link http/https atau path dari root (/), langsung balikin apa adanya
        if (preg_match('#^https?://#i', $clean) || str_starts_with($clean, '/')) {
            return $clean;
        }

        return asset($clean);
    }
}

if (!function_exists('profile_handle_image_upload')) {
    // Helper umum buat validasi dan simpan gambar (avatar atau logo mitra) ke folder upload
    function profile_handle_image_upload(array $file, string $subDir, string $label = 'gambar'): ?string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error !== UPLOAD_ERR_OK) {
            $msg = match ($error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "Ukuran {$label} melebihi batas maksimal server (maks. 2 MB).",
                default                                   => "Gagal mengunggah {$label}. Silakan coba lagi.",
            };
            throw new RuntimeException($msg);
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $size    = (int) ($file['size'] ?? 0);

        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new RuntimeException("Berkas {$label} yang diunggah tidak valid.");
        }

        if ($size <= 0 || $size > 2 * 1024 * 1024) {
            throw new RuntimeException("Ukuran {$label} maksimal 2 MB.");
        }

        $origName   = (string) ($file['name'] ?? '');
        $ext        = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowedExt, true)) {
            throw new RuntimeException("Format {$label} harus JPG, JPEG, PNG, atau WEBP.");
        }

        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpPath);
        $mimeMap  = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!is_string($mimeType) || !isset($mimeMap[$mimeType])) {
            throw new RuntimeException("Tipe MIME file {$label} tidak valid atau rusak.");
        }

        $cleanSubDir = trim($subDir, '/');
        $uploadDir   = dirname(__DIR__, 2) . '/public/assets/uploads/' . $cleanSubDir;
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            throw new RuntimeException("Gagal menyiapkan direktori penyimpanan {$label}.");
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $mimeMap[$mimeType];
        $destPath = $uploadDir . '/' . $fileName;

        if (!@move_uploaded_file($tmpPath, $destPath)) {
            throw new RuntimeException("Gagal menyimpan {$label} ke server.");
        }

        return 'uploads/' . $cleanSubDir . '/' . $fileName;
    }
}

if (!function_exists('profile_delete_uploaded_file')) {
    // Hapus file gambar lama atau file baru kalau simpan ke database gagal
    function profile_delete_uploaded_file(?string $relativeAssetPath, string $subDir): void
    {
        if ($relativeAssetPath === null || $relativeAssetPath === '') {
            return;
        }

        $prefix = 'uploads/' . trim($subDir, '/') . '/';
        if (!str_starts_with($relativeAssetPath, $prefix)) {
            return;
        }

        $fullPath = dirname(__DIR__, 2) . '/public/assets/' . $relativeAssetPath;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

if (!function_exists('profile_handle_avatar_upload')) {
    function profile_handle_avatar_upload(array $file): ?string
    {
        return profile_handle_image_upload($file, 'avatars', 'foto profil');
    }
}

if (!function_exists('profile_delete_uploaded_avatar')) {
    function profile_delete_uploaded_avatar(?string $relativeAssetPath): void
    {
        profile_delete_uploaded_file($relativeAssetPath, 'avatars');
    }
}

if (!function_exists('profile_handle_partner_logo_upload')) {
    function profile_handle_partner_logo_upload(array $file): ?string
    {
        return profile_handle_image_upload($file, 'partners', 'logo mitra');
    }
}

if (!function_exists('profile_delete_partner_logo')) {
    function profile_delete_partner_logo(?string $relativeAssetPath): void
    {
        profile_delete_uploaded_file($relativeAssetPath, 'partners');
    }
}
