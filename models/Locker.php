<?php
/**
 * Modelo de Casillero (locker) - Grupo #2
 *
 * Capa de acceso a datos (SERVIDOR). Incluye el nombre del miembro
 * asignado con LEFT JOIN para mostrarlo en la lista del CLIENTE.
 */

require_once __DIR__ . '/../config/database.php';

class Locker
{
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /** Normaliza la asignación: solo "occupied" puede tener miembro asignado */
    private function normalize($data)
    {
        $status = $data['status'] ?? 'available';
        $memberId = ($status === 'occupied' && !empty($data['member_id']))
            ? (int) $data['member_id']
            : null;
        return [
            'locker_number' => trim($data['locker_number']),
            'location' => $data['location'] ?? null,
            'status' => $status,
            'member_id' => $memberId,
            'assigned_at' => $memberId !== null ? ($data['assigned_at'] ?? date('Y-m-d')) : null
        ];
    }

    /** @return array Lista de casilleros con el nombre del miembro asignado */
    public function getAll()
    {
        $sql = "SELECT l.*, m.name AS member_name
                FROM lockers l
                LEFT JOIN members m ON m.id = l.member_id
                ORDER BY l.locker_number ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** @return array|false Datos del casillero o false si no existe */
    public function getById($id)
    {
        $sql = "SELECT l.*, m.name AS member_name
                FROM lockers l
                LEFT JOIN members m ON m.id = l.member_id
                WHERE l.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return string ID del casillero creado */
    public function create($data)
    {
        $d = $this->normalize($data);
        $sql = "INSERT INTO lockers (locker_number, location, status, member_id, assigned_at)
                VALUES (:locker_number, :location, :status, :member_id, :assigned_at)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($d);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $d = $this->normalize($data);
        $sql = "UPDATE lockers
                SET locker_number = :locker_number, location = :location, status = :status,
                    member_id = :member_id, assigned_at = :assigned_at
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $d['id'] = $id;
        return $stmt->execute($d);
    }

    /** Libera el casillero: vuelve a disponible y quita la asignación */
    public function release($id)
    {
        $sql = "UPDATE lockers
                SET status = 'available', member_id = NULL, assigned_at = NULL
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM lockers WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /** Verifica si un número de casillero ya existe */
    public function numberExists($lockerNumber, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM lockers WHERE locker_number = :locker_number";
        $params = ['locker_number' => trim($lockerNumber)];
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
}
