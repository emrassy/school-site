<?php
$pageTitle = 'Berita - Sekolah Nusantara';
$active = 'news';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/data.php';
?>
<div class="container my-5">
  <h1 class="mb-4 reveal">Berita Sekolah</h1>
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
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>