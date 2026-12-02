<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$pageTitle = 'Data Teknisi'; $activeMenu = 'teknisi'; $crumbs = [['Data Teknisi', null]];
$rows = q("SELECT u.*, COALESCE(SUM(s.status IN ('Menunggu','Sedang Diperiksa','Sedang Diperbaiki')),0) aktif,
        COALESCE(SUM(s.status IN ('Selesai','Diambil Pelanggan')),0) selesai, COUNT(s.id_servis) total
        FROM users u LEFT JOIN servis s ON s.id_teknisi = u.id_user WHERE u.role = 'teknisi'
        GROUP BY u.id_user ORDER BY u.status_akun, u.nama")->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="page-actions reveal"><p class="muted">Kelola akun teknisi dan pantau beban pekerjaannya.</p>
  <button class="btn btn-primary" type="button" data-modal-open="modal-form" data-action="tambah" data-title="Tambah Teknisi"><i data-lucide="plus"></i>Tambah Teknisi</button></div>
<div class="tech-grid">
<?php foreach ($rows as $i => $t): $on = $t['status_akun'] === 'aktif'; ?>
  <article class="card tech-card reveal <?= $on ? '' : 'off' ?>" style="--d:<?= $i * 60 ?>ms">
    <div class="tech-top"><span class="avatar lg"><?= e(initials($t['nama'])) ?></span>
      <div><h3><?= e($t['nama']) ?></h3><small class="muted">@<?= e($t['username']) ?> &bull; <?= e($t['email']) ?></small></div>
      <span class="badge <?= $on ? 'badge-selesai' : 'badge-diambil-pelanggan' ?>"><?= $on ? 'Aktif' : 'Nonaktif' ?></span></div>
    <div class="tech-stats"><div><b><?= (int)$t['aktif'] ?></b><small>Aktif</small></div><div><b><?= (int)$t['selesai'] ?></b><small>Selesai</small></div><div><b><?= (int)$t['total'] ?></b><small>Total</small></div></div>
    <div class="row-actions">
      <button class="btn btn-sm btn-soft" type="button" data-modal-open="modal-form" data-action="ubah" data-title="Edit Teknisi" data-fill='<?= e(json_encode(['id' => $t['id_user'], 'nama' => $t['nama'], 'username' => $t['username'], 'email' => $t['email'], 'no_telepon' => $t['no_telepon']])) ?>'><i data-lucide="pencil"></i>Edit</button>
      <form method="post" action="proses.php" data-loading><?= csrf_field() ?><input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= (int)$t['id_user'] ?>">
        <button class="btn btn-sm <?= $on ? 'btn-danger' : 'btn-primary' ?>" type="submit"><span class="btn-label"><?= $on ? 'Nonaktifkan' : 'Aktifkan' ?></span><span class="spinner"></span></button></form>
    </div>
  </article>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="card empty"><i data-lucide="wrench"></i><p>Belum ada teknisi.</p></div><?php endif; ?>
</div>

<div class="modal" id="modal-form"><div class="modal-box">
  <div class="modal-head"><h3 data-modal-title>Teknisi</h3><button class="icon-btn" data-modal-close type="button"><i data-lucide="x"></i></button></div>
  <form method="post" action="proses.php" data-loading data-validate>
    <?= csrf_field() ?><input type="hidden" name="action" value="tambah"><input type="hidden" name="id" value="">
    <div class="modal-body">
      <div class="field"><label>Nama Lengkap</label><input name="nama" required maxlength="100"></div>
      <div class="field"><label>Username</label><input name="username" required maxlength="50" pattern="[A-Za-z0-9_.]{3,50}" title="3–50 karakter: huruf, angka, _ atau ."></div>
      <div class="grid-2"><div class="field"><label>Email</label><input type="email" name="email" required maxlength="100"></div>
      <div class="field"><label>No. Telepon</label><input name="no_telepon" maxlength="20" pattern="[0-9+\-\s]{6,20}"></div></div>
      <div class="field"><label>Password <small class="muted" data-pw-hint>(wajib, min. 6 karakter)</small></label><input type="password" name="password" minlength="6" autocomplete="new-password"></div>
    </div>
    <div class="modal-foot"><button class="btn btn-ghost" type="button" data-modal-close>Batal</button><button class="btn btn-primary" type="submit"><span class="btn-label">Simpan</span><span class="spinner"></span></button></div>
  </form>
</div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
