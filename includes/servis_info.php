<?php /** Partial: informasi lengkap servis. Variabel: $s (hasil servis_detail) */ ?>
<div class="card reveal">
  <div class="card-head"><h3>Informasi Servis</h3><?= status_badge($s['status']) ?></div>
  <div class="info-grid">
    <div><small>Kode Servis</small><b class="code"><?= e($s['kode_servis']) ?></b></div>
    <div><small>Tanggal Masuk</small><b><?= tgl($s['tanggal_masuk']) ?></b></div>
    <div><small>Pelanggan</small><b><?= e($s['pelanggan']) ?></b></div>
    <div><small>Telepon</small><b><?= e($s['no_telepon']) ?></b></div>
    <div class="span-2"><small>Alamat</small><b><?= nl2br(e($s['alamat'])) ?></b></div>
    <div><small>Perangkat</small><b><?= e($s['jenis_perangkat'] . ' — ' . $s['merek'] . ' ' . $s['model']) ?></b></div>
    <div><small>Nomor Seri</small><b><?= e($s['nomor_seri'] ?: '-') ?></b></div>
    <div class="span-2"><small>Spesifikasi</small><b><?= e($s['spesifikasi'] ?: '-') ?></b></div>
    <div><small>Kategori Kerusakan</small><b><?= e($s['kategori']) ?></b></div>
    <div><small>Teknisi</small><b><?= e($s['teknisi']) ?></b></div>
    <div><small>Estimasi Biaya</small><b><?= rupiah($s['estimasi_biaya']) ?></b></div>
    <div><small>Biaya Akhir</small><b><?= $s['biaya_akhir'] !== null ? rupiah($s['biaya_akhir']) : '<span class="muted">Belum ditetapkan</span>' ?></b></div>
    <div><small>Tanggal Selesai</small><b><?= $s['tanggal_selesai'] ? tgl($s['tanggal_selesai']) : '<span class="muted">-</span>' ?></b></div>
    <div class="span-2"><small>Keluhan</small><b><?= nl2br(e($s['keluhan'])) ?></b></div>
    <div class="span-2"><small>Hasil Diagnosis</small><b><?= $s['diagnosis'] ? nl2br(e($s['diagnosis'])) : '<span class="muted">Belum ada diagnosis</span>' ?></b></div>
    <div class="span-2"><small>Tindakan Perbaikan</small><b><?= $s['tindakan'] ? nl2br(e($s['tindakan'])) : '<span class="muted">Belum ada tindakan</span>' ?></b></div>
  </div>
</div>
