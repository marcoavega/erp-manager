<?php

namespace Core;

/**
 * Controlador Base
 * De esta clase heredarán todos los controladores de tus módulos.
 */
class Controller {
    
    /**
     * Instancia un modelo de un módulo específico.
     * 
     * @param string $module Nombre del módulo (ej. 'auth')
     * @param string $model Nombre de la clase del modelo (ej. 'AuthModel')
     * @return object Instancia del modelo
     */
    protected function loadModel($module, $model) {
        $path = dirname(__DIR__) . "/modules/{$module}/models/{$model}.php";
        
        if (file_exists($path)) {
            require_once $path;
            return new $model();
        }
        
        die("Error: El modelo {$model} no existe en el módulo {$module}.");
    }

    /**
     * Renderiza una vista delegando a la clase View.
     * 
     * @param string $module Nombre del módulo (ej. 'auth')
     * @param string $view Nombre del archivo de vista (ej. 'login')
     * @param array $data Variables que se pasarán a la vista
     */
    protected function view($module, $view, $data = []) {
        View::render($module, $view, $data);
    }
}
