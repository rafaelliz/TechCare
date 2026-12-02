<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
require_post('/admin/servis/index.php');
$admin = current_user();
$act = post('action');

function biaya_valid(string $v): bool { return (bool)preg_match('/^\d{1,10}(\.\d{1,2})?$/', $v); }
function teknisi_valid(int $id): ?string
{
    $n = q("SELECT nama FROM users WHERE id_user=? AND role='teknisi' AND status_akun='aktif'", [$id])->fetchColumn();
    return $n === false ? null : $n;
}

if ($act === 'tambah') {
    $idp = (int)post('id_perangkat'); $idk = (int)post('id_kategori'); $idt = (int)post('id_teknisi'); $tgl = post('tanggal_masuk');
    $keluhan = post('keluhan'); $biaya = post('estimasi_biaya');
    $perangkatOk = q('SELECT COUNT(*) FROM perangkat WHERE id_perangkat = ?', [$idp])->fetchColumn();
    $kategoriOk = q('SELECT COUNT(*) FROM kategori_kerusakan WHERE id_kategori = ?', [$idk])->fetchColumn();
    if (!$perangkatOk || !$kategoriOk || !teknisi_valid($idt) || $keluhan === '' || !valid_date($tgl) || !biaya_valid($biaya)) {
        flash('error', 'Data transaksi tidak valid. Periksa perangkat, kategori, teknisi, tanggal, keluhan, dan estimasi biaya.');
        redirect('/admin/servis/tambah.php');
    }
    $pdo = db();
    for ($try = 0; $try < 5; $try++) {
        try {
            $pdo->beginTransaction();
            $kode = generate_kode();
            q('INSERT INTO servis (kode_servis,id_perangkat,id_kategori,id_teknisi,tanggal_masuk,keluhan,estimasi_biaya,status) VALUES (?,?,?,?,?,?,?,?)',
              [$kode, $idp, $idk, $idt, $tgl, $keluhan, $biaya, 'Menunggu']);
            $id = (int)$pdo->lastInsertId();
            log_status($id, $admin['id'], null, 'Menunggu', 'Transaksi servis dibuat');
            $pdo->commit();
            flash('success', "Transaksi $kode berhasil dibuat.");
            redirect('/admin/servis/detail.php?id=' . $id);
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            if ($e->getCode() !== '23000') { throw $e; }   // 23000 = kode duplikat → coba lagi
        }
    }
    flash('error', 'Gagal membuat kode servis unik. Silakan coba lagi.');
    redirect('/admin/servis/tambah.php');
}

if ($act === 'penugasan') {
    $id = (int)post('id_servis'); $idt = (int)post('id_teknisi'); $biaya = post('estimasi_biaya');
    $s = q('SELECT status FROM servis WHERE id_servis = ?', [$id])->fetch();
    $nama = teknisi_valid($idt);
    $back = '/admin/servis/detail.php?id=' . $id;
    if (!$s || !$nama || !biaya_valid($biaya)) { flash('error', 'Data penugasan tidak valid.'); redirect($back); }
    if ($s['status'] === 'Diambil Pelanggan') { flash('error', 'Servis yang sudah diambil tidak dapat diubah.'); redirect($back); }
    $pdo = db(); $pdo->beginTransaction();
    q('UPDATE servis SET id_teknisi=?, estimasi_biaya=? WHERE id_servis=?', [$idt, $biaya, $id]);
    log_status($id, $admin['id'], $s['status'], $s['status'], 'Penugasan diperbarui: teknisi ' . $nama . ', estimasi ' . rupiah($biaya));
    $pdo->commit();
    flash('success', 'Penugasan servis berhasil diperbarui.');
    redirect($back);
}
redirect('/admin/servis/index.php');
