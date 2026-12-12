<?php
require_once __DIR__ . '/includes/functions.php';
if (user()) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $un = trim($_POST['username'] ?? '');
    $pw = $_POST['password'] ?? '';
    $r = one("SELECT id, nama, password, role FROM users WHERE username = ?", 's', [$un]);
    if ($r && password_verify($pw, $r['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $r['id'], 'nama' => $r['nama'], 'role' => $r['role']];
        redirect('dashboard.php');
    }
    $error = 'Username atau password salah.';
}
$pageTitle = 'Masuk';
include __DIR__ . '/includes/header.php';
?>
<div class="auth-split">
    <div class="auth-aside">
        <p class="eyebrow">MediSync</p>
        <h2>Akses layanan klinik Anda.</h2>
        <p class="mb-0">Masuk untuk mengelola kunjungan, melihat jadwal, dan membaca hasil pemeriksaan.</p>
        <ul>
            <li><i class="bi bi-check2"></i>Pendaftaran kunjungan daring</li>
            <li><i class="bi bi-check2"></i>Riwayat diagnosa dan resep</li>
            <li><i class="bi bi-check2"></i>Data terlindungi per peran</li>
        </ul>
    </div>
    <div class="auth-form">
        <h3>Masuk</h3>
        <p class="text-muted mb-4">Gunakan akun yang telah terdaftar.</p>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus value="<?= e($_POST['username'] ?? '') ?>">
                <div class="invalid-feedback">Username wajib diisi.</div>
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
                <div class="invalid-feedback">Password wajib diisi.</div>
            </div>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <p class="text-center text-muted mt-4 mb-0">Pasien baru? <a href="<?= url('register.php') ?>">Buat akun</a></p>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
