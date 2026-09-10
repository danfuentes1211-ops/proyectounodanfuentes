<?php

require_once __DIR__ . '/../models/UsersModel.php';

class AuthController {

    private $model;

    public function __construct() {
        $this->model = new UserModel();
    }

    public function registrar($datos) {

        // validación centralizada en schemas
        $errores = validarRegistro($datos);
        if ($errores) {
            responder(['errores' => $errores], 400);
        }

        if ($this->model->buscarPorEmail($datos['email'])) {
            responder(['error' => 'Ese email ya está registrado'], 409);
        }

        $hash = password_hash($datos['password'], PASSWORD_DEFAULT);
        $id = $this->model->registrar($datos['nombre'], $datos['email'], $hash);

        responder(['mensaje' => 'Usuario registrado correctamente', 'id' => $id], 201);
    }

    public function login($datos) {

        // IP real del que intenta (REMOTE_ADDR lo da el servidor web)
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'desconocida';

        // 1. ¿Esta IP ya está bloqueada?
        $fila = $this->model->buscarIntentos($ip);

        if ($fila && $fila['intentos'] >= 5) {
            // segundos_transcurridos lo calculó PostgreSQL (misma zona horaria)
            if ($fila['segundos_transcurridos'] < 60) {
                $restan = 60 - (int)$fila['segundos_transcurridos'];
                responder([
                    'error' => "Demasiados intentos. Espera {$restan} segundos."
                ], 429);
            }

            // ya expiró el minuto: se borra la racha y sigue sin límite
            $this->model->limpiarIntentos($ip);
        }

        if (empty($datos['email']) || empty($datos['password'])) {
            responder(['error' => 'Faltan datos: email y password'], 400);
        }

        $usuario = $this->model->buscarPorEmail($datos['email']);

        // 2. Credenciales MALAS → se anota un intento contra la IP
        if (!$usuario || !password_verify($datos['password'], $usuario['password'])) {
            $this->model->registrarIntento($ip);
            responder(['error' => 'Email o contraseña incorrectos'], 401);
        }

        // 3. Credenciales BUENAS → se limpia la IP
        $this->model->limpiarIntentos($ip);

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['nombre']     = $usuario['nombre'];

        responder(['mensaje' => 'Bienvenido ' . $usuario['nombre']]);
    }
}