<?php
$pageTitle = 'Kontak - Sekolah Nusantara';
$active = 'contact';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/csrf.php';
?>
<div class="container my-5">
  <h1 class="mb-4 reveal">Hubungi Kami</h1>
  <div class="row g-4">
    <div class="col-lg-7">
      <form id="contactForm" class="card shadow-sm">
        <div class="card-body">
          <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" placeholder="Nama Anda" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Subjek</label>
            <input type="text" name="subject" class="form-control" placeholder="Subjek pesan" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Pesan</label>
            <textarea name="message" rows="5" class="form-control" placeholder="Tuliskan pesan Anda..." required></textarea>
          </div>
          <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-send"></i> Kirim Pesan
          </button>
        </div>
      </form>
    </div>
    <div class="col-lg-5">
      <div class="p-4 rounded-4 bg-light h-100 shadow-sm">
        <h5 class="fw-bold mb-2">Informasi Kontak</h5>
        <p class="mb-1"><i class="bi bi-geo-alt"></i> Jalan Pendidikan No. 123, Bandung</p>
        <p class="mb-1"><i class="bi bi-telephone"></i> (022) 123-4567</p>
        <p class="mb-3"><i class="bi bi-envelope"></i> info@sekolahnusantara.sch.id</p>
        <div class="ratio ratio-16x9 rounded-4 overflow-hidden">
          <iframe src="https://www.google.com/maps?q=-6.917464,107.619123&z=13&output=embed" allowfullscreen></iframe>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>