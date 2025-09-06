<?php
$host = 'db';
$db = 'app_db';
$user = 'app_user';
$pass = 'app_pass';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);

    // Buat table jika belum ada
    $pdo->exec("CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Seeder: Cek apakah data sudah ada
    $stmt = $pdo->query("SELECT COUNT(*) FROM students");
    if ($stmt->fetchColumn() == 0) {
        $pdo->exec("INSERT INTO students (name, email) VALUES
            ('Alice', 'alice@example.com'),
            ('Bob', 'bob@example.com')
        ");
    }

} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}
?>
