<?php
    // Limpia una cadena de texto antes de validarla
    function filtrado($datos) {
        $datos = trim($datos);
        $datos = stripslashes($datos);
        $datos = htmlspecialchars($datos);
        return $datos;
    }

    function validarFormulario(array $d)
    {
        // UNAME: No vacío, solo letras (ctype_alpha())
        if (empty($d['uname'])) {
            return ['error' => 'Introduce tu nombre', 'code' => 1];
        }
        if (!ctype_alpha($d['uname'])) {
            return ['error' => 'El nombre solo puede contener letras', 'code' => 1];
        }

        // DNI: No vacío, formato correcto y letra con módulo 23
        if (empty($d['dni'])) {
            return ['error' => 'Introduce tu DNI', 'code' => 2];
        }
        if (!preg_match('/^[0-9]{8}[A-Z]{1}$/', $d['dni'])) {
            return ['error' => 'El DNI debe tener 8 dígitos y 1 letra mayúscula', 'code' => 2];
        }

        $numeros = substr($d['dni'], 0, 8);
        $letra = substr($d['dni'], -1);
        $letraCorrecta = substr('TRWAGMYFPDXBNJZSQVHLCKE', $numeros % 23, 1);

        if ($letra !== $letraCorrecta) {
            return ['error' => 'La letra del DNI no es correcta', 'code' => 2];
        }

        // EMAIL: No vacío, formato válido (filter_var)
        if (empty($d['email'])) {
            return ['error' => 'Introduce tu email', 'code' => 3];
        }
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) { 
            return ['error' => 'El formato no es válido', 'code' => 3]; 
        }

        // TELEFONO: No vacío, solo números (is_numeric), longitud 9 (strlen), empieza por 6, 7 o 9
        if (empty($d['tlf'])) {
            return ['error' => 'Introduce tu teléfono', 'code' => 4];
        }
        if (!is_numeric($d['tlf'])) {
            return ['error' => 'Debes introducir solo números', 'code' => 4];
        }
        if (strlen($d['tlf']) !== 9) {
            return ['error' => 'El teléfono debe tener exactamente 9 dígitos', 'code' => 4];
        }
        if (!in_array($d['tlf'][0], ['6', '7', '9'])) {
            return ['error' => 'El número debe empezar por 6, 7 o 9', 'code' => 4];
        }

        // CONTRASEÑA: No vacía, mínimo 8 caracteres (mb_strlen())
        if (empty($d['pass'])) {
            return ['error' => 'Introduce tu contraseña', 'code' => 5];
        }
        if (mb_strlen($d['pass']) < 8) {
            return ['error' => 'La contraseña debe tener al menos 8 caracteres', 'code' => 5];
        }

        return null;
    }
?>