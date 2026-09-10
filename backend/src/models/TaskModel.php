<?php
// CRUD de tareas (listar, crear, actualizar, eliminar)

require_once __DIR__ . '/../../db.php';  

class TaskModel {

    // LISTAR todas las tareas DEL USUARIO logueado
    public function listar($usuarioId) {
        global $pdo;

        $sql = "SELECT id, titulo, descripcion, creado_en
                FROM tareas
                WHERE usuario_id = :usuario_id
                ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);

        // fetchAll() devuelve TODAS las filas como array de arrays
        return $stmt->fetchAll();
    }

    // CREAR tarea nueva
    public function crear($usuarioId, $titulo, $descripcion) {
        global $pdo;

        $sql = "INSERT INTO tareas (usuario_id, titulo, descripcion)
                VALUES (:usuario_id, :titulo, :descripcion)
                RETURNING id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':usuario_id'  => $usuarioId,
            ':titulo'      => $titulo,
            ':descripcion' => $descripcion
        ]);

        return $stmt->fetchColumn();   // ID de la tarea nueva
    }

    // ACTUALIZAR tarea (solo si pertenece al usuario)
    public function actualizar($id, $usuarioId, $titulo, $descripcion) {
        global $pdo;

        $sql = "UPDATE tareas
                SET titulo = :titulo, descripcion = :descripcion
                WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id'          => $id,
            ':usuario_id'  => $usuarioId,
            ':titulo'      => $titulo,
            ':descripcion' => $descripcion
        ]);

        // rowCount() = cuántas filas cambió (0 si la tarea no existe o no es suya)
        return $stmt->rowCount() > 0;
    }

    // ELIMINAR tarea (solo si pertenece al usuario)
    public function eliminar($id, $usuarioId) {
        global $pdo;

        $sql = "DELETE FROM tareas WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id'         => $id,
            ':usuario_id' => $usuarioId
        ]);

        return $stmt->rowCount() > 0;
    }
} 