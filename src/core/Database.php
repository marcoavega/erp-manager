<?php

namespace Core;

use PDO;
use PDOException;

class Database {
    private static $instance = null;
    private $connection;

    // Constructor privado para patrón Singleton
    private function __construct() {
        // Cargar credenciales desde config.php si aún no están definidas
        if (!defined('DB_HOST')) {
            require_once dirname(__DIR__) . '/config/config.php';
        }

        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza excepciones en caso de error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve arrays asociativos por defecto
            PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa sentencias preparadas nativas (más seguro)
        ];

        try {
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // En un entorno de producción, esto debería registrarse en logs en vez de mostrarse
            die("Error de conexión a la Base de Datos: " . $e->getMessage());
        }
    }

    // Prevenir la clonación del objeto
    private function __clone() {}

    // Prevenir la deserialización del objeto
    public function __wakeup() {}

    /**
     * Devuelve la única instancia de la conexión a la base de datos (Singleton)
     * @return Database
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Devuelve el objeto PDO directamente
     * @return PDO
     */
    public function getConnection() {
        return $this->connection;
    }
}
