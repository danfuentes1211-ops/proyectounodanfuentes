<?php

require_once __DIR__ . '/src/middlewares/auth.php';
require_once __DIR__ . '/src/helpers/responses.php';
require_once __DIR__ . '/src/schemas/datos.php';
require_once __DIR__ . '/src/controller/AuthController.php';
require_once __DIR__ . '/src/controller/TaskController.php';
require_once __DIR__ . '/src/config/cors.php';

header('Content-Type: application/json');
header_remove('X-Powered-By');        // ← no revelar versión de PHP

// cookie de sesión blindada (OJO: va ANTES de session_start())
session_set_cookie_params([
    'httponly' => true,               // JavaScript no puede leer la cookie
    'samesite' => 'Lax',              // otros sitios no pueden usarla para CSRF
    'secure'   => false,              // cambiar a true cuando tengas HTTPS
]);
session_start();

$ruta   = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$metodo = $_SERVER['REQUEST_METHOD'];
$datos  = json_decode(file_get_contents('php://input'), true) ?? [];

$auth   = new AuthController();
$tareas = new TaskController();

// ---------- AUTENTICACIÓN ----------
if ($metodo === 'POST' && $ruta === '/api/register') { $auth->registrar($datos); }
if ($metodo === 'POST' && $ruta === '/api/login')    { $auth->login($datos); }

// ---------- TAREAS ----------
if ($metodo === 'GET'  && $ruta === '/api/tareas') { $tareas->listar(); }
if ($metodo === 'POST' && $ruta === '/api/tareas') { $tareas->crear($datos); }

if ($metodo === 'PUT' && preg_match('#^/api/tareas/(\d+)$#', $ruta, $m)) {
    $tareas->actualizar((int)$m[1], $datos);
}
if ($metodo === 'DELETE' && preg_match('#^/api/tareas/(\d+)$#', $ruta, $m)) {
    $tareas->eliminar((int)$m[1]);
}

responder(['error' => 'Ruta no encontrada'], 404);