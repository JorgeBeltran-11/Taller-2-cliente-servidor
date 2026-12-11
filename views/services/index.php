<?php
/**
 * Vista: Lista de Servicios (Grupo #1)
 * CLIENTE: se renderiza en el navegador con los datos del SERVIDOR.
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Servicios</h2>

<div class="actions">
    <a href="/index.php?controller=service&action=create" class="btn btn-primary">+ Nuevo Servicio</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>Duración (min)</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($services)): ?>
            <tr>
                <td colspan="7" class="text-center">No hay servicios registrados</td>
            </tr>
        <?php else: ?>
            <?php $rowNumber = 1; ?>
            <?php foreach ($services as $service): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rowNumber++); ?></td>
                    <td><?php echo htmlspecialchars($service['name']); ?></td>
                    <td><?php echo htmlspecialchars($service['description'] ?? '-'); ?></td>
                    <td>$<?php echo htmlspecialchars($service['price']); ?></td>
                    <td><?php echo htmlspecialchars($service['duration_minutes']); ?></td>
                    <td>
                        <span class="badge badge-<?php echo htmlspecialchars($service['status'] === 'active' ? 'success' : 'warning'); ?>">
                            <?php echo htmlspecialchars($service['status'] === 'active' ? 'Activo' : 'Inactivo'); ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=service&action=edit&id=<?php echo htmlspecialchars($service['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=service&action=delete&id=<?php echo htmlspecialchars($service['id']); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este servicio?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
