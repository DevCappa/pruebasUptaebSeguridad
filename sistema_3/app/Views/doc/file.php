<div class="card">
    <h1>Lector de archivos</h1>
    <p>Ruta resuelta (para evidencia en aula): <code><?= htmlspecialchars($path) ?></code></p>
    <?php if ($error): ?>
        <p class="warn"><?= htmlspecialchars($error) ?></p>
    <?php else: ?>
        <pre class="file"><?= htmlspecialchars($content) ?></pre>
    <?php endif; ?>
</div>
