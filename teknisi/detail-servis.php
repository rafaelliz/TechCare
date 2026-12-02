<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('teknisi');
$uid = current_user()['id'];
$s = servis_detail((int)($_GET['id'] ?? 0));
if (!$s || (int)$s['id_teknisi'] !== (int)$uid) {   // teknisi hanya boleh membuka pekerjaannya sendiri
    flash('error', 'Pekerjaan tidak ditemukan atau bukan ditugaskan kepada Anda.');
    redirect('/teknisi/pekerjaan.php');
}
$pageTitle = 'Detail Servis'; $activeMenu = 'pekerjaan';
$crumbs = [['Pekerjaan Saya', '/teknisi/pekerjaan.php'], [$s['kode_servis'], null]];
$locked = $s['status'] === 'Diambil Pelanggan';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-actions reveal"><a class="btn btn-ghost" href="pekerjaan.php"><i data-lucide="arrow-left"></i>Kembali</a></div>
<div class="detail-grid">
  <div class="stack">
    <?php include __DIR__ . '/../includes/servis_info.php'; ?>
  </div>
  <div class="stack">
    <section class="card reveal">
      <div class="card-head"><h3>Diagnosis &amp; Update Status</h3></div>
      <?php if ($locked): ?>
        <div class="alert alert-success"><i data-lucide="check-circle"></i>Perangkat sudah diambil pelanggan. Data servis dikunci.</div>
      <?php else: ?>
      <form method="post" action="proses.php" data-loading data-validate>
        <?= csrf_field() ?><input type="hidden" name="id_servis" value="<?= (int)$s['id_servis'] ?>">
        <div class="field"><label>Hasil Diagnosis</label><textarea name="diagnosis" rows="3" placeholder="Temuan hasil pemeriksaan…"><?= e($s['diagnosis']) ?></textarea></div>
        <div class="field"><label>Tindakan Perbaikan</label><textarea name="tindakan" rows="3" placeholder="Tindakan yang dilakukan…"><?= e($s['tindakan']) ?></textarea></div>
        <div class="field"><label>Biaya Akhir (Rp)</label><input type="number" name="biaya_akhir" min="0" step="1000" value="<?= $s['biaya_akhir'] !== null ? (int)$s['biaya_akhir'] : '' ?>" placeholder="Estimasi: <?= (int)$s['estimasi_biaya'] ?>"></div>
        <div class="field"><label>Status Pengerjaan</label><select name="status" required>
          <?php foreach (STATUS_LIST as $st): ?><option <?= $s['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option><?php endforeach; ?></select>
          <small class="muted">Status “Selesai” / “Diambil Pelanggan” mewajibkan diagnosis, tindakan &amp; biaya akhir.</small></div>
        <div class="field"><label>Keterangan Perubahan <small class="muted">(masuk ke riwayat)</small></label><input name="keterangan" maxlength="255" placeholder="Contoh: Menunggu persetujuan biaya"></div>
        <button class="btn btn-primary" type="submit"><span class="btn-label">Simpan Pembaruan</span><span class="spinner"></span></button>
      </form>
      <?php endif; ?>
    </section>
    <section class="card reveal"><div class="card-head"><h3>Timeline Status</h3></div><?= timeline_html((int)$s['id_servis']) ?></section>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
