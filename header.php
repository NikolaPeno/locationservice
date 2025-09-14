<?php
// partials/header.php
require_once __DIR__ . '/../config.php';
?>
<!doctype html>
<html lang="sr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title> Локацијски сервис </title> 
  <link rel="stylesheet" href="<?= BASE_URL ?>lib/styles.css">
  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script defer src="<?= BASE_URL ?>lib/validate.js"></script>
</head>
<body>
<header class="site-header">
  <div class="container">
    <h1>Локацијски сервис</h1>
    <nav>
      <a href="<?= BASE_URL ?>public/index.php">Мапа</a>
      <a href="<?= BASE_URL ?>public/objects.php">Објекти</a>
      <?php if (is_logged_in()): ?>
        <?php if (has_role('admin')): ?>
          <a href="<?= BASE_URL ?>public/users.php">Корисници</a>
        <?php endif; ?>
        <span class="welcome">Пријављен: <?= htmlspecialchars(current_user()['username']) ?> (<?= htmlspecialchars(current_user()['role']) ?>)</span>
        <a href="<?= BASE_URL ?>public/logout.php">Одјава</a>
      <?php else: ?>
        <a href="<?= BASE_URL ?>public/login.php">Пријава</a>
        <a href="<?= BASE_URL ?>public/register.php">Регистрација</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
