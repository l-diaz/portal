<?php
require_once 'lib/config.php';

function validarFoto($nombre, $update = false)
{

    if ($update) {

        borrarCarpetas("fotos/$nombre");

        /* $dir = "fotos/$nombre";
        $gestor = opendir($dir);

        while (false !== ($archivo = readdir($gestor))) {
            if ($archivo != '.' && $archivo != '..' && $archivo != 'Thumbs.db') {
                unlink("$dir/$archivo");
            }
        }
        closedir($gestor);
        sleep(1); */
    }

    global $dirSubida;
    global $rutaSubida;
    global $error;

    $dirSubida = "fotos/$nombre/";
    $foto = $_FILES['foto'];

    $nombrefoto = $foto['name'];
    $nombreTmp = $foto['tmp_name'];
    $rutaSubida = "{$dirSubida}profile.jpg";
    $extArchivo = preg_replace('/image\//', '', $foto['type']);

    if ($extArchivo == 'jpeg' || $extArchivo == 'png') {

        if (!file_exists($dirSubida)) {
            mkdir($dirSubida, 0777);
        }

        if (move_uploaded_file($nombreTmp, $rutaSubida)) {
            //echo "<img class='img-responsive' src='$rutaSubida' alt='imagen de usuario'";
            return true;
        } else {
            trigger_error("Ocurrio un error al subir la foto intente de nuevo.", E_USER_ERROR);
        }
    } else {
        trigger_error("No es un archivo de imagen valido", E_USER_ERROR);
    }
    return $error;
}


function borrarCarpetas($dir)
{
    if (!file_exists($dir)) return;

    $gestor = opendir($dir);
    while (false !== ($archivo = readdir($gestor))) {
        if ($archivo != '.' && $archivo != '..') {

            if (!unlink("$dir/$archivo")) {
                borrarCarpetas("$dir/$archivo");
            }
        }
    }
    closedir($gestor);
    rmdir($dir);
    sleep(1);
}


function crearUsuarios($datos = null)
{

    $dataBD = $datos ?? $_POST;

    if ($dataBD) {

        //convirtiendo array en variables
        extract($_POST, EXTR_OVERWRITE);

        // Manejo de la foto
        if (!file_exists("fotos")) {
            mkdir("fotos", 0777);
        }

        $nombre = strtolower($nombre);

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

                            $fecha = time();

                            if (validarFoto($nombre)) {
                                //echo "<img class='img-responsive' src='$rutaSubida' alt=''>";
                                if ($db->preparar("INSERT INTO usuarios (nombre, apellido, email, contrasena,
                                        cedula, telefono, direccion, edad, ciudad, departamento, codigopostal, imagen, fecha, rol) 
                                        VALUES ('$nombre', '$apellido', '$email', '$hash', 
                                        $cedula, $telefono, '$direccion', $edad, '$ciudad', '$departamento', $codigopostal,'$rutaSubida','$fecha', '$rol')")) {

                                    $db->ejecutar();

                                    echo '<script>alert("¡Usuario creado correctamente.!");</script>';

                                    $db->cerrar();
                                }
                            } else {
                                echo $error;
                            }
                        } else {
                            echo '<script>alert("¡Error! El email ya esta registrado, prueba con otro");</script>';
                        }
                    } else {
                        echo '<script>alert("¡Error! Las contraseñas no coinciden.");</script>';
                    }
                } else {
                    echo '<script>alert("¡Error! La contraseña debe ser mayor a 6 caracteres.");</script>';
                }
            } else {

                echo '<script>alert("¡¡Error! El email no es valido.");</script>';
            }
        }
    }
}
