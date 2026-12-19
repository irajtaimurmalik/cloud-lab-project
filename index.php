<?php
require '/var/www/config.php';
mysqli_report(MYSQLI_REPORT_OFF);
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
$host = gethostname();
$db = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$connected = !$db->connect_errno;

if ($connected) {
  $db->query("CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    roll_no VARCHAR(30) NOT NULL,
    department VARCHAR(60) NOT NULL,
    added_by VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)");
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
    $st = $db->prepare("INSERT INTO students (name, roll_no, department, added_by) VALUES (?,?,?,?)");
    $st->bind_param('ssss', $_POST['name'], $_POST['roll_no'], $_POST['department'], $host);
    $st->execute();
    header('Location: ' . $_SERVER['PHP_SELF']); exit;
  }
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8"><title>Student Records</title>
<style>
 body{font-family:Arial;max-width:800px;margin:30px auto}
 .banner{background:#0b5ed7;color:#fff;padding:14px;border-radius:6px;font-size:20px}
 table{border-collapse:collapse;width:100%;margin-top:15px}
 td,th{border:1px solid #ccc;padding:6px;text-align:left}
 input{padding:6px;margin:3px}
</style></head><body>
<div class="banner">Served by: <?= h(SERVER_NAME) ?> &nbsp;(<?= h($host) ?>)</div>
<p>Database: <?= $connected ? '<b style="color:green">Connected to RDS</b> ('.h(DB_HOST).')'
                             : '<b style="color:red">NOT connected: '.h($db->connect_error).'</b>' ?></p>
<h2>Student Records</h2>
<form method="post">
 <input name="name" placeholder="Name" required>
 <input name="roll_no" placeholder="Roll No" required>
 <input name="department" placeholder="Department" required>
 <button>Add</button>
</form>
<?php if ($connected): ?>
<table><tr><th>ID</th><th>Name</th><th>Roll No</th><th>Dept</th><th>Added via</th></tr>
<?php $r = $db->query("SELECT * FROM students ORDER BY id DESC");
  while ($row = $r->fetch_assoc()): ?>
 <tr><td><?= h($row['id']) ?></td><td><?= h($row['name']) ?></td><td><?= h($row['roll_no']) ?></td>
     <td><?= h($row['department']) ?></td><td><?= h($row['added_by']) ?></td></tr>
<?php endwhile; ?></table>
<?php endif; ?>
</body></html>