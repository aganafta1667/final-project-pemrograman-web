<?php
require_once __DIR__ . '/../includes/functions.php';
require_login('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $kid = (int)($_POST['id'] ?? 0);
    if (($_POST['act'] ?? '') === 'hapus') {
        q("DELETE FROM kunjungan WHERE id = ?", 'i', [$kid]);
        flash('success', 'Data kunjungan dihapus.');
    } elseif (($_POST['act'] ?? '') === 'status' && in_array($_POST['status'] ?? '', ['Menunggu', 'Selesai', 'Batal'], true)) {
        q("UPDATE kunjungan SET status = ? WHERE id = ?", 'si', [$_POST['status'], $kid]);
        flash('success', 'Status kunjungan diperbarui.');
    }
    redirect('admin/kunjungan.php' . (!empty($_GET['cari']) ? '?cari=' . urlencode($_GET['cari']) : ''));
}

$cari = trim($_GET['cari'] ?? '');
$like = "%$cari%";
$data = all("SELECT k.*, p.nama pasien, d.nama dokter, d.spesialisasi, j.hari, j.jam_mulai, j.jam_selesai
             FROM kunjungan k
             JOIN users p ON p.id = k.pasien_id
             JOIN users d ON d.id = k.dokter_id
             JOIN jadwal_praktik j ON j.id = k.jadwal_id
             WHERE p.nama LIKE ? OR d.nama LIKE ? OR k.keluhan LIKE ? OR k.status LIKE ?
             ORDER BY k.tanggal_kunjungan DESC, k.id DESC", 'ssss', [$like, $like, $like, $like]);

$pageTitle = 'Kelola Kunjungan';
$active = 'kunjungan';
include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-3">Riwayat Kunjungan Pasien</h4>
<form class="row g-2 mb-3" method="get">
    <div class="col-sm-8 col-md-5"><input type="search" name="cari" class="form-control" placeholder="Cari pasien, dokter, keluhan, status..." value="<?= e($cari) ?>"></div>
    <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button></div>
    <?php if ($cari): ?><div class="col-auto"><a href="?" class="btn btn-outline-secondary">Reset</a></div><?php endif; ?>
</form>

<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Tanggal</th><th>Pasien</th><th>Dokter</th><th>Jadwal</th><th>Keluhan</th><th>Diagnosa / Resep</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($data as $i => $d): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td class="text-nowrap"><?= tgl($d['tanggal_kunjungan']) ?></td>
        <td><?= e($d['pasien']) ?></td>
        <td><?= e($d['dokter']) ?><br><small class="text-muted"><?= e($d['spesialisasi']) ?></small></td>
        <td class="text-nowrap"><?= e($d['hari']) ?><br><small><?= jam($d['jam_mulai']) ?>-<?= jam($d['jam_selesai']) ?></small></td>
        <td class="text-pre"><?= e($d['keluhan']) ?></td>
        <td class="text-pre small"><?= $d['diagnosa'] ? '<strong>Dx:</strong> ' . e($d['diagnosa']) . "\n<strong>Rx:</strong> " . e($d['resep_obat']) : '<span class="text-muted">-</span>' ?></td>
        <td>
            <form method="post">
                <?= csrf_field() ?><input type="hidden" name="act" value="status"><input type="hidden" name="id" value="<?= $d['id'] ?>">
                <select name="status" class="form-select form-select-sm" data-autosubmit>
                    <?php foreach (['Menunggu', 'Selesai', 'Batal'] as $s): ?><option <?= $d['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
                </select>
            </form>
        </td>
        <td class="text-end">
            <form method="post" class="d-inline" data-confirm="Hapus data kunjungan ini?">
                <?= csrf_field() ?><input type="hidden" name="act" value="hapus"><input type="hidden" name="id" value="<?= $d['id'] ?>">
                <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
            </form>
        </td>
    </tr>
    <?php endforeach; if (!$data): ?><tr><td colspan="9" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr><?php endif; ?>
    </tbody>
</table></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
