<?php
require_once __DIR__ . '/../includes/auth.php';
require_login();
$user = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post('/auth/pengaturan.php');
    $nama = post('nama'); $lama = (string)($_POST['pw_lama'] ?? ''); $baru = (string)($_POST['pw_baru'] ?? ''); $konf = (string)($_POST['pw_konfirmasi'] ?? '');
    $row = q('SELECT password FROM users WHERE id_user = ?', [$user['id']])->fetch();
    if ($nama === '' || mb_strlen($nama) > 100) {
        flash('error', 'Nama wajib diisi (maksimal 100 karakter).');
    } elseif ($baru !== '' && (!password_verify($lama, $row['password']))) {
        flash('error', 'Password saat ini tidak sesuai.');
    } elseif ($baru !== '' && (strlen($baru) < 6 || $baru !== $konf)) {
        flash('error', 'Password baru minimal 6 karakter dan harus sama dengan konfirmasi.');
    } else {
        q('UPDATE users SET nama = ? WHERE id_user = ?', [$nama, $user['id']]);
        if ($baru !== '') { q('UPDATE users SET password = ? WHERE id_user = ?', [password_hash($baru, PASSWORD_DEFAULT), $user['id']]); }
        $_SESSION['user']['nama'] = $nama;
        flash('success', 'Pengaturan akun berhasil disimpan.');
    }
    redirect('/auth/pengaturan.php');
}
$pageTitle = 'Pengaturan'; $activeMenu = 'pengaturan'; $crumbs = [['Pengaturan', null]];
include __DIR__ . '/../includes/header.php';
?>
<section class="card reveal narrow">
  <div class="card-head"><h3>Pengaturan Akun</h3></div>
  <form method="post" data-loading>
    <?= csrf_field() ?>
    <div class="grid-2"><div class="field"><label>Username</label><input value="<?= e($user['username']) ?>" disabled></div>
    <div class="field"><label>Email</label><input value="<?= e(q('SELECT email FROM users WHERE id_user=?', [$user['id']])->fetchColumn()) ?>" disabled></div></div>
    <div class="field"><label for="nama">Nama Lengkap</label><input id="nama" name="nama" value="<?= e($user['nama']) ?>" required maxlength="100"></div>
    <hr class="sep"><p class="muted">Kosongkan bagian password jika tidak ingin mengubahnya.</p>
    <div class="field"><label>Password Saat Ini</label><input type="password" name="pw_lama" autocomplete="current-password"></div>
    <div class="grid-2">
      <div class="field"><label>Password Baru</label><input type="password" name="pw_baru" minlength="6" autocomplete="new-password"></div>
      <div class="field"><label>Konfirmasi Password</label><input type="password" name="pw_konfirmasi" autocomplete="new-password"></div>
    </div>
    <button class="btn btn-primary" type="submit"><span class="btn-label">Simpan Perubahan</span><span class="spinner"></span></button>
  </form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
