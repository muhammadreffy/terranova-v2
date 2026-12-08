<?php

declare(strict_types=1);

// Helper khusus modul Reward: upload gambar hadiah, konversi tanggal promo UTC/WIB, dan validasi form reward.

if (!function_exists('reward_type_label')) {
    function reward_type_label(string $type): string
    {
        return match ($type) {
            'Physical'             => 'Barang Fisik',
            'Discount'             => 'Voucher Diskon',
            'Free_Product_Service' => 'Produk / Layanan Gratis',
            default                => $type,
        };
    }
}

if (!function_exists('reward_fulfillment_label')) {
    function reward_fulfillment_label(string $method): string
    {
        return match ($method) {
            'partner_location' => 'Ambil / Tukar di Lokasi Mitra',
            'digital_voucher'  => 'Voucher Digital / Kode Online',
            'pickup_point'     => 'Titik Ambil Resmi Terranova',
            'delivery'         => 'Pengiriman ke Alamat',
            default            => $method,
        };
    }
}

if (!function_exists('reward_status_label')) {
    // Ubah status reward dari database jadi label Bahasa Indonesia yang jelas
    function reward_status_label(string $status): string
    {
        return match ($status) {
            'Pending'  => 'Menunggu Tinjauan',
            'Active'   => 'Aktif',
            'Rejected' => 'Ditolak',
            'Inactive' => 'Nonaktif',
            default    => $status,
        };
    }
}

if (!function_exists('redemption_item_status_label')) {
    // Ubah status kode voucher penukaran jadi label Bahasa Indonesia
    function redemption_item_status_label(string $status): string
    {
        return match ($status) {
            'Available' => 'Siap Dipakai',
            'Used'      => 'Sudah Dipakai',
            'Expired'   => 'Kedaluwarsa',
            'Cancelled' => 'Dibatalkan',
            default     => $status,
        };
    }
}

if (!function_exists('point_tx_type_label')) {
    // Ubah jenis transaksi poin dari database jadi label Bahasa Indonesia yang natural
    function point_tx_type_label(string $type): string
    {
        return match ($type) {
            'Earn'       => 'Perolehan Poin',
            'Redeem'     => 'Penukaran Reward',
            'Refund'     => 'Pengembalian Poin',
            'Adjustment' => 'Penyesuaian Admin',
            default      => $type,
        };
    }
}

if (!function_exists('reward_local_to_utc')) {
    // Ubah input datetime-local WIB (Asia/Jakarta) ke UTC untuk disimpan di database
    function reward_local_to_utc(?string $localInput): ?string
    {
        $clean = trim((string) $localInput);
        if ($clean === '') {
            return null;
        }

        $tz = new DateTimeZone('Asia/Jakarta');
        $dt = DateTimeImmutable::createFromFormat('Y-m-d\TH:i', $clean, $tz)
            ?: DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $clean, $tz)
            ?: DateTimeImmutable::createFromFormat('Y-m-d H:i', $clean, $tz);

        if ($dt === false) {
            return null;
        }

        return $dt->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    }
}

if (!function_exists('reward_utc_to_local_input')) {
    // Balikkan waktu UTC dari database ke format input HTML datetime-local (WIB)
    function reward_utc_to_local_input(?string $utcDatetime): string
    {
        if ($utcDatetime === null || trim($utcDatetime) === '') {
            return '';
        }

        try {
            $dt = (new DateTimeImmutable($utcDatetime, new DateTimeZone('UTC')))
                ->setTimezone(new DateTimeZone('Asia/Jakarta'));

            return $dt->format('Y-m-d\TH:i');
        } catch (Throwable) {
            return '';
        }
    }
}

if (!function_exists('reward_format_wib')) {
    // Format waktu UTC dari database menjadi tanggal Indonesia WIB yang mudah dibaca
    function reward_format_wib(?string $utcDatetime): string
    {
        if ($utcDatetime === null || trim($utcDatetime) === '') {
            return '-';
        }

        try {
            $dt     = (new DateTimeImmutable($utcDatetime, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Asia/Jakarta'));
            $months = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
                5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
                9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
            ];
            $month  = $months[(int) $dt->format('n')] ?? $dt->format('M');

            return sprintf('%s %s %s, %s WIB', $dt->format('d'), $month, $dt->format('Y'), $dt->format('H:i'));
        } catch (Throwable) {
            return '-';
        }
    }
}

if (!function_exists('reward_handle_image_upload')) {
    // Validasi ukuran/MIME gambar reward lalu simpan ke public/assets/uploads/rewards/
    function reward_handle_image_upload(array $file): string
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            $msg = match ($error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran gambar reward melebihi batas maksimal server (maks. 2 MB).',
                UPLOAD_ERR_NO_FILE                        => 'Gambar utama reward wajib diunggah.',
                default                                   => 'Gagal mengunggah gambar reward. Silakan coba lagi.',
            };
            throw new RuntimeException($msg);
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $size    = (int) ($file['size'] ?? 0);

        if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
            throw new RuntimeException('Berkas gambar reward yang diunggah tidak valid.');
        }

        if ($size <= 0 || $size > 2 * 1024 * 1024) {
            throw new RuntimeException('Ukuran gambar reward maksimal 2 MB.');
        }

        $origName   = (string) ($file['name'] ?? '');
        $ext        = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowedExt, true)) {
            throw new RuntimeException('Format gambar reward harus JPG, JPEG, PNG, atau WEBP.');
        }

        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($tmpPath);
        $mimeMap  = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        if (!is_string($mimeType) || !isset($mimeMap[$mimeType])) {
            throw new RuntimeException('Tipe MIME file gambar reward tidak valid atau rusak.');
        }

        $uploadDir = dirname(__DIR__, 2) . '/public/assets/uploads/rewards';
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            throw new RuntimeException('Gagal menyiapkan direktori penyimpanan gambar reward.');
        }

        $fileName = bin2hex(random_bytes(16)) . '.' . $mimeMap[$mimeType];
        $destPath = $uploadDir . '/' . $fileName;

        if (!@move_uploaded_file($tmpPath, $destPath)) {
            throw new RuntimeException('Gagal menyimpan gambar reward ke server.');
        }

        return 'uploads/rewards/' . $fileName;
    }
}

if (!function_exists('reward_delete_uploaded_image')) {
    // Hapus gambar reward lama kalau diganti atau kalau transaksi DB gagal
    function reward_delete_uploaded_image(?string $relativeAssetPath): void
    {
        if ($relativeAssetPath === null || $relativeAssetPath === '') {
            return;
        }

        if (!str_starts_with($relativeAssetPath, 'uploads/rewards/')) {
            return;
        }

        $fullPath = dirname(__DIR__, 2) . '/public/assets/' . $relativeAssetPath;
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}

if (!function_exists('reward_validate_form_input')) {
    // Validasi seluruh isian form buat/edit reward sesuai aturan tabel rewards (016)
    function reward_validate_form_input(array $post, string $roleName): array
    {
        $old = [
            'category_id'                 => trim((string) ($post['category_id'] ?? '')),
            'name'                        => trim((string) ($post['name'] ?? '')),
            'description'                 => trim((string) ($post['description'] ?? '')),
            'terms_conditions'            => trim((string) ($post['terms_conditions'] ?? '')),
            'reward_type'                 => trim((string) ($post['reward_type'] ?? 'Physical')),
            'fulfillment_method'          => $roleName === 'Admin'
                ? trim((string) ($post['fulfillment_method'] ?? 'digital_voucher'))
                : 'partner_location',
            'fulfillment_instructions'    => trim((string) ($post['fulfillment_instructions'] ?? '')),
            'points_price'                => trim((string) ($post['points_price'] ?? '')),
            'stock_quantity'              => trim((string) ($post['stock_quantity'] ?? '')),
            'max_redemptions_per_user'    => trim((string) ($post['max_redemptions_per_user'] ?? '')),
            'max_quantity_per_redemption' => trim((string) ($post['max_quantity_per_redemption'] ?? '')),
            'min_level_id'                => trim((string) ($post['min_level_id'] ?? '')),
            'voucher_validity_days'       => trim((string) ($post['voucher_validity_days'] ?? '30')),
            'starts_at'                   => trim((string) ($post['starts_at'] ?? '')),
            'ends_at'                     => trim((string) ($post['ends_at'] ?? '')),
            'is_featured'                 => $roleName === 'Admin' && (($post['is_featured'] ?? '') === '1'),
            'change_reason'               => trim((string) ($post['change_reason'] ?? '')),
        ];

        $errors = [];

        $categoryId = filter_var($old['category_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($categoryId === false) {
            $errors['category_id'] = 'Pilih kategori reward yang valid.';
        }

        if ($old['name'] === '' || mb_strlen($old['name']) > 150) {
            $errors['name'] = 'Nama reward wajib diisi (maksimal 150 karakter).';
        }
        if ($old['description'] === '' || mb_strlen($old['description']) < 15) {
            $errors['description'] = 'Deskripsi reward wajib diisi (minimal 15 karakter).';
        }
        if ($old['terms_conditions'] === '' || mb_strlen($old['terms_conditions']) < 10) {
            $errors['terms_conditions'] = 'Syarat & ketentuan penukaran wajib diisi (minimal 10 karakter).';
        }

        if (!in_array($old['reward_type'], RewardRepository::VALID_TYPES, true)) {
            $errors['reward_type'] = 'Jenis reward tidak valid.';
        }

        $allowedMethods = $roleName === 'Admin'
            ? RewardRepository::VALID_FULFILLMENT_METHODS
            : ['partner_location'];
        if (!in_array($old['fulfillment_method'], $allowedMethods, true)) {
            $errors['fulfillment_method'] = 'Metode pemenuhan reward tidak valid.';
        }

        $pointsPrice = filter_var($old['points_price'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($pointsPrice === false) {
            $errors['points_price'] = 'Harga poin wajib berupa angka bulat lebih dari 0.';
        }

        $stockQty = null;
        if ($old['stock_quantity'] !== '') {
            $sInt = filter_var($old['stock_quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 4294967295]]);
            if ($sInt === false) {
                $errors['stock_quantity'] = 'Stok harus berupa angka bulat >= 0 (kosongkan jika stok tidak terbatas).';
            } else {
                $stockQty = (int) $sInt;
            }
        }

        $maxPerUser = null;
        if ($old['max_redemptions_per_user'] !== '') {
            $uInt = filter_var($old['max_redemptions_per_user'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
            if ($uInt === false) {
                $errors['max_redemptions_per_user'] = 'Batas per pengguna harus angka bulat positif (atau kosongkan).';
            } else {
                $maxPerUser = (int) $uInt;
            }
        }

        $maxPerTx = null;
        if ($old['max_quantity_per_redemption'] !== '') {
            $tInt = filter_var($old['max_quantity_per_redemption'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 4294967295]]);
            if ($tInt === false) {
                $errors['max_quantity_per_redemption'] = 'Batas per transaksi harus angka bulat positif (atau kosongkan).';
            } else {
                $maxPerTx = (int) $tInt;
            }
        }

        $minLevelId = null;
        if ($old['min_level_id'] !== '') {
            $lInt = filter_var($old['min_level_id'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($lInt === false) {
                $errors['min_level_id'] = 'Syarat level minimum tidak valid.';
            } else {
                $minLevelId = (int) $lInt;
            }
        }

        $validityDays = filter_var($old['voucher_validity_days'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 3650]]);
        if ($validityDays === false) {
            $errors['voucher_validity_days'] = 'Masa berlaku kode voucher wajib minimal 1 hari.';
        }

        $startsUtc = null;
        if ($old['starts_at'] !== '') {
            $startsUtc = reward_local_to_utc($old['starts_at']);
            if ($startsUtc === null) {
                $errors['starts_at'] = 'Format tanggal mulai promosi tidak valid.';
            }
        }

        $endsUtc = null;
        if ($old['ends_at'] !== '') {
            $endsUtc = reward_local_to_utc($old['ends_at']);
            if ($endsUtc === null) {
                $errors['ends_at'] = 'Format tanggal berakhir promosi tidak valid.';
            }
        }

        if ($startsUtc !== null && $endsUtc !== null && $endsUtc <= $startsUtc) {
            $errors['ends_at'] = 'Tanggal berakhir promosi harus lebih besar dari tanggal mulai promosi.';
        }

        $clean = [
            'category_id'                 => $categoryId !== false ? (int) $categoryId : 0,
            'name'                        => $old['name'],
            'description'                 => $old['description'],
            'terms_conditions'            => $old['terms_conditions'],
            'reward_type'                 => $old['reward_type'],
            'fulfillment_method'          => $old['fulfillment_method'],
            'fulfillment_instructions'    => $old['fulfillment_instructions'] !== '' ? $old['fulfillment_instructions'] : null,
            'points_price'                => $pointsPrice !== false ? (int) $pointsPrice : 0,
            'stock_quantity'              => $stockQty,
            'max_redemptions_per_user'    => $maxPerUser,
            'max_quantity_per_redemption' => $maxPerTx,
            'min_level_id'                => $minLevelId,
            'voucher_validity_days'       => $validityDays !== false ? (int) $validityDays : 30,
            'starts_at'                   => $startsUtc,
            'ends_at'                     => $endsUtc,
            'is_featured'                 => $old['is_featured'] ? 1 : 0,
            'change_reason'               => $old['change_reason'] !== '' ? mb_substr($old['change_reason'], 0, 255) : null,
        ];

        return [
            'errors' => $errors,
            'old'    => $old,
            'clean'  => $clean,
        ];
    }
}
