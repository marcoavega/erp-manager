<?php

namespace Core;

/**
 * Clase para el manejo y renderizado de Vistas
 */
class View {
    /**
     * Renderiza una vista completa inyectando el Layout base (Head, Navbar, Footer).
     *
     * @param string $module Nombre del módulo (ej. 'auth')
     * @param string $view Nombre de la vista (ej. 'login')
     * @param array $data Arreglo asociativo con variables para la vista
     */
    public static function render($module, $view, $data = []) {
        // Extraemos las variables para que estén disponibles en el HTML
        // ej: ['nombre' => 'Juan'] se convierte en la variable $nombre
        extract($data);
        
        $viewPath = dirname(__DIR__) . "/modules/{$module}/views/{$view}.php";
        
        if (file_exists($viewPath)) {
            // 1. Cargar el <head> global
            require_once dirname(__DIR__) . '/shared/templates/head.php';
            
            // 2. Cargar barra de navegación (podríamos ocultarla en el login si quisiéramos)
            require_once dirname(__DIR__) . '/shared/templates/navbar.php';
            
            // 3. Cargar el contenido central de la vista del módulo
            echo '<main class="container my-4">';
            require_once $viewPath;
            echo '</main>';
            
            // 4. Cargar el pie de página global
            require_once dirname(__DIR__) . '/shared/templates/footer.php';
        } else {
            die("Error: La vista {$viewPath} no existe.");
        }
    }

    /**
     * Renderiza solo el contenido de la vista sin Layout (Head/Footer).
     * Útil para modales, respuestas AJAX o sub-vistas.
     */
    public static function renderPartial($module, $view, $data = []) {
        extract($data);
        $viewPath = dirname(__DIR__) . "/modules/{$module}/views/{$view}.php";
        
        if (file_exists($viewPath)) {
            require_once $viewPath;
        } else {
            die("Error: La vista parcial {$viewPath} no existe.");
        }
    }
}
