    <?php
    require_once dirname(__DIR__) . '/config/koneksi.php';
    $footer_kontak = null;
    $footer_query = mysqli_query($koneksi, "SELECT * FROM kontak LIMIT 1");
    if ($footer_query && mysqli_num_rows($footer_query) > 0) {
        $footer_kontak = mysqli_fetch_assoc($footer_query);
    }
    ?>
    <footer class="footer-pn">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <h5 class="footer-brand"><i class="bi bi-bank2 me-2"></i><?php echo $footer_kontak ? htmlspecialchars($footer_kontak['nama_instansi']) : 'Pengadilan Negeri'; ?></h5>
                    <p class="mb-0">Sistem Informasi Layanan Pengadilan Negeri Berbasis Web. Memberikan kemudahan akses informasi layanan, jadwal sidang, pengaduan, dan pengumuman secara online.</p>
                </div>
                <div class="col-md-4">
                    <h6 class="footer-title">Alamat</h6>
                    <p class="mb-1"><i class="bi bi-geo-alt-fill me-2"></i><?php echo $footer_kontak ? htmlspecialchars($footer_kontak['alamat']) : 'Jl. Pengadilan No. 1, Kota Anda, Indonesia 12345'; ?></p>
                </div>
                <div class="col-md-4">
                    <h6 class="footer-title">Kontak</h6>
                    <p class="mb-1"><i class="bi bi-envelope-fill me-2"></i><?php echo $footer_kontak ? htmlspecialchars($footer_kontak['email']) : 'info@pengadilannegeri.go.id'; ?></p>
                    <p class="mb-1"><i class="bi bi-telephone-fill me-2"></i><?php echo $footer_kontak ? htmlspecialchars($footer_kontak['telepon']) : '(021) 1234-5678'; ?></p>
                </div>
            </div>
            <hr class="footer-divider">
            <p class="text-center mb-0 footer-copyright">
                &copy; <?php echo date('Y'); ?> Sistem Informasi Layanan Pengadilan Negeri. Seluruh Hak Cipta Dilindungi.
            </p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
