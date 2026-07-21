# Documentación del Proyecto: ERP Manager

Este documento detalla la estructura inicial, la configuración del entorno de desarrollo (contenedores) y la arquitectura base de nuestro mini-framework MVC modular.

---

## 1. Creación del Contenedor y Entorno de Desarrollo

El proyecto utiliza **Docker** para estandarizar el entorno de desarrollo y evitar el problema de "en mi máquina sí funciona". Toda la infraestructura se levanta en contenedores.

### `docker-compose.yml`
Es el orquestador de nuestros contenedores. Levanta tres servicios principales:
1. **web (Servidor Apache + PHP)**:
   - Se construye a partir del `Dockerfile`.
   - Expone el puerto `8081` al host.
   - Sincroniza la carpeta local `src/` con el directorio `/var/www/html` dentro del contenedor (Volumen), permitiendo que los cambios en el código se reflejen de inmediato sin tener que reconstruir la imagen.
2. **db (Base de Datos MySQL)**:
   - Utiliza la imagen oficial `mysql:8.0`.
   - Configura un usuario (`erp_user`), contraseña, y la base de datos inicial (`erp_manager_db`).
   - Expone el puerto `3307` hacia el host (para que podamos conectarnos con herramientas externas como DBeaver o TablePlus).
3. **phpmyadmin**:
   - Interfaz web para gestionar nuestra base de datos.
   - Se conecta automáticamente al servicio `db` y expone el puerto `8082`.

### `Dockerfile`
Define cómo se construye nuestra imagen personalizada del servidor web:
- Parte de la imagen oficial `php:8.2-apache`.
- **Instala extensiones necesarias** de PHP para conectarse a MySQL (`mysqli`, `pdo`, `pdo_mysql`).
- **Habilita el módulo `rewrite`** de Apache (`a2enmod rewrite`), que es fundamental para tener URLs amigables limpias sin `.php`.
- **Modifica el DocumentRoot**: Ajusta la configuración de Apache para que por defecto lea **exclusivamente** desde la carpeta `public/` y no desde la raíz. Esto es una medida de seguridad (los archivos del núcleo o configuración nunca son accesibles por URL).

---

## 2. Arquitectura y Estructura del Código

El proyecto está diseñado usando el patrón **MVC (Modelo-Vista-Controlador) enfocado a Módulos**. El código reside íntegramente en la carpeta `src/`.

### Diagrama de Estructura (Preparado para Escalar)

El siguiente diagrama muestra cómo la arquitectura modular permite agregar tantos módulos como sean necesarios sin afectar al resto del sistema:

```text
erp-manager/
├── docker-compose.yml
├── Dockerfile
├── README.md
└── src/
    ├── app/
    │   └── helpers.php         # Utilidades y funciones globales
    ├── config/                 # Variables de entorno y configuración general
    ├── core/                   # NÚCLEO DEL FRAMEWORK
    │   ├── Controller.php      # Controlador Base
    │   ├── Database.php        # Conexión PDO (Singleton)
    │   ├── Model.php           # Modelo Base
    │   ├── Router.php          # Enrutador principal
    │   └── View.php            # Motor de renderizado
    ├── modules/                # MÓDULOS DEL SISTEMA (Altamente Escalable)
    │   ├── auth/               # Ejemplo: Módulo de Autenticación
    │   │   ├── controllers/
    │   │   ├── models/
    │   │   └── views/
    │   ├── dashboard/          # Ejemplo: Módulo principal / Tablero
    │   │   ├── controllers/
    │   │   ├── models/
    │   │   └── views/
    │   └── [Nuevo Módulo...]/  # 🚀 Aquí crecerá el sistema de forma ordenada
    ├── public/                 # CARPETA PÚBLICA (Seguridad)
    │   ├── index.php           # Único punto de entrada (Front Controller)
    │   ├── css/
    │   ├── js/
    │   └── img/
    ├── shared/                 # Recursos compartidos (Layouts)
    │   └── templates/
    │       ├── footer.php
    │       ├── head.php
    │       └── navbar.php
    ├── storage/                # Archivos temporales, subidas de usuario o logs
    └── vendor/                 # Dependencias instaladas vía Composer
```

### El Directorio `src/core/` (El Núcleo del Framework)
Aquí se encuentran las clases maestras que hacen funcionar toda la aplicación:

- **`Router.php` (El Enrutador)**:
  - Es el corazón que recibe la URL ingresada por el usuario, la limpia y la fragmenta.
  - Decide qué Módulo, Controlador y Acción (Método) ejecutar basándose en segmentos separados por `/` (Ej. `/auth/login`).
  - Si el controlador o el método no existe, devuelve una pantalla genérica de Error 404.
  
- **`Controller.php` (Controlador Base)**:
  - Clase de la cual deben heredar todos los controladores que creemos.
  - Provee herramientas esenciales: 
    - `loadModel()`: Instancia el modelo de un módulo específico para acceder a los datos.
    - `view()`: Llama a la clase View para presentar la interfaz, pasándole las variables dinámicas (`$data`).
    
- **`View.php` (Gestor de Vistas)**:
  - Se encarga de ensamblar las vistas finales.
  - Extrae las variables del arreglo `$data` para que estén disponibles en el HTML.
  - `render()`: Toma el contenido principal de una vista y lo envuelve en el layout global (inyecta los templates globales como `head.php`, `navbar.php` y `footer.php`).
  - `renderPartial()`: Renderiza la vista "desnuda" sin los layouts globales (muy útil para responder peticiones AJAX o renderizar componentes sueltos).

- **`Model.php` (Modelo Base)**:
  - Clase principal para los modelos que manejan la lógica de negocio y datos.
  - Al instanciarse, inyecta automáticamente la conexión a la base de datos en su propiedad `$this->db`.
  - Puede contener métodos genéricos aplicables a todas las tablas (como `findAll($table)`).

- **`Database.php`**:
  - Implementa el patrón de diseño **Singleton**.
  - Garantiza que **solo exista una única conexión (PDO) a la base de datos** por cada petición HTTP, ahorrando memoria y evitando conexiones redundantes.

### Otros Directorios Importantes
- **`src/public/`**: Es la única carpeta pública y punto de entrada real de la aplicación (contiene el `index.php` principal y todos los *assets* como CSS y JS).
- **`src/modules/`**: Aquí vivirá la lógica propia del negocio de forma aislada. Habrá carpetas por cada módulo (como `auth/`, `dashboard/`, `sales/`), cada uno con su propio flujo MVC (`controllers/`, `models/`, `views/`).
- **`src/shared/`**: Carpeta para recursos compartidos globales a lo largo de todos los módulos. Especialmente `templates/` (encabezados, pie de página, menús).
- **`src/app/`**: Contiene configuraciones o utilidades de alto nivel de la aplicación, como `helpers.php` (actualmente en blanco) el cual guardará funciones auxiliares genéricas.
- **`src/config/`, `src/storage/`, `src/vendor/`**: Preparados para configuraciones de entorno, guardado de archivos y dependencias externas de Composer, respectivamente.

---

## 3. Estado Actual (Lo que llevamos hasta ahora)

Hasta este punto, hemos establecido los cimientos completos de la aplicación:

1. **El Entorno Docker está completamente funcional.** El proyecto es capaz de levantarse mediante `docker-compose up -d`, orquestando Apache/PHP, MySQL y phpMyAdmin.
2. **La Seguridad de Rutas Base implementada.** Gracias al ajuste en el `Dockerfile`, el directorio base visible al público es `public/`, dejando a salvo todo el núcleo del sistema.
3. **El Núcleo MVC está programado.** Contamos con el Enrutador que sabe procesar URLs y dirigirlas a módulos específicos, un Controlador Base que sabe despachar vistas y llamar modelos, y un manejador de Base de Datos eficiente bajo el patrón Singleton.
4. **La estructura de carpetas está creada.** Los pilares del patrón Modular están listos para comenzar a crear el primer módulo del sistema (presumiblemente, la Autenticación / Login).
