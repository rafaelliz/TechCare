<?php
/* Fallback jika ekstensi mbstring tidak aktif */
if (!function_exists('mb_substr'))     { function mb_substr($s, $a, $l = null) { return $l === null ? substr($s, $a) : substr($s, $a, $l); } }
if (!function_exists('mb_strlen'))     { function mb_strlen($s) { return strlen($s); } }
if (!function_exists('mb_strimwidth')) { function mb_strimwidth($s, $a, $w, $t = '') { return strlen($s) > $w ? substr($s, $a, $w - strlen($t)) . $t : $s; } }

const STATUS_LIST      = ['Menunggu', 'Sedang Diperiksa', 'Sedang Diperbaiki', 'Selesai', 'Diambil Pelanggan'];
const STATUS_DIKERJAKAN = ['Sedang Diperiksa', 'Sedang Diperbaiki'];
const STATUS_SELESAI    = ['Selesai', 'Diambil Pelanggan'];
const STATUS_COLOR      = [
    'Menunggu' => '#D6A62C', 'Sedang Diperiksa' => '#6FA8A6', 'Sedang Diperbaiki' => '#294B48',
    'Selesai' => '#4FA683', 'Diambil Pelanggan' => '#B4C2BE',
];

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $p = ''): string { return BASE_URL . $p; }
function redirect(string $p): void { header('Location: ' . BASE_URL . $p); exit; }

/* ---------- Flash & CSRF ---------- */
function flash(string $type, string $msg): void { $_SESSION['flash'][] = ['type' => $type, 'msg' => $msg]; }
function get_flashes(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function require_post(string $back): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect($back); }
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        flash('error', 'Sesi formulir kedaluwarsa. Silakan ulangi.');
        redirect($back);
    }
}
function post(string $k): string { return trim((string)($_POST[$k] ?? '')); }

/* ---------- Format ---------- */
function rupiah($n): string { return 'Rp ' . number_format((float)$n, 0, ',', '.'); }
function bulan(int $m): string
{
    return ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][$m];
}
function tgl(?string $d, bool $jam = false): string
{
    if (!$d) { return '-'; }
    $t = strtotime($d);
    $s = date('d', $t) . ' ' . bulan((int)date('n', $t)) . ' ' . date('Y', $t);
    return $jam ? $s . ', ' . date('H:i', $t) : $s;
}
function initials(string $n): string
{
    $p = preg_split('/\s+/', trim($n));
    return strtoupper(mb_substr($p[0] ?? '', 0, 1) . mb_substr($p[1] ?? '', 0, 1));
}
function valid_date(?string $d): bool { return (bool)preg_match('/^\d{4}-\d{2}-\d{2}$/', (string)$d) && strtotime($d) !== false; }
function status_badge(string $s): string
{
    $c = strtolower(str_replace(' ', '-', $s));
    return '<span class="badge badge-' . e($c) . '">' . e($s) . '</span>';
}

/* ---------- Pagination ---------- */
function paginate(int $total, int $per = 8): array
{
    $pages = max(1, (int)ceil($total / $per));
    $page  = min(max(1, (int)($_GET['page'] ?? 1)), $pages);
    return [$page, $pages, ($page - 1) * $per, $per];
}
function pagination(int $page, int $pages): string
{
    if ($pages <= 1) { return ''; }
    $qs = $_GET;
    $a  = function (int $p, string $label, string $cls = '') use ($qs) {
        $qs['page'] = $p;
        return '<a class="' . $cls . '" href="?' . e(http_build_query($qs)) . '">' . $label . '</a>';
    };
    $h = '<nav class="pagination" aria-label="Pagination">';
    $h .= $page > 1 ? $a($page - 1, '&lsaquo;') : '<span class="disabled">&lsaquo;</span>';
    for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++) { $h .= $a($i, (string)$i, $i === $page ? 'active' : ''); }
    $h .= $page < $pages ? $a($page + 1, '&rsaquo;') : '<span class="disabled">&rsaquo;</span>';
    return $h . '</nav>';
}

/* ---------- Query servis (dipakai banyak halaman) ---------- */
function servis_filters(): array
{
    $st = $_GET['status'] ?? '';
    return [
        'q'      => trim((string)($_GET['q'] ?? '')),
        'status' => in_array($st, STATUS_LIST, true) ? $st : '',
        'dari'   => valid_date($_GET['dari'] ?? null) ? $_GET['dari'] : '',
        'sampai' => valid_date($_GET['sampai'] ?? null) ? $_GET['sampai'] : '',
        'kategori' => (int)($_GET['kategori'] ?? 0) ?: '',
    ];
}
function servis_where(array $f): array
{
    $w = []; $p = [];
    if (!empty($f['q'])) {
        $w[] = '(s.kode_servis LIKE ? OR p.nama LIKE ? OR d.merek LIKE ? OR d.model LIKE ? OR u.nama LIKE ?)';
        $l = '%' . $f['q'] . '%'; array_push($p, $l, $l, $l, $l, $l);
    }
    if (!empty($f['status']))  { $w[] = 's.status = ?';          $p[] = $f['status']; }
    if (!empty($f['dari']))    { $w[] = 's.tanggal_masuk >= ?';  $p[] = $f['dari']; }
    if (!empty($f['sampai']))  { $w[] = 's.tanggal_masuk <= ?';  $p[] = $f['sampai']; }
    if (!empty($f['kategori'])) { $w[] = 's.id_kategori = ?';     $p[] = (int)$f['kategori']; }
    if (!empty($f['teknisi'])) { $w[] = 's.id_teknisi = ?';      $p[] = (int)$f['teknisi']; }
    return [$w ? ' WHERE ' . implode(' AND ', $w) : '', $p];
}
const SERVIS_FROM = ' FROM servis s
    JOIN perangkat d ON d.id_perangkat = s.id_perangkat
    JOIN pelanggan p ON p.id_pelanggan = d.id_pelanggan
    JOIN kategori_kerusakan k ON k.id_kategori = s.id_kategori
    JOIN users u ON u.id_user = s.id_teknisi ';

function servis_count(array $f): int
{
    [$w, $p] = servis_where($f);
    return (int)q('SELECT COUNT(*)' . SERVIS_FROM . $w, $p)->fetchColumn();
}
function servis_rows(array $f, int $limit = 0, int $offset = 0): array
{
    [$w, $p] = servis_where($f);
    $sql = 'SELECT s.*, p.nama AS pelanggan, p.no_telepon, d.jenis_perangkat, d.merek, d.model, u.nama AS teknisi, k.nama_kategori AS kategori'
         . SERVIS_FROM . $w . ' ORDER BY s.tanggal_masuk DESC, s.id_servis DESC';
    if ($limit > 0) { $sql .= ' LIMIT ' . (int)$limit . ' OFFSET ' . (int)$offset; }
    return q($sql, $p)->fetchAll();
}
function servis_detail(int $id): ?array
{
    $r = q('SELECT s.*, p.id_pelanggan, p.nama AS pelanggan, p.no_telepon, p.alamat, d.jenis_perangkat, d.merek, d.model,
                   d.nomor_seri, d.spesifikasi, u.nama AS teknisi, k.nama_kategori AS kategori'
         . SERVIS_FROM . 'WHERE s.id_servis = ?', [$id])->fetch();
    return $r ?: null;
}

/** Render tabel servis. $o: detail (url dasar), biaya, teknisi, timeline (tombol modal riwayat). */
function servis_table(array $rows, array $o = []): string
{
    $o += ['detail' => '', 'kategori' => false, 'akhir' => false, 'biaya' => false, 'teknisi' => true, 'timeline' => false];
    if (!$rows) {
        return '<div class="empty"><i data-lucide="inbox"></i><p>Belum ada data servis yang sesuai.</p></div>';
    }
    $h = '<div class="table-wrap"><table class="table"><thead><tr><th>Kode Servis</th><th>Pelanggan</th><th>Perangkat</th>' . ($o['kategori'] ? '<th>Kategori</th>' : '');
    if ($o['teknisi']) { $h .= '<th>Teknisi</th>'; }
    $h .= '<th>Tgl Masuk</th>' . ($o['biaya'] ? '<th>Estimasi</th>' : '') . ($o['akhir'] ? '<th>Biaya Akhir</th>' : '') . '<th>Status</th><th class="no-print">Aksi</th></tr></thead><tbody>';
    foreach ($rows as $r) {
        $h .= '<tr><td><b class="code">' . e($r['kode_servis']) . '</b></td><td>' . e($r['pelanggan']) . '</td><td>'
            . e($r['jenis_perangkat']) . '<small class="sub">' . e($r['merek'] . ' ' . $r['model']) . '</small></td>'
            . ($o['kategori'] ? '<td>' . e(str_replace('Kerusakan ', '', $r['kategori'])) . '</td>' : '');
        if ($o['teknisi']) { $h .= '<td>' . e($r['teknisi']) . '</td>'; }
        $h .= '<td>' . tgl($r['tanggal_masuk']) . '</td>' . ($o['biaya'] ? '<td>' . rupiah($r['estimasi_biaya']) . '</td>' : '')
            . ($o['akhir'] ? '<td>' . ($r['biaya_akhir'] !== null ? rupiah($r['biaya_akhir']) : '-') . '</td>' : '')
            . '<td>' . status_badge($r['status']) . '</td><td class="no-print"><div class="row-actions">';
        if ($o['timeline']) {
            $h .= '<button type="button" class="btn btn-sm btn-ghost" data-timeline="' . (int)$r['id_servis'] . '" data-kode="' . e($r['kode_servis']) . '"><i data-lucide="history"></i>Riwayat</button>';
        }
        $h .= '<a class="btn btn-sm btn-soft" href="' . e($o['detail'] . (int)$r['id_servis']) . '"><i data-lucide="eye"></i>Detail</a></div></td></tr>';
    }
    return $h . '</tbody></table></div>';
}

function timeline_html(int $id): string
{
    $rows = q('SELECT r.*, u.nama FROM riwayat_status r JOIN users u ON u.id_user = r.id_user
               WHERE r.id_servis = ? ORDER BY r.waktu_perubahan DESC, r.id_riwayat DESC', [$id])->fetchAll();
    if (!$rows) { return '<p class="muted">Belum ada riwayat status.</p>'; }
    $h = '<ol class="timeline">';
    foreach ($rows as $r) {
        $h .= '<li><span class="tl-dot" style="--c:' . e(STATUS_COLOR[$r['status_baru']] ?? '#999') . '"></span><div class="tl-body">'
            . '<div class="tl-head">' . status_badge($r['status_baru'])
            . ($r['status_sebelumnya'] ? '<small class="muted">dari ' . e($r['status_sebelumnya']) . '</small>' : '<small class="muted">status awal</small>') . '</div>'
            . ($r['keterangan'] ? '<p>' . nl2br(e($r['keterangan'])) . '</p>' : '')
            . '<small class="muted">' . e($r['nama']) . ' &bull; ' . tgl($r['waktu_perubahan'], true) . '</small></div></li>';
    }
    return $h . '</ol>';
}

function generate_kode(): string
{
    $prefix = 'TC-' . date('Ymd') . '-';
    $last = q('SELECT kode_servis FROM servis WHERE kode_servis LIKE ? ORDER BY kode_servis DESC LIMIT 1', [$prefix . '%'])->fetchColumn();
    $n = $last ? (int)substr($last, -3) + 1 : 1;
    return $prefix . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
}
function log_status(int $idServis, int $idUser, ?string $dari, string $ke, string $ket): void
{
    q('INSERT INTO riwayat_status (id_servis,id_user,status_sebelumnya,status_baru,keterangan,waktu_perubahan) VALUES (?,?,?,?,?,?)',
      [$idServis, $idUser, $dari, $ke, $ket, date('Y-m-d H:i:s')]);
}
