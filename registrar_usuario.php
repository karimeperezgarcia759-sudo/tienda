<?php
include 'incluir/conexion.php';

// Validar que existan los datos
if (!empty($_POST['nombre']) && !empty($_POST['correo']) && !empty($_POST['usuario']) && !empty($_POST['password'])) {

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    // INSERT a la base de datos
    $sql = "INSERT INTO usuarios (nombre, correo, usuario, password)
            VALUES ('$nombre', '$correo', '$usuario', '$password')";

    if ($conexion->query($sql) === TRUE) {
        echo "
            <h2>Usuario registrado correctamente</h2>
            <a href='registro.php'>Registrar otro usuario</a><br>
            <a href='index.php'>Volver al inicio</a>
        ";
    } else {
        echo "Error al registrar: " . $conexion->error;
    }

} else {
    echo "Faltan datos en el formulario.";
}
?>
