<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('teknisi');
$uid = current_user()['id'];
$pageTitle = 'Dashboard Teknisi'; $activeMenu = 'dashboard'; $crumbs = [['Dashboard', null]];
$per = array_fill_keys(STATUS_LIST, 0);
foreach (q('SELECT status, COUNT(*) c FROM servis WHERE id_teknisi = ? GROUP BY status', [$uid])->fetchAll() as $r) { $per[$r['status']] = (int)$r['c']; }
$total = array_sum($per);
$dik = array_sum(array_intersect_key($per, array_flip(STATUS_DIKERJAKAN)));
$sel = array_sum(array_intersect_key($per, array_flip(STATUS_SELESAI)));
$cards = [['Total Pekerjaan', $total, 'clipboard-list', 'c1'], ['Pekerjaan Menunggu', $per['Menunggu'], 'hourglass', 'c4'],
          ['Sedang Dikerjakan', $dik, 'hammer', 'c3'], ['Pekerjaan Selesai', $sel, 'badge-check', 'c5']];
$f = ['teknisi' => $uid];
$rows = array_values(array_filter(servis_rows($f, 60), fn($r) => $r['status'] !== 'Diambil Pelanggan' && $r['status'] !== 'Selesai'));
$rows = array_slice($rows, 0, 8);
include __DIR__ . '/../includes/header.php';
?>
<div class="stat-grid four">
  <?php foreach ($cards as $i => [$label, $val, $icon, $tone]): ?>
    <div class="stat-card reveal <?= $tone ?>" style="--d:<?= $i * 70 ?>ms"><span class="stat-icon"><i data-lucide="<?= $icon ?>"></i></span>
      <div><b class="stat-value" data-skel data-count="<?= $val ?>"><?= $val ?></b><small><?= e($label) ?></small></div></div>
  <?php endforeach; ?>
</div>
<section class="card reveal">
  <div class="card-head"><h3>Pekerjaan yang Perlu Ditangani</h3><a class="link" href="pekerjaan.php">Lihat semua</a></div>
  <?php if ($rows): ?>
    <div class="job-grid">
    <?php foreach ($rows as $r): ?>
      <a class="job-card" href="detail-servis.php?id=<?= (int)$r['id_servis'] ?>">
        <div class="job-top"><b class="code"><?= e($r['kode_servis']) ?></b><?= status_badge($r['status']) ?></div>
        <h4><?= e($r['jenis_perangkat'] . ' ' . $r['merek'] . ' ' . $r['model']) ?></h4>
        <p class="muted"><?= e(mb_strimwidth($r['keluhan'], 0, 90, '…')) ?></p>
        <small><i data-lucide="user"></i><?= e($r['pelanggan']) ?> &bull; <?= tgl($r['tanggal_masuk']) ?></small>
      </a>
    <?php endforeach; ?></div>
  <?php else: ?><div class="empty"><i data-lucide="party-popper"></i><p>Tidak ada pekerjaan aktif. Kerja bagus!</p></div><?php endif; ?>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
