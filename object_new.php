<?php
require_once __DIR__ . '/../partials/header.php';
if (!has_role('user')) { header('Location: login.php'); exit; }

$error = ''; $msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $category = trim($_POST['category'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $lat = $_POST['lat'] ?? null;
  $lng = $_POST['lng'] ?? null;
  if (!$name || $lat === null || $lng === null) {
    $error = 'Назив и координате су обавезни.';
  } else {
    $stmt = $pdo->prepare("INSERT INTO objects (name, description, category, lat, lng, created_by) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$name, $description, $category, $lat, $lng, current_user()['id']]);
    $msg = 'Објекат додан.';
  }
}
?>
<div class="card">
  <h2>Нови објекат</h2>
  <?php if ($msg): ?><p class="success"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post" data-validate="true">
    <label>Назив</label>
    <input name="name" data-required="true">
    <label>Категорија</label>
    <input name="category">
    <label>Опис</label>
    <textarea name="description" rows="3"></textarea>
    <label>Ширина (lat)</label>
    <input type="number" step="0.000001" name="lat" data-required="true">
    <label>Дужина (lng)</label>
    <input type="number" step="0.000001" name="lng" data-required="true">
    <div class="form-actions">
      <button class="btn primary" type="submit">Сачувај</button>
      <a class="btn" href="objects.php">Назад</a>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
