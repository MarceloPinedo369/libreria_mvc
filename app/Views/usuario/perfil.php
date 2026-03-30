<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card card-perfil shadow-sm p-4 text-center">

                <!-- Icono / Foto -->
                <?php if(!empty($usuario['foto'])): ?>
                    <img src="<?= BASE_URL ?>public/uploads/usuarios/<?= $usuario['foto'] ?>"
                         class="rounded-circle mb-3"
                         style="width:120px;height:120px;object-fit:cover;border:4px solid var(--accent);">
                <?php else: ?>
                    <i class="bi bi-person-circle perfil-icon"></i>
                <?php endif; ?>

                <h3 class="fw-bold mb-4">
                    <?= htmlspecialchars($usuario['nombre'].' '.$usuario['apellido']) ?>
                </h3>

                <!-- DATOS -->
                <p class="perfil-linea">
                    <span class="perfil-label">Email:</span>
                    <span class="perfil-valor"><?= htmlspecialchars($usuario['email']) ?></span>
                </p>

                <p class="perfil-linea">
                    <span class="perfil-label">Rol:</span>
                    <span class="perfil-valor"><?= htmlspecialchars($usuario['rol']) ?></span>
                </p>

                <p class="perfil-linea">
                    <span class="perfil-label">Fecha de registro:</span>
                    <span class="perfil-valor"><?= $usuario['fecha_registro'] ?></span>
                </p>

                <a href="<?= BASE_URL ?>usuario/edit/<?= $usuario['id_usuario'] ?>"
                   class="btn btn-primary mt-3 px-4">
                    <i class="bi bi-pencil me-2"></i>Editar perfil
                </a>
            </div>
        </div>
    </div>
</div>

<style>
/* ================= PERFIL ================= */
.card-perfil {
    background-color: var(--surface-bg);
    border: 1px solid var(--surface-border);
    border-radius: 14px;
}

/* ICONO */
.perfil-icon {
    font-size: 6rem;
    color: var(--accent);
    margin-bottom: 1rem;
}

[data-theme="dark"] .perfil-icon {
    color: #ffd369;
}

/* LINEA */
.perfil-linea {
    margin-bottom: 0.6rem;
    font-size: 1rem;
}

/* LABEL (Email, Rol, Fecha) */
.perfil-label {
    font-weight: 600;
    color: #6b7280; /* gris en claro */
    margin-right: 6px;
}

[data-theme="dark"] .perfil-label {
    color: #9ca3af; /* gris claro en oscuro */
}

/* VALOR (correo, rol, fecha) */
.perfil-valor {
    color: #2563eb; /* azul */
    font-weight: 500;
}

[data-theme="dark"] .perfil-valor {
    color: #60a5fa; /* azul claro */
}

/* BOTÓN */
.card-perfil .btn-primary {
    background-color: var(--accent);
    border-color: var(--accent);
}
.card-perfil .btn-primary:hover {
    background-color: #2e7d32;
}
</style>
