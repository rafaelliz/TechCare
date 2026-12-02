<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$pageTitle = 'Data Pelanggan'; $activeMenu = 'pelanggan'; $crumbs = [['Data Pelanggan', null]];

$kw = trim((string)($_GET['q'] ?? '')); $l = '%' . $kw . '%';
$where = $kw !== '' ? 'WHERE p.nama LIKE ? OR p.no_telepon LIKE ? OR p.email LIKE ? OR p.alamat LIKE ?' : '';
$par = $kw !== '' ? [$l, $l, $l, $l] : [];
[$page, $pages, $off, $lim] = paginate((int)q("SELECT COUNT(*) FROM pelanggan p $where", $par)->fetchColumn(), 8);
$rows = q("SELECT p.*, (SELECT COUNT(*) FROM perangkat d WHERE d.id_pelanggan = p.id_pelanggan) AS jml_perangkat
          FROM pelanggan p $where ORDER BY p.id_pelanggan DESC LIMIT $lim OFFSET $off", $par)->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<section class="card reveal">
  <div class="card-head"><h3>Daftar Pelanggan</h3>
    <div class="head-tools">
      <form method="get" class="mini-search"><i data-lucide="search"></i><input type="search" name="q" value="<?= e($kw) ?>" placeholder="Cari pelanggan…"></form>
      <button class="btn btn-primary" type="button" data-modal-open="modal-form" data-action="tambah" data-title="Tambah Pelanggan"><i data-lucide="plus"></i>Tambah</button>
    </div></div>
  <?php if ($rows): ?>
  <div class="table-wrap"><table class="table"><thead><tr><th>#</th><th>Nama</th><th>Telepon</th><th>Email</th><th>Alamat</th><th>Perangkat</th><th>Aksi</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= (int)$r['id_pelanggan'] ?></td><td><b><?= e($r['nama']) ?></b></td><td><?= e($r['no_telepon']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['alamat']) ?></td>
        <td><span class="badge badge-menunggu"><?= (int)$r['jml_perangkat'] ?></span></td>
        <td><div class="row-actions">
          <button class="btn btn-sm btn-soft" type="button" data-modal-open="modal-form" data-action="ubah" data-title="Edit Pelanggan"
            data-fill='<?= e(json_encode(['id' => $r['id_pelanggan'], 'nama' => $r['nama'], 'no_telepon' => $r['no_telepon'], 'email' => $r['email'], 'alamat' => $r['alamat']])) ?>'><i data-lucide="pencil"></i>Edit</button>
          <button class="btn btn-sm btn-danger" type="button" data-modal-open="modal-hapus" data-fill='<?= e(json_encode(['id' => $r['id_pelanggan']])) ?>' data-text="<?= e($r['nama']) ?>"><i data-lucide="trash-2"></i>Hapus</button>
        </div></td></tr>
    <?php endforeach; ?></tbody></table></div>
  <?php else: ?><div class="empty"><i data-lucide="users"></i><p>Belum ada data pelanggan.</p></div><?php endif; ?>
  <?= pagination($page, $pages) ?>
</section>

<div class="modal" id="modal-form"><div class="modal-box">
  <div class="modal-head"><h3 data-modal-title>Pelanggan</h3><button class="icon-btn" data-modal-close type="button"><i data-lucide="x"></i></button></div>
  <form method="post" action="proses.php" data-loading data-validate>
    <?= csrf_field() ?><input type="hidden" name="action" value="tambah"><input type="hidden" name="id" value="">
    <div class="modal-body">
      <div class="field"><label>Nama Pelanggan</label><input name="nama" required maxlength="100"></div>
      <div class="field"><label>No. Telepon</label><input name="no_telepon" required maxlength="20" pattern="[0-9+\-\s]{6,20}" title="Hanya angka, +, - (6–20 karakter)"></div>
      <div class="field"><label>Email</label><input type="email" name="email" required maxlength="100"></div>
      <div class="field"><label>Alamat</label><textarea name="alamat" rows="3" required></textarea></div>
    </div>
    <div class="modal-foot"><button class="btn btn-ghost" type="button" data-modal-close>Batal</button><button class="btn btn-primary" type="submit"><span class="btn-label">Simpan</span><span class="spinner"></span></button></div>
  </form>
</div></div>
<div class="modal" id="modal-hapus"><div class="modal-box sm">
  <div class="modal-head"><h3>Hapus Pelanggan?</h3></div>
  <form method="post" action="proses.php" data-loading>
    <?= csrf_field() ?><input type="hidden" name="action" value="hapus"><input type="hidden" name="id" value="">
    <div class="modal-body"><p>Pelanggan <b data-modal-text></b> akan dihapus. Pelanggan yang masih memiliki perangkat tidak dapat dihapus.</p></div>
    <div class="modal-foot"><button class="btn btn-ghost" type="button" data-modal-close>Batal</button><button class="btn btn-danger" type="submit"><span class="btn-label">Ya, Hapus</span><span class="spinner"></span></button></div>
  </form>
</div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
