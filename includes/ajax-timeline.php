<?php
require_once __DIR__ . '/auth.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$u  = current_user();
$own = q('SELECT id_teknisi FROM servis WHERE id_servis = ?', [$id])->fetchColumn();
if ($own === false || ($u['role'] === 'teknisi' && (int)$own !== (int)$u['id'])) {
    http_response_code(403);
    exit('<p class="muted">Data tidak tersedia.</p>');
}
echo timeline_html($id);
