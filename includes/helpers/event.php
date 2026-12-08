<?php

declare(strict_types=1);

// Helper khusus modul Event: ubah jam lokal ke UTC (dan sebaliknya), upload gambar banner, serta validasi form event.

if (!function_exists('event_timezone_label')) {
    function event_timezone_label(string $timezone): string
    {
        return match ($timezone) {
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default         => 'WIB',
        };
    }
}

if (!function_exists('event_status_label')) {
    // Ubah status kegiatan dari database jadi label Bahasa Indonesia yang gampang dipahami
    function event_status_label(string $status): string
    {
        return match ($status) {
            'Draft'     => 'Draf',
            'Pending'   => 'Menunggu Tinjauan',
            'Published' => 'Terbit',
            'Rejected'  => 'Ditolak',
            'Completed' => 'Selesai',
            'Cancelled' => 'Dibatalkan',
            'Archived'  => 'Diarsipkan',
            default     => $status,
        };
    }
}

if (!function_exists('registration_status_label')) {
    // Ubah status pendaftaran peserta dari database jadi label Bahasa Indonesia
    function registration_status_label(string $status): string
    {
        return match ($status) {
            'Registered' => 'Terdaftar',
            'Completed'  => 'Selesai',
            'Cancelled'  => 'Dibatalkan',
            'Failed'     => 'Gagal',
            default      => $status,
        };
    }
}

if (!function_exists('submission_status_label')) {
    // Ubah status bukti kehadiran dari database jadi label Bahasa Indonesia
    function submission_status_label(string $status): string
    {
        return match ($status) {
            'Pending'   => 'Menunggu Verifikasi',
            'Approved'  => 'Disetujui',
            'Rejected'  => 'Ditolak',
            'Cancelled' => 'Dibatalkan',
            default     => $status,
        };
    }
}

if (!function_exists('event_local_to_utc')) {
    // Ubah jam lokal acara (WIB/WITA/WIT) ke UTC dulu sebelum disimpan ke database
    function event_local_to_utc(string $localInput, string $timezone): ?string
    {
        $clean = trim($localInput);
        if ($clean === '' || !in_array($timezone, EventRepository::VALID_TIMEZONES, true)) {
            return null;
        }

        $tz = new DateTimeZone($timezone);
        $dt = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $clean, $tz)
            ?: DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $clean, $tz)
            ?: DateTimeImmutable::createFromFormat('Y-m-d H:i', $clean, $tz);

        if ($dt === false) {
            return null;
        }

        return $dt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    }
}

if (!function_exists('event_utc_to_local_input')) {
    // Balikkan jam UTC dari database ke format input HTML datetime-local sesuai zona waktu acaranya
    function event_utc_to_local_input(?string $utcDatetime, string $timezone): string
    {
        if ($utcDatetime === null || trim($utcDatetime) === '') {
            return '';
        }

        try {
            $targetTz = new DateTimeZone(in_array($timezone, EventRepository::VALID_TIMEZONES, true) ? $timezone : 'Asia/Jakarta');
            $dt       = (new DateTimeImmutable($utcDatetime, new DateTimeZone('UTC')))->setTimezone($targetTz);

            return $dt->format('Y-m-d\TH:i');
        } catch (Throwable) {
            return '';
        }
    }
}

if (!function_exists('event_format_local_datetime')) {
    // Ubah jam UTC dari database jadi format tanggal Indonesia yang enak dibaca (lengkap sama WIB/WITA/WIT)
    function event_format_local_datetime(?string $utcDatetime, string $timezone = 'Asia/Jakarta'): string
    {
        if ($utcDatetime === null || trim($utcDatetime) === '') {
            return '-';
        }

        try {
            $validTz  = in_array($timezone, EventRepository::VALID_TIMEZONES, true) ? $timezone : 'Asia/Jakarta';
            $dt       = (new DateTimeImmutable($utcDatetime, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone($validTz));
            $months   = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];
            $month    = $months[(int) $dt->format('n')] ?? $dt->format('M');

            return sprintf('%s %s %s, %s %s', $dt->format('d'), $month, $dt->format('Y'), $dt->format('H:i'), event_timezone_label($validTz));
        } catch (Throwable) {
            return '-';
        }
    }
}

if (!function_exists('event_handle_image_upload')) {
    // Cek ukuran/tipe file gambar lalu simpan ke public/assets/uploads/events/ (balikin path relatifnya)
    function event_handle_image_upload(array $file): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            $msg = match ($error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran gambar melebihi batas maksimal server (maks. 2 MB).',
                UPLOAD_ERR_NO_FILE                        => 'Gambar utama kegiatan wajib diunggah.',
                default                                   => 'Gagal mengunggah gambar kegiatan. Silakan coba lagi.',
            };
            throw new RuntimeException($msg);
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $size    = (int) ($file['size'] ?? 0);

        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new RuntimeException('Berkas unggahan tidak valid.');
        }

        if ($size <= 0 || $size > 2 * 1024 * 1024) {
            throw new RuntimeException('Ukuran gambar kegiatan maksimal 2 MB.');
        }

        $origName = (string) ($file['name'] ?? '');
        $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowedExt, true)) {
            throw new RuntimeException('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
        }

        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpPath);
        $mimeMap  = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!is_string($mimeType) || !isset($mimeMap[$mimeType])) {
            throw new RuntimeException('Tipe MIME file gambar tidak valid atau rusak.');
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/assets/uploads/events';
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            throw new RuntimeException('Gagal menyiapkan direktori penyimpanan gambar kegiatan.');
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $mimeMap[$mimeType];
        $destPath = $uploadDir . '/' . $fileName;

        if (!@move_uploaded_file($tmpPath, $destPath)) {
            throw new RuntimeException('Gagal menyimpan gambar kegiatan ke server.');
        }

        return 'uploads/events/' . $fileName;
    }
}

if (!function_exists('event_delete_uploaded_image')) {
    // Hapus file gambar banner lama kalau gagal simpan ke DB atau pas diganti gambar baru
    function event_delete_uploaded_image(?string $relativeAssetPath): void
    {
        if ($relativeAssetPath === null || $relativeAssetPath === '') {
            return;
        }

        if (!str_starts_with($relativeAssetPath, 'uploads/events/')) {
            return;
        }

        $fullPath = dirname(__DIR__, 2) . '/public/assets/' . $relativeAssetPath;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

if (!function_exists('attendance_handle_proof_upload')) {
    // Cek ukuran, ekstensi, dan MIME file bukti kehadiran lalu simpan ke public/assets/uploads/attendance/
    function attendance_handle_proof_upload(array $file): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            $msg = match ($error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran file bukti melebihi batas maksimal server (maks. 5 MB).',
                UPLOAD_ERR_NO_FILE                        => 'File bukti kehadiran wajib diunggah.',
                default                                   => 'Gagal mengunggah file bukti kehadiran. Silakan coba lagi.',
            };
            throw new RuntimeException($msg);
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $size    = (int) ($file['size'] ?? 0);

        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new RuntimeException('Berkas unggahan bukti kehadiran tidak valid.');
        }

        if ($size <= 0 || $size > 5 * 1024 * 1024) {
            throw new RuntimeException('Ukuran file bukti kehadiran maksimal 5 MB.');
        }

        $origName   = (string) ($file['name'] ?? '');
        $ext        = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
        if (!in_array($ext, $allowedExt, true)) {
            throw new RuntimeException('Format bukti kehadiran harus JPG, JPEG, PNG, WEBP, atau PDF.');
        }

        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpPath);
        $mimeMap  = [
            'image/jpeg'      => 'jpg',
            'image/png'       => 'png',
            'image/webp'      => 'webp',
            'application/pdf' => 'pdf',
        ];

        if (!is_string($mimeType) || !isset($mimeMap[$mimeType])) {
            throw new RuntimeException('Tipe MIME file bukti kehadiran tidak valid atau rusak.');
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/assets/uploads/attendance';
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            throw new RuntimeException('Gagal menyiapkan direktori penyimpanan bukti kehadiran.');
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $mimeMap[$mimeType];
        $destPath = $uploadDir . '/' . $fileName;

        if (!@move_uploaded_file($tmpPath, $destPath)) {
            throw new RuntimeException('Gagal menyimpan file bukti kehadiran ke server.');
        }

        return 'uploads/attendance/' . $fileName;
    }
}

if (!function_exists('attendance_delete_uploaded_proof')) {
    // Hapus file bukti kehadiran baru kalau transaksi DB gagal biar nggak nyampah di server
    function attendance_delete_uploaded_proof(?string $relativeAssetPath): void
    {
        if ($relativeAssetPath === null || $relativeAssetPath === '') {
            return;
        }

        if (!str_starts_with($relativeAssetPath, 'uploads/attendance/')) {
            return;
        }

        $fullPath = dirname(__DIR__, 2) . '/public/assets/' . $relativeAssetPath;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

if (!function_exists('event_validate_form_input')) {
    // Cek semua isian form buat/edit event biar sesuai aturan (panjang teks, kuota, poin, dan urutan tanggal)
    function event_validate_form_input(array $post): array
    {
        $old = [
            'title'                     => trim((string) ($post['title'] ?? '')),
            'description'               => trim((string) ($post['description'] ?? '')),
            'address'                   => trim((string) ($post['address'] ?? '')),
            'village'                   => trim((string) ($post['village'] ?? '')),
            'district'                  => trim((string) ($post['district'] ?? '')),
            'city'                      => trim((string) ($post['city'] ?? '')),
            'province'                  => trim((string) ($post['province'] ?? '')),
            'postal_code'               => trim((string) ($post['postal_code'] ?? '')),
            'timezone'                  => trim((string) ($post['timezone'] ?? 'Asia/Jakarta')),
            'quota'                     => trim((string) ($post['quota'] ?? '')),
            'points'                    => trim((string) ($post['points'] ?? '')),
            'start_at'                  => trim((string) ($post['start_at'] ?? '')),
            'end_at'                    => trim((string) ($post['end_at'] ?? '')),
            'registration_deadline'     => trim((string) ($post['registration_deadline'] ?? '')),
            'proof_submission_deadline' => trim((string) ($post['proof_submission_deadline'] ?? '')),
            'category_ids'              => is_array($post['category_ids'] ?? null) ? array_values($post['category_ids']) : [],
        ];

        $errors = [];

        if ($old['title'] === '' || mb_strlen($old['title']) > 150) {
            $errors['title'] = 'Judul kegiatan wajib diisi (maksimal 150 karakter).';
        }
        if ($old['description'] === '' || mb_strlen($old['description']) < 20) {
            $errors['description'] = 'Deskripsi kegiatan wajib diisi (minimal 20 karakter).';
        }
        if ($old['address'] === '' || mb_strlen($old['address']) > 255) {
            $errors['address'] = 'Alamat lengkap lokasi kegiatan wajib diisi (maksimal 255 karakter).';
        }
        if ($old['village'] === '' || mb_strlen($old['village']) > 100) {
            $errors['village'] = 'Kelurahan / Desa wajib diisi (maksimal 100 karakter).';
        }
        if ($old['district'] === '' || mb_strlen($old['district']) > 100) {
            $errors['district'] = 'Kecamatan wajib diisi (maksimal 100 karakter).';
        }
        if ($old['city'] === '' || mb_strlen($old['city']) > 100) {
            $errors['city'] = 'Kota / Kabupaten wajib diisi (maksimal 100 karakter).';
        }
        if ($old['province'] === '' || mb_strlen($old['province']) > 100) {
            $errors['province'] = 'Provinsi wajib diisi (maksimal 100 karakter).';
        }
        if ($old['postal_code'] !== '' && (mb_strlen($old['postal_code']) > 10 || !preg_match('/^\d{5,10}$/', $old['postal_code']))) {
            $errors['postal_code'] = 'Kode pos harus berupa angka 5–10 digit.';
        }

        if (!in_array($old['timezone'], EventRepository::VALID_TIMEZONES, true)) {
            $errors['timezone'] = 'Pilih zona waktu Indonesia yang valid (WIB, WITA, atau WIT).';
        }

        $quotaVal = null;
        if ($old['quota'] !== '') {
            $qInt = filter_var($old['quota'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
            if ($qInt === false) {
                $errors['quota'] = 'Kuota peserta harus berupa angka bulat positif (kosongkan jika tanpa batas).';
            } else {
                $quotaVal = (int) $qInt;
            }
        }

        $pointsVal = filter_var($old['points'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($pointsVal === false) {
            $errors['points'] = 'Poin kegiatan wajib berupa angka bulat lebih dari 0.';
        }

        $categoryIds = [];
        foreach ($old['category_ids'] as $cid) {
            $intCid = filter_var($cid, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($intCid !== false) {
                $categoryIds[] = (int) $intCid;
            }
        }
        $categoryIds = array_values(array_unique($categoryIds));
        if (empty($categoryIds)) {
            $errors['category_ids'] = 'Pilih minimal satu kategori kegiatan.';
        }

        $tz         = in_array($old['timezone'], EventRepository::VALID_TIMEZONES, true) ? $old['timezone'] : 'Asia/Jakarta';
        $startUtc   = event_local_to_utc($old['start_at'], $tz);
        $endUtc     = event_local_to_utc($old['end_at'], $tz);
        $regUtc     = event_local_to_utc($old['registration_deadline'], $tz);
        $proofUtc   = event_local_to_utc($old['proof_submission_deadline'], $tz);

        if ($startUtc === null) {
            $errors['start_at'] = 'Waktu mulai kegiatan wajib diisi dengan format valid.';
        }
        if ($endUtc === null) {
            $errors['end_at'] = 'Waktu selesai kegiatan wajib diisi dengan format valid.';
        }
        if ($regUtc === null) {
            $errors['registration_deadline'] = 'Batas akhir pendaftaran wajib diisi dengan format valid.';
        }
        if ($proofUtc === null) {
            $errors['proof_submission_deadline'] = 'Batas akhir pengumpulan bukti wajib diisi dengan format valid.';
        }

        if ($startUtc !== null && $endUtc !== null && $endUtc <= $startUtc) {
            $errors['end_at'] = 'Waktu selesai harus lebih besar dari waktu mulai kegiatan.';
        }
        if ($startUtc !== null && $regUtc !== null && $regUtc > $startUtc) {
            $errors['registration_deadline'] = 'Batas pendaftaran harus sebelum atau sama dengan waktu mulai kegiatan.';
        }
        if ($startUtc !== null && $proofUtc !== null && $proofUtc < $startUtc) {
            $errors['proof_submission_deadline'] = 'Batas pengumpulan bukti harus sama dengan atau setelah waktu mulai kegiatan.';
        }

        $clean = [
            'title'                     => $old['title'],
            'description'               => $old['description'],
            'address'                   => $old['address'],
            'village'                   => $old['village'],
            'district'                  => $old['district'],
            'city'                      => $old['city'],
            'province'                  => $old['province'],
            'postal_code'               => $old['postal_code'] !== '' ? $old['postal_code'] : null,
            'timezone'                  => $tz,
            'quota'                     => $quotaVal,
            'points'                    => $pointsVal !== false ? (int) $pointsVal : 0,
            'start_at'                  => $startUtc ?? '',
            'end_at'                    => $endUtc ?? '',
            'registration_deadline'     => $regUtc ?? '',
            'proof_submission_deadline' => $proofUtc ?? '',
        ];

        return [
            'errors'       => $errors,
            'old'          => $old,
            'clean'        => $clean,
            'category_ids' => $categoryIds,
        ];
    }
}
