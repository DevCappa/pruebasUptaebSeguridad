<?php
$config = require dirname(__DIR__, 2) . '/config/app.php';
$title = $title ?? $config['name'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: system-ui, sans-serif; margin: 0; background: #f5f0e8; color: #2d3436; }
        header { background: #6c5ce7; color: #fff; padding: 1rem 2rem; }
        header a { color: #ffeaa7; margin-left: 1rem; }
        main { max-width: 900px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,.08); margin-bottom: 1rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: .5rem; border-bottom: 1px solid #eee; }
        label { display: block; margin-top: .75rem; font-weight: 600; }
        input, textarea, select { width: 100%; padding: .5rem; margin-top: .25rem; border: 1px solid #ccc; border-radius: 4px; }
        button, .btn { display: inline-block; margin-top: .5rem; padding: .5rem 1rem; background: #6c5ce7; color: #fff; border: 0; border-radius: 4px; cursor: pointer; text-decoration: none; font-size: .9rem; }
        .btn-danger { background: #d63031; }
        .sql-preview { font-family: monospace; font-size: .8rem; background: #2d3436; color: #dfe6e9; padding: .75rem; border-radius: 4px; overflow-x: auto; }
        .badge { background: #2d3436; padding: .2rem .5rem; border-radius: 4px; font-size: .75rem; }
    </style>
</head>
<body>
<header>
    <strong><?= htmlspecialchars($config['name']) ?></strong>
    <span class="badge">Lab #2 — CRUD</span>
    <a href="index.php?route=task/index">Listado</a>
    <a href="index.php?route=task/create">Nueva tarea</a>
</header>
<main><?= $content ?? '' ?></main>
</body>
</html>
