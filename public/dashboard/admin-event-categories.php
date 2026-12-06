<?php

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$categoryRepo = new EventCategoryRepository($pdo);
$adminRepo    = new AdminDashboardRepository($pdo);
$adminUserId  = (int) $_SESSION['user_id'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.');
        redirect('/dashboard/admin-event-categories.php');
    }

    $action = trim((string) ($_POST['action'] ?? ''));

    if ($action === 'create' || $action === 'update') {
        $name        = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $isActive    = ((string) ($_POST['is_active'] ?? '1')) === '1';
        $categoryId  = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        $old = [
            'name'        => $name,
            'description' => $description,
            'is_active'   => $isActive ? '1' : '0',
            'category_id' => $categoryId !== false ? (string) $categoryId : '',
            'form_mode'   => $action,
        ];

        if ($name === '' || mb_strlen($name) > 100) {
            setFlashError('Nama kategori wajib diisi (maksimal 100 karakter).', $old);
            redirect('/dashboard/admin-event-categories.php' . ($action === 'update' && $categoryId !== false ? '?edit=' . $categoryId : ''));
        }

        if ($description !== '' && mb_strlen($description) > 255) {
            setFlashError('Deskripsi kategori maksimal 255 karakter.', $old);
            redirect('/dashboard/admin-event-categories.php' . ($action === 'update' && $categoryId !== false ? '?edit=' . $categoryId : ''));
        }

        $cleanDesc = $description !== '' ? $description : null;

        try {
            if ($action === 'create') {
                $categoryRepo->create($name, $cleanDesc, $isActive);
                setFlashSuccess("Kategori \"{$name}\" berhasil ditambahkan.");
            } else {
                if ($categoryId === false) {
                    throw new RuntimeException('ID kategori tidak valid.');
                }
                $categoryRepo->update((int) $categoryId, $name, $cleanDesc, $isActive);
                setFlashSuccess("Kategori \"{$name}\" berhasil diperbarui.");
            }
        } catch (RuntimeException $exception) {
            setFlashError($exception->getMessage(), $old);
            redirect('/dashboard/admin-event-categories.php' . ($action === 'update' && $categoryId !== false ? '?edit=' . $categoryId : ''));
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan sistem saat menyimpan kategori.', $old);
        }

        redirect('/dashboard/admin-event-categories.php');
    }

    if ($action === 'toggle' || $action === 'delete') {
        $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($categoryId === false) {
            setFlashError('ID kategori tidak valid.');
            redirect('/dashboard/admin-event-categories.php');
        }

        try {
            if ($action === 'toggle') {
                $nowActive = $categoryRepo->toggleActive((int) $categoryId);
                setFlashSuccess($nowActive ? 'Kategori berhasil diaktifkan kembali.' : 'Kategori berhasil dinonaktifkan.');
            } else {
                $categoryRepo->deleteIfUnused((int) $categoryId);
                setFlashSuccess('Kategori kegiatan berhasil dihapus.');
            }
        } catch (RuntimeException $exception) {
            setFlashError($exception->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan sistem saat memproses kategori.');
        }

        redirect('/dashboard/admin-event-categories.php');
    }

    setFlashError('Aksi tidak dikenali.');
    redirect('/dashboard/admin-event-categories.php');
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;
$oldInput     = isset($flash['old']) && is_array($flash['old']) ? $flash['old'] : [];

$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$editingCategory = $editId !== false ? $categoryRepo->findById((int) $editId) : null;

$categories = $categoryRepo->getAll(false);
extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Kategori Kegiatan — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-event-categories.php';
