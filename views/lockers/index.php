<?php
/**
 * Vista: Lista de Casilleros (Grupo #2)
 * CLIENTE: se renderiza en el navegador con los datos del SERVIDOR.
 */
require_once __DIR__ . '/../layouts/header.php';

$statusLabels = [
    'available' => 'Disponible',
    'occupied' => 'Ocupado',
    'maintenance' => 'Mantenimiento'
];
?>

<h2>Gestión de Casilleros</h2>

<div class="actions">
    <a href="/index.php?controller=locker&action=create" class="btn btn-primary">+ Nuevo Casillero</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Número</th>
            <th>Ubicación</th>
            <th>Estado</th>
            <th>Miembro asignado</th>
            <th>Fecha asignación</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($lockers)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay casilleros registrados</td>
            </tr>
        <?php else: ?>
            <?php $rowNumber = 1; ?>
            <?php foreach ($lockers as $locker): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rowNumber++); ?></td>
                    <td><?php echo htmlspecialchars($locker['locker_number']); ?></td>
                    <td><?php echo htmlspecialchars($locker['location'] ?? '-'); ?></td>
                    <td>
                        <span class="badge badge-<?php echo htmlspecialchars($locker['status'] === 'available' ? 'success' : 'warning'); ?>">
                            <?php echo htmlspecialchars($statusLabels[$locker['status']] ?? $locker['status']); ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($locker['member_name'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($locker['assigned_at'] ?? '-'); ?></td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=locker&action=edit&id=<?php echo htmlspecialchars($locker['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <?php if ($locker['status'] === 'occupied'): ?>
                            <a href="/index.php?controller=locker&action=release&id=<?php echo htmlspecialchars($locker['id']); ?>"
                               class="btn btn-sm btn-primary"
                               onclick="return confirm('¿Liberar este casillero?')">Liberar</a>
                        <?php endif; ?>
                        <a href="/index.php?controller=locker&action=delete&id=<?php echo htmlspecialchars($locker['id']); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este casillero?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
