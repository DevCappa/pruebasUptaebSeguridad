<?php

$config = require dirname(__DIR__) . '/config/app.php';
$pdo = App\Core\Database::get($config['db_path']);

$pdo->exec('CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role TEXT NOT NULL
)');

$count = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
if ($count === 0) {
    $stmt = $pdo->prepare('INSERT INTO users (username, password, role) VALUES (?, ?, ?)');
    $stmt->execute(['admin', 'Secr3t@2024', 'admin']);
    $stmt->execute(['alumno', 'aula123', 'student']);
    $stmt->execute(['profesor', 'uptaeb_lab', 'teacher']);
}
