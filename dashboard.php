<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$u = user();
$pageTitle = 'Dashboard';
$active = 'dashboard';
include __DIR__ . '/includes/header.php';

function stat_card($label, $n) {
    echo '<div class="col-6 col-lg-3"><div class="stat"><div class="stat-label">' . e($label) . '</div><div class="stat-value">' . (int)$n . '</div></div></div>';
}
?>
<div class="page-head"><p class="eyebrow"><?= e(ucfirst($u['role'])) ?></p><h4>Selamat datang, <?= e($u['nama']) ?></h4></div>

<?php if ($u['role'] === 'admin'): ?>
<div class="row g-3">
    <?php
    stat_card('Total Pasien', one("SELECT COUNT(*) n FROM users WHERE role='pasien'")['n'], 'bi-people', 'primary');
    stat_card('Total Dokter', one("SELECT COUNT(*) n FROM users WHERE role='dokter'")['n'], 'bi-person-badge', 'success');
    stat_card('Jadwal Praktik', one("SELECT COUNT(*) n FROM jadwal_praktik")['n'], 'bi-calendar-week', 'info');
    stat_card('Total Kunjungan', one("SELECT COUNT(*) n FROM kunjungan")['n'], 'bi-clipboard2-pulse', 'warning');
    ?>
</div>

<?php elseif ($u['role'] === 'dokter'):
    $jadwal = all("SELECT * FROM jadwal_praktik WHERE dokter_id = ? ORDER BY FIELD(hari," . HARI_SQL . "), jam_mulai", 'i', [$u['id']]);
    $total = one("SELECT COUNT(*) n FROM kunjungan WHERE dokter_id = ?", 'i', [$u['id']])['n'];
    $tunggu = one("SELECT COUNT(*) n FROM kunjungan WHERE dokter_id = ? AND status = 'Menunggu'", 'i', [$u['id']])['n'];
?>
<div class="row g-3 mb-4">
    <?php stat_card('Total Pasien Mendaftar', $total, 'bi-people', 'primary'); stat_card('Menunggu Pemeriksaan', $tunggu, 'bi-hourglass-split', 'warning'); ?>
</div>
<div class="card"><div class="card-body">
    <h5><i class="bi bi-calendar-week"></i> Jadwal Praktik Saya</h5>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th></tr></thead>
        <tbody>
        <?php foreach ($jadwal as $j): ?><tr><td><?= e($j['hari']) ?></td><td><?= jam($j['jam_mulai']) ?></td><td><?= jam($j['jam_selesai']) ?></td></tr>
        <?php endforeach; if (!$jadwal): ?><tr><td colspan="3" class="text-center text-muted">Belum ada jadwal.</td></tr><?php endif; ?>
        </tbody></table></div>
</div></div>

<?php else:
    $last = one("SELECT k.*, d.nama dokter, d.spesialisasi FROM kunjungan k JOIN users d ON d.id = k.dokter_id WHERE k.pasien_id = ? ORDER BY k.id DESC LIMIT 1", 'i', [$u['id']]);
?>
<div class="row g-3">
    <div class="col-lg-6"><div class="card h-100"><div class="card-body">
        <h5><i class="bi bi-clipboard2-pulse"></i> Kunjungan Terakhir</h5>
        <?php if ($last): ?>
            <p class="mb-1"><strong><?= e($last['dokter']) ?></strong> <span class="text-muted">(<?= e($last['spesialisasi']) ?>)</span></p>
            <p class="mb-1">Tanggal: <?= tgl($last['tanggal_kunjungan']) ?></p>
            <p class="mb-1">Status: <?= badge($last['status']) ?></p>
            <p class="mb-0 text-muted">Keluhan: <?= e($last['keluhan']) ?></p>
        <?php else: ?>
            <p class="text-muted mb-2">Anda belum memiliki kunjungan.</p>
            <a href="<?= url('pasien/daftar.php') ?>" class="btn btn-primary btn-sm">Daftar Kunjungan</a>
        <?php endif; ?>
    </div></div></div>
    <div class="col-lg-6"><div class="card h-100"><div class="card-body">
        <h5><i class="bi bi-info-circle"></i> Info Klinik</h5>
        <p class="mb-1"><i class="bi bi-geo-alt"></i> Jl. Kesehatan No. 10, Surabaya</p>
        <p class="mb-1"><i class="bi bi-telephone"></i> (031) 555-0123</p>
        <p class="mb-1"><i class="bi bi-clock"></i> Senin - Sabtu, 08.00 - 17.00 WIB</p>
        <p class="mb-0 text-muted small">Harap datang 15 menit sebelum jadwal praktik dokter.</p>
    </div></div></div>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
