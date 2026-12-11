<?php
/**
 * Controlador de Rutinas de ejercicios - Grupo #3
 *
 * SERVIDOR: valida miembro/día/series y coordina Modelo <-> Vista.
 */

require_once __DIR__ . '/../models/ExerciseRoutine.php';
require_once __DIR__ . '/../models/Member.php';

class ExerciseRoutineController
{
    const DAYS = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'];

    private $routineModel;
    private $memberModel;

    public function __construct()
    {
        $this->routineModel = new ExerciseRoutine();
        $this->memberModel = new Member();
    }

    public function index()
    {
        $routines = $this->routineModel->getAll();
        require_once __DIR__ . '/../views/routines/index.php';
    }

    public function create()
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/create.php';
    }

    public function store()
    {
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->routineModel->create($_POST);
            header('Location: /index.php?controller=routine&action=index&success=created');
            exit;
        }
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }
        $routine = $this->routineModel->getById($id);
        if (!$routine) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }
        $members = $this->memberModel->getAll();
        $errors = [];
        require_once __DIR__ . '/../views/routines/edit.php';
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=routine&action=index&error=not_found');
            exit;
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->routineModel->update($id, $_POST);
            header('Location: /index.php?controller=routine&action=index&success=updated');
            exit;
        }
        $routine = $this->routineModel->getById($id);
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/routines/edit.php';
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->routineModel->delete($id);
            header('Location: /index.php?controller=routine&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=routine&action=index&error=delete_failed');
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
        if (empty(trim($data['routine_name'] ?? ''))) {
            $errors['routine_name'] = 'El nombre de la rutina es requerido';
        }
        if (empty(trim($data['exercise_name'] ?? ''))) {
            $errors['exercise_name'] = 'El nombre del ejercicio es requerido';
        }
        if (!in_array($data['day_of_week'] ?? '', self::DAYS, true)) {
            $errors['day_of_week'] = 'Debe seleccionar un día de la semana válido';
        }
        foreach (['sets_count' => 'series', 'repetitions' => 'repeticiones'] as $field => $label) {
            if (!isset($data[$field]) || $data[$field] === ''
                || !filter_var($data[$field], FILTER_VALIDATE_INT)
                || (int) $data[$field] <= 0) {
                $errors[$field] = "Las $label deben ser un entero mayor que 0";
            }
        }
        if (isset($data['weight_kg']) && $data['weight_kg'] !== ''
            && (!is_numeric($data['weight_kg']) || (float) $data['weight_kg'] < 0)) {
            $errors['weight_kg'] = 'El peso no puede ser negativo';
        }
        return $errors;
    }
}
