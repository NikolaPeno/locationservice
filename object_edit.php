<?php
require_once __DIR__ . '/../partials/header.php';
if (!has_role('user')) { header('Location: login.php'); exit; }

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM objects WHERE id = ?");
$stmt->execute([$id]);
$obj = $stmt->fetch();
if (!$obj) { echo "<p class='error'>Објекат није пронађен.</p>"; require_once __DIR__ . '/../partials/footer.php'; exit; }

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
    $stmtU = $pdo->prepare("UPDATE objects SET name=?, description=?, category=?, lat=?, lng=? WHERE id=?");
    $stmtU->execute([$name, $description, $category, $lat, $lng, $id]);
    $msg = 'Подаци су ажурирани.';
  }
}
?>
<div class="card">
  <h2>Уреди објекат #<?= $obj['id'] ?></h2>
  <?php if ($msg): ?><p class="success"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post" data-validate="true">
    <label>Назив</label>
    <input name="name" value="<?= htmlspecialchars($obj['name']) ?>" data-required="true">
    <label>Категорија</label>
    <input name="category" value="<?= htmlspecialchars($obj['category']) ?>">
    <label>Опис</label>
    <textarea name="description" rows="3"><?= htmlspecialchars($obj['description']) ?></textarea>
    <label>Ширина (lat)</label>
    <input type="number" step="0.000001" name="lat" value="<?= $obj['lat'] ?>" data-required="true">
    <label>Дужина (lng)</label>
    <input type="number" step="0.000001" name="lng" value="<?= $obj['lng'] ?>" data-required="true">
    <div class="form-actions">
      <button class="btn primary" type="submit">Сачувај</button>
      <a class="btn" href="objects.php">Назад</a>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
