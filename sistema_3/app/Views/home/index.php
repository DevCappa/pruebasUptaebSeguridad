<div class="card">
    <h1>Documentos públicos</h1>
    <ul>
        <?php foreach ($documents as $d): ?>
            <li>
                <a href="index.php?route=doc/view&amp;id=<?= (int) $d['id'] ?>">
                    <?= htmlspecialchars($d['title']) ?>
                </a>
                (slug: <?= htmlspecialchars($d['slug']) ?>)
            </li>
        <?php endforeach; ?>
    </ul>
</div>
<div class="card warn">
    <h2>Enlaces de laboratorio (vulnerabilidades en URL)</h2>
    <p><strong>Open Redirect</strong> — parámetro <code>url</code>:</p>
    <p><a href="index.php?route=home/go&amp;url=https://example.com">index.php?route=home/go&amp;url=https://example.com</a></p>
    <p><strong>SQLi en URL</strong> — parámetro <code>id</code> en vista de documento:</p>
    <p><a href="index.php?route=doc/view&amp;id=1 OR 1=1--">id=1 OR 1=1--</a> (puede exponer documentos privados)</p>
    <p><strong>Path traversal</strong> — parámetro <code>file</code>:</p>
    <p><a href="index.php?route=doc/file&amp;file=../secret_lab.txt">file=../secret_lab.txt</a></p>
</div>
