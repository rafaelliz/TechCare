<?php
/** Variabel yang dipakai: $pageTitle, $activeMenu, $crumbs */
$user = current_user();
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>document.documentElement.className+=" js"</script>
<title><?= e($pageTitle ?? 'TechCare') ?> — TechCare</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://unpkg.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('/assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= url('/assets/css/dashboard.css') ?>">
<link rel="stylesheet" href="<?= url('/assets/css/animation.css') ?>">
<link rel="stylesheet" href="<?= url('/assets/css/responsive.css') ?>">
</head>
<body class="app-body is-loading" data-base="<?= e(BASE_URL) ?>">
<div class="bg-shapes" aria-hidden="true"><span></span><span></span><span></span></div>
<div class="app">
<?php include __DIR__ . '/sidebar.php'; ?>
<div class="sidebar-overlay" id="sbOverlay"></div>
<div class="main">
<?php include __DIR__ . '/navbar.php'; ?>
<main class="content page-enter">
