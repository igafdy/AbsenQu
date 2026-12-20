<?php
require __DIR__ . '/config/koneksi.php';
require __DIR__ . '/includes/functions.php';
require_login();
$title = 'Profil Admin';
$active = 'profil';
$err = [];
$st = $pdo->prepare('SELECT * FROM users WHERE id=?');
$st->execute([$_SESSION['user_id']]);
$u = $st->fetch();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $lama = $_POST['password_lama'] ?? '';
    $baru = $_POST['password_baru'] ?? '';
    if ($nama === '')
        $err[] = 'Nama wajib diisi.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))
        $err[] = 'Email tidak valid.';
    if ($baru !== '') {
        if (!password_verify($lama, $u['password']))
            $err[] = 'Password lama salah.';
        if (strlen($baru) < 6)
            $err[] = 'Password baru minimal 6 karakter.';
    }
    if (!$err) {
        try {
            if ($baru !== '')
                $pdo->prepare('UPDATE users SET nama=?,email=?,password=? WHERE id=?')->execute([$nama, $email, password_hash($baru, PASSWORD_DEFAULT), $u['id']]);
            else
                $pdo->prepare('UPDATE users SET nama=?,email=? WHERE id=?')->execute([$nama, $email, $u['id']]);
            $_SESSION['nama'] = $nama;
            flash('success', 'Profil berhasil diperbarui.');
            redirect('profil.php');
        } catch (PDOException $ex) {
            $err[] = 'Email sudah digunakan.';
        }
    }
}
require __DIR__ . '/includes/header.php'; ?>
<div class="card" style="max-width:600px">
    <div class="card-header">Profil Admin</div>
    <div class="card-body">
        <?php foreach ($err as $x): ?>
            <div class="alert alert-danger py-2"><?= e($x) ?></div><?php endforeach; ?>
        <form method="post"><?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Username</label><input class="form-control"
                    value="<?= e($u['username']) ?>" disabled></div>
            <div class="mb-3"><label class="form-label">Nama *</label><input name="nama" class="form-control"
                    value="<?= e($_POST['nama'] ?? $u['nama']) ?>"></div>
            <div class="mb-3"><label class="form-label">Email *</label><input name="email" class="form-control"
                    value="<?= e($_POST['email'] ?? $u['email']) ?>"></div>
            <hr>
            <div class="small text-muted mb-2">Kosongkan jika tidak ingin mengganti password.</div>
            <div class="mb-3"><label class="form-label">Password Lama</label><input type="password" name="password_lama"
                    class="form-control"></div>
            <div class="mb-3"><label class="form-label">Password Baru</label><input type="password" name="password_baru"
                    class="form-control"></div>
            <button class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>