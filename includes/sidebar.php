<?php
$menus = $user['role'] === 'admin' ? [
    ['dashboard', 'Dashboard', 'layout-dashboard', '/admin/dashboard.php'],
    ['pelanggan', 'Data Pelanggan', 'users', '/admin/pelanggan/index.php'],
    ['perangkat', 'Data Perangkat', 'laptop', '/admin/perangkat/index.php'],
    ['teknisi', 'Data Teknisi', 'wrench', '/admin/teknisi/index.php'],
    ['servis', 'Transaksi Servis', 'clipboard-list', '/admin/servis/index.php'],
    ['riwayat', 'Riwayat Servis', 'history', '/admin/riwayat/index.php'],
    ['laporan', 'Laporan', 'file-text', '/admin/laporan/index.php'],
    ['pengaturan', 'Pengaturan', 'settings', '/auth/pengaturan.php'],
] : [
    ['dashboard', 'Dashboard', 'layout-dashboard', '/teknisi/dashboard.php'],
    ['pekerjaan', 'Pekerjaan Saya', 'clipboard-list', '/teknisi/pekerjaan.php'],
    ['riwayat', 'Riwayat Servis', 'history', '/teknisi/riwayat.php'],
    ['pengaturan', 'Pengaturan', 'settings', '/auth/pengaturan.php'],
];
?>
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <span class="logo-mark"><i data-lucide="cpu"></i></span>
    <span class="sb-text"><b>TechCare</b><small>Computer Service</small></span>
    <button class="sb-toggle" id="sbToggle" type="button" aria-label="Ciutkan sidebar"><i data-lucide="chevrons-left"></i></button>
  </div>
  <div class="sb-profile">
    <span class="avatar"><?= e(initials($user['nama'])) ?></span>
    <span class="sb-text"><b><?= e($user['nama']) ?></b><small><?= e(ucfirst($user['role'])) ?></small></span>
  </div>
  <nav class="sb-nav">
    <span class="nav-indicator"></span>
    <?php foreach ($menus as [$key, $label, $icon, $href]): ?>
      <a href="<?= url($href) ?>" class="nav-link <?= ($activeMenu ?? '') === $key ? 'active' : '' ?>" title="<?= e($label) ?>">
        <i data-lucide="<?= $icon ?>"></i><span class="sb-text"><?= e($label) ?></span>
      </a>
    <?php endforeach; ?>
  </nav>
  <a class="sb-logout" href="<?= url('/auth/logout.php') ?>" title="Logout"><i data-lucide="log-out"></i><span class="sb-text">Logout</span></a>
</aside>
