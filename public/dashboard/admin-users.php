<?php

declare(strict_types=1);

// Halaman Admin untuk melihat seluruh pengguna & partner terdaftar serta mencari atau mengedit profil mitra.

require_once __DIR__ . '/../../includes/bootstrap.php';

$requiredRole = 'Admin';
require_once __DIR__ . '/../../includes/guards/auth_guard.php';

$userRepo    = new UserRepository($pdo);
$adminUserId = (int) $_SESSION['user_id'];

$flash        = consumeFlash();
$flashError   = isset($flash['error']) && is_string($flash['error']) ? $flash['error'] : null;
$flashSuccess = isset($flash['success']) && is_string($flash['success']) ? $flash['success'] : null;

$allowedRoles = ['User', 'Partner'];
$requestedRole = trim((string) ($_GET['role'] ?? 'all'));
$roleFilter    = in_array($requestedRole, $allowedRoles, true) ? $requestedRole : 'all';
$dbRoleFilter  = $roleFilter !== 'all' ? $roleFilter : null;
$searchQuery   = trim((string) ($_GET['q'] ?? ''));

$roleCounts = $userRepo->getUserCountsByRoleForAdmin();
$usersList  = $userRepo->getUsersForAdmin($dbRoleFilter, $searchQuery);

extract(dashboard_admin_shell_data($pdo, $adminUserId), EXTR_SKIP);

$appName     = (string) ($appConfig['name'] ?? 'Terranova');
$pageTitle   = 'Pengguna & Partner — ' . $appName;
$showNavbar  = false;
$showFooter  = false;
$pageScripts = ['/assets/js/dashboard/index.js'];

require_once __DIR__ . '/../../views/dashboard/admin-users.php';
