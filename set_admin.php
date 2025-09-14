
<?php
require_once __DIR__ . '/../config.php';

$new_password = password_hash('admin123', PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password_hash = :pass WHERE username = 'admin'");
$stmt->execute(['pass' => $new_password]);

echo "<h2>Šifra za admin je postavljena na <strong>admin123</strong></h2>";



