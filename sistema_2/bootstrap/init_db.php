<?php

$config = require dirname(__DIR__) . '/config/app.php';
$pdo = App\Core\Database::get($config['db_path']);

$pdo->exec('CREATE TABLE IF NOT EXISTS tasks (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT,
    status TEXT DEFAULT "pendiente",
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
)');

$count = (int) $pdo->query('SELECT COUNT(*) FROM tasks')->fetchColumn();
if ($count === 0) {
    $rows = [
        ['Informe semanal', 'Entregar informe del módulo de seguridad', 'pendiente'],
        ['Revisión de código', 'CRUD sin validar entradas', 'en_progreso'],
        ['Práctica sqlmap', 'Probar parámetro q en listado', 'pendiente'],
        ['Credencial oculta', 'FLAG{crud_sqli_lab_uptaeb}', 'archivado'],
    ];
    $stmt = $pdo->prepare('INSERT INTO tasks (title, description, status) VALUES (?, ?, ?)');
    foreach ($rows as $row) {
        $stmt->execute($row);
    }
}
