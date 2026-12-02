<?php
require_once __DIR__ . '/../includes/auth.php';
require_role('teknisi');
require_post('/teknisi/pekerjaan.php');
$uid = current_user()['id'];
$id  = (int)post('id_servis');
$back = '/teknisi/detail-servis.php?id=' . $id;

// Hanya pekerjaan milik teknisi yang bersangkutan
$s = q('SELECT * FROM servis WHERE id_servis = ? AND id_teknisi = ?', [$id, $uid])->fetch();
if (!$s) { flash('error', 'Pekerjaan tidak ditemukan atau bukan ditugaskan kepada Anda.'); redirect('/teknisi/pekerjaan.php'); }
if ($s['status'] === 'Diambil Pelanggan') { flash('error', 'Servis yang sudah diambil pelanggan tidak dapat diubah.'); redirect($back); }

$diag = post('diagnosis'); $tind = post('tindakan'); $status = post('status'); $ket = post('keterangan'); $akhir = post('biaya_akhir');
if (!in_array($status, STATUS_LIST, true)) { flash('error', 'Status tidak valid.'); redirect($back); }
if ($akhir !== '' && !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $akhir)) { flash('error', 'Biaya akhir harus berupa angka.'); redirect($back); }
$selesai = in_array($status, STATUS_SELESAI, true);
if ($selesai && ($diag === '' || $tind === '' || $akhir === '')) {
    flash('error', 'Diagnosis, tindakan perbaikan, dan biaya akhir wajib diisi sebelum servis ditandai selesai.'); redirect($back);
}
$tglSelesai = $selesai ? ($s['tanggal_selesai'] ?: date('Y-m-d')) : null;

$pdo = db(); $pdo->beginTransaction();
q('UPDATE servis SET diagnosis=?, tindakan=?, biaya_akhir=?, status=?, tanggal_selesai=? WHERE id_servis=? AND id_teknisi=?', [$diag ?: null, $tind ?: null, $akhir !== '' ? $akhir : null, $status, $tglSelesai, $id, $uid]);
if ($status !== $s['status']) {
    log_status($id, $uid, $s['status'], $status, $ket !== '' ? $ket : 'Status diperbarui oleh teknisi');
}
$pdo->commit();
flash('success', $status !== $s['status'] ? 'Status servis diperbarui menjadi “' . $status . '”.' : 'Data diagnosis dan tindakan berhasil disimpan.');
redirect($back);
