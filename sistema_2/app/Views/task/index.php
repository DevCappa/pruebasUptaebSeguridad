<div class="card">
    <h1>Tareas</h1>
    <form method="get" action="index.php">
        <input type="hidden" name="route" value="task/index">
        <label>Buscar (CRUD — parámetro vulnerable <code>q</code>)</label>
        <input type="text" name="q" value="<?= htmlspecialchars($q ?? '') ?>" placeholder="Ej: informe">
        <button type="submit">Buscar</button>
    </form>
    <?php if (!empty($sqlPreview)): ?>
        <p><strong>Consulta generada (visible para el laboratorio):</strong></p>
        <pre class="sql-preview"><?= htmlspecialchars($sqlPreview) ?></pre>
    <?php endif; ?>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>ID</th><th>Título</th><th>Estado</th><th>Acciones</th></tr>
        </thead>
        <tbody>
        <?php foreach ($tasks as $t): ?>
            <tr>
                <td><?= (int) $t['id'] ?></td>
                <td><?= htmlspecialchars($t['title']) ?></td>
                <td><?= htmlspecialchars($t['status']) ?></td>
                <td>
                    <a class="btn" href="index.php?route=task/edit&amp;id=<?= (int) $t['id'] ?>">Editar</a>
                    <a class="btn btn-danger" href="index.php?route=task/delete&amp;id=<?= (int) $t['id'] ?>"
                       onclick="return confirm('¿Eliminar?')">Borrar</a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($tasks)): ?>
            <tr><td colspan="4">Sin resultados</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
