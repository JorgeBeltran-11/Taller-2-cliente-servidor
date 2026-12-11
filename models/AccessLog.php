<?php
/**
 * Modelo de Acceso al gimnasio - Grupo #5
 *
 * Registra entrada/salida de un miembro: fecha, hora de entrada,
 * hora de salida (null = aún dentro) y método de acceso.
 */

require_once __DIR__ . '/../config/database.php';

class AccessLog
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
            'access_date' => $data['access_date'],
            'entry_time' => $data['entry_time'],
            'exit_time' => !empty($data['exit_time']) ? $data['exit_time'] : null,
            'method' => $data['method'] ?? 'manual',
            'notes' => $data['notes'] ?? null
        ];
    }

    /** @return array Accesos con el nombre del miembro, más recientes primero */
    public function getAll()
    {
        $sql = "SELECT a.*, m.name AS member_name
                FROM access_logs a
                INNER JOIN members m ON m.id = a.member_id
                ORDER BY a.access_date DESC, a.entry_time DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** @return array|false Datos del acceso o false si no existe */
    public function getById($id)
    {
        $sql = "SELECT a.*, m.name AS member_name
                FROM access_logs a
                INNER JOIN members m ON m.id = a.member_id
                WHERE a.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return string ID creado */
    public function create($data)
    {
        $sql = "INSERT INTO access_logs (member_id, access_date, entry_time, exit_time, method, notes)
                VALUES (:member_id, :access_date, :entry_time, :exit_time, :method, :notes)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->params($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE access_logs
                SET member_id = :member_id, access_date = :access_date, entry_time = :entry_time,
                    exit_time = :exit_time, method = :method, notes = :notes
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $p = $this->params($data);
        $p['id'] = $id;
        return $stmt->execute($p);
    }

    /** Registra la salida ahora mismo, solo si el acceso sigue abierto */
    public function checkout($id)
    {
        $sql = "UPDATE access_logs SET exit_time = CURRENT_TIME
                WHERE id = :id AND exit_time IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM access_logs WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
