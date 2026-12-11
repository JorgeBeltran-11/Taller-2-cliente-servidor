<?php
/**
 * Vista: Lista de Productos del gym (Grupo #6)
 * CLIENTE: se renderiza en el navegador con los datos del SERVIDOR.
 * Alerta visual en el CLIENTE si el stock es bajo (< 5).
 */
require_once __DIR__ . '/../layouts/header.php';
?>

<h2>Gestión de Productos del Gym</h2>

<div class="actions">
    <a href="/index.php?controller=product&action=create" class="btn btn-primary">+ Nuevo Producto</a>
</div>

<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Marca</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="8" class="text-center">No hay productos registrados</td>
            </tr>
        <?php else: ?>
            <?php $rowNumber = 1; ?>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rowNumber++); ?></td>
                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                    <td><?php echo htmlspecialchars($product['category']); ?></td>
                    <td><?php echo htmlspecialchars($product['brand'] ?? '-'); ?></td>
                    <td>$<?php echo htmlspecialchars($product['price']); ?></td>
                    <td>
                        <?php echo htmlspecialchars($product['stock']); ?>
                        <?php if ((int) $product['stock'] < 5): ?>
                            <span class="badge badge-warning">Stock bajo</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge badge-<?php echo htmlspecialchars($product['status'] === 'active' ? 'success' : 'warning'); ?>">
                            <?php echo htmlspecialchars($product['status'] === 'active' ? 'Activo' : 'Inactivo'); ?>
                        </span>
                    </td>
                    <td class="actions-cell">
                        <a href="/index.php?controller=product&action=edit&id=<?php echo htmlspecialchars($product['id']); ?>" class="btn btn-sm btn-secondary">Editar</a>
                        <a href="/index.php?controller=product&action=delete&id=<?php echo htmlspecialchars($product['id']); ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('¿Está seguro de eliminar este producto?')">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
