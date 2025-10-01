<?php
// procesar_registro.php

// 1. Incluimos nuestro archivo de conexión.
// Si hay un error en la conexión, el script se detendrá aquí gracias al 'die()' en conexion.php.
require_once 'conexion.php';

// 2. Verificamos que los datos lleguen por POST.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 3. Recibimos los datos del formulario (no es necesario sanitizar con htmlspecialchars aquí
    // porque las consultas preparadas se encargan de la seguridad).
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $identificacion = $_POST['identificacion'];
    $sexo = $_POST['sexo'];
    $direccion = $_POST['direccion'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $motivo = $_POST['motivo_consulta'];

    // 4. Preparamos la consulta SQL para evitar inyección SQL.
    // Los signos de interrogación (?) son marcadores de posición para nuestros datos.
    $sql = "INSERT INTO pacientes (nombre, apellido, identificacion, sexo, direccion, telefono, correo, motivo_consulta) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    
    // 5. Inicializamos la sentencia preparada.
    $stmt = mysqli_prepare($conexion, $sql);

    if ($stmt) {
        // 6. Vinculamos los parámetros (los datos del formulario) a los marcadores de posición.
        // La cadena "ssssssss" indica que los 8 parámetros son de tipo String (cadena).
        // 's' -> string, 'i' -> integer, 'd' -> double, 'b' -> blob
        mysqli_stmt_bind_param($stmt, "ssssssss", $nombre, $apellido, $identificacion, $sexo, $direccion, $telefono, $correo, $motivo);

        // 7. Ejecutamos la sentencia.
        if (mysqli_stmt_execute($stmt)) {
            // Si la ejecución fue exitosa, mostramos un mensaje de confirmación.
            echo "<h1>✅ Paciente Registrado con Éxito</h1>";
            echo "<p>El paciente $nombre $apellido ha sido añadido a la base de datos.</p>";
            echo '<br><a href="registro_paciente.php">Registrar otro paciente</a>';
        } else {
            // Si hubo un error en la ejecución, lo mostramos.
            echo "<h1>❌ Error al registrar el paciente</h1>";
            echo "<p>Error: " . mysqli_error($conexion) . "</p>";
        }

        // 8. Cerramos la sentencia preparada.
        mysqli_stmt_close($stmt);

    } else {
        echo "<h1>❌ Error al preparar la consulta</h1>";
        echo "<p>Error: " . mysqli_error($conexion) . "</p>";
    }

    // 9. Cerramos la conexión a la base de datos.
    mysqli_close($conexion);

} else {
    // Redirigimos si se accede directamente.
    header('Location: registro_paciente.php');
    exit();
}
?>