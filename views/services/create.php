<?php
/**
 * Vista: Crear Servicio (Grupo #1)
 * CLIENTE: el formulario envía los datos por POST al SERVIDOR.
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Nuevo Servicio</h2>

<form method="POST" action="/index.php?controller=service&action=store" class="form">
    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" required
               value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['name']) ? 'error' : ''); ?>">
        <?php if (isset($errors['name'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['name']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
        <label for="price">Precio *</label>
        <input type="number" id="price" name="price" min="0" step="0.01" required
               value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['price']) ? 'error' : ''); ?>">
        <?php if (isset($errors['price'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['price']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="duration_minutes">Duración (minutos)</label>
        <input type="number" id="duration_minutes" name="duration_minutes" min="1"
               value="<?php echo htmlspecialchars($_POST['duration_minutes'] ?? '60'); ?>"
               class="<?php echo htmlspecialchars(isset($errors['duration_minutes']) ? 'error' : ''); ?>">
        <?php if (isset($errors['duration_minutes'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['duration_minutes']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="status">Estado</label>
        <select id="status" name="status">
            <option value="active">Activo</option>
            <option value="inactive">Inactivo</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=service&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
