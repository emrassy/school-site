<?php
$pageTitle = 'Tentang Kami - Sekolah Nusantara';
$active = 'about';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/data.php';
?>
<div class="container my-5">
  <h1 class="mb-3 reveal">Tentang Kami</h1>
  <p class="lead text-secondary reveal">
    Sekolah Nusantara berfokus pada pengembangan karakter, kreativitas, dan literasi digital siswa.
  </p>
  <div class="row g-4 mt-2">
    <div class="col-md-6 reveal">
      <div class="p-4 rounded-4 bg-light h-100 shadow-sm">
        <h5 class="fw-bold mb-2">Visi</h5>
        <p>Menjadi institusi pendidikan unggul yang mencetak generasi berkarakter, berprestasi, dan berdaya saing global.</p>
      </div>
    </div>
    <div class="col-md-6 reveal">
      <div class="p-4 rounded-4 bg-light h-100 shadow-sm">
        <h5 class="fw-bold mb-2">Misi</h5>
        <ul class="mb-0">
          <li>Menyelenggarakan pembelajaran berkualitas dan inklusif.</li>
          <li>Mendorong inovasi dan kreativitas siswa.</li>
          <li>Membangun budaya literasi dan teknologi.</li>
        </ul>
      </div>
    </div>
  </div>
  <div class="ratio ratio-16x9 mt-4 reveal">
    <iframe src="https://www.youtube.com/embed/0m3ac1OIEDA" title="Video Profil Sekolah" allowfullscreen></iframe>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>