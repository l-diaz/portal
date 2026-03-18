<?php require 'inc/cabecera.inc'; ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-6 col-centrar">

            <?php

            require_once 'lib/config.php';
            require 'lib/errores.php';
            require 'lib/helpers.php';

            spl_autoload_register(function ($clase) {
                require_once "lib/$clase.php";
            });

            if ($_POST) {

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

                            //comprobar contraseña
                            //$hasher->CheckPassword($contrasena, $dbcontrasena)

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
                                        cedula, telefono, direccion, edad, ciudad, departamento, codigopostal, imagen, fecha) 
                                        VALUES ('$nombre', '$apellido', '$email', '$hash', 
                                        $cedula, $telefono, '$direccion', $edad, '$ciudad', '$departamento', $codigopostal,'$rutaSubida','$fecha')")) {

                                            $db->ejecutar();

                                            trigger_error("Te has registrado correctamente.", E_USER_NOTICE);
                                            $ok = true;

                                            $db->cerrar();
                                        }
                                    } else {
                                        echo $error;
                                    }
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
                } else {
                    echo "<div class='alert alert-danger' role='alert'>Los campos no pueden estar vacios.</div>";
                }
            }

            ?>

        </div>
    </div>
</div>


<div class="container-fluid">
    <div class="row">

        <div class="col-md-12 text-center">
            <h3>Portal Web</h3>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-6 caja col-centrar">

            <?php if ($ok) : ?>

                <h2>Saludos <?php echo $nombre ?></h2>

                <img class='img-responsive' src="<?php echo $rutaSubida; ?>" alt="Foto de Perfil">

                <p>
                    Te has registrado correctamente. Haz click en el boton para iniciar sesión.
                </p>
                <a class="btn btn-primary" href="index.php">Regresar</a>

            <?php else : ?>

                <form action="" enctype="multipart/form-data" method="POST" role="form">
                    <legend>Registrarte</legend>
                    <div class="form-group">
                        <input name="nombre" type="text" class="form-control" id="" placeholder="Nombre....">
                    </div>
                    <div class="form-group">
                        <input name="apellido" type="text" class="form-control" id="" placeholder="Apellido....">
                    </div>
                    <div class="form-group">
                        <input name="email" type="text" class="form-control" id="" placeholder="Email....">
                    </div>
                    <div class="form-group">
                        <input name="contrasena" type="password" class="form-control" id="" placeholder="Contraseña....">
                    </div>
                    <div class="form-group">
                        <input name="conficontrasena" type="password" class="form-control" id="" placeholder="Confirmar Contraseña....">
                    </div>
                    <div class="form-group">
                        <input name="cedula" type="text" class="form-control" id="" placeholder="Numero de Cedula....">
                    </div>
                    <div class="form-group">
                        <input name="telefono" type="text" class="form-control" id="" placeholder="Numero de Telefono....">
                    </div>
                    <div class="form-group">
                        <input name="direccion" type="text" class="form-control" id="" placeholder="Dirección....">
                    </div>
                    <div class="form-group">
                        <input name="edad" type="text" class="form-control" id="" placeholder="Edad....">
                    </div>
                    <div class="form-group">
                        <input name="ciudad" type="text" class="form-control" id="" placeholder="Ciudad....">
                    </div>
                    <div class="form-group">
                        <input name="departamento" type="text" class="form-control" id="" placeholder="Departamento....">
                    </div>
                    <div class="form-group">
                        <input name="codigopostal" type="text" class="form-control" id="" placeholder="Codigo Postal....">
                    </div>
                    <div class="form-group">
                        <label for="">Elija su foto de Perfil</label>
                        <input name="foto" type="file" class="form-control" id="">
                    </div>

                    <button type="submit" class="btn btn-primary">Registrase</button>
                    <a class="pull-right" href="index.php">Click aqui, si ya tienes una cuenta</a>
                </form>

            <?php endif;  ?>

        </div>
    </div>

</div>

<?php require 'inc/footer.inc'; ?>