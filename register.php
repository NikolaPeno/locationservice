<?php
require_once __DIR__ . '/../partials/header.php';
$msg = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $password2 = $_POST['password2'] ?? '';
  if (!$username || !$password || !$password2) {
    $error = 'Попуните сва поља.';
  } elseif ($password !== $password2) {
    $error = 'Лозинке се не поклапају.';
  } else {
    try {
      $hash = password_hash($password, PASSWORD_BCRYPT);
      $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, 'user')");
      $stmt->execute([$username, $hash]);
      $msg = 'Регистрација успјешна. Сада се можете пријавити.';
    } catch (Exception $e) {
      $error = 'Корисничко име је заузето.';
    }
  }
}
?>
<div class="card">
  <h2>Регистрација</h2>
  <?php if ($msg): ?><p class="success"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
  <?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
  <form method="post" data-validate="true">
    <label>Корисничко име</label>
    <input name="username" data-required="true">
    <label>Лозинка</label>
    <input type="password" name="password" data-required="true">
    <label>Понови лозинку</label>
    <input type="password" name="password2" data-required="true">
    <div class="form-actions">
      <button class="btn primary" type="submit">Креирај налог</button>
    </div>
  </form>
</div>
<?php require_once __DIR__ . '/../partials/footer.php'; ?>
