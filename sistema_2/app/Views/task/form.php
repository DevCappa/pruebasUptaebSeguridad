<div class="card">
    <h1><?= $action === 'create' ? 'Nueva tarea' : 'Editar tarea' ?></h1>
    <form method="post" action="index.php?route=task/<?= $action ?><?= $task ? '&amp;id=' . (int) $task['id'] : '' ?>">
        <label>Título</label>
        <input type="text" name="title" required value="<?= htmlspecialchars($task['title'] ?? '') ?>">
        <label>Descripción</label>
        <textarea name="description" rows="4"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>
        <label>Estado</label>
        <select name="status">
            <?php foreach (['pendiente', 'en_progreso', 'archivado'] as $s): ?>
                <option value="<?= $s ?>" <?= ($task['status'] ?? '') === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Guardar</button>
        <a class="btn" href="index.php?route=task/index" style="background:#636e72">Cancelar</a>
    </form>
</div>
