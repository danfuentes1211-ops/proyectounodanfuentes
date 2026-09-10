<?php

require_once __DIR__ . '/../models/TaskModel.php';

class TaskController {

    private $model;

    public function __construct() {
        $this->model = new TaskModel();
    }

    public function listar() {
        verificarSesion();
        responder($this->model->listar($_SESSION['usuario_id']));
    }

    public function crear($datos) {
        verificarSesion();

        $errores = validarTarea($datos);
        if ($errores) {
            responder(['errores' => $errores], 400);
        }

        $id = $this->model->crear(
            $_SESSION['usuario_id'],
            $datos['titulo'],
            $datos['descripcion'] ?? ''
        );

        responder(['mensaje' => 'Tarea creada', 'id' => $id], 201);
    }

    public function actualizar($id, $datos) {
        verificarSesion();

        $errores = validarTarea($datos);
        if ($errores) {
            responder(['errores' => $errores], 400);
        }

        $ok = $this->model->actualizar(
            $id,
            $_SESSION['usuario_id'],
            $datos['titulo'],
            $datos['descripcion'] ?? ''
        );

        if (!$ok) {
            responder(['error' => 'Tarea no encontrada'], 404);
        }
        responder(['mensaje' => 'Tarea actualizada']);
    }

    public function eliminar($id) {
        verificarSesion();

        $ok = $this->model->eliminar($id, $_SESSION['usuario_id']);

        if (!$ok) {
            responder(['error' => 'Tarea no encontrada'], 404);
        }
        responder(['mensaje' => 'Tarea eliminada']);
    }
}