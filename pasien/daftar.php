<?php
require_once __DIR__ . '/../includes/functions.php';
require_login('pasien');
$u = user();

$HARI_NO = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7];
$err = [];
$v = ['jadwal_id' => (int)($_GET['jadwal'] ?? 0), 'tanggal' => '', 'keluhan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $v = ['jadwal_id' => (int)($_POST['jadwal_id'] ?? 0), 'tanggal' => $_POST['tanggal'] ?? '', 'keluhan' => trim($_POST['keluhan'] ?? '')];
    $j = one("SELECT * FROM jadwal_praktik WHERE id = ?", 'i', [$v['jadwal_id']]);
    $ts = strtotime($v['tanggal']);

    if (!$j) $err[] = 'Jadwal dokter tidak valid.';
    if (!$ts || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $v['tanggal'])) $err[] = 'Tanggal tidak valid.';
    elseif ($v['tanggal'] < date('Y-m-d')) $err[] = 'Tanggal kunjungan tidak boleh di masa lalu.';
    elseif ($j && (int)date('N', $ts) !== $HARI_NO[$j['hari']]) $err[] = 'Tanggal harus jatuh pada hari ' . $j['hari'] . '.';
    if ($v['keluhan'] === '') $err[] = 'Keluhan wajib diisi.';
    if (!$err && one("SELECT id FROM kunjungan WHERE pasien_id = ? AND jadwal_id = ? AND tanggal_kunjungan = ? AND status <> 'Batal'", 'iis', [$u['id'], $v['jadwal_id'], $v['tanggal']]))
        $err[] = 'Anda sudah terdaftar pada jadwal dan tanggal tersebut.';

    if (!$err) {
        q("INSERT INTO kunjungan (pasien_id, dokter_id, jadwal_id, tanggal_kunjungan, keluhan) VALUES (?,?,?,?,?)",
          'iiiss', [$u['id'], $j['dokter_id'], $j['id'], $v['tanggal'], $v['keluhan']]);
        flash('success', 'Pendaftaran kunjungan berhasil. Status: Menunggu.');
        redirect('pasien/riwayat.php');
    }
}

$jadwal = all("SELECT j.*, d.nama, d.spesialisasi FROM jadwal_praktik j JOIN users d ON d.id = j.dokter_id
               ORDER BY d.nama, FIELD(j.hari," . HARI_SQL . "), j.jam_mulai");

$pageTitle = 'Daftar Kunjungan';
$active = 'daftar';
include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-3">Daftar Kunjungan Baru</h4>
<div class="card" style="max-width: 720px"><div class="card-body">
    <?php if ($err): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($err as $x): ?><li><?= e($x) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="post" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3"><label class="form-label">Dokter &amp; Jadwal</label>
            <select name="jadwal_id" class="form-select" required>
                <option value="">-- Pilih Dokter / Jadwal --</option>
                <?php foreach ($jadwal as $j): ?>
                <option value="<?= $j['id'] ?>" data-hari="<?= e($j['hari']) ?>" <?= $v['jadwal_id'] === (int)$j['id'] ? 'selected' : '' ?>>
                    <?= e($j['nama']) ?> (<?= e($j['spesialisasi']) ?>) - <?= e($j['hari']) ?> <?= jam($j['jam_mulai']) ?>-<?= jam($j['jam_selesai']) ?>
                </option>
                <?php endforeach; ?>
            </select><div class="invalid-feedback">Pilih dokter dan jadwal.</div></div>
        <div class="mb-3"><label class="form-label">Tanggal Kunjungan</label>
            <input type="date" name="tanggal" class="form-control" required min="<?= date('Y-m-d') ?>" value="<?= e($v['tanggal']) ?>">
            <div class="invalid-feedback">Tanggal wajib diisi.</div>
            <div class="form-text">Tanggal harus sesuai dengan hari praktik dokter yang dipilih.</div></div>
        <div class="mb-3"><label class="form-label">Keluhan</label>
            <textarea name="keluhan" rows="4" class="form-control" required><?= e($v['keluhan']) ?></textarea><div class="invalid-feedback">Keluhan wajib diisi.</div></div>
        <button class="btn btn-primary"><i class="bi bi-send"></i> Daftar</button>
        <a href="jadwal.php" class="btn btn-secondary">Lihat Jadwal</a>
    </form>
</div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
