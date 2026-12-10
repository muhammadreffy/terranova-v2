<?php

declare(strict_types=1);

// Halaman Admin untuk mengelola Master Level, Kategori Badge, Badge, dan Kriteria Badge.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$gamiRepo    = new GamificationRepository($pdo);
$evCatRepo   = new EventCategoryRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

$validTabs = ['levels', 'badge_categories', 'badges'];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $returnTab   = in_array($_POST['return_tab'] ?? '', $validTabs, true) ? (string) $_POST['return_tab'] : 'levels';
    $redirectUrl = '/dashboard/admin-gamification.php?tab=' . urlencode($returnTab);

    if (!verify_csrf_token($_POST['_csrf_token'] ?? null)) {
        setFlashError('Token keamanan tidak valid. Silakan coba lagi.');
        redirect($redirectUrl);
    }

    $action = trim((string) ($_POST['action'] ?? ''));

    // --- AKSI MASTER LEVEL ---
    if ($action === 'create_level' || $action === 'update_level') {
        $name      = trim((string) ($_POST['name'] ?? ''));
        $desc      = trim((string) ($_POST['description'] ?? ''));
        $minPtsRaw = trim((string) ($_POST['min_total_points'] ?? '0'));
        $minPts    = filter_var($minPtsRaw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
        $isActive  = ($_POST['is_active'] ?? '1') === '1';

        if ($name === '' || mb_strlen($name) > 100 || $minPts === false) {
            setFlashError('Nama level (maks. 100 karakter) dan minimum poin (>= 0) wajib valid.');
            redirect($redirectUrl);
        }

        $uploadedImg = null;
        $hasUpload   = isset($_FILES['image']) && (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if ($hasUpload) {
            try {
                $uploadedImg = profile_handle_image_upload($_FILES['image'], 'levels', 'ikon level');
            } catch (RuntimeException $e) {
                setFlashError($e->getMessage());
                redirect($redirectUrl);
            }
        }

        try {
            if ($action === 'create_level') {
                $imgPath = $uploadedImg ?? 'https://images.unsplash.com/photo-1501004318641-b39e6451bec6?auto=format&fit=crop&w=400&q=80';
                $gamiRepo->createLevel($name, $desc !== '' ? $desc : null, $imgPath, (int) $minPts, $isActive);
                setFlashSuccess('Level baru berhasil ditambahkan.');
            } else {
                $lvlId = filter_var($_POST['level_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($lvlId === false) {
                    throw new RuntimeException('ID level tidak valid.');
                }
                $existing = $gamiRepo->findLevelById((int) $lvlId);
                if ($existing === null) {
                    throw new RuntimeException('Data level tidak ditemukan.');
                }
                $imgPath = $uploadedImg ?? (string) $existing['image'];
                $gamiRepo->updateLevel((int) $lvlId, $name, $desc !== '' ? $desc : null, $imgPath, (int) $minPts, $isActive);
                if ($uploadedImg !== null) {
                    profile_delete_uploaded_file((string) $existing['image'], 'levels');
                }
                setFlashSuccess('Perubahan level berhasil disimpan.');
            }
        } catch (RuntimeException $e) {
            profile_delete_uploaded_file($uploadedImg, 'levels');
            setFlashError($e->getMessage());
        } catch (Throwable) {
            profile_delete_uploaded_file($uploadedImg, 'levels');
            setFlashError('Terjadi kesalahan sistem saat menyimpan level.');
        }

        redirect($redirectUrl);
    }

    if ($action === 'delete_level') {
        $lvlId = filter_var($_POST['level_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($lvlId === false) {
            setFlashError('ID level tidak valid.');
            redirect($redirectUrl);
        }
        try {
            $oldImg = $gamiRepo->deleteLevelIfUnused((int) $lvlId);
            profile_delete_uploaded_file($oldImg, 'levels');
            setFlashSuccess('Level berhasil dihapus permanen.');
        } catch (RuntimeException $e) {
            setFlashError($e->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan saat menghapus level.');
        }
        redirect($redirectUrl);
    }

    // --- AKSI KATEGORI BADGE ---
    if ($action === 'create_badge_cat' || $action === 'update_badge_cat') {
        $name     = trim((string) ($_POST['name'] ?? ''));
        $desc     = trim((string) ($_POST['description'] ?? ''));
        $isActive = ($_POST['is_active'] ?? '1') === '1';

        if ($name === '' || mb_strlen($name) > 100) {
            setFlashError('Nama kategori badge wajib diisi (maksimal 100 karakter).');
            redirect($redirectUrl);
        }

        try {
            if ($action === 'create_badge_cat') {
                $gamiRepo->createBadgeCategory($name, $desc !== '' ? $desc : null, $isActive);
                setFlashSuccess('Kategori badge baru berhasil ditambahkan.');
            } else {
                $catId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($catId === false) {
                    throw new RuntimeException('ID kategori badge tidak valid.');
                }
                $gamiRepo->updateBadgeCategory((int) $catId, $name, $desc !== '' ? $desc : null, $isActive);
                setFlashSuccess('Kategori badge berhasil diperbarui.');
            }
        } catch (RuntimeException $e) {
            setFlashError($e->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan saat menyimpan kategori badge.');
        }
        redirect($redirectUrl);
    }

    if ($action === 'delete_badge_cat') {
        $catId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($catId === false) {
            setFlashError('ID kategori badge tidak valid.');
            redirect($redirectUrl);
        }
        try {
            $gamiRepo->deleteBadgeCategoryIfUnused((int) $catId);
            setFlashSuccess('Kategori badge berhasil dihapus.');
        } catch (RuntimeException $e) {
            setFlashError($e->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan saat menghapus kategori badge.');
        }
        redirect($redirectUrl);
    }

    // --- AKSI BADGE & KRITERIA ---
    if ($action === 'create_badge' || $action === 'update_badge') {
        $catId       = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $name        = trim((string) ($_POST['name'] ?? ''));
        $desc        = trim((string) ($_POST['description'] ?? ''));
        $logic       = strtoupper(trim((string) ($_POST['criteria_logic'] ?? 'AND')));
        $isActive    = ($_POST['is_active'] ?? '1') === '1';

        if ($catId === false || $name === '' || mb_strlen($name) > 150 || $desc === '') {
            setFlashError('Kategori, nama badge (maks. 150 karakter), dan deskripsi wajib diisi.');
            redirect($redirectUrl);
        }

        $uploadedImg = null;
        $hasUpload   = isset($_FILES['image']) && (int) ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
        if ($hasUpload) {
            try {
                $uploadedImg = profile_handle_image_upload($_FILES['image'], 'badges', 'ikon badge');
            } catch (RuntimeException $e) {
                setFlashError($e->getMessage());
                redirect($redirectUrl);
            }
        }

        try {
            if ($action === 'create_badge') {
                $critType  = trim((string) ($_POST['criteria_type'] ?? 'completed_events'));
                $threshold = filter_var($_POST['threshold'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                $evCatId   = filter_var($_POST['event_category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($threshold === false) {
                    throw new RuntimeException('Target kriteria (threshold) wajib berupa angka bulat > 0.');
                }

                $imgPath = $uploadedImg ?? 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=400&q=80';
                $gamiRepo->createBadgeWithInitialCriterion(
                    (int) $catId,
                    $name,
                    $desc,
                    $imgPath,
                    $logic,
                    $isActive,
                    $critType,
                    (int) $threshold,
                    $evCatId !== false ? (int) $evCatId : null
                );
                setFlashSuccess('Badge baru beserta kriteria awalnya berhasil ditambahkan.');
            } else {
                $badgeId = filter_var($_POST['badge_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
                if ($badgeId === false) {
                    throw new RuntimeException('ID badge tidak valid.');
                }
                $existing = $gamiRepo->findBadgeByIdWithCriteria((int) $badgeId);
                if ($existing === null) {
                    throw new RuntimeException('Data badge tidak ditemukan.');
                }
                $imgPath = $uploadedImg ?? (string) $existing['image'];
                $gamiRepo->updateBadge((int) $badgeId, (int) $catId, $name, $desc, $imgPath, $logic, $isActive);
                if ($uploadedImg !== null) {
                    profile_delete_uploaded_file((string) $existing['image'], 'badges');
                }
                setFlashSuccess('Perubahan badge berhasil disimpan.');
            }
        } catch (RuntimeException $e) {
            profile_delete_uploaded_file($uploadedImg, 'badges');
            setFlashError($e->getMessage());
        } catch (Throwable) {
            profile_delete_uploaded_file($uploadedImg, 'badges');
            setFlashError('Terjadi kesalahan sistem saat menyimpan badge.');
        }

        redirect($redirectUrl);
    }

    if ($action === 'add_criterion') {
        $badgeId   = filter_var($_POST['badge_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $critType  = trim((string) ($_POST['criteria_type'] ?? 'completed_events'));
        $threshold = filter_var($_POST['threshold'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $evCatId   = filter_var($_POST['event_category_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($badgeId === false || $threshold === false) {
            setFlashError('Data badge dan target kriteria (> 0) wajib valid.');
            redirect($redirectUrl);
        }

        try {
            $gamiRepo->addBadgeCriterion(
                (int) $badgeId,
                $critType,
                (int) $threshold,
                $evCatId !== false ? (int) $evCatId : null
            );
            setFlashSuccess('Kriteria badge berhasil ditambahkan.');
        } catch (RuntimeException $e) {
            setFlashError($e->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan saat menambahkan kriteria badge.');
        }
        redirect($redirectUrl . '&edit_badge=' . (int) $badgeId);
    }

    if ($action === 'delete_criterion') {
        $critId  = filter_var($_POST['criterion_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $badgeId = filter_var($_POST['badge_id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]) ?: 0;
        if ($critId === false) {
            setFlashError('ID kriteria tidak valid.');
            redirect($redirectUrl);
        }
        try {
            $gamiRepo->deleteBadgeCriterion((int) $critId);
            setFlashSuccess('Kriteria badge berhasil dihapus.');
        } catch (RuntimeException $e) {
            setFlashError($e->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan saat menghapus kriteria badge.');
        }
        redirect($redirectUrl . ($badgeId > 0 ? '&edit_badge=' . $badgeId : ''));
    }

    if ($action === 'delete_badge') {
        $badgeId = filter_var($_POST['badge_id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($badgeId === false) {
            setFlashError('ID badge tidak valid.');
            redirect($redirectUrl);
        }
        try {
            $oldImg = $gamiRepo->deleteBadgeIfUnused((int) $badgeId);
            profile_delete_uploaded_file($oldImg, 'badges');
            setFlashSuccess('Badge berhasil dihapus permanen.');
        } catch (RuntimeException $e) {
            setFlashError($e->getMessage());
        } catch (Throwable) {
            setFlashError('Terjadi kesalahan saat menghapus badge.');
        }
        redirect($redirectUrl);
    }

    setFlashError('Permintaan aksi gamifikasi tidak dikenali.');
    redirect($redirectUrl);
}

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$activeTab = in_array($_GET['tab'] ?? '', $validTabs, true) ? (string) $_GET['tab'] : 'levels';

$levelsList      = $gamiRepo->getAllLevelsWithUserCount();
$badgeCategories = $gamiRepo->getAllBadgeCategories(false);
$badgesList      = $gamiRepo->getAllBadgesWithDetails();
$eventCategories = $evCatRepo->getAll(true);

$editLevelId = filter_var($_GET['edit_level'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$editingLevel = $editLevelId !== false ? $gamiRepo->findLevelById((int) $editLevelId) : null;

$editCatId = filter_var($_GET['edit_cat'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$editingCat = $editCatId !== false ? $gamiRepo->findBadgeCategoryById((int) $editCatId) : null;

$editBadgeId = filter_var($_GET['edit_badge'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$editingBadge = $editBadgeId !== false ? $gamiRepo->findBadgeByIdWithCriteria((int) $editBadgeId) : null;

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Level & Badge — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-gamification.php';
