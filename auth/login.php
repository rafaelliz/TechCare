<?php
require_once __DIR__ . '/../includes/auth.php';
if (current_user()) { redirect(home_path(current_user()['role'])); }

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = post('username');
    $password = (string)($_POST['password'] ?? '');
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        $error = 'Sesi formulir kedaluwarsa. Muat ulang halaman.';
    } elseif ($username === '' || $password === '') {
        $error = 'Username/email dan password wajib diisi.';
    } else {
        $u = q('SELECT * FROM users WHERE username = ? OR email = ?', [$username, $username])->fetch();
        if (!$u || !password_verify($password, $u['password'])) {
            $error = 'Username/email atau password salah.';
        } elseif ($u['status_akun'] !== 'aktif') {
            $error = 'Akun Anda dinonaktifkan. Hubungi administrator.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user'] = ['id' => (int)$u['id_user'], 'nama' => $u['nama'], 'username' => $u['username'], 'role' => $u['role']];
            flash('success', 'Selamat datang kembali, ' . $u['nama'] . '!');
            redirect(home_path($u['role']));
        }
    }
}
$flashes = get_flashes();
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.className+=" js"</script>
<title>Login — TechCare</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= url('/assets/css/dashboard.css') ?>">
<link rel="stylesheet" href="<?= url('/assets/css/animation.css') ?>">
<link rel="stylesheet" href="<?= url('/assets/css/responsive.css') ?>">
</head>
<body class="login-body is-loading" data-base="<?= e(BASE_URL) ?>">
<div class="bg-shapes" aria-hidden="true"><span></span><span></span><span></span></div>
<div class="login-wrap page-enter">
  <section class="login-brand">
    <span class="logo-mark lg"><i data-lucide="cpu"></i></span>
    <h1>TechCare</h1>
    <p>Sistem Informasi Manajemen Servis dan Perbaikan Komputer. Kelola pelanggan, perangkat, penugasan teknisi, dan laporan dalam satu tempat.</p>
    <ul>
      <li><i data-lucide="check-circle"></i>Pantau status servis secara langsung</li>
      <li><i data-lucide="check-circle"></i>Riwayat perubahan status tercatat otomatis</li>
      <li><i data-lucide="check-circle"></i>Laporan siap cetak</li>
    </ul>
  </section>
  <section class="login-card glass">
    <h2>Masuk ke akun</h2>
    <p class="muted">Gunakan username dan password Anda.</p>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><i data-lucide="alert-circle"></i><?= e($error) ?></div><?php endif; ?>
    <?php foreach ($flashes as $f): ?><div class="alert alert-<?= e($f['type']) ?>"><i data-lucide="<?= $f['type'] === 'success' ? 'check-circle' : 'alert-circle' ?>"></i><?= e($f['msg']) ?></div><?php endforeach; ?>
    <form method="post" id="loginForm" novalidate data-loading>
      <?= csrf_field() ?>
      <div class="field"><label for="username">Username atau Email</label>
        <div class="input-icon"><i data-lucide="user"></i><input id="username" name="username" value="<?= e($username) ?>" autocomplete="username" required autofocus></div>
        <small class="err" data-err="username"></small></div>
      <div class="field"><label for="password">Password</label>
        <div class="input-icon"><i data-lucide="lock"></i><input id="password" type="password" name="password" autocomplete="current-password" required>
          <button type="button" class="eye" id="togglePw" aria-label="Tampilkan password"><i data-lucide="eye"></i></button></div>
        <small class="err" data-err="password"></small></div>
      <button class="btn btn-primary btn-block" type="submit"><span class="btn-label">Masuk</span><span class="spinner"></span></button>
    </form>
  </section>
</div>
<script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
<script src="<?= url('/assets/js/main.js') ?>"></script>
<script src="<?= url('/assets/js/animation.js') ?>"></script>
</body>
</html>
