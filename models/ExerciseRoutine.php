<?php
/**
 * Modelo de Rutina de ejercicios - Grupo #3
 *
 * Cada fila es un ejercicio dentro de la rutina semanal de un miembro:
 * rutina + ejercicio + grupo muscular + día + series/repeticiones/peso.
 */

require_once __DIR__ . '/../config/database.php';

class ExerciseRoutine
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
            'routine_name' => trim($data['routine_name']),
            'exercise_name' => trim($data['exercise_name']),
            'muscle_group' => $data['muscle_group'] ?? null,
            'day_of_week' => $data['day_of_week'],
            'sets_count' => (int) $data['sets_count'],
            'repetitions' => (int) $data['repetitions'],
            'weight_kg' => (isset($data['weight_kg']) && $data['weight_kg'] !== '')
                ? $data['weight_kg'] : null,
            'notes' => $data['notes'] ?? null
        ];
    }

    /** Ordena la semana de Lunes a Domingo */
    private function dayOrder()
    {
        return "CASE r.day_of_week
                    WHEN 'Lunes' THEN 1 WHEN 'Martes' THEN 2 WHEN 'Miercoles' THEN 3
                    WHEN 'Jueves' THEN 4 WHEN 'Viernes' THEN 5 WHEN 'Sabado' THEN 6
                    ELSE 7 END";
    }

    /** @return array Rutinas con el nombre del miembro, ordenadas por día */
    public function getAll()
    {
        $sql = "SELECT r.*, m.name AS member_name
                FROM exercise_routines r
                INNER JOIN members m ON m.id = r.member_id
                ORDER BY " . $this->dayOrder() . ", m.name ASC, r.routine_name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** @return array|false Datos de la rutina o false si no existe */
    public function getById($id)
    {
        $sql = "SELECT r.*, m.name AS member_name
                FROM exercise_routines r
                INNER JOIN members m ON m.id = r.member_id
                WHERE r.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return string ID creado */
    public function create($data)
    {
        $sql = "INSERT INTO exercise_routines
                    (member_id, routine_name, exercise_name, muscle_group, day_of_week,
                     sets_count, repetitions, weight_kg, notes)
                VALUES
                    (:member_id, :routine_name, :exercise_name, :muscle_group, :day_of_week,
                     :sets_count, :repetitions, :weight_kg, :notes)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->params($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE exercise_routines
                SET member_id = :member_id, routine_name = :routine_name,
                    exercise_name = :exercise_name, muscle_group = :muscle_group,
                    day_of_week = :day_of_week, sets_count = :sets_count,
                    repetitions = :repetitions, weight_kg = :weight_kg, notes = :notes
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $p = $this->params($data);
        $p['id'] = $id;
        return $stmt->execute($p);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM exercise_routines WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
