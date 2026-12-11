<?php
/**
 * Controlador de Accesos - Grupo #5
 *
 * SERVIDOR: valida miembro/fecha/horas y permite registrar la
 * salida (acción checkout) de un acceso que sigue abierto.
 */

require_once __DIR__ . '/../models/AccessLog.php';
require_once __DIR__ . '/../models/Member.php';

class AccessLogController
{
    const METHODS = ['manual', 'tarjeta', 'qr', 'huella'];

    private $accessModel;
    private $memberModel;

    public function __construct()
    {
        $this->accessModel = new AccessLog();
        $this->memberModel = new Member();
    }

    public function index()
    {
        $accesses = $this->accessModel->getAll();
        require_once __DIR__ . '/../views/accesses/index.php';
    }

    public function create()
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/accesses/create.php';
    }

    public function store()
    {
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->accessModel->create($_POST);
            header('Location: /index.php?controller=access&action=index&success=created');
            exit;
        }
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/accesses/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }
        $access = $this->accessModel->getById($id);
        if (!$access) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }
        $members = $this->memberModel->getAll();
        $errors = [];
        require_once __DIR__ . '/../views/accesses/edit.php';
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=access&action=index&error=not_found');
            exit;
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->accessModel->update($id, $_POST);
            header('Location: /index.php?controller=access&action=index&success=updated');
            exit;
        }
        $access = $this->accessModel->getById($id);
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/accesses/edit.php';
    }

    /** Registra la salida (hora actual) de un acceso abierto */
    public function checkout()
    {
        $id = $_GET['id'] ?? null;
        if ($id && $this->accessModel->checkout($id)) {
            header('Location: /index.php?controller=access&action=index&success=checked_out');
        } else {
            header('Location: /index.php?controller=access&action=index&error=not_found');
        }
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->accessModel->delete($id);
            header('Location: /index.php?controller=access&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=access&action=index&error=delete_failed');
        }
        exit;
    }

    private function validate($data, $excludeId = null)
    {
        $errors = [];
        if (empty($data['member_id'])
            || !$this->memberModel->getById((int) $data['member_id'])) {
            $errors['member_id'] = 'Debe seleccionar un miembro válido';
        }
        if (empty($data['access_date'])
            || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['access_date'])) {
            $errors['access_date'] = 'La fecha de acceso es requerida';
        }
        if (empty($data['entry_time'])
            || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $data['entry_time'])) {
            $errors['entry_time'] = 'La hora de entrada es requerida';
        }
        if (!empty($data['exit_time'])) {
            if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $data['exit_time'])) {
                $errors['exit_time'] = 'Hora de salida no válida';
            } elseif (!empty($data['entry_time']) && $data['exit_time'] < $data['entry_time']) {
                $errors['exit_time'] = 'La salida no puede ser antes de la entrada';
            }
        }
        if (!empty($data['method']) && !in_array($data['method'], self::METHODS, true)) {
            $errors['method'] = 'Método de acceso no válido';
        }
        return $errors;
    }
}
