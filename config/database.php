<?php
/**
 * Configuración de Base de Datos
 * 
 * Este archivo maneja la conexión al servidor de base de datos PostgreSQL.
 * Demuestra la parte SERVIDOR de la arquitectura Cliente-Servidor.
 * Agregar configuraciones adicionales según sea necesario.
 */

class Database {
    private static $instance = null;
    private $connection;
    
    // Configuración de conexión - SERVIDOR
    // Se lee de variables de entorno (DB_HOST, DB_NAME, DB_USER, DB_PASS, DB_PORT)
    // para no dejar credenciales fijas en el código (criterio DevSecOps).
    // Valores por defecto para desarrollo local en Windows/Linux/macOS.
    private static function env(string $name, string $default): string
    {
        $value = getenv($name);
        return ($value === false || $value === '') ? $default : $value;
    }

    /**
     * Constructor privado para implementar patrón Singleton
     * Solo permite una conexión a la base de datos
     */
    private function __construct() {
        try {
            $host = self::env('DB_HOST', 'localhost');
            $port = self::env('DB_PORT', '5432');
            $dbname = self::env('DB_NAME', 'gimnasio_db');
            $user = self::env('DB_USER', 'postgres');
            $pass = self::env('DB_PASS', '');
            $dsn = "pgsql:host=" . $host . ";port=" . $port . ";dbname=" . $dbname;
            $this->connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]);
        } catch (PDOException $e) {
            die("Error de conexión al servidor de base de datos: " . $e->getMessage());
        }
    }
    
    /**
     * Obtiene la instancia única de la conexión (Singleton)
     * 
     * @return Database Instancia de la conexión
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Obtiene la conexión PDO
     * 
     * @return PDO Conexión a la base de datos
     */
    public function getConnection() {
        return $this->connection;
    }
    
    /**
     * Previene la clonación de la instancia
     */
    private function __clone() {}
    
    /**
     * Previene la deserialización de la instancia
     */
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}

