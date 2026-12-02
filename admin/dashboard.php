<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
$pageTitle = 'Dashboard'; $activeMenu = 'dashboard'; $crumbs = [['Dashboard', null]];

$count = fn(string $t) => (int)q("SELECT COUNT(*) FROM $t")->fetchColumn();
$per = array_fill_keys(STATUS_LIST, 0);
foreach (q('SELECT status, COUNT(*) c FROM servis GROUP BY status')->fetchAll() as $r) { $per[$r['status']] = (int)$r['c']; }
$totalServis = array_sum($per);
$dikerjakan  = array_sum(array_intersect_key($per, array_flip(STATUS_DIKERJAKAN)));
$selesai     = array_sum(array_intersect_key($per, array_flip(STATUS_SELESAI)));

$cards = [
    ['Total Pelanggan', $count('pelanggan'), 'users', '/admin/pelanggan/index.php', 'c1'],
    ['Total Perangkat', $count('perangkat'), 'laptop', '/admin/perangkat/index.php', 'c2'],
    ['Total Transaksi Servis', $totalServis, 'clipboard-list', '/admin/servis/index.php', 'c3'],
    ['Servis Sedang Dikerjakan', $dikerjakan, 'hammer', '/admin/servis/index.php', 'c4'],
    ['Servis Selesai', $selesai, 'badge-check', '/admin/riwayat/index.php?status=Selesai', 'c5'],
];

$f = ['q' => trim((string)($_GET['q'] ?? ''))];
[$page, $pages, $off, $lim] = paginate(servis_count($f), 6);
$rows = servis_rows($f, $lim, $off);

$teknisi = q("SELECT u.id_user, u.nama, u.status_akun,
        COALESCE(SUM(s.status IN ('Menunggu','Sedang Diperiksa','Sedang Diperbaiki')),0) aktif, COUNT(s.id_servis) total
        FROM users u LEFT JOIN servis s ON s.id_teknisi = u.id_user
        WHERE u.role = 'teknisi' GROUP BY u.id_user, u.nama, u.status_akun ORDER BY aktif DESC, u.nama")->fetchAll();

// donut conic-gradient
$stops = []; $acc = 0;
foreach ($per as $s => $c) {
    if (!$c) { continue; }
    $deg = $c / max(1, $totalServis) * 360;
    $stops[] = STATUS_COLOR[$s] . ' ' . round($acc, 2) . 'deg ' . round($acc + $deg, 2) . 'deg';
    $acc += $deg;
}
$donut = $stops ? implode(',', $stops) : '#E1EBE8 0deg 360deg';

include __DIR__ . '/../includes/header.php';
?>
<div class="page-actions reveal">
  <p class="muted">Ringkasan aktivitas servis TechCare hari ini.</p>
  <a class="btn btn-primary" href="<?= url('/admin/servis/tambah.php') ?>"><i data-lucide="plus"></i>Transaksi Baru</a>
</div>

<div class="stat-grid">
  <?php foreach ($cards as $i => [$label, $val, $icon, $href, $tone]): ?>
    <a href="<?= url($href) ?>" class="stat-card reveal <?= $tone ?>" style="--d:<?= $i * 70 ?>ms">
      <span class="stat-icon"><i data-lucide="<?= $icon ?>"></i></span>
      <div><b class="stat-value" data-skel data-count="<?= $val ?>"><?= $val ?></b><small><?= e($label) ?></small></div>
    </a>
  <?php endforeach; ?>
</div>

<div class="dash-grid">
  <section class="card reveal">
    <div class="card-head"><h3>Aktivitas Servis Terbaru</h3>
      <form method="get" class="mini-search"><i data-lucide="search"></i><input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="Cari aktivitas…"></form></div>
    <?= servis_table($rows, ['detail' => url('/admin/servis/detail.php?id=')]) ?>
    <?= pagination($page, $pages) ?>
  </section>

  <aside class="side-stack">
    <section class="card reveal">
      <div class="card-head"><h3>Ringkasan Status</h3></div>
      <div class="overview">
        <div class="donut" style="background:conic-gradient(<?= e($donut) ?>)"><div><b><?= $totalServis ?></b><small>Total</small></div></div>
        <ul class="legend">
          <?php foreach ($per as $s => $c): $pct = $totalServis ? round($c / $totalServis * 100) : 0; ?>
            <li><span class="lg-dot" style="background:<?= STATUS_COLOR[$s] ?>"></span><span><?= e($s) ?></span><b><?= $c ?></b>
              <i class="bar"><u style="width:<?= $pct ?>%;background:<?= STATUS_COLOR[$s] ?>"></u></i></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
    <section class="card reveal">
      <div class="card-head"><h3>Informasi Teknisi</h3><a class="link" href="<?= url('/admin/teknisi/index.php') ?>">Kelola</a></div>
      <ul class="tech-list">
        <?php foreach ($teknisi as $t): ?>
          <li><span class="avatar sm"><?= e(initials($t['nama'])) ?></span>
            <div><b><?= e($t['nama']) ?></b><small><?= (int)$t['aktif'] ?> pekerjaan aktif &bull; <?= (int)$t['total'] ?> total</small></div>
            <span class="badge <?= $t['status_akun'] === 'aktif' ? 'badge-selesai' : 'badge-diambil-pelanggan' ?>"><?= e(ucfirst($t['status_akun'])) ?></span></li>
        <?php endforeach; ?>
        <?php if (!$teknisi): ?><li class="muted">Belum ada teknisi.</li><?php endif; ?>
      </ul>
    </section>
  </aside>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
