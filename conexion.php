<?php
// conexion.php

// 1. Definimos los parámetros de conexión
$servidor = "localhost"; // Generalmente es "localhost"
$usuario_db = "root";    // Usuario de tu base de datos (por defecto en XAMPP es "root")
$clave_db = "";          // Contraseña de tu base de datos (por defecto en XAMPP es vacía)
$nombre_db = "clinica_bienestar"; // El nombre de la base de datos que creamos

// 2. Creamos la conexión a la base de datos usando MySQLi
$conexion = mysqli_connect($servidor, $usuario_db, $clave_db, $nombre_db);

// 3. Verificamos si la conexión fue exitosa
if (!$conexion) {
    // Si la conexión falla, detenemos la ejecución y mostramos el error.
    // Es importante usar die() o exit() para que el resto del script no intente
    // usar una conexión que no existe.
    die("Error de conexión: " . mysqli_connect_error());
}

// Opcional: Configuramos el charset a UTF-8 para manejar tildes y caracteres especiales
mysqli_set_charset($conexion, "utf8");

// Si llegamos hasta aquí, la conexión fue exitosa.
// No es necesario cerrar la conexión aquí, lo haremos en el script que la utilice.
?>