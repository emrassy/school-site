<?php
$pageTitle = 'Beranda - Sekolah Nusantara';
$active = 'home';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/data.php';
?>
<section class="hero py-5">
  <div class="container py-4">
    <div class="row align-items-center">
      <div class="col-lg-7 mb-4 mb-lg-0">
        <h1 class="display-5 fw-bold mb-3 reveal"><?= htmlspecialchars($schoolInfo['name']) ?></h1>
        <p class="lead text-secondary reveal"><?= htmlspecialchars($schoolInfo['tagline']) ?></p>
        <p class="mb-4 reveal"><?= htmlspecialchars($schoolInfo['description']) ?></p>
        <a href="<?= BASE_PATH ?>/about.php" class="btn btn-primary btn-lg reveal"><i class="bi bi-info-circle"></i> Pelajari Lebih Lanjut</a>
      </div>
      <div class="col-lg-5 text-center">
        <img class="img-fluid rounded-4 shadow-sm reveal" src="https://cdn.pixabay.com/photo/2017/08/06/22/01/books-2596809_1280.jpg" alt="Sekolah">
      </div>
    </div>
  </div>
</section>

<section class="container my-5">
  <h2 class="mb-4 reveal">Kegiatan Unggulan</h2>
  <div class="row g-4">
    <?php foreach ($activities as $a): ?>
      <div class="col-md-6 col-lg-4 reveal">
        <div class="card h-100 card-hover">
          <img src="<?= htmlspecialchars($a['img']) ?>" class="card-img-top" alt="...">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($a['title']) ?></h5>
            <p class="card-text text-secondary small mb-2"><i class="bi bi-calendar-event"></i> <?= htmlspecialchars($a['date']) ?></p>
            <p class="card-text"><?= htmlspecialchars($a['desc']) ?></p>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="text-end mt-3">
    <a href="<?= BASE_PATH ?>/activities.php" class="btn btn-outline-primary">Lihat Semua Kegiatan</a>
  </div>
</section>

<section class="bg-light py-5">
  <div class="container">
    <h2 class="mb-4 reveal">Berita Terbaru</h2>
    <div class="row g-4">
      <?php foreach ($news as $n): ?>
        <div class="col-md-6 col-lg-4 reveal">
          <div class="card h-100 card-hover">
            <img src="<?= htmlspecialchars($n['img']) ?>" class="card-img-top" alt="...">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($n['title']) ?></h5>
              <p class="card-text text-secondary small mb-2"><i class="bi bi-calendar-event"></i> <?= htmlspecialchars($n['date']) ?></p>
              <p class="card-text"><?= htmlspecialchars($n['desc']) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-end mt-3">
      <a href="<?= BASE_PATH ?>/news.php" class="btn btn-outline-primary">Baca Semua Berita</a>
    </div>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>