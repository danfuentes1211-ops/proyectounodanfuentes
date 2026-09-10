<?php

function validarRegistro($datos) {
    $errores = [];

    if (empty($datos['nombre']) || strlen($datos['nombre']) < 3) {
        $errores[] = 'El nombre debe tener al menos 3 caracteres';
    }
    if (empty($datos['email']) || !filter_var($datos['email'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El email no es válido';
    }
    if (empty($datos['password']) || strlen($datos['password']) < 6) {
        $errores[] = 'La contraseña debe tener al menos 6 caracteres';
    }

    return $errores;
}

function validarTarea($datos) {
    $errores = [];

    if (empty($datos['titulo'])) {
        $errores[] = 'El titulo es obligatorio';
    }

    return $errores;
}