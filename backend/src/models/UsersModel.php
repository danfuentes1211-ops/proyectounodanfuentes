<?php
// CRUD de usuarios

require_once __DIR__ . '/../../db.php';   // trae la conexión ($pdo)

class UserModel {

    // BUSCAR usuario por email (sirve para login Y para ver si ya existe al registrarse)
    public function buscarPorEmail(string $email) {
        global $pdo;

        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':email' => $email]);

        return $stmt->fetch();
    }

    // REGISTRAR usuario nuevo
    public function registrar(string $nombre, string $email, string $passwordHasheado) {
        global $pdo;

        $sql = "INSERT INTO usuarios (nombre, email, password)
                VALUES (:nombre, :email, :password)
                RETURNING id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nombre'   => $nombre,
            ':email'    => $email,
            ':password' => $passwordHasheado
        ]);

        return $stmt->fetchColumn();
    }

    // BUSCAR registros de intentos de una IP
    public function buscarIntentos($ip) {
        global $pdo;

        $sql = "SELECT intentos,
                       EXTRACT(EPOCH FROM (NOW() - primer_intento)) AS segundos_transcurridos
                FROM intentos_login WHERE ip = :ip";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':ip' => $ip]);

        return $stmt->fetch();
    }

    // SUMAR 1 intento a la IP (si es nueva, la crea)
    public function registrarIntento($ip) {
        global $pdo;

        $sql = "INSERT INTO intentos_login (ip, intentos)
                VALUES (:ip, 1)
                ON CONFLICT (ip)
                DO UPDATE SET intentos = intentos_login.intentos + 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':ip' => $ip]);
    }

    // BORRAR el historial de una IP (al loguear bien)
    public function limpiarIntentos($ip) {
        global $pdo;

        $stmt = $pdo->prepare("DELETE FROM intentos_login WHERE ip = :ip");
        $stmt->execute([':ip' => $ip]);
    }
}