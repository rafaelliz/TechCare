<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$s = servis_detail((int)($_GET['id'] ?? 0));
if (!$s) { flash('error', 'Transaksi servis tidak ditemukan.'); redirect('/admin/servis/index.php'); }
$pageTitle = 'Detail Servis'; $activeMenu = 'servis';
$crumbs = [['Transaksi Servis', '/admin/servis/index.php'], [$s['kode_servis'], null]];
$teknisi = q("SELECT id_user, nama FROM users WHERE role='teknisi' AND (status_akun='aktif' OR id_user=?) ORDER BY nama", [$s['id_teknisi']])->fetchAll();
include __DIR__ . '/../../includes/header.php';
?>
<div class="page-actions reveal no-print"><a class="btn btn-ghost" href="index.php"><i data-lucide="arrow-left"></i>Kembali</a>
  <?php if ($s['status'] !== 'Diambil Pelanggan'): ?><button class="btn btn-soft" type="button" data-modal-open="modal-tugas"><i data-lucide="user-cog"></i>Ubah Penugasan</button><?php endif; ?></div>
<div class="detail-grid">
  <?php include __DIR__ . '/../../includes/servis_info.php'; ?>
  <section class="card reveal"><div class="card-head"><h3>Timeline Status</h3></div><?= timeline_html((int)$s['id_servis']) ?></section>
</div>
<div class="modal" id="modal-tugas"><div class="modal-box">
  <div class="modal-head"><h3>Ubah Penugasan</h3><button class="icon-btn" data-modal-close type="button"><i data-lucide="x"></i></button></div>
  <form method="post" action="proses.php" data-loading>
    <?= csrf_field() ?><input type="hidden" name="action" value="penugasan"><input type="hidden" name="id_servis" value="<?= (int)$s['id_servis'] ?>">
    <div class="modal-body">
      <div class="field"><label>Teknisi</label><select name="id_teknisi" required>
        <?php foreach ($teknisi as $t): ?><option value="<?= (int)$t['id_user'] ?>" <?= (int)$t['id_user'] === (int)$s['id_teknisi'] ? 'selected' : '' ?>><?= e($t['nama']) ?></option><?php endforeach; ?></select></div>
      <div class="field"><label>Estimasi Biaya (Rp)</label><input type="number" name="estimasi_biaya" min="0" step="1000" value="<?= (int)$s['estimasi_biaya'] ?>" required></div>
    </div>
    <div class="modal-foot"><button class="btn btn-ghost" type="button" data-modal-close>Batal</button><button class="btn btn-primary" type="submit"><span class="btn-label">Simpan</span><span class="spinner"></span></button></div>
  </form>
</div></div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
