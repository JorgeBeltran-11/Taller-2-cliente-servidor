<?php
/**
 * Modelo de Alimentación / Dieta semanal - Grupo #4
 *
 * Cada fila es una comida de un día de la semana de un miembro:
 * día + tipo de comida + descripción + calorías/proteína.
 */

require_once __DIR__ . '/../config/database.php';

class MealPlan
{
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    private function params($data)
    {
        return [
            'member_id' => (int) $data['member_id'],
            'day_of_week' => $data['day_of_week'],
            'meal_type' => $data['meal_type'],
            'food_description' => trim($data['food_description']),
            'calories' => (isset($data['calories']) && $data['calories'] !== '')
                ? (int) $data['calories'] : null,
            'protein_g' => (isset($data['protein_g']) && $data['protein_g'] !== '')
                ? $data['protein_g'] : null,
            'week_start' => !empty($data['week_start']) ? $data['week_start'] : date('Y-m-d'),
            'notes' => $data['notes'] ?? null
        ];
    }

    private function dayOrder()
    {
        return "CASE p.day_of_week
                    WHEN 'Lunes' THEN 1 WHEN 'Martes' THEN 2 WHEN 'Miercoles' THEN 3
                    WHEN 'Jueves' THEN 4 WHEN 'Viernes' THEN 5 WHEN 'Sabado' THEN 6
                    ELSE 7 END";
    }

    /** @return array Dieta semanal con el nombre del miembro */
    public function getAll()
    {
        $sql = "SELECT p.*, m.name AS member_name
                FROM meal_plans p
                INNER JOIN members m ON m.id = p.member_id
                ORDER BY " . $this->dayOrder() . ", m.name ASC, p.meal_type ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** @return array|false Datos del registro o false si no existe */
    public function getById($id)
    {
        $sql = "SELECT p.*, m.name AS member_name
                FROM meal_plans p
                INNER JOIN members m ON m.id = p.member_id
                WHERE p.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return string ID creado */
    public function create($data)
    {
        $sql = "INSERT INTO meal_plans
                    (member_id, day_of_week, meal_type, food_description, calories, protein_g, week_start, notes)
                VALUES
                    (:member_id, :day_of_week, :meal_type, :food_description, :calories, :protein_g, :week_start, :notes)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->params($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE meal_plans
                SET member_id = :member_id, day_of_week = :day_of_week, meal_type = :meal_type,
                    food_description = :food_description, calories = :calories,
                    protein_g = :protein_g, week_start = :week_start, notes = :notes
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $p = $this->params($data);
        $p['id'] = $id;
        return $stmt->execute($p);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM meal_plans WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
