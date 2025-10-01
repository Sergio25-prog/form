<?php
// validar_login.php

// 1. Verificamos que los datos se envíen por el método POST.
// Esto es una buena práctica de seguridad para no exponer los datos en la URL.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 2. Recibimos el usuario y la clave desde el formulario.
    // Usamos htmlspecialchars para prevenir ataques XSS, convirtiendo caracteres especiales.
    $usuario = htmlspecialchars($_POST['usuario']);
    $clave = htmlspecialchars($_POST['clave']);

    // 3. Aplicamos las reglas de validación solicitadas.
    $errores = []; // Creamos un array para almacenar posibles errores.

    // Validación del usuario: longitud máxima de 10 y en mayúsculas.
    if (strlen($usuario) > 10) {
        $errores[] = "El nombre de usuario no puede tener más de 10 caracteres.";
    }
    if ($usuario !== strtoupper($usuario)) {
        $errores[] = "El nombre de usuario debe estar en mayúsculas.";
    }

    // Validación de la clave: longitud mínima de 8 y en minúsculas.
    if (strlen($clave) < 8) {
        $errores[] = "La clave debe tener al menos 8 caracteres.";
    }
    if ($clave !== strtolower($clave)) {
        $errores[] = "La clave debe estar en minúsculas.";
    }

    // 4. Verificamos si hubo errores.
    if (count($errores) > 0) {
        // Si hay errores, los mostramos.
        echo "<h1>Error de validación</h1>";
        foreach ($errores as $error) {
            echo "<p style='color:red;'>- $error</p>";
        }
        echo '<a href="login.php">Volver a intentarlo</a>';
    } else {
        // Si todo está correcto, mostramos un mensaje de éxito.
        // En una aplicación real, aquí se verificaría contra la base de datos
        // y se redirigiría al panel de administración o al formulario de registro de pacientes.
        echo "<h1>¡Acceso Correcto!</h1>";
        echo "<p>Bienvenido, $usuario.</p>";
        echo '<p><a href="registro_paciente.php">Registrar un nuevo paciente</a></p>';
    }

} else {
    // Si alguien intenta acceder a este archivo directamente, lo redirigimos.
    header('Location: login.php');
    exit();
}
?>