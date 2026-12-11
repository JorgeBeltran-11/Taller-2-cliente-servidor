<?php
/**
 * Controlador de Alimentación / Dieta semanal - Grupo #4
 *
 * SERVIDOR: valida miembro/día/tipo de comida y calorías.
 */

require_once __DIR__ . '/../models/MealPlan.php';
require_once __DIR__ . '/../models/Member.php';

class MealPlanController
{
    const DAYS = ['Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado', 'Domingo'];
    const MEAL_TYPES = ['Desayuno', 'Almuerzo', 'Merienda', 'Cena', 'Snack'];

    private $mealModel;
    private $memberModel;

    public function __construct()
    {
        $this->mealModel = new MealPlan();
        $this->memberModel = new Member();
    }

    public function index()
    {
        $meals = $this->mealModel->getAll();
        require_once __DIR__ . '/../views/mealplans/index.php';
    }

    public function create()
    {
        $errors = [];
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/mealplans/create.php';
    }

    public function store()
    {
        $errors = $this->validate($_POST);
        if (empty($errors)) {
            $this->mealModel->create($_POST);
            header('Location: /index.php?controller=mealplan&action=index&success=created');
            exit;
        }
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/mealplans/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=mealplan&action=index&error=not_found');
            exit;
        }
        $meal = $this->mealModel->getById($id);
        if (!$meal) {
            header('Location: /index.php?controller=mealplan&action=index&error=not_found');
            exit;
        }
        $members = $this->memberModel->getAll();
        $errors = [];
        require_once __DIR__ . '/../views/mealplans/edit.php';
    }

    public function update()
    {
        $id = $_POST['id'] ?? null;
        if (!$id) {
            header('Location: /index.php?controller=mealplan&action=index&error=not_found');
            exit;
        }
        $errors = $this->validate($_POST, $id);
        if (empty($errors)) {
            $this->mealModel->update($id, $_POST);
            header('Location: /index.php?controller=mealplan&action=index&success=updated');
            exit;
        }
        $meal = $this->mealModel->getById($id);
        $members = $this->memberModel->getAll();
        require_once __DIR__ . '/../views/mealplans/edit.php';
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->mealModel->delete($id);
            header('Location: /index.php?controller=mealplan&action=index&success=deleted');
        } else {
            header('Location: /index.php?controller=mealplan&action=index&error=delete_failed');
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
        if (!in_array($data['day_of_week'] ?? '', self::DAYS, true)) {
            $errors['day_of_week'] = 'Debe seleccionar un día de la semana válido';
        }
        if (!in_array($data['meal_type'] ?? '', self::MEAL_TYPES, true)) {
            $errors['meal_type'] = 'Debe seleccionar un tipo de comida válido';
        }
        if (empty(trim($data['food_description'] ?? ''))) {
            $errors['food_description'] = 'La descripción del alimento es requerida';
        }
        if (isset($data['calories']) && $data['calories'] !== ''
            && (!filter_var($data['calories'], FILTER_VALIDATE_INT)
                || (int) $data['calories'] < 0)) {
            $errors['calories'] = 'Las calorías no pueden ser negativas';
        }
        if (isset($data['protein_g']) && $data['protein_g'] !== ''
            && (!is_numeric($data['protein_g']) || (float) $data['protein_g'] < 0)) {
            $errors['protein_g'] = 'La proteína no puede ser negativa';
        }
        if (!empty($data['week_start'])
            && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['week_start'])) {
            $errors['week_start'] = 'Fecha de inicio de semana no válida (AAAA-MM-DD)';
        }
        return $errors;
    }
}
