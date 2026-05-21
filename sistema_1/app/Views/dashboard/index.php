<div class="card">
    <h1>Panel</h1>
    <p>Sesión iniciada como <strong><?= htmlspecialchars($user['username']) ?></strong> (<?= htmlspecialchars($user['role']) ?>).</p>
    <p class="hint">Si entró sin conocer la contraseña, explotó SQL Injection en el formulario de login.</p>
</div>
