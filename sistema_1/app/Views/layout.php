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
        body { font-family: system-ui, sans-serif; margin: 0; background: #f0f4f8; color: #1a1a2e; }
        header { background: #16213e; color: #fff; padding: 1rem 2rem; }
        header a { color: #e94560; margin-left: 1rem; }
        main { max-width: 720px; margin: 2rem auto; padding: 0 1rem; }
        .card { background: #fff; border-radius: 8px; padding: 1.5rem; box-shadow: 0 2px 8px rgba(0,0,0,.08); }
        label { display: block; margin-top: .75rem; font-weight: 600; }
        input { width: 100%; padding: .5rem; margin-top: .25rem; border: 1px solid #ccc; border-radius: 4px; }
        button, .btn { display: inline-block; margin-top: 1rem; padding: .6rem 1.2rem; background: #e94560; color: #fff; border: 0; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .error { color: #c0392b; background: #fdecea; padding: .75rem; border-radius: 4px; }
        .hint { font-size: .85rem; color: #666; margin-top: 1rem; }
        .badge { display: inline-block; background: #0f3460; color: #fff; padding: .2rem .5rem; border-radius: 4px; font-size: .75rem; }
    </style>
</head>
<body>
<header>
    <strong><?= htmlspecialchars($config['name']) ?></strong>
    <span class="badge">Lab #1 — Login</span>
    <?php if (!empty($_SESSION['user'])): ?>
        <a href="index.php?route=auth/logout">Cerrar sesión</a>
    <?php endif; ?>
</header>
<main>
    <?= $content ?? '' ?>
</main>
</body>
</html>
