<div class="card">
    <h1>Documento</h1>
    <pre class="sql-preview"><?= htmlspecialchars($sqlPreview) ?></pre>
    <?php if ($doc): ?>
        <h2><?= htmlspecialchars($doc['title']) ?></h2>
        <p><?= nl2br(htmlspecialchars($doc['body'])) ?></p>
        <p>Público: <?= (int) $doc['is_public'] ? 'Sí' : 'No (confidencial)' ?></p>
    <?php else: ?>
        <p>No se encontró documento con id=<?= htmlspecialchars($id) ?></p>
    <?php endif; ?>
    <a href="index.php?route=home/index">← Volver</a>
</div>
