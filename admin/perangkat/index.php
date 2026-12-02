<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$pageTitle = 'Data Perangkat'; $activeMenu = 'perangkat'; $crumbs = [['Data Perangkat', null]];

$kw = trim((string)($_GET['q'] ?? '')); $l = '%' . $kw . '%';
$where = $kw !== '' ? 'WHERE d.merek LIKE ? OR d.model LIKE ? OR d.nomor_seri LIKE ? OR d.jenis_perangkat LIKE ? OR p.nama LIKE ?' : '';
$par = $kw !== '' ? [$l, $l, $l, $l, $l] : [];
$from = 'FROM perangkat d JOIN pelanggan p ON p.id_pelanggan = d.id_pelanggan';
[$page, $pages, $off, $lim] = paginate((int)q("SELECT COUNT(*) $from $where", $par)->fetchColumn(), 8);
$rows = q("SELECT d.*, p.nama AS pemilik, (SELECT COUNT(*) FROM servis s WHERE s.id_perangkat = d.id_perangkat) AS jml_servis
          $from $where ORDER BY d.id_perangkat DESC LIMIT $lim OFFSET $off", $par)->fetchAll();
$pelanggan = q('SELECT id_pelanggan, nama FROM pelanggan ORDER BY nama')->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<section class="card reveal">
  <div class="card-head"><h3>Daftar Perangkat</h3>
    <div class="head-tools">
      <form method="get" class="mini-search"><i data-lucide="search"></i><input type="search" name="q" value="<?= e($kw) ?>" placeholder="Cari perangkat / pemilik…"></form>
      <button class="btn btn-primary" type="button" data-modal-open="modal-form" data-action="tambah" data-title="Tambah Perangkat" <?= $pelanggan ? '' : 'disabled title="Tambahkan pelanggan terlebih dahulu"' ?>><i data-lucide="plus"></i>Tambah</button>
    </div></div>
  <?php if ($rows): ?>
  <div class="table-wrap"><table class="table"><thead><tr><th>#</th><th>Perangkat</th><th>No. Seri</th><th>Pemilik</th><th>Spesifikasi</th><th>Servis</th><th>Aksi</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= (int)$r['id_perangkat'] ?></td>
        <td><b><?= e($r['jenis_perangkat']) ?></b><small class="sub"><?= e($r['merek'] . ' ' . $r['model']) ?></small></td>
        <td><?= e($r['nomor_seri'] ?: '-') ?></td><td><?= e($r['pemilik']) ?></td><td><?= e($r['spesifikasi'] ?: '-') ?></td>
        <td><span class="badge badge-menunggu"><?= (int)$r['jml_servis'] ?></span></td>
        <td><div class="row-actions">
          <button class="btn btn-sm btn-soft" type="button" data-modal-open="modal-form" data-action="ubah" data-title="Edit Perangkat"
            data-fill='<?= e(json_encode(['id' => $r['id_perangkat'], 'id_pelanggan' => $r['id_pelanggan'], 'jenis_perangkat' => $r['jenis_perangkat'], 'merek' => $r['merek'], 'model' => $r['model'], 'nomor_seri' => $r['nomor_seri'], 'spesifikasi' => $r['spesifikasi']])) ?>'><i data-lucide="pencil"></i>Edit</button>
          <button class="btn btn-sm btn-danger" type="button" data-modal-open="modal-hapus" data-fill='<?= e(json_encode(['id' => $r['id_perangkat']])) ?>' data-text="<?= e($r['merek'] . ' ' . $r['model']) ?>"><i data-lucide="trash-2"></i>Hapus</button>
        </div></td></tr>
    <?php endforeach; ?></tbody></table></div>
  <?php else: ?><div class="empty"><i data-lucide="laptop"></i><p>Belum ada data perangkat.</p></div><?php endif; ?>
  <?= pagination($page, $pages) ?>
</section>

<div class="modal" id="modal-form"><div class="modal-box">
  <div class="modal-head"><h3 data-modal-title>Perangkat</h3><button class="icon-btn" data-modal-close type="button"><i data-lucide="x"></i></button></div>
  <form method="post" action="proses.php" data-loading data-validate>
    <?= csrf_field() ?><input type="hidden" name="action" value="tambah"><input type="hidden" name="id" value="">
    <div class="modal-body">
      <div class="field"><label>Pelanggan Pemilik</label><select name="id_pelanggan" required><option value="">— Pilih pelanggan —</option>
        <?php foreach ($pelanggan as $p): ?><option value="<?= (int)$p['id_pelanggan'] ?>"><?= e($p['nama']) ?></option><?php endforeach; ?></select></div>
      <div class="grid-2">
        <div class="field"><label>Jenis Perangkat</label><input name="jenis_perangkat" list="jenis" required maxlength="50" placeholder="Laptop, PC Desktop…">
          <datalist id="jenis"><option>Laptop</option><option>PC Desktop</option><option>All-in-One</option><option>Printer</option><option>Monitor</option></datalist></div>
        <div class="field"><label>Merek</label><input name="merek" required maxlength="50"></div>
      </div>
      <div class="grid-2">
        <div class="field"><label>Model</label><input name="model" required maxlength="100"></div>
        <div class="field"><label>Nomor Seri</label><input name="nomor_seri" maxlength="100"></div>
      </div>
      <div class="field"><label>Spesifikasi</label><textarea name="spesifikasi" rows="3" placeholder="Contoh: Intel Core i5, RAM 8GB, SSD 256GB"></textarea></div>
    </div>
    <div class="modal-foot"><button class="btn btn-ghost" type="button" data-modal-close>Batal</button><button class="btn btn-primary" type="submit"><span class="btn-label">Simpan</span><span class="spinner"></span></button></div>
  </form>
</div></div>
<div class="modal" id="modal-hapus"><div class="modal-box sm">
  <div class="modal-head"><h3>Hapus Perangkat?</h3></div>
  <form method="post" action="proses.php" data-loading>
    <?= csrf_field() ?><input type="hidden" name="action" value="hapus"><input type="hidden" name="id" value="">
    <div class="modal-body"><p>Perangkat <b data-modal-text></b> akan dihapus. Perangkat yang sudah memiliki transaksi servis tidak dapat dihapus.</p></div>
    <div class="modal-foot"><button class="btn btn-ghost" type="button" data-modal-close>Batal</button><button class="btn btn-danger" type="submit"><span class="btn-label">Ya, Hapus</span><span class="spinner"></span></button></div>
  </form>
</div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
