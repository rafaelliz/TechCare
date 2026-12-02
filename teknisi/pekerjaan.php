<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('teknisi');
$pageTitle = 'Pekerjaan Saya'; $activeMenu = 'pekerjaan'; $crumbs = [['Pekerjaan Saya', null]];
$f = servis_filters(); $f['teknisi'] = current_user()['id'];
[$page, $pages, $off, $lim] = paginate(servis_count($f), 8);
$rows = servis_rows($f, $lim, $off);
include __DIR__ . '/../includes/header.php';
?>
<section class="card reveal">
  <div class="card-head"><h3>Pekerjaan yang Ditugaskan</h3></div>
  <form class="filters" method="get">
    <div class="field"><label>Cari</label><input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="Kode / pelanggan / perangkat"></div>
    <div class="field"><label>Status</label><select name="status"><option value="">Semua status</option>
      <?php foreach (STATUS_LIST as $s): ?><option <?= $f['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
    <button class="btn btn-primary" type="submit"><i data-lucide="filter"></i>Terapkan</button><a class="btn btn-ghost" href="?">Reset</a>
  </form>
  <?= servis_table($rows, ['detail' => url('/teknisi/detail-servis.php?id='), 'teknisi' => false]) ?>
  <?= pagination($page, $pages) ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
