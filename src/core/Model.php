<?php

namespace Core;

use PDO;

/**
 * Modelo Base
 * De esta clase heredarán todos los modelos de tus módulos.
 */
class Model {
    /**
     * @var PDO
     */
    protected $db;

    public function __construct() {
        // Al instanciar cualquier modelo, automáticamente obtenemos la conexión Singleton a la base de datos.
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Ejemplo de método utilitario que todos los modelos podrían usar.
     * Extrae todos los registros de una tabla genéricamente.
     */
    public function findAll($table) {
        $stmt = $this->db->prepare("SELECT * FROM {$table}");
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
