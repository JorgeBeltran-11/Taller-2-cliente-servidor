<?php
/**
 * Vista: Registrar acceso (Grupo #5)
 * CLIENTE: el formulario envía los datos por POST al SERVIDOR.
 * Dejar la salida vacía = el miembro aún está dentro.
 */
require_once __DIR__ . '/../layouts/header.php';
$methods = ['manual' => 'Manual', 'tarjeta' => 'Tarjeta', 'qr' => 'QR', 'huella' => 'Huella'];
?>

<h2>Registrar Acceso</h2>

<form method="POST" action="/index.php?controller=access&action=store" class="form">
    <div class="form-group">
        <label for="member_id">Miembro *</label>
        <select id="member_id" name="member_id" required
                class="<?php echo htmlspecialchars(isset($errors['member_id']) ? 'error' : ''); ?>">
            <option value="">-- Seleccione un miembro --</option>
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

    <div class="form-group">
        <label for="access_date">Fecha *</label>
        <input type="date" id="access_date" name="access_date" required
               value="<?php echo htmlspecialchars($_POST['access_date'] ?? date('Y-m-d')); ?>"
               class="<?php echo htmlspecialchars(isset($errors['access_date']) ? 'error' : ''); ?>">
        <?php if (isset($errors['access_date'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['access_date']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="entry_time">Hora de entrada *</label>
        <input type="time" id="entry_time" name="entry_time" required
               value="<?php echo htmlspecialchars($_POST['entry_time'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['entry_time']) ? 'error' : ''); ?>">
        <?php if (isset($errors['entry_time'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['entry_time']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="exit_time">Hora de salida (vacío = aún dentro)</label>
        <input type="time" id="exit_time" name="exit_time"
               value="<?php echo htmlspecialchars($_POST['exit_time'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['exit_time']) ? 'error' : ''); ?>">
        <?php if (isset($errors['exit_time'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['exit_time']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="method">Método de acceso</label>
        <select id="method" name="method">
            <?php foreach ($methods as $value => $label): ?>
                <option value="<?php echo htmlspecialchars($value); ?>"
                    <?php echo htmlspecialchars(($_POST['method'] ?? 'manual') === $value ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($label); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['method'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['method']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <textarea id="notes" name="notes"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=access&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
