<?php
require_once __DIR__ . '/../includes/auth.php';
session_unset();
session_destroy();
session_start();
flash('success', 'Anda berhasil logout.');
redirect('/auth/login.php');
