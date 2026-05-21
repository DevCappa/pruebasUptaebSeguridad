<div class="card">
    <h1>Iniciar sesión</h1>
    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <p>Intentos en esta sesión: <strong><?= (int) ($attempts ?? 0) ?></strong> (bloqueo breve tras 5 fallos — vulnerable a fuerza bruta).</p>
    <form method="post" action="index.php?route=auth/login">
        <label>Usuario</label>
        <input type="text" name="username" required autocomplete="username">
        <label>Contraseña</label>
        <input type="password" name="password" required autocomplete="current-password">
        <button type="submit">Entrar</button>
    </form>
    <p class="hint">Usuarios de prueba: admin / Secr3t@2024 — alumno / aula123</p>
</div>
