<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$pageTitle = 'Riwayat Servis'; $activeMenu = 'riwayat'; $crumbs = [['Riwayat Servis', null]];
include __DIR__ . '/../../includes/header.php';
$scope = null; $detailBase = url('/admin/servis/detail.php?id=');
include __DIR__ . '/../../includes/riwayat_view.php';
include __DIR__ . '/../../includes/footer.php';
