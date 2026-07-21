<?php

// Controlador de prueba para verificar el enrutador
class AuthController {
    
    public function login() {
        echo "<h1>Módulo Auth - Login</h1>";
        echo "<p style='color: green;'>✅ ¡El enrutador HMVC está funcionando correctamente!</p>";
        echo "<p>Ruta actual ejecutada: <strong>/auth/login</strong></p>";
    }

    public function register() {
        echo "<h1>Módulo Auth - Registro</h1>";
        echo "<p>Mostrando el formulario de registro...</p>";
        echo "<p>Ruta actual ejecutada: <strong>/auth/register</strong></p>";
    }
}
