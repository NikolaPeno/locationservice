<?php
require_once __DIR__ . '/../partials/header.php';

// (admin only) //
if (isset($_GET['delete']) && has_role('admin')) {
  $id = (int)$_GET['delete'];
  $pdo->prepare("DELETE FROM objects WHERE id = ?")->execute([$id]);
  header('Location: objects.php');
  exit;
}

$stmt = $pdo->query("SELECT o.*, u.username AS creator FROM objects o LEFT JOIN users u ON u.id = o.created_by ORDER BY o.id DESC");
$objects = $stmt->fetchAll();
?>
<div class="card">
  <div style="display:flex; justify-content:space-between; align-items:center;">
    <h2>Објекти</h2>
    <?php if (has_role('user')): ?>
      <a class="btn primary" href="object_new.php">+ Нови објекат</a>
    <?php endif; ?>
  </div>
  <table class="table">
    <thead>
      <tr>
        <th>#</th><th>Назив</th><th>Категорија</th><th>Координате</th><th>Креирао</th><th>Акције</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($objects as $o): ?>
      <tr>
        <td><?= $o['id'] ?></td>
        <td><?= htmlspecialchars($o['name']) ?></td>
        <td><span class="badge"><?= htmlspecialchars($o['category']) ?></span></td>
        <td><?= $o['lat'] ?>, <?= $o['lng'] ?></td>
        <td><?= htmlspecialchars($o['creator'] ?? '-') ?></td>
        <td>
          <a class="btn" href="object_edit.php?id=<?= $o['id'] ?>">Уреди</a>
          <?php if (has_role('admin')): ?>
            <a class="btn danger" href="objects.php?delete=<?= $o['id'] ?>" onclick="return confirm('Обрисати објекат?')">Обриши</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
