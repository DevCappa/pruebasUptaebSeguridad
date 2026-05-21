<?php

$config = require dirname(__DIR__) . '/config/app.php';
$pdo = App\Core\Database::get($config['db_path']);

$pdo->exec('CREATE TABLE IF NOT EXISTS documents (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT UNIQUE NOT NULL,
    title TEXT NOT NULL,
    body TEXT NOT NULL,
    is_public INTEGER DEFAULT 1
)');

$count = (int) $pdo->query('SELECT COUNT(*) FROM documents')->fetchColumn();
if ($count === 0) {
    $stmt = $pdo->prepare('INSERT INTO documents (slug, title, body, is_public) VALUES (?, ?, ?, ?)');
    $stmt->execute(['manual', 'Manual del estudiante', 'Contenido público del curso.', 1]);
    $stmt->execute(['reglamento', 'Reglamento interno', 'Normas de uso del laboratorio.', 1]);
    $stmt->execute(['secreto', 'Notas confidenciales', 'API_KEY=uptaeb-demo-no-usar-en-produccion', 0]);
}

$docsDir = $config['docs_path'];
if (!is_dir($docsDir)) {
    mkdir($docsDir, 0755, true);
}
$publicFile = $docsDir . '/publico.txt';
if (!file_exists($publicFile)) {
    file_put_contents($publicFile, "Archivo público de demostración.\n");
}
$secretFile = dirname(__DIR__) . '/storage/secret_lab.txt';
if (!file_exists($secretFile)) {
    file_put_contents($secretFile, "SECRETO_LAB=path_traversal_ok\n");
}
