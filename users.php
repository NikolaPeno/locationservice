<?php
require_once __DIR__ . '/../partials/header.php';
if (!has_role('admin')) { header('Location: index.php'); exit; }


if (isset($_GET['uid'], $_GET['role'])) {
  $uid = (int)$_GET['uid'];
  $role = $_GET['role'] === 'admin' ? 'admin' : 'user';
  $pdo->prepare("UPDATE users SET role=? WHERE id=?")->execute([$role, $uid]);
  header('Location: users.php');
  exit;
}

$users = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY id DESC")->fetchAll();
?>
<div class="card">
  <h2>Корисници</h2>
  <table class="table">
    <thead><tr><th>#</th><th>Корисник</th><th>Улога</th><th>Креиран</th><th>Акције</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><span class="badge"><?= $u['role'] ?></span></td>
        <td><?= $u['created_at'] ?></td>
        <td>
          <?php if ($u['role'] === 'user'): ?>
            <a class="btn" href="users.php?uid=<?= $u['id'] ?>&role=admin">Промовиши у администратора</a>
          <?php else: ?>
            <a class="btn" href="users.php?uid=<?= $u['id'] ?>&role=user">Поништи админ</a>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
