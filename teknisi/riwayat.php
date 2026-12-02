<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('teknisi');
$pageTitle = 'Riwayat Servis'; $activeMenu = 'riwayat'; $crumbs = [['Riwayat Servis', null]];
include __DIR__ . '/../includes/header.php';
$scope = current_user()['id']; $detailBase = url('/teknisi/detail-servis.php?id=');
include __DIR__ . '/../includes/riwayat_view.php';
include __DIR__ . '/../includes/footer.php';
