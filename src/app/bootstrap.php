<?php

// Requerir archivo de configuración
require_once BASE_PATH . '/config/config.php';

// Requerir las clases del core (se podría usar un autoloader aquí)
require_once BASE_PATH . '/core/Router.php';

// Obtener la URL solicitada (pasada por el .htaccess)
$url = isset($_GET['url']) ? $_GET['url'] : '';

// Instanciar y ejecutar el enrutador
$router = new \Core\Router();
$router->dispatch($url);
