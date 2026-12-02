<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$pageTitle = 'Transaksi Baru'; $activeMenu = 'servis';
$crumbs = [['Transaksi Servis', '/admin/servis/index.php'], ['Transaksi Baru', null]];
$pelanggan = q('SELECT id_pelanggan, nama FROM pelanggan ORDER BY nama')->fetchAll();
$perangkat = q('SELECT id_perangkat, id_pelanggan, jenis_perangkat, merek, model, spesifikasi FROM perangkat ORDER BY merek, model')->fetchAll();
$kategori  = q('SELECT id_kategori, nama_kategori FROM kategori_kerusakan ORDER BY id_kategori')->fetchAll();
$teknisi   = q("SELECT id_user, nama FROM users WHERE role='teknisi' AND status_akun='aktif' ORDER BY nama")->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<section class="card reveal narrow-lg">
  <div class="card-head"><h3>Form Transaksi Servis</h3><span class="badge badge-menunggu">Kode otomatis</span></div>
  <?php if (!$pelanggan || !$perangkat || !$teknisi || !$kategori): ?>
    <div class="alert alert-error"><i data-lucide="alert-circle"></i>Transaksi membutuhkan minimal satu pelanggan, satu perangkat, dan satu teknisi aktif.</div>
  <?php endif; ?>
  <form method="post" action="proses.php" data-loading data-validate id="formServis">
    <?= csrf_field() ?><input type="hidden" name="action" value="tambah">
    <div class="grid-2">
      <div class="field"><label>Kode Servis</label><input value="<?= e(generate_kode()) ?>" disabled><small class="muted">Dibuat otomatis saat disimpan.</small></div>
      <div class="field"><label>Tanggal Masuk</label><input type="date" name="tanggal_masuk" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required></div>
    </div>
    <div class="grid-2">
      <div class="field"><label>Pelanggan</label><select name="id_pelanggan" id="selPelanggan" required><option value="">— Pilih pelanggan —</option>
        <?php foreach ($pelanggan as $p): ?><option value="<?= (int)$p['id_pelanggan'] ?>"><?= e($p['nama']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Perangkat</label><select name="id_perangkat" id="selPerangkat" required disabled><option value="">— Pilih pelanggan dulu —</option>
        <?php foreach ($perangkat as $d): ?><option value="<?= (int)$d['id_perangkat'] ?>" data-pelanggan="<?= (int)$d['id_pelanggan'] ?>" hidden><?= e($d['jenis_perangkat'] . ' — ' . $d['merek'] . ' ' . $d['model']) ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="field"><label>Kategori Kerusakan</label><select name="id_kategori" required><option value="">— Pilih kategori —</option>
      <?php foreach ($kategori as $k): ?><option value="<?= (int)$k['id_kategori'] ?>" title="<?= e($k['deskripsi'] ?? '') ?>"><?= e($k['nama_kategori']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Keluhan</label><textarea name="keluhan" rows="3" required placeholder="Jelaskan keluhan pelanggan…"></textarea></div>
    <div class="grid-2">
      <div class="field"><label>Teknisi</label><select name="id_teknisi" required><option value="">— Pilih teknisi —</option>
        <?php foreach ($teknisi as $t): ?><option value="<?= (int)$t['id_user'] ?>"><?= e($t['nama']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Estimasi Biaya (Rp)</label><input type="number" name="estimasi_biaya" min="0" step="1000" value="0" required></div>
    </div>
    <div class="form-foot"><a class="btn btn-ghost" href="index.php">Batal</a><button class="btn btn-primary" type="submit"><span class="btn-label">Simpan Transaksi</span><span class="spinner"></span></button></div>
  </form>
</section>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
