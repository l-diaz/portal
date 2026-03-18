<?php
session_start();


$caduca = time() - 95365;

if (isset($_COOKIE['nombre'])) {
    setcookie('id', $_SESSION['idUsuario'], $caduca);
    setcookie('nombre', $_SESSION['nombre'], $caduca);
    setcookie('img', $_SESSION['imagen'], $caduca);
}

session_unset();
session_destroy();

header("Refresh:3; url=index.php");

?>

<?php require 'inc/cabecera.inc'; ?>

<div class="container-fluid">
    <div class="row">
       
        <div class="col-md-4 caja text-center col-centrar">

            <h4>
                Ha cerrado sesión correctamente.
            </h4>
            <h4>
                Redirigiendo a la pagina de inicio...
            </h4>

        </div>
    </div>

</div>

<?php require 'inc/footer.inc'; ?>