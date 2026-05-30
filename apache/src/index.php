<?php
$host = 'mysql';
$db   = 'labdb';
$user = 'labuser';
$pass = 'labpass';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $rows = $pdo->query("SELECT * FROM users")->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("DB error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head><title>Docker Lab Demo</title>
<style>
  body { font-family: sans-serif; max-width: 600px; margin: 40px auto; }
  table { width: 100%; border-collapse: collapse; }
  th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
  th { background: #f4f4f4; }
  .badge { background: #1D9E75; color: #fff; padding: 4px 10px; border-radius: 20px; font-size: 13px; }
</style>
</head>
<body>
  <h2>Docker Lab — User List 168</h2>
  <p><span class="badge">Nginx → PHP Apache → MySQL</span></p>
  <table>
    <tr><th>ID</th><th>Name</th><th>Email</th></tr>
    <?php foreach ($rows as $r): ?>
    <tr><td><?= $r['id'] ?></td><td><?= $r['name'] ?></td><td><?= $r['email'] ?></td></tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
