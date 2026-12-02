<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$back = '/admin/perangkat/index.php';
require_post($back);

$act = post('action'); $id = (int)post('id');
$idp = (int)post('id_pelanggan'); $jenis = post('jenis_perangkat'); $merek = post('merek');
$model = post('model'); $seri = post('nomor_seri'); $spek = post('spesifikasi');

if ($act === 'tambah' || $act === 'ubah') {
    $ada = q('SELECT COUNT(*) FROM pelanggan WHERE id_pelanggan = ?', [$idp])->fetchColumn();
    if (!$ada || $jenis === '' || $merek === '' || $model === '' || mb_strlen($jenis) > 50 || mb_strlen($merek) > 50 || mb_strlen($model) > 100 || mb_strlen($seri) > 100) {
        flash('error', 'Data tidak valid. Pelanggan, jenis, merek, dan model wajib diisi dengan benar.');
        redirect($back);
    }
    if ($act === 'tambah') {
        q('INSERT INTO perangkat (id_pelanggan,jenis_perangkat,merek,model,nomor_seri,spesifikasi) VALUES (?,?,?,?,?,?)',
          [$idp, $jenis, $merek, $model, $seri ?: null, $spek ?: null]);
        flash('success', 'Perangkat berhasil ditambahkan.');
    } else {
        q('UPDATE perangkat SET id_pelanggan=?, jenis_perangkat=?, merek=?, model=?, nomor_seri=?, spesifikasi=? WHERE id_perangkat=?',
          [$idp, $jenis, $merek, $model, $seri ?: null, $spek ?: null, $id]);
        flash('success', 'Data perangkat berhasil diperbarui.');
    }
} elseif ($act === 'hapus') {
    $n = (int)q('SELECT COUNT(*) FROM servis WHERE id_perangkat = ?', [$id])->fetchColumn();
    if ($n > 0) {
        flash('error', "Perangkat tidak dapat dihapus karena sudah memiliki $n transaksi servis.");
    } else {
        try { q('DELETE FROM perangkat WHERE id_perangkat = ?', [$id]); flash('success', 'Perangkat berhasil dihapus.'); }
        catch (PDOException $e) { flash('error', 'Perangkat tidak dapat dihapus karena masih terhubung dengan data lain.'); }
    }
}
redirect($back);
