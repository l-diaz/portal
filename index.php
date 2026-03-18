<?php

session_start();
if ((isset($_SESSION['nombre']) && isset($_SESSION['idUsuario']) && isset($_SESSION['rol'])) || isset($_COOKIE['nombre'])) {

    if (isset($_COOKIE['nombre'])) {

        $_SESSION['idUsuario'] = $_COOKIE['id'];
        $_SESSION['nombre'] = $_COOKIE['nombre'];
        $_SESSION['rol'] = $_COOKIE['rol'];
    }

    header('Location: admin.php');
}

require 'inc/cabecera.inc'; ?>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-12 text-center">
            <h3>Portal Web</h3>
        </div>
    </div>
    <div class="row">

        <div class="col-sm-4 col-centrar">

            <form action="login.php" method="POST" role="form">
                <legend>Login</legend>

                <div class="form-group">
                    <input name="email" type="text" class="form-control" id="" placeholder="Su Email...">
                </div>
                <div class="form-group">
                    <input name="contrasena" type="password" class="form-control" id="" placeholder="Su contraseña....">
                </div>


                <button type="submit" class="btn btn-primary">Ingresar</button> &nbsp;&nbsp;
                <a class="pull-right" href="registro.php">Registrarse</a>
                <label for="" class="checkbox-inline">
                    <input name="recordar" type="checkbox" value="activo"> Mantener sesión iniciada
                </label>
            </form>

        </div>
    </div>

</div>

<?php require 'inc/footer.inc'; ?>