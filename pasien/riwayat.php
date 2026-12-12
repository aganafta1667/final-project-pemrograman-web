<?php
require_once __DIR__ . '/../includes/functions.php';
require_login('pasien');
$u = user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $st = q("UPDATE kunjungan SET status = 'Batal' WHERE id = ? AND pasien_id = ? AND status = 'Menunggu'", 'ii', [(int)($_POST['id'] ?? 0), $u['id']]);
    flash($st->affected_rows ? 'success' : 'warning', $st->affected_rows ? 'Kunjungan berhasil dibatalkan.' : 'Kunjungan tidak dapat dibatalkan.');
    redirect('pasien/riwayat.php');
}

$data = all("SELECT k.*, d.nama dokter, d.spesialisasi, j.hari, j.jam_mulai, j.jam_selesai
             FROM kunjungan k
             JOIN users d ON d.id = k.dokter_id
             JOIN jadwal_praktik j ON j.id = k.jadwal_id
             WHERE k.pasien_id = ? ORDER BY k.tanggal_kunjungan DESC, k.id DESC", 'i', [$u['id']]);

$pageTitle = 'Riwayat Kunjungan';
$active = 'riwayat';
include __DIR__ . '/../includes/header.php';
?>
<h4 class="mb-3">Riwayat Kunjungan Saya</h4>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead><tr><th>#</th><th>Tanggal</th><th>Dokter</th><th>Keluhan</th><th>Diagnosa</th><th>Resep Obat</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($data as $i => $d): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td class="text-nowrap"><?= tgl($d['tanggal_kunjungan']) ?><br><small class="text-muted"><?= e($d['hari']) ?> <?= jam($d['jam_mulai']) ?>-<?= jam($d['jam_selesai']) ?></small></td>
        <td><?= e($d['dokter']) ?><br><small class="text-muted"><?= e($d['spesialisasi']) ?></small></td>
        <td class="text-pre"><?= e($d['keluhan']) ?></td>
        <td class="text-pre"><?= $d['diagnosa'] ? e($d['diagnosa']) : '<span class="text-muted">-</span>' ?></td>
        <td class="text-pre"><?= $d['resep_obat'] ? e($d['resep_obat']) : '<span class="text-muted">-</span>' ?></td>
        <td><?= badge($d['status']) ?></td>
        <td class="text-end">
            <?php if ($d['status'] === 'Menunggu'): ?>
            <form method="post" data-confirm="Batalkan kunjungan ini?">
                <?= csrf_field() ?><input type="hidden" name="id" value="<?= $d['id'] ?>">
                <button class="btn btn-sm btn-outline-danger">Batalkan</button>
            </form>
            <?php else: ?><span class="text-muted">-</span><?php endif; ?>
        </td>
    </tr>
    <?php endforeach; if (!$data): ?><tr><td colspan="8" class="text-center text-muted py-4">Belum ada kunjungan. <a href="daftar.php">Daftar sekarang</a></td></tr><?php endif; ?>
    </tbody>
</table></div></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
