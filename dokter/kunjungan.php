<?php
require_once __DIR__ . '/../includes/functions.php';
require_login('dokter');
$u = user();

$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";
$data = all("SELECT k.*, p.nama pasien, p.no_hp, j.hari, j.jam_mulai, j.jam_selesai
             FROM kunjungan k
             JOIN users p ON p.id = k.pasien_id
             JOIN jadwal_praktik j ON j.id = k.jadwal_id
             WHERE k.dokter_id = ? AND (p.nama LIKE ? OR k.keluhan LIKE ? OR k.status LIKE ?)
             ORDER BY FIELD(k.status,'Menunggu','Selesai','Batal'), k.tanggal_kunjungan, k.id", 'isss', [$u['id'], $like, $like, $like]);

$pageTitle = 'Kunjungan Pasien';
$active = 'kunjungan';
include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-3">Daftar Kunjungan Pasien</h4>
<form class="row g-2 mb-3" method="get">
    <div class="col-sm-8 col-md-5"><input type="search" name="cari" class="form-control" placeholder="Cari nama pasien, keluhan, status..." value="<?= e($cari) ?>"></div>
    <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button></div>
    <?php if ($cari): ?><div class="col-auto"><a href="?" class="btn btn-outline-secondary">Reset</a></div><?php endif; ?>
</form>

<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Tanggal</th><th>Pasien</th><th>Jadwal</th><th>Keluhan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($data as $i => $d): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td class="text-nowrap"><?= tgl($d['tanggal_kunjungan']) ?></td>
        <td><?= e($d['pasien']) ?><br><small class="text-muted"><?= e($d['no_hp']) ?></small></td>
        <td class="text-nowrap"><?= e($d['hari']) ?> <small><?= jam($d['jam_mulai']) ?>-<?= jam($d['jam_selesai']) ?></small></td>
        <td class="text-pre"><?= e($d['keluhan']) ?></td>
        <td><?= badge($d['status']) ?></td>
        <td class="text-end">
            <?php if ($d['status'] !== 'Batal'): ?>
            <a href="periksa.php?id=<?= $d['id'] ?>" class="btn btn-sm btn-primary"><i class="bi bi-stethoscope"></i> <?= $d['status'] === 'Selesai' ? 'Edit' : 'Periksa' ?></a>
            <?php else: ?><span class="text-muted">-</span><?php endif; ?>
        </td>
    </tr>
    <?php endforeach; if (!$data): ?><tr><td colspan="7" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif; ?>
    </tbody>
</table></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
