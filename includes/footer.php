</main>
<?php if (user() && !$publicNav): ?>
<footer class="site-footer compact">
    <div class="container d-flex flex-wrap justify-content-between gap-2">
        <span>&copy; <?= date('Y') ?> MediSync</span><span>Sistem Informasi Klinik</span>
    </div>
</footer>
<?php else: ?>
<footer class="site-footer full">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="brand" href="<?= url('index.php') ?>">
                    <img src="<?= url('assets/images/icon.png') ?>" alt="MediSync" class="brand-logo">
                    <span class="brand-text"><strong>MediSync</strong><small>Layanan Rawat Jalan</small></span></a>
                <p class="mb-0">Pelayanan kesehatan rawat jalan dengan pendaftaran daring, jadwal dokter yang transparan, dan catatan pemeriksaan yang tertata.</p>
            </div>
            <div class="col-6 col-lg-2 offset-lg-1">
                <h6>Navigasi</h6>
                <ul>
                    <li><a href="<?= url('index.php#tentang') ?>">Tentang</a></li>
                    <li><a href="<?= url('index.php#layanan') ?>">Layanan</a></li>
                    <li><a href="<?= url('index.php#alur') ?>">Alur Pendaftaran</a></li>
                    <li><a href="<?= url('index.php#dokter') ?>">Jadwal Dokter</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Akun</h6>
                <ul>
                    <li><a href="<?= url('login.php') ?>">Masuk</a></li>
                    <li><a href="<?= url('register.php') ?>">Daftar Pasien</a></li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6>Kontak</h6>
                <ul>
                    <li>Jl. Kesehatan No. 10, Surabaya</li>
                    <li>(031) 555-0123</li>
                    <li>info@kliniksehat.id</li>
                    <li>Senin &ndash; Sabtu, 08.00 &ndash; 17.00 WIB</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom d-flex flex-wrap justify-content-between gap-2">
            <span>&copy; <?= date('Y') ?> MediSync. Seluruh hak dilindungi.</span>
            <span>Gawat darurat: hubungi 119 atau 112</span>
        </div>
    </div>
</footer>
<?php endif; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('assets/js/app.js') ?>"></script>
</body>
</html>
