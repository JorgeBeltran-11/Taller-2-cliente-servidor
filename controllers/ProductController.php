<?php
/**
 * Controlador de Productos del gym - Grupo #6
 *
 * SERVIDOR: valida nombre único, precio/stock no negativos y categoría.
 */

require_once __DIR__ . '/../models/Product.php';

class ProductController
{
    const CATEGORIES = ['Suplementos', 'Alimentacion', 'Bebidas', 'Ropa', 'Accesorios', 'Otros'];

    private $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function index()
    {
        $products = $this->productModel->getAll();
        require_once __DIR__ . '/../views/products/index.php';
    }

    public function create()
    {
        $errors = [];
        require_once __DIR__ . '/../views/products/create.php';
    }

    public function store()
    {
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->productModel->create($_POST);
            header('Location: /index.php?controller=product&action=index&success=created');
            exit;
        }
        require_once __DIR__ . '/../views/products/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=product&action=index&error=not_found');
            exit;
        }
        $product = $this->productModel->getById($id);
        if (!$product) {
            header('Location: /index.php?controller=product&action=index&error=not_found');
            exit;
        }
        $errors = [];
        require_once __DIR__ . '/../views/products/edit.php';
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=product&action=index&error=not_found');
            exit;
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->productModel->update($id, $_POST);
            header('Location: /index.php?controller=product&action=index&success=updated');
            exit;
        }
        $product = $this->productModel->getById($id);
        require_once __DIR__ . '/../views/products/edit.php';
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->productModel->delete($id);
            header('Location: /index.php?controller=product&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=product&action=index&error=delete_failed');
        }
        exit;
    }

    private function validate($data, $excludeId = null)
    {
        $errors = [];
        if (empty(trim($data['name'] ?? ''))) {
            $errors['name'] = 'El nombre del producto es requerido';
        } elseif ($this->productModel->nameExists($data['name'], $excludeId)) {
            $errors['name'] = 'Ya existe un producto con ese nombre';
        }
        if (!in_array($data['category'] ?? '', self::CATEGORIES, true)) {
            $errors['category'] = 'Debe seleccionar una categoría válida';
        }
        if (!isset($data['price']) || $data['price'] === '' || !is_numeric($data['price'])) {
            $errors['price'] = 'El precio es requerido y debe ser numérico';
        } elseif ((float) $data['price'] < 0) {
            $errors['price'] = 'El precio no puede ser negativo';
        }
        if (!isset($data['stock']) || $data['stock'] === ''
            || !filter_var($data['stock'], FILTER_VALIDATE_INT)
            || (int) $data['stock'] < 0) {
            $errors['stock'] = 'El stock debe ser un entero mayor o igual a 0';
        }
        if (!empty($data['status']) && !in_array($data['status'], ['active', 'inactive'], true)) {
            $errors['status'] = 'Estado no válido';
        }
        return $errors;
    }
}
