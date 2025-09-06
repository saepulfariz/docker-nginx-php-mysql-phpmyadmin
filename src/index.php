<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h1>Student List</h1>
<a href="create.php">+ Add New Student</a>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
<?php foreach ($students as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= $s['name'] ?></td>
    <td><?= $s['email'] ?></td>
    <td>
        <a href="update.php?id=<?= $s['id'] ?>">Edit</a> |
        <a href="delete.php?id=<?= $s['id'] ?>" onclick="return confirm('Yakin?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

