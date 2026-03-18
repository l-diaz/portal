<?php session_start(); ?>

<?php require 'inc/cabecera.inc'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-6 col-centrar">

            <?php


            if ($_POST) {

                require 'lib/errores.php';
                require 'lib/config.php';

                spl_autoload_register(function ($clase) {
                    require_once "lib/$clase.php";
                });

                //convirtiendo array en variables
                extract($_POST, EXTR_OVERWRITE);

                $nombre = strtolower($nombre);


                if (empty($email) && empty($contrasena)) {
                    trigger_error("Los campos no pueden estar vacios, seras redireccionado en 5 segundos", E_USER_ERROR);
                    header("Refresh:4; url=index.php");
                }


                if ($email && $contrasena) {

                    $db = new Database(DB_HOST, DB_USER, DB_PASS, DB_NAME);

                    $validarEmail = $db->validarDatos('email', 'usuarios', $email);

                    $expreg = '/^[_a-z0-9]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$/';

                    if (preg_match($expreg, $email)) {
                        if ($validarEmail != 0) {
                            $db->preparar("SELECT idUsuario, CONCAT( nombre,' ',apellido) AS nombreCompleto, contrasena, email, rol FROM usuarios WHERE email = '$email'");
                            $db->ejecutar();
                            $db->prep()->bind_result($id, $dbnombreCompleto, $dbcontrasena, $dbemail, $dbrol);
                            $db->resultado();

                            if ($email == $dbemail) {

                                if (strlen($contrasena) > 72) {
                                    trigger_error("La contraseña no puede exceder los 72 caracteres", E_USER_ERROR);
                                    exit;
                                }

                                //objeto instaciado
                                $hasher = new PasswordHash(8, FALSE);
                                //generando el hash encriptado de la contraseña
                                //$hash = $hasher->HashPassword($contrasena);

                                //comprobar contraseña

                                if ($hasher->CheckPassword($contrasena, $dbcontrasena)) {

                                    $_SESSION['idUsuario'] = $id;
                                    $_SESSION['nombre'] = $dbnombreCompleto;
                                    $_SESSION['rol'] = $dbrol;

                                    $caduca = time() + 365 * 24 * 60 * 60;

                                    if ($recordar == 'activo') {
                                        setcookie('id', $_SESSION['idUsuario'], $caduca);
                                        setcookie('nombre', $_SESSION['nombre'], $caduca);
                                        setcookie('rol', $_SESSION['rol'], $caduca);
                                    }

                                    $db->cerrar();

                                    switch ($dbrol) {
                                        case 'administrador':
                                            header("Location: admin.php");
                                            break;
                                        case 'registrado':
                                            header("Location: registrados.php");
                                            break;
                                    }
                                } else {
                                    trigger_error("Esta contraseña no coincide con el usuario o el correo. por favor intenta nuevamente, seras redireccionado en 5 segundos", E_USER_ERROR);
                                    header("Refresh:5; url=index.php");
                                }
                            }
                        } else {
                            trigger_error("Este email no existe, por favor ingresa otro o Registrate. por favor intenta nuevamente, seras redireccionado en 5 segundos", E_USER_ERROR);
                            header("Refresh:5; url=index.php");
                        }
                    } else {
                        trigger_error("¡Error! El email no es valido. por favor intenta nuevamente, seras redireccionado en 5 segundos ", E_USER_ERROR);
                        header("Refresh:5; url=index.php");
                    }
                }
            }

            ?>
        </div>
    </div>
</div>

<?php require 'inc/footer.inc'; ?>