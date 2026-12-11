<?php
/**
 * Vista: Crear ejercicio en rutina (Grupo #3)
 * CLIENTE: el formulario envía los datos por POST al SERVIDOR.
 */
require_once __DIR__ . '/../layouts/header.php';
$days = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'];
?>

<h2>Nuevo Ejercicio en Rutina</h2>

<form method="POST" action="/index.php?controller=routine&action=store" class="form">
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
        <label for="routine_name">Nombre de la rutina *</label>
        <input type="text" id="routine_name" name="routine_name" required placeholder="Ej: Volumen Semana 1"
               value="<?php echo htmlspecialchars($_POST['routine_name'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['routine_name']) ? 'error' : ''); ?>">
        <?php if (isset($errors['routine_name'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['routine_name']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="exercise_name">Ejercicio *</label>
        <input type="text" id="exercise_name" name="exercise_name" required placeholder="Ej: Press de banca"
               value="<?php echo htmlspecialchars($_POST['exercise_name'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['exercise_name']) ? 'error' : ''); ?>">
        <?php if (isset($errors['exercise_name'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['exercise_name']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="muscle_group">Grupo muscular</label>
        <input type="text" id="muscle_group" name="muscle_group" placeholder="Ej: Pecho, Piernas, Espalda"
               value="<?php echo htmlspecialchars($_POST['muscle_group'] ?? ''); ?>">
    </div>

    <div class="form-group">
        <label for="day_of_week">Día de la semana *</label>
        <select id="day_of_week" name="day_of_week" required
                class="<?php echo htmlspecialchars(isset($errors['day_of_week']) ? 'error' : ''); ?>">
            <?php foreach ($days as $day): ?>
                <option value="<?php echo htmlspecialchars($day); ?>"
                    <?php echo htmlspecialchars(($_POST['day_of_week'] ?? '') === $day ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($day); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['day_of_week'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['day_of_week']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="sets_count">Series *</label>
        <input type="number" id="sets_count" name="sets_count" min="1" required
               value="<?php echo htmlspecialchars($_POST['sets_count'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['sets_count']) ? 'error' : ''); ?>">
        <?php if (isset($errors['sets_count'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['sets_count']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="repetitions">Repeticiones *</label>
        <input type="number" id="repetitions" name="repetitions" min="1" required
               value="<?php echo htmlspecialchars($_POST['repetitions'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['repetitions']) ? 'error' : ''); ?>">
        <?php if (isset($errors['repetitions'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['repetitions']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="weight_kg">Peso (kg)</label>
        <input type="number" id="weight_kg" name="weight_kg" min="0" step="0.01"
               value="<?php echo htmlspecialchars($_POST['weight_kg'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['weight_kg']) ? 'error' : ''); ?>">
        <?php if (isset($errors['weight_kg'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['weight_kg']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <textarea id="notes" name="notes"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=routine&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
