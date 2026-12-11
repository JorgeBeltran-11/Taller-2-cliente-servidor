<?php
/**
 * Vista: Editar producto del gym (Grupo #6)
 * CLIENTE: muestra los datos que envió el SERVIDOR para editarlos.
 */
require_once __DIR__ . '/../layouts/header.php';
$categories = ['Suplementos', 'Alimentacion', 'Bebidas', 'Ropa', 'Accesorios', 'Otros'];
?>

<h2>Editar Producto</h2>

<form method="POST" action="/index.php?controller=product&action=update" class="form">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">

    <div class="form-group">
        <label for="name">Nombre *</label>
        <input type="text" id="name" name="name" required
               value="<?php echo htmlspecialchars($product['name']); ?>"
               class="<?php echo htmlspecialchars(isset($errors['name']) ? 'error' : ''); ?>">
        <?php if (isset($errors['name'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['name']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="category">Categoría *</label>
        <select id="category" name="category" required
                class="<?php echo htmlspecialchars(isset($errors['category']) ? 'error' : ''); ?>">
            <?php foreach ($categories as $category): ?>
                <option value="<?php echo htmlspecialchars($category); ?>"
                    <?php echo htmlspecialchars($product['category'] === $category ? 'selected' : ''); ?>>
                    <?php echo htmlspecialchars($category); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <?php if (isset($errors['category'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['category']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="brand">Marca</label>
        <input type="text" id="brand" name="brand"
               value="<?php echo htmlspecialchars($product['brand'] ?? ''); ?>">
    </div>

    <div class="form-group">
        <label for="description">Descripción</label>
        <textarea id="description" name="description"><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
    </div>

    <div class="form-group">
        <label for="price">Precio *</label>
        <input type="number" id="price" name="price" min="0" step="0.01" required
               value="<?php echo htmlspecialchars($product['price']); ?>"
               class="<?php echo htmlspecialchars(isset($errors['price']) ? 'error' : ''); ?>">
        <?php if (isset($errors['price'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['price']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="stock">Stock *</label>
        <input type="number" id="stock" name="stock" min="0" required
               value="<?php echo htmlspecialchars($product['stock']); ?>"
               class="<?php echo htmlspecialchars(isset($errors['stock']) ? 'error' : ''); ?>">
        <?php if (isset($errors['stock'])): ?>
            <span class="error-message"><?php echo htmlspecialchars($errors['stock']); ?></span>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="status">Estado *</label>
        <select id="status" name="status" required>
            <option value="active" <?php echo htmlspecialchars($product['status'] === 'active' ? 'selected' : ''); ?>>Activo</option>
            <option value="inactive" <?php echo htmlspecialchars($product['status'] === 'inactive' ? 'selected' : ''); ?>>Inactivo</option>
        </select>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="/index.php?controller=product&action=index" class="btn btn-secondary">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
