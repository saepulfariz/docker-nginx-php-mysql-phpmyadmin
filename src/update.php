<?php
require 'db.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("UPDATE students SET name = ?, email = ? WHERE id = ?");
    $stmt->execute([$_POST['name'], $_POST['email'], $id]);
    header("Location: index.php");
    exit;
}
?>

<h2>Edit Student</h2>
<form method="POST">
    Name: <input name="name" value="<?= $student['name'] ?>"><br>
    Email: <input name="email" value="<?= $student['email'] ?>"><br>
    <button type="submit">Update</button>
</form>
<a href="index.php">Back</a>
