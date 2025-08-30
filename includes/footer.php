</main>

<?php // Footer ?>
<footer class="bg-dark text-light mt-5">
  <?php // Bagian atas footer ?>
  <div class="footer-top py-5">
    <div class="container text-center">
      <?php // Logo Sekolah ?>
      <i class="bi bi-mortarboard fs-1 text-light mb-3"></i>
      
      <?php // Nama & Deskripsi ?>
      <h3 class="fw-bold">Sekolah Nusantara</h3>
      <p class="mb-1">SMK Unggulan yang Menghasilkan SDM Bermutu dan Berdaya Saing Tinggi</p>
      
      <?php // Link Sosial Media ?>
      <div class="mt-3">
        <a href="https://facebook.com" target="_blank" class="btn btn-primary btn-sm me-2">
          <i class="bi bi-facebook"></i>
        </a>
        <a href="https://instagram.com" target="_blank" class="btn btn-danger btn-sm me-2">
          <i class="bi bi-instagram"></i>
        </a>
        <a href="https://www.youtube.com/watch?v=0m3ac1OIEDA" target="_blank" class="btn btn-danger btn-sm">
          <i class="bi bi-youtube"></i>
        </a>
      </div>
    </div>
  </div>

  <?php // Bagian bawah footer ?>
  <div class="footer-bottom bg-black text-center small py-3">
    <div>© <?= date('Y') ?> Sekolah Nusantara. All rights reserved.</div>
    <div class="mt-1">
      <a class="text-decoration-none text-light" href="<?= BASE_PATH ?>/about.php">Tentang</a> • 
      <a class="text-decoration-none text-light" href="<?= BASE_PATH ?>/contact.php">Kontak</a>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/axios@1.7.7/dist/axios.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>const BASE_PATH = "<?= BASE_PATH ?>";</script>
<script src="<?= BASE_PATH ?>/assets/js/main.js"></script>
</body>
</html>
