<?php
/**
 * Vista: Lista de Accesos (Grupo #5)
 * CLIENTE: se renderiza en el navegador con los datos del SERVIDOR.
 * Si exit_time es null, el miembro aún está dentro (botón "Registrar salida").
 */
require_once __DIR__ . '/../layouts/header.php';

$methodLabels = [
    'manual' => 'Manual',
    'tarjeta' => 'Tarjeta',
    'qr' => 'QR',
    'huella' => 'Huella'
];
?>

<h2>Gestión de Accesos</h2>

<div class="actions">
    <a href="/index.php?controller=access&action=create" class="btn btn-primary">+ Registrar Acceso</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Miembro</th>
            <th>Fecha</th>
            <th>Entrada</th>
            <th>Salida</th>
            <th>Método</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($accesses)): ?>
            <tr>
                <td colspan="8" class="text-center">No hay accesos registrados</td>
            </tr>
        <?php else: ?>
            <?php $rowNumber = 1; ?>
            <?php foreach ($accesses as $access): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rowNumber++); ?></td>
                    <td><?php echo htmlspecialchars($access['member_name']); ?></td>
                    <td><?php echo htmlspecialchars($access['access_date']); ?></td>
                    <td><?php echo htmlspecialchars($access['entry_time']); ?></td>
                    <td><?php echo htmlspecialchars($access['exit_time'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($methodLabels[$access['method']] ?? $access['method']); ?></td>
                    <td>
                        <?php if (empty($access['exit_time'])): ?>
                            <span class="badge badge-warning">Dentro</span>
                        <?php else: ?>
                            <span class="badge badge-success">Fuera</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=access&action=edit&id=<?php echo htmlspecialchars($access['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <?php if (empty($access['exit_time'])): ?>
                            <a href="/index.php?controller=access&action=checkout&id=<?php echo htmlspecialchars($access['id']); ?>"
                               class="btn btn-sm btn-primary"
                               onclick="return confirm('¿Registrar la salida ahora?')">Registrar salida</a>
                        <?php endif; ?>
                        <a href="/index.php?controller=access&action=delete&id=<?php echo htmlspecialchars($access['id']); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este acceso?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
