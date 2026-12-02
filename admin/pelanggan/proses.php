<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$back = '/admin/pelanggan/index.php';
require_post($back);

$act = post('action'); $id = (int)post('id');
$nama = post('nama'); $tel = post('no_telepon'); $email = post('email'); $alamat = post('alamat');

if ($act === 'tambah' || $act === 'ubah') {
    if ($nama === '' || mb_strlen($nama) > 100 || $alamat === '' || !preg_match('/^[0-9+\-\s]{6,20}$/', $tel) || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 100) {
        flash('error', 'Data tidak valid. Nama, email (format valid), dan alamat wajib diisi; telepon 6–20 karakter angka.');
        redirect($back);
    }
    if ($act === 'tambah') {
        q('INSERT INTO pelanggan (nama,no_telepon,email,alamat) VALUES (?,?,?,?)', [$nama, $tel, $email, $alamat]);
        flash('success', 'Pelanggan berhasil ditambahkan.');
    } else {
        q('UPDATE pelanggan SET nama=?, no_telepon=?, email=?, alamat=? WHERE id_pelanggan=?', [$nama, $tel, $email, $alamat, $id]);
        flash('success', 'Data pelanggan berhasil diperbarui.');
    }
} elseif ($act === 'hapus') {
    $n = (int)q('SELECT COUNT(*) FROM perangkat WHERE id_pelanggan = ?', [$id])->fetchColumn();
    if ($n > 0) {
        flash('error', "Pelanggan tidak dapat dihapus karena masih memiliki $n perangkat terdaftar.");
    } else {
        try { q('DELETE FROM pelanggan WHERE id_pelanggan = ?', [$id]); flash('success', 'Pelanggan berhasil dihapus.'); }
        catch (PDOException $e) { flash('error', 'Pelanggan tidak dapat dihapus karena masih terhubung dengan data lain.'); }
    }
}
redirect($back);
