<?php
/**
 * Controlador de Servicios - Grupo #1
 *
 * SERVIDOR: recibe la petición HTTP del CLIENTE, valida, usa el
 * modelo y genera la respuesta (vista / redirección).
 */

require_once __DIR__ . '/../models/Service.php';

class ServiceController
{
    private $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new Service();
    }

    public function index()
    {
        $services = $this->serviceModel->getAll();
        require_once __DIR__ . '/../views/services/index.php';
    }

    public function create()
    {
        $errors = [];
        require_once __DIR__ . '/../views/services/create.php';
    }

    public function store()
    {
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->serviceModel->create($_POST);
            header('Location: /index.php?controller=service&action=index&success=created');
            exit;
        }
        require_once __DIR__ . '/../views/services/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=service&action=index&error=not_found');
            exit;
        }
        $service = $this->serviceModel->getById($id);
        if (!$service) {
            header('Location: /index.php?controller=service&action=index&error=not_found');
            exit;
        }
        $errors = [];
        require_once __DIR__ . '/../views/services/edit.php';
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=service&action=index&error=not_found');
            exit;
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->serviceModel->update($id, $_POST);
            header('Location: /index.php?controller=service&action=index&success=updated');
            exit;
        }
        $service = $this->serviceModel->getById($id);
        require_once __DIR__ . '/../views/services/edit.php';
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->serviceModel->delete($id);
            header('Location: /index.php?controller=service&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=service&action=index&error=delete_failed');
        }
        exit;
    }

    /** SERVIDOR: validación de los datos que envía el CLIENTE */
    private function validate($data, $excludeId = null)
    {
        $errors = [];
        if (empty(trim($data['name'] ?? ''))) {
            $errors['name'] = 'El nombre del servicio es requerido';
        } elseif ($this->serviceModel->nameExists($data['name'], $excludeId)) {
            $errors['name'] = 'Ya existe un servicio con ese nombre';
        }
        if (!isset($data['price']) || $data['price'] === '' || !is_numeric($data['price'])) {
            $errors['price'] = 'El precio es requerido y debe ser numérico';
        } elseif ((float) $data['price'] < 0) {
            $errors['price'] = 'El precio no puede ser negativo';
        }
        if (!empty($data['duration_minutes'])
            && (!filter_var($data['duration_minutes'], FILTER_VALIDATE_INT)
                || (int) $data['duration_minutes'] <= 0)) {
            $errors['duration_minutes'] = 'La duración debe ser un entero mayor que 0';
        }
        if (!empty($data['status']) && !in_array($data['status'], ['active', 'inactive'], true)) {
            $errors['status'] = 'Estado no válido';
        }
        return $errors;
    }
}
