<?php
/**
 * Vista: Crear Casillero (Grupo #2)
 * CLIENTE: el formulario envía los datos por POST al SERVIDOR.
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Nuevo Casillero</h2>

<form method="POST" action="/index.php?controller=locker&action=store" class="form">
    <div class="form-group">
        <label for="locker_number">Número de casillero *</label>
        <input type="text" id="locker_number" name="locker_number" required placeholder="Ej: A-03"
               value="<?php echo htmlspecialchars($_POST['locker_number'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['locker_number']) ? 'error' : ''); ?>">
        <?php if (isset($errors['locker_number'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['locker_number']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="location">Ubicación</label>
        <input type="text" id="location" name="location" placeholder="Ej: Vestidor principal"
               value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" required>
            <option value="available">Disponible</option>
            <option value="occupied">Ocupado</option>
            <option value="maintenance">Mantenimiento</option>
        </select>
    </div>

    <div class="form-group">
        <label for="member_id">Miembro asignado (solo si está ocupado)</label>
        <select id="member_id" name="member_id"
                class="<?php echo htmlspecialchars(isset($errors['member_id']) ? 'error' : ''); ?>">
            <option value="">-- Sin asignar --</option>
            <?php foreach ($members as $member): ?>
                <option value="<?php echo htmlspecialchars($member['id']); ?>"
                    <?php echo htmlspecialchars(($_POST['member_id'] ?? '') == $member['id'] ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($member['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['member_id'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['member_id']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=locker&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
