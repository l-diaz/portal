 <?php

    // Conexión y consulta preparada
    $conexion = new mysqli("localhost", "diaz", "2802tati", "portal");

    if ($conexion->connect_error) {
        die("Error de conexión: " . $conexion->connect_error);
    }

    $preparada = $conexion->prepare("INSERT INTO usuarios (usuario, contrasena, nombre, apellido, cedula, telefono, direccion, edad, departamento, codigopostal) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $preparada->bind_param("ssssiisisi", $usuario, $contrasena, $nombre, $apellido, $cedula, $telefono, $direccion, $edad, $departamento, $codigopostal);

    if ($preparada->execute()) {
        echo "<div class='alert alert-success'>Usuario registrado exitosamente</div>";
    } else {
        echo "<div class='alert alert-danger'>Error al registrar: " . $preparada->error . "</div>";
    }

    $preparada->close();
    $conexion->close();
