<?php
require_once __DIR__ . '/../config/database.php';
if (session_status() === PHP_SESSION_NONE) {
    session_name('techcare');
    session_start();
}
require_once __DIR__ . '/functions.php';

function current_user(): ?array { return $_SESSION['user'] ?? null; }
function home_path(?string $role): string { return $role === 'admin' ? '/admin/dashboard.php' : '/teknisi/dashboard.php'; }

/** Wajib login & akun masih aktif. */
function require_login(): void
{
    $u = current_user();
    if (!$u) { redirect('/auth/login.php'); }
    $st = q('SELECT status_akun FROM users WHERE id_user = ?', [$u['id']])->fetchColumn();
    if ($st !== 'aktif') {
        session_unset(); session_destroy(); session_start();
        flash('error', 'Akun Anda tidak aktif atau tidak ditemukan.');
        redirect('/auth/login.php');
    }
}
/** Wajib login dengan role tertentu; selain itu dialihkan ke dashboard miliknya. */
function require_role(string $role): void
{
    require_login();
    if ($_SESSION['user']['role'] !== $role) {
        flash('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        redirect(home_path($_SESSION['user']['role']));
    }
}
