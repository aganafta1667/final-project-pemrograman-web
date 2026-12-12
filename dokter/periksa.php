<?php
require_once __DIR__ . '/../includes/functions.php';
require_login('dokter');
$u = user();
$id = (int)($_GET['id'] ?? 0);

$k = one("SELECT k.*, p.nama pasien, p.no_hp, p.alamat FROM kunjungan k JOIN users p ON p.id = k.pasien_id WHERE k.id = ? AND k.dokter_id = ?", 'ii', [$id, $u['id']]);
if (!$k) { flash('danger', 'Data kunjungan tidak ditemukan.'); redirect('dokter/kunjungan.php'); }
if ($k['status'] === 'Batal') { flash('warning', 'Kunjungan yang dibatalkan tidak dapat diperiksa.'); redirect('dokter/kunjungan.php'); }

$err = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $k['diagnosa'] = trim($_POST['diagnosa'] ?? '');
    $k['resep_obat'] = trim($_POST['resep_obat'] ?? '');
    if ($k['diagnosa'] === '') $err[] = 'Diagnosa wajib diisi.';
    if ($k['resep_obat'] === '') $err[] = 'Resep obat wajib diisi (isi "-" jika tidak ada).';
    if (!$err) {
        q("UPDATE kunjungan SET diagnosa = ?, resep_obat = ?, status = 'Selesai' WHERE id = ? AND dokter_id = ?",
          'ssii', [$k['diagnosa'], $k['resep_obat'], $id, $u['id']]);
        flash('success', 'Pemeriksaan disimpan. Status kunjungan: Selesai.');
        redirect('dokter/kunjungan.php');
    }
}

$pageTitle = 'Pemeriksaan';
$active = 'kunjungan';
include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-3">Pemeriksaan Pasien</h4>
<div class="row g-3">
    <div class="col-lg-4"><div class="card h-100"><div class="card-body">
        <h5><i class="bi bi-person"></i> Data Pasien</h5>
        <p class="mb-1"><strong><?= e($k['pasien']) ?></strong></p>
        <p class="mb-1">No. HP: <?= e($k['no_hp'] ?: '-') ?></p>
        <p class="mb-1">Alamat: <?= e($k['alamat'] ?: '-') ?></p>
        <p class="mb-1">Tanggal: <?= tgl($k['tanggal_kunjungan']) ?></p>
        <p class="mb-1">Status: <?= badge($k['status']) ?></p>
        <hr><p class="mb-1 fw-semibold">Keluhan</p><p class="text-pre mb-0"><?= e($k['keluhan']) ?></p>
    </div></div></div>
    <div class="col-lg-8"><div class="card"><div class="card-body">
        <h5><i class="bi bi-clipboard2-pulse"></i> Hasil Pemeriksaan</h5>
        <?php if ($err): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($err as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <form method="post" class="needs-validation" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Diagnosa</label>
                <textarea name="diagnosa" rows="4" class="form-control" required><?= e($k['diagnosa']) ?></textarea><div class="invalid-feedback">Diagnosa wajib diisi.</div></div>
            <div class="mb-3"><label class="form-label">Resep Obat</label>
                <textarea name="resep_obat" rows="4" class="form-control" required><?= e($k['resep_obat']) ?></textarea><div class="invalid-feedback">Resep obat wajib diisi.</div></div>
            <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Simpan &amp; Tandai Selesai</button>
            <a href="kunjungan.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div></div></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
