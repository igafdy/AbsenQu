<?php
// Jalankan SEKALI (harus login admin dulu), lalu HAPUS file ini.
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';
require_login();
if (!$pdo->query("SHOW COLUMNS FROM karyawan LIKE 'password'")->fetch())
    $pdo->exec("ALTER TABLE karyawan ADD password VARCHAR(255) NULL AFTER status_aktif");
$rows = $pdo->query('SELECT id,nik FROM karyawan WHERE password IS NULL')->fetchAll();
$u = $pdo->prepare('UPDATE karyawan SET password=? WHERE id=?');
foreach ($rows as $r)
    $u->execute([password_hash($r['nik'], PASSWORD_DEFAULT), $r['id']]);
echo 'Selesai. ' . count($rows) . ' karyawan diberi password awal = NIK masing-masing. Hapus file update_db.php. <a href="dashboard.php">Ke Dashboard</a>';
