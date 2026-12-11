<?php
/**
 * Modelo de Producto del gym (tienda) - Grupo #6
 *
 * Capa de acceso a datos (SERVIDOR) con sentencias preparadas.
 */

require_once __DIR__ . '/../config/database.php';

class Product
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
            'name' => trim($data['name']),
            'category' => $data['category'],
            'brand' => $data['brand'] ?? null,
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock' => (int) $data['stock'],
            'status' => $data['status'] ?? 'active'
        ];
    }

    /** @return array Lista de productos */
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT * FROM products ORDER BY name ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /** @return array|false Datos del producto o false si no existe */
    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    /** @return string ID creado */
    public function create($data)
    {
        $sql = "INSERT INTO products (name, category, brand, description, price, stock, status)
                VALUES (:name, :category, :brand, :description, :price, :stock, :status)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($this->params($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE products
                SET name = :name, category = :category, brand = :brand,
                    description = :description, price = :price, stock = :stock, status = :status
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $p = $this->params($data);
        $p['id'] = $id;
        return $stmt->execute($p);
    }

    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /** Verifica si un nombre de producto ya existe */
    public function nameExists($name, $excludeId = null)
    {
        $sql = "SELECT COUNT(*) FROM products WHERE name = :name";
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
