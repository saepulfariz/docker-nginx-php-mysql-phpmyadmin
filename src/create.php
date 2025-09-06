<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("INSERT INTO students (name, email) VALUES (?, ?)");
    $stmt->execute([$_POST['name'], $_POST['email']]);
    header("Location: index.php");
    exit;
}
?>

<h2>Add Student</h2>
<form method="POST">
    Name: <input name="name"><br>
    Email: <input name="email"><br>
    <button type="submit">Save</button>
</form>
<a href="index.php">Back</a>
