<?php
require_once __DIR__ . '/../partials/header.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  if ($username && $password) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
      $_SESSION['user'] = ['id' => $user['id'], 'username' => $user['username'], 'role' => $user['role']];
      header('Location: '.BASE_URL.'public/index.php');
      exit;
    } else {
      $error = 'Погрешно корисничко име или лозинка.';
    }
  } else {
    $error = 'Попуните сва поља.';
  }
}
?>
<div class="card">
  <h2>Пријава</h2>
  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post" data-validate="true">
    <label>Корисничко име</label>
    <input name="username" data-required="true">
    <label>Лозинка</label>
    <input type="password" name="password" data-required="true">
    <div class="form-actions">
      <button class="btn primary" type="submit">Пријави се</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
