<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';
if (!empty($_SESSION['user_id']))
  redirect('dashboard.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  csrf_check();
  $u = trim($_POST['username'] ?? '');
  $pw = $_POST['password'] ?? '';
  if ($u === '' || $pw === '')
    $err = 'Username/email dan password wajib diisi.';
  else {
    $st = $pdo->prepare('SELECT * FROM users WHERE username=? OR email=? LIMIT 1');
    $st->execute([$u, $u]);
    $us = $st->fetch();
    if ($us && password_verify($pw, $us['password'])) {
      session_regenerate_id(true);
      $_SESSION['user_id'] = $us['id'];
      $_SESSION['nama'] = $us['nama'];
      redirect('dashboard.php');
    } else
      $err = 'Username/email atau password salah.';
  }
}
?><!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Absensi Bakesbangpol DKI Jakarta</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= url('assets/css/style.css') ?>" rel="stylesheet">
</head>

<body>
  <div class="login-wrap">
    <div class="card p-4" style="max-width:400px;width:100%">
      <div class="text-center mb-3"><i class="bi bi-building text-primary" style="font-size:3rem"></i>
        <h4 class="fw-bold mb-0">Sistem Absensi Karyawan</h4>
        <div class="text-muted small">Bakesbangpol DKI Jakarta</div>
      </div>
      <?php if ($err): ?>
        <div class="alert alert-danger py-2"><?= e($err) ?></div><?php endif; ?>
      <form method="post" novalidate><?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Username / Email</label><input name="username" class="form-control"
            value="<?= e($_POST['username'] ?? '') ?>" autofocus></div>
        <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password"
            class="form-control"></div>
        <button class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Masuk</button>
      </form>
      <div class="text-center mt-3 small"><a href="absen/login.php">Login Karyawan (halaman absen)</a></div>
    </div>
  </div>
</body>

</html>