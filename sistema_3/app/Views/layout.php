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
        body { font-family: system-ui, sans-serif; margin: 0; background: #e8f6f3; color: #2c3e50; }
        header { background: #00b894; color: #fff; padding: 1rem 2rem; }
        header a { color: #fff; margin-left: 1rem; text-decoration: underline; }
        main { max-width: 800px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,.08); margin-bottom: 1rem; }
        .sql-preview, pre.file { font-family: monospace; font-size: .85rem; background: #2d3436; color: #dfe6e9; padding: .75rem; border-radius: 4px; overflow-x: auto; }
        .warn { background: #fff3cd; padding: .75rem; border-radius: 4px; }
        .badge { background: #0984e3; padding: .2rem .5rem; border-radius: 4px; font-size: .75rem; }
        code { background: #eee; padding: .1rem .3rem; border-radius: 3px; }
    </style>
</head>
<body>
<header>
    <strong><?= htmlspecialchars($config['name']) ?></strong>
    <span class="badge">Lab #3 — URL</span>
    <a href="index.php?route=home/index">Inicio</a>
    <a href="index.php?route=doc/file&amp;file=publico.txt">Ver archivo</a>
</header>
<main><?= $content ?? '' ?></main>
</body>
</html>
