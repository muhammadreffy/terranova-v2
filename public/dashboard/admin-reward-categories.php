<?php

declare(strict_types=1);

// Halaman Admin buat ngatur master kategori reward: tambah, ubah, aktif/nonaktif, dan hapus aman.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$catRepo     = new RewardCategoryRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $redirectUrl = '/dashboard/admin-reward-categories.php';

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action = trim((string) ($_POST['action'] ?? ''));

    if ($action === 'create' || $action === 'update') {
        $name        = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $isActive    = ($_POST['is_active'] ?? '1') === '1';
        $old         = ['name' => $name, 'description' => $description, 'is_active' => $isActive ? '1' : '0'];

        if ($name === '' || mb_strlen($name) > 100) {
            setFlashError('Nama kategori reward wajib diisi (maksimal 100 karakter).', $old);
            redirect($action === 'update' && !empty($_POST['category_id'])
                ? $redirectUrl . '?edit=' . (int) $_POST['category_id']
                : $redirectUrl);
        }

        if (mb_strlen($description) > 255) {
            setFlashError('Deskripsi kategori reward maksimal 255 karakter.', $old);
            redirect($action === 'update' && !empty($_POST['category_id'])
                ? $redirectUrl . '?edit=' . (int) $_POST['category_id']
                : $redirectUrl);
        }

        try {
            if ($action === 'create') {
                $catRepo->create($name, $description !== '' ? $description : null, $isActive);
                setFlashSuccess('Kategori reward baru berhasil ditambahkan.');
            } else {
                $catId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($catId === false) {
                    throw new RuntimeException('ID kategori reward tidak valid.');
                }
                $catRepo->update((int) $catId, $name, $description !== '' ? $description : null, $isActive);
                setFlashSuccess('Perubahan kategori reward berhasil disimpan.');
            }
        } catch (RuntimeException $exception) {
            setFlashError($exception->getMessage(), $old);
            redirect($action === 'update' && !empty($_POST['category_id'])
                ? $redirectUrl . '?edit=' . (int) $_POST['category_id']
                : $redirectUrl);
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan sistem saat menyimpan kategori reward.', $old);
            redirect($action === 'update' && !empty($_POST['category_id'])
                ? $redirectUrl . '?edit=' . (int) $_POST['category_id']
                : $redirectUrl);
        }

        redirect($redirectUrl);
    }

    $catId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($catId === false) {
        setFlashError('ID kategori reward tidak valid.');
        redirect($redirectUrl);
    }

    try {
        if ($action === 'toggle') {
            $nowActive = $catRepo->toggleActive((int) $catId);
            setFlashSuccess($nowActive ? 'Kategori reward diaktifkan.' : 'Kategori reward dinonaktifkan.');
        } elseif ($action === 'delete') {
            $catRepo->deleteIfUnused((int) $catId);
            setFlashSuccess('Kategori reward berhasil dihapus permanen.');
        } else {
            setFlashError('Aksi kategori reward tidak dikenali.');
        }
    } catch (RuntimeException $exception) {
        setFlashError($exception->getMessage());
    } catch (Throwable) {
        setFlashError('Terjadi kesalahan sistem saat memproses kategori reward.');
    }

    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$oldInput     = is_array($flash['old'] ?? null) ? $flash['old'] : [];

$editId          = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$editingCategory = $editId !== false ? $catRepo->findById((int) $editId) : null;
$categories      = $catRepo->getAll(false);

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Kategori Reward — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-reward-categories.php';
