<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$pageTitle = 'Transaksi Servis'; $activeMenu = 'servis'; $crumbs = [['Transaksi Servis', null]];
$f = servis_filters();
[$page, $pages, $off, $lim] = paginate(servis_count($f), 8);
$rows = servis_rows($f, $lim, $off);
include __DIR__ . '/../../includes/header.php';
?>
<section class="card reveal">
  <div class="card-head"><h3>Daftar Transaksi Servis</h3><a class="btn btn-primary" href="tambah.php"><i data-lucide="plus"></i>Transaksi Baru</a></div>
  <form class="filters" method="get">
    <div class="field"><label>Cari</label><input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="Kode, pelanggan, perangkat, teknisi"></div>
    <div class="field"><label>Status</label><select name="status"><option value="">Semua status</option>
      <?php foreach (STATUS_LIST as $s): ?><option <?= $f['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
    <button class="btn btn-primary" type="submit"><i data-lucide="filter"></i>Terapkan</button><a class="btn btn-ghost" href="?">Reset</a>
  </form>
  <?= servis_table($rows, ['detail' => url('/admin/servis/detail.php?id='), 'biaya' => true, 'kategori' => true]) ?>
  <?= pagination($page, $pages) ?>
</section>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
