<?php
require_once __DIR__ . '/../../includes/auth.php';
require_role('admin');
$back = '/admin/teknisi/index.php';
require_post($back);

$act = post('action'); $id = (int)post('id');
$nama = post('nama'); $uname = post('username'); $email = post('email'); $tel = post('no_telepon'); $pw = (string)($_POST['password'] ?? '');

if ($act === 'tambah' || $act === 'ubah') {
    if ($nama === '' || mb_strlen($nama) > 100 || !preg_match('/^[A-Za-z0-9_.]{3,50}$/', $uname) || !filter_var($email, FILTER_VALIDATE_EMAIL) || ($tel !== '' && !preg_match('/^[0-9+\-\s]{6,20}$/', $tel))) {
        flash('error', 'Nama wajib diisi, username 3–50 karakter, email valid, telepon 6–20 karakter angka.'); redirect($back);
    }
    $dup = q('SELECT COUNT(*) FROM users WHERE (username = ? OR email = ?) AND id_user <> ?', [$uname, $email, $act === 'ubah' ? $id : 0])->fetchColumn();
    if ($dup) { flash('error', 'Username atau email sudah dipakai pengguna lain.'); redirect($back); }
    if ($act === 'tambah') {
        if (strlen($pw) < 6) { flash('error', 'Password minimal 6 karakter.'); redirect($back); }
        q("INSERT INTO users (nama,username,email,no_telepon,password,role,status_akun) VALUES (?,?,?,?,?,'teknisi','aktif')", [$nama, $uname, $email, $tel ?: null, password_hash($pw, PASSWORD_DEFAULT)]);
        flash('success', 'Akun teknisi berhasil ditambahkan.');
    } else {
        q("UPDATE users SET nama=?, username=?, email=?, no_telepon=? WHERE id_user=? AND role='teknisi'", [$nama, $uname, $email, $tel ?: null, $id]);
        if ($pw !== '') {
            if (strlen($pw) < 6) { flash('error', 'Password baru minimal 6 karakter (data lain sudah disimpan).'); redirect($back); }
            q("UPDATE users SET password=? WHERE id_user=? AND role='teknisi'", [password_hash($pw, PASSWORD_DEFAULT), $id]);
        }
        flash('success', 'Data teknisi berhasil diperbarui.');
    }
} elseif ($act === 'status') {
    q("UPDATE users SET status_akun = IF(status_akun='aktif','nonaktif','aktif') WHERE id_user=? AND role='teknisi'", [$id]);
    flash('success', 'Status akun teknisi berhasil diubah.');
}
redirect($back);
