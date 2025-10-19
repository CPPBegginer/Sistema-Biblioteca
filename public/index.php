<?php
// Punto de entrada único
require_once __DIR__ . '/../core/bootstrap.php';

use Core\Router;
use Core\Database;

// Inicializar base de datos
$db = Database::getInstance();

// Configurar rutas
$router = new Router();

// Incluir las rutas definidas
require_once __DIR__ . '/../config/routes.php';

// Manejar la solicitud actual
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$router->dispatch($uri);