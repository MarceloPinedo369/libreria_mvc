<h3>Mi perfil</h3>

<form method="POST" action="<?= BASE_URL ?>auth/actualizarPerfil">

    <div>
        <label>Nuevo usuario</label>
        <input type="text" name="username">
    </div>

    <div>
        <label>Nueva contraseña</label>
        <input type="password" name="password">
    </div>

    <button type="submit">Guardar cambios</button>
</form>
