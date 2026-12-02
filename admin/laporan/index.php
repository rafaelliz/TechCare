<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$pageTitle = 'Laporan'; $activeMenu = 'laporan'; $crumbs = [['Laporan', null]];
$f = servis_filters();
$rows = servis_rows($f);
$total = count($rows);
$sum = array_sum(array_column($rows, 'estimasi_biaya'));
$akhir = array_sum(array_column($rows, 'biaya_akhir'));
$kategori = q('SELECT id_kategori, nama_kategori FROM kategori_kerusakan ORDER BY id_kategori')->fetchAll();
$per = array_fill_keys(STATUS_LIST, 0);
foreach ($rows as $r) { $per[$r['status']]++; }
$periode = ($f['dari'] || $f['sampai']) ? ($f['dari'] ? tgl($f['dari']) : 'Awal') . ' s/d ' . ($f['sampai'] ? tgl($f['sampai']) : 'Sekarang') : 'Semua periode';
include __DIR__ . '/../../includes/header.php';
?>
<section class="card reveal no-print">
  <div class="card-head"><h3>Filter Laporan</h3><button class="btn btn-primary" type="button" onclick="window.print()"><i data-lucide="printer"></i>Cetak Laporan</button></div>
  <form class="filters" method="get">
    <div class="field"><label>Dari Tanggal</label><input type="date" name="dari" value="<?= e($f['dari']) ?>"></div>
    <div class="field"><label>Sampai Tanggal</label><input type="date" name="sampai" value="<?= e($f['sampai']) ?>"></div>
    <div class="field"><label>Status</label><select name="status"><option value="">Semua status</option>
      <?php foreach (STATUS_LIST as $s): ?><option <?= $f['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Kategori</label><select name="kategori"><option value="">Semua kategori</option>
      <?php foreach ($kategori as $k): ?><option value="<?= (int)$k['id_kategori'] ?>" <?= (int)$f['kategori'] === (int)$k['id_kategori'] ? 'selected' : '' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach; ?></select></div>
    <div class="field"><label>Kode / Pelanggan</label><input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="Cari…"></div>
    <button class="btn btn-primary" type="submit"><i data-lucide="filter"></i>Terapkan</button><a class="btn btn-ghost" href="?">Reset</a>
  </form>
</section>

<section class="card report reveal">
  <div class="print-head"><h2>TechCare Computer Service</h2><p>Laporan Rekap Transaksi Servis</p>
    <small>Periode: <?= e($periode) ?> &bull; Status: <?= e($f['status'] ?: 'Semua') ?> &bull; Dicetak: <?= tgl(date('Y-m-d H:i:s'), true) ?></small></div>
  <div class="report-summary">
    <div><small>Total Transaksi</small><b><?= $total ?></b></div>
    <div><small>Total Estimasi Biaya</small><b><?= rupiah($sum) ?></b></div>
    <div><small>Total Biaya Akhir</small><b><?= rupiah($akhir) ?></b></div>
    <?php foreach ($per as $s => $c): ?><div><small><?= e($s) ?></small><b><?= $c ?></b></div><?php endforeach; ?>
  </div>
  <?= servis_table($rows, ['detail' => url('/admin/servis/detail.php?id='), 'biaya' => true, 'akhir' => true, 'kategori' => true]) ?>
  <div class="print-foot"><span>Total <?= $total ?> transaksi &bull; <?= rupiah($akhir) ?> (biaya akhir)</span><span>Dicetak oleh: <?= e($user['nama']) ?></span></div>
</section>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
