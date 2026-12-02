<?php
$isAdmin = $user['role'] === 'admin';
$hour  = (int)date('G');
$salam = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
$hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][(int)date('w')];
$nf    = $isAdmin ? ['status' => 'Menunggu'] : ['status' => 'Menunggu', 'teknisi' => $user['id']];
$notifCount = servis_count($nf);
$notifRows  = servis_rows($nf, 5);
$detailBase = $isAdmin ? url('/admin/servis/detail.php?id=') : url('/teknisi/detail-servis.php?id=');
$searchAct  = $isAdmin ? url('/admin/servis/index.php') : url('/teknisi/pekerjaan.php');
?>
<header class="topbar glass no-print">
  <button class="icon-btn mobile-only" id="sbOpen" type="button" aria-label="Buka menu"><i data-lucide="menu"></i></button>
  <div class="tb-title">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="<?= url(home_path($user['role'])) ?>">TechCare</a>
      <?php foreach (($crumbs ?? []) as [$cl, $cu]): ?>
        <span>/</span><?= $cu ? '<a href="' . e(url($cu)) . '">' . e($cl) . '</a>' : '<b>' . e($cl) . '</b>' ?>
      <?php endforeach; ?>
    </nav>
    <h1><?= $salam ?>, <?= e(explode(' ', $user['nama'])[0]) ?></h1>
  </div>
  <form class="tb-search" method="get" action="<?= e($searchAct) ?>">
    <i data-lucide="search"></i>
    <input type="search" name="q" placeholder="Cari kode servis / pelanggan…" aria-label="Cari">
  </form>
  <div class="tb-date"><i data-lucide="calendar"></i><span><?= $hari . ', ' . date('d') . ' ' . bulan((int)date('n')) . ' ' . date('Y') ?></span></div>
  <div class="dropdown" id="notif">
    <button class="icon-btn" type="button" data-dropdown aria-label="Notifikasi"><i data-lucide="bell"></i>
      <?php if ($notifCount): ?><span class="dot"><?= $notifCount ?></span><?php endif; ?></button>
    <div class="dropdown-menu glass">
      <div class="dd-head">Servis Menunggu <b><?= $notifCount ?></b></div>
      <?php foreach ($notifRows as $n): ?>
        <a href="<?= e($detailBase . $n['id_servis']) ?>" class="dd-item"><b><?= e($n['kode_servis']) ?></b><small><?= e($n['pelanggan'] . ' — ' . $n['merek'] . ' ' . $n['model']) ?></small></a>
      <?php endforeach; ?>
      <?php if (!$notifRows): ?><p class="muted dd-empty">Tidak ada servis menunggu.</p><?php endif; ?>
    </div>
  </div>
  <a href="<?= url('/auth/pengaturan.php') ?>" class="avatar sm" title="Pengaturan akun"><?= e(initials($user['nama'])) ?></a>
</header>
