<?php
if ($_POST['id']) {

    require 'lib/errores.php';
    require 'lib/config.php';
    require 'lib/helpers.php';

    spl_autoload_register(function ($clase) {
        require_once "lib/$clase.php";
    });

    extract($_POST, EXTR_OVERWRITE);

    if ($nombre && $email && $contrasena && $conficontrasena) {

        $db = new Database(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        $expreg = '/^[_a-z0-9]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/';
        if (preg_match($expreg, $email)) {
            if (strlen($contrasena) > 6) {
                if ($contrasena == $conficontrasena) {

                    $validarEmail = $db->validarDatos('email', 'usuarios', $email);
                    if ($validarEmail == 0) {

                        //objeto instaciado
                        $hasher = new PasswordHash(8, FALSE);
                        //generando el hash encriptado de la contraseña
                        $hash = $hasher->HashPassword($contrasena);

                        $validarEmail = $db->validarDatos('email', 'usuarios', $email);

                        $db->preparar("UPDATE usuarios
                            SET
                                email = ?,
                                contrasena = ?,
                                telefono = ?,
                                direccion = ?,
                                edad = ?
                            WHERE idUsuario = ?");

                        $db->prep()->bind_param('ssisii', $email, $hash, $telefono, $direccion, $edad, $id);

                        if (!empty($_FILES['foto']['name'])) {
                            if (validarFoto($nombre, true)) {

                                $db->ejecutar();
                                $db->liberar();

                                $ok = "salio todo bn";

                                header("Refresh:4 url=editar.php");
                            } else {
                                $ok = "error ";
                            }
                        } else {
                            $db->ejecutar();
                            $db->liberar();

                            $ok = "salio todo bn";

                            header("Refresh:4 url=editar.php");
                        }
                        echo "$ok<br>";
                    } else {
                        echo "<div class='alert alert-danger' role='alert'>¡Error! El email ya esta registrado, prueba con otro.</div>";
                    }
                } else {
                    echo "<div class='alert alert-danger' role='alert'>¡Error! Las contraseñas no coinciden.</div>";
                }
            } else {
                echo "<div class='alert alert-danger' role='alert'>¡Error! La contraseña debe ser mayor a 6 caracteres.</div>";
            }
        } else {

            echo "<div class='alert alert-danger' role='alert'>¡Error! El email no es valido.</div>";
        }
    }
}
