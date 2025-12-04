<?php
include 'incluir/conexion.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">Crear Cuenta</h2>

    <form action="registrar_usuario.php" method="POST">
        <div class="form-group">
            <label>Nombre completo:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Correo electrónico:</label>
            <input type="email" name="correo" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Usuario:</label>
            <input type="text" name="usuario" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Contraseña:</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-primary btn-block">Registrar</button>
    </form>

    <a href="index.php" class="btn btn-secondary btn-block mt-3">Volver al Inicio</a>
</div>

</body>
</html>
