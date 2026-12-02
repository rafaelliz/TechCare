<?php
/** Tampilan riwayat servis bersama admin & teknisi. Variabel: $scope (id teknisi atau null), $detailBase */
$f = servis_filters();
if ($scope) { $f['teknisi'] = $scope; }
[$page, $pages, $off, $lim] = paginate(servis_count($f), 8);
$rows = servis_rows($f, $lim, $off);
?>
<section class="card reveal">
  <div class="card-head"><h3>Riwayat Transaksi Servis</h3></div>
  <form class="filters no-print" method="get">
    <div class="field"><label>Cari</label><input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="Kode servis / pelanggan"></div>
    <div class="field"><label>Dari</label><input type="date" name="dari" value="<?= e($f['dari']) ?>"></div>
    <div class="field"><label>Sampai</label><input type="date" name="sampai" value="<?= e($f['sampai']) ?>"></div>
    <div class="field"><label>Status</label><select name="status"><option value="">Semua status</option>
      <?php foreach (STATUS_LIST as $s): ?><option <?= $f['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select></div>
    <button class="btn btn-primary" type="submit"><i data-lucide="filter"></i>Terapkan</button>
    <a class="btn btn-ghost" href="?">Reset</a>
  </form>
  <?= servis_table($rows, ['detail' => $detailBase, 'timeline' => true, 'teknisi' => !$scope, 'biaya' => true, 'akhir' => true]) ?>
  <?= pagination($page, $pages) ?>
</section>
<div class="modal" id="modal-timeline"><div class="modal-box">
  <div class="modal-head"><h3>Riwayat Status <span class="code" id="tlKode"></span></h3><button class="icon-btn" data-modal-close type="button"><i data-lucide="x"></i></button></div>
  <div class="modal-body" id="tlBody"></div>
</div></div>
