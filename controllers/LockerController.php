<?php
/**
 * Controlador de Casilleros - Grupo #2
 *
 * SERVIDOR: además del CRUD, permite LIBERAR un casillero
 * (acción release) sin pasar por el formulario de edición.
 */

require_once __DIR__ . '/../models/Locker.php';
require_once __DIR__ . '/../models/Member.php';

class LockerController
{
    private $lockerModel;
    private $memberModel;

    public function __construct()
    {
        $this->lockerModel = new Locker();
        $this->memberModel = new Member();
    }

    public function index()
    {
        $lockers = $this->lockerModel->getAll();
        require_once __DIR__ . '/../views/lockers/index.php';
    }

    public function create()
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/create.php';
    }

    public function store()
    {
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->lockerModel->create($_POST);
            header('Location: /index.php?controller=locker&action=index&success=created');
            exit;
        }
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }
        $locker = $this->lockerModel->getById($id);
        if (!$locker) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }
        $members = $this->memberModel->getAll();
        $errors = [];
        require_once __DIR__ . '/../views/lockers/edit.php';
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=locker&action=index&error=not_found');
            exit;
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->lockerModel->update($id, $_POST);
            header('Location: /index.php?controller=locker&action=index&success=updated');
            exit;
        }
        $locker = $this->lockerModel->getById($id);
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/lockers/edit.php';
    }

    /** Libera el casillero (pasa a disponible, sin miembro asignado) */
    public function release()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->lockerModel->release($id);
            header('Location: /index.php?controller=locker&action=index&success=released');
        } else {
            header('Location: /index.php?controller=locker&action=index&error=delete_failed');
        }
        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->lockerModel->delete($id);
            header('Location: /index.php?controller=locker&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=locker&action=index&error=delete_failed');
        }
        exit;
    }

    private function validate($data, $excludeId = null)
    {
        $errors = [];
        $statuses = ['available', 'occupied', 'maintenance'];

        if (empty(trim($data['locker_number'] ?? ''))) {
            $errors['locker_number'] = 'El número de casillero es requerido';
        } elseif ($this->lockerModel->numberExists($data['locker_number'], $excludeId)) {
            $errors['locker_number'] = 'Ya existe un casillero con ese número';
        }
        if (!empty($data['status']) && !in_array($data['status'], $statuses, true)) {
            $errors['status'] = 'Estado no válido';
        }
        // Si está ocupado, debe tener un miembro válido asignado
        if (($data['status'] ?? '') === 'occupied') {
            if (empty($data['member_id'])) {
                $errors['member_id'] = 'Un casillero ocupado debe tener un miembro asignado';
            } elseif (!$this->memberModel->getById((int) $data['member_id'])) {
                $errors['member_id'] = 'El miembro seleccionado no existe';
            }
        }
        return $errors;
    }
}
