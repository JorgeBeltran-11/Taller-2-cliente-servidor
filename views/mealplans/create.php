<?php
/**
 * Vista: Crear comida de la dieta semanal (Grupo #4)
 * CLIENTE: el formulario envía los datos por POST al SERVIDOR.
 */
require_once __DIR__ . '/../layouts/header.php';
$days = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'];
$mealTypes = ['Desayuno', 'Almuerzo', 'Merienda', 'Cena', 'Snack'];
?>

<h2>Nueva Comida - Dieta Semanal</h2>

<form method="POST" action="/index.php?controller=mealplan&action=store" class="form">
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
        <label for="meal_type">Tipo de comida *</label>
        <select id="meal_type" name="meal_type" required
                class="<?php echo htmlspecialchars(isset($errors['meal_type']) ? 'error' : ''); ?>">
            <?php foreach ($mealTypes as $type): ?>
                <option value="<?php echo htmlspecialchars($type); ?>"
                    <?php echo htmlspecialchars(($_POST['meal_type'] ?? '') === $type ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($type); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['meal_type'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['meal_type']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="food_description">Alimento / plato *</label>
        <textarea id="food_description" name="food_description" required
                  class="<?php echo htmlspecialchars(isset($errors['food_description']) ? 'error' : ''); ?>"><?php echo htmlspecialchars($_POST['food_description'] ?? ''); ?></textarea>
        <?php if (isset($errors['food_description'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['food_description']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="calories">Calorías (kcal)</label>
        <input type="number" id="calories" name="calories" min="0"
               value="<?php echo htmlspecialchars($_POST['calories'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['calories']) ? 'error' : ''); ?>">
        <?php if (isset($errors['calories'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['calories']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="protein_g">Proteína (g)</label>
        <input type="number" id="protein_g" name="protein_g" min="0" step="0.01"
               value="<?php echo htmlspecialchars($_POST['protein_g'] ?? ''); ?>"
               class="<?php echo htmlspecialchars(isset($errors['protein_g']) ? 'error' : ''); ?>">
        <?php if (isset($errors['protein_g'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['protein_g']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="week_start">Semana desde (lunes)</label>
        <input type="date" id="week_start" name="week_start"
               value="<?php echo htmlspecialchars($_POST['week_start'] ?? date('Y-m-d')); ?>"
               class="<?php echo htmlspecialchars(isset($errors['week_start']) ? 'error' : ''); ?>">
        <?php if (isset($errors['week_start'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['week_start']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="notes">Notas</label>
        <textarea id="notes" name="notes"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Guardar</button>
        <a href="/index.php?controller=mealplan&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
