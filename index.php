<?php
require_once __DIR__ . '/includes/auth.php';
$u = current_user();
redirect($u ? home_path($u['role']) : '/auth/login.php');
