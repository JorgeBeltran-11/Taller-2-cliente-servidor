<?php
/**
 * Modelo de Servicio - Grupo #1
 *
 * Capa de acceso a datos (SERVIDOR). Se comunica con PostgreSQL
 * usando sentencias preparadas, igual que Member.php.
 */

require_once __DIR__ . '/../config/database.php';

class Service
{
    private $db;

    public function __construct()
    {
        $database = Database::getInstance();
        $this->db = $database->getConnection();
    }

    /** @return array Lista de servicios */
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM services ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** @return array|false Datos del servicio o false si no existe */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM services WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return string ID del servicio creado */
    public function create($data)
    {
        $sql = "INSERT INTO services (name, description, price, duration_minutes, status)
                VALUES (:name, :description, :price, :duration_minutes, :status)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'name' => trim($data['name']),
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'duration_minutes' => $data['duration_minutes'] ?? 60,
            'status' => $data['status'] ?? 'active'
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE services
                SET name = :name, description = :description, price = :price,
                    duration_minutes = :duration_minutes, status = :status
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'id' => $id,
            'name' => trim($data['name']),
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'duration_minutes' => $data['duration_minutes'] ?? 60,
            'status' => $data['status'] ?? 'active'
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM services WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /** Verifica si un nombre ya existe (para validar unicidad en el SERVIDOR) */
    public function nameExists($name, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM services WHERE name = :name";
        $params = ['name' => trim($name)];
        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }
}
