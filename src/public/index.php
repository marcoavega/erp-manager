<?php

// Definir la ruta base de la aplicación (src)
define('BASE_PATH', dirname(__DIR__));

// Configuración básica de errores para el desarrollo
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Requerir el archivo de arranque donde se inicializa la app
require_once BASE_PATH . '/app/bootstrap.php';