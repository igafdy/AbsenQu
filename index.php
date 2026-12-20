<?php
require __DIR__ . '/config/koneksi.php'; require __DIR__ . '/includes/functions.php';
redirect(empty($_SESSION['user_id']) ? 'login.php' : 'dashboard.php');
