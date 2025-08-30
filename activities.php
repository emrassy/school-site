<?php
$pageTitle = 'Kegiatan - Sekolah Nusantara';
$active = 'activities';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/data.php';
?>
<div class="container my-5">
  <h1 class="mb-4 reveal">Daftar Kegiatan</h1>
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
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>