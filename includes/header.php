<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/csrf.php';
$active = $active ?? '';
$title  = $pageTitle ?? 'Sekolah Nusantara';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_PATH ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= BASE_PATH ?>/index.php">
      <i class="bi bi-mortarboard"></i> Sekolah Nusantara
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?= $active==='home'?'active':'' ?>" href="<?= BASE_PATH ?>/index.php">
            <i class="bi bi-house-door"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active==='about'?'active':'' ?>" href="<?= BASE_PATH ?>/about.php">
            <i class="bi bi-info-circle"></i> Tentang
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active==='activities'?'active':'' ?>" href="<?= BASE_PATH ?>/activities.php">
            <i class="bi bi-activity"></i> Kegiatan
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active==='news'?'active':'' ?>" href="<?= BASE_PATH ?>/news.php">
            <i class="bi bi-newspaper"></i> Berita
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= $active==='contact'?'active':'' ?>" href="<?= BASE_PATH ?>/contact.php">
            <i class="bi bi-envelope"></i> Kontak
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<main class="flex-shrink-0">
