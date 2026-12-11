<?php
/**
 * Vista: Lista de Alimentación / Dieta semanal (Grupo #4)
 * CLIENTE: se renderiza en el navegador con los datos del SERVIDOR.
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Alimentación - Dieta Semanal</h2>

<div class="actions">
    <a href="/index.php?controller=mealplan&action=create" class="btn btn-primary">+ Nueva Comida</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Miembro</th>
            <th>Día</th>
            <th>Tipo de comida</th>
            <th>Alimento</th>
            <th>Calorías</th>
            <th>Proteína (g)</th>
            <th>Semana desde</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($meals)): ?>
            <tr>
                <td colspan="9" class="text-center">No hay comidas registradas en la dieta semanal</td>
            </tr>
        <?php else: ?>
            <?php $rowNumber = 1; ?>
            <?php foreach ($meals as $meal): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rowNumber++); ?></td>
                    <td><?php echo htmlspecialchars($meal['member_name']); ?></td>
                    <td><?php echo htmlspecialchars($meal['day_of_week']); ?></td>
                    <td><?php echo htmlspecialchars($meal['meal_type']); ?></td>
                    <td><?php echo htmlspecialchars($meal['food_description']); ?></td>
                    <td><?php echo htmlspecialchars($meal['calories'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($meal['protein_g'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($meal['week_start']); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=mealplan&action=edit&id=<?php echo htmlspecialchars($meal['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=mealplan&action=delete&id=<?php echo htmlspecialchars($meal['id']); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar esta comida de la dieta?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
