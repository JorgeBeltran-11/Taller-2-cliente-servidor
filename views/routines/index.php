<?php
/**
 * Vista: Lista de Rutinas de ejercicios (Grupo #3)
 * CLIENTE: se renderiza en el navegador con los datos del SERVIDOR.
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Rutinas de Ejercicios</h2>

<div class="actions">
    <a href="/index.php?controller=routine&action=create" class="btn btn-primary">+ Nuevo Ejercicio en Rutina</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Miembro</th>
            <th>Rutina</th>
            <th>Ejercicio</th>
            <th>Grupo muscular</th>
            <th>Día</th>
            <th>Series × Reps</th>
            <th>Peso (kg)</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($routines)): ?>
            <tr>
                <td colspan="9" class="text-center">No hay rutinas registradas</td>
            </tr>
        <?php else: ?>
            <?php $rowNumber = 1; ?>
            <?php foreach ($routines as $routine): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rowNumber++); ?></td>
                    <td><?php echo htmlspecialchars($routine['member_name']); ?></td>
                    <td><?php echo htmlspecialchars($routine['routine_name']); ?></td>
                    <td><?php echo htmlspecialchars($routine['exercise_name']); ?></td>
                    <td><?php echo htmlspecialchars($routine['muscle_group'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($routine['day_of_week']); ?></td>
                    <td><?php echo htmlspecialchars($routine['sets_count']); ?> × <?php echo htmlspecialchars($routine['repetitions']); ?></td>
                    <td><?php echo htmlspecialchars($routine['weight_kg'] ?? '-'); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=routine&action=edit&id=<?php echo htmlspecialchars($routine['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=routine&action=delete&id=<?php echo htmlspecialchars($routine['id']); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este ejercicio de la rutina?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
