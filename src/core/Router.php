<?php

namespace Core;

class Router {
    private $defaultModule = 'auth';
    private $defaultController = 'AuthController';
    private $defaultMethod = 'login'; // 'login' como en sistema3

    public function dispatch($url) {
        // 1. Limpiar y separar la URL
        $url = trim($url, "/ ");
        $parts = !empty($url) ? explode('/', $url) : [];

        // 2. Identificar el Módulo
        $module = isset($parts[0]) && !empty($parts[0]) ? strtolower($parts[0]) : $this->defaultModule;
        
        // 3. Identificar el Controlador
        // Por defecto, si el módulo es 'auth', el controlador es 'AuthController'
        $controllerName = ucfirst($module) . 'Controller';
        $method = $this->defaultMethod;
        $params = [];

        // Si la URL trae más partes, determinamos si es un controlador específico o un método
        if (isset($parts[1]) && !empty($parts[1])) {
            $potentialController = ucfirst($parts[1]) . 'Controller';
            $controllerPath = dirname(__DIR__) . "/modules/{$module}/controllers/{$potentialController}.php";

            if (file_exists($controllerPath)) {
                // Formato: /module/controller/method/params...
                $controllerName = $potentialController;
                $method = isset($parts[2]) && !empty($parts[2]) ? strtolower($parts[2]) : $this->defaultMethod;
                $params = array_slice($parts, 3);
            } else {
                // Formato: /module/method/params... (como en sistema3 donde AuthController tiene login/register/etc.)
                $method = strtolower($parts[1]);
                $params = array_slice($parts, 2);
            }
        }

        // 4. Ruta absoluta hacia el controlador del módulo
        $controllerFile = dirname(__DIR__) . "/modules/{$module}/controllers/{$controllerName}.php";

        // 5. Validación y Ejecución
        if (file_exists($controllerFile)) {
            require_once $controllerFile;

            // Instanciamos el controlador
            $controllerInstance = new $controllerName();

            // Verificamos que el método exista y no sea mágico (como __construct)
            if (method_exists($controllerInstance, $method) && strpos($method, '__') !== 0) {
                // Ejecutamos el método pasándole los parámetros por si los necesita
                call_user_func_array([$controllerInstance, $method], $params);
            } else {
                $this->sendError("Error: Acción '{$method}' no válida en {$controllerName}.", 404);
            }
        } else {
            $this->sendError("Error: Controlador '{$controllerName}' no encontrado en el módulo '{$module}'.", 404);
        }
    }

    private function sendError($message, $code) {
        http_response_code($code);
        echo "<h1>Error {$code}</h1>";
        echo "<p>{$message}</p>";
    }
}
