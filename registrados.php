<?php

session_start();

require 'lib/errores.php';
require 'lib/config.php';

spl_autoload_register(function ($clase) {
    require_once "lib/$clase.php";
});

if (!$_SESSION['idUsuario'] && !$_SESSION['nombre'] && !$_SESSION['rol']) {
    header('Location: index.php');
    exit;
}

$db = new Database(DB_HOST, DB_USER, DB_PASS, DB_NAME);

$fecha = getdate();
$diaN = date('d');
$anio = date('Y');
$meses = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
$diaS = ['Domingo', 'Lunes', 'Martes', 'Miercoles', 'Jueves', 'Viernes', 'Sabado'];
$dia2 = $diaS[$fecha['wday']];
$mes = $meses[$fecha['mon'] - 1];

$db->preparar("SELECT CONCAT( nombre,' ',apellido) AS nombreCompleto, imagen FROM usuarios WHERE idUsuario = ?");
$db->prep()->bind_param('i', $_SESSION['idUsuario']);
$db->ejecutar();
$db->prep()->bind_result($uNombre, $uImagen);
$db->resultado();
$db->liberar();

$db->preparar("SELECT 
                    CONCAT( nombre,' ',apellido) AS nombreCompleto, 
                    email, cedula, telefono, direccion, edad, 
                    ciudad, departamento, codigopostal, fecha 
                FROM usuarios
                ORDER BY fecha DESC
                LIMIT 10");
$db->ejecutar();
$db->prep()->bind_result($dbnombreCompleto, $dbemail, $dbcedula, $dbtelefono, $dbdireccion, $dbedad, $dbciudad, $dbdepartamento, $dbcodigopostal, $dbfecha);



?>
<?php require 'inc/cabecera.inc'; ?>

<div class="izq">
    <div class="perfil">
        <img class="img-responsive img-circle" src='<?php echo $uImagen; ?>' alt="Foto Perfil">
    </div>
    <div class="nombre">
        <h4 class="text-center"><?php echo ucwords($uNombre); ?></h4>
    </div>
</div>
<div class="der">

    <div class="cabecera-pagina">
        <h1 class="titulo-pagina">
            Administración
            <small>Bienvenido a la administración del portal</small>
        </h1>
        <div class="fecha pull-right">
            <i class="glyphicon glyphicon-calendar"></i>
            <span><?php echo "$mes $diaN, $anio - $dia2 " ?></span>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 coll-xs-12">
                <div class="panel">
                    <div class="icono bg-rojo">
                        <i class="glyphicon glyphicon-user"></i>
                    </div>
                    <div class="valor">
                        <h1 class="cantidad"> 152</h1>
                        <p>Usuarios</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 coll-xs-12">
                <div class="panel">
                    <div class="icono bg-azul">
                        <i class="glyphicon glyphicon-user"></i>
                    </div>
                    <div class="valor">
                        <h1 class="cantidad"> 152</h1>
                        <p>Usuarios</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 coll-xs-12">
                <div class="panel">
                    <div class="icono bg-verde">
                        <i class="glyphicon glyphicon-user"></i>
                    </div>
                    <div class="valor">
                        <h1 class="cantidad"> 152</h1>
                        <p>Usuarios</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 coll-xs-12">
                <div class="panel">
                    <div class="icono bg-morado">
                        <i class="glyphicon glyphicon-user"></i>
                    </div>
                    <div class="valor">
                        <h1 class="cantidad"> 152</h1>
                        <p>Usuarios</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="caja">
                    <div class="caja-cabecera">
                        <h4>Contenido Reportado</h4>
                        <span>Revisa y gestiona los reportes de la comunidad<br><br></span>
                    </div>
                    <div class="caja-cuerpo">
                        <table class="table table-cell">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Nombre</th>
                                    <th>email</th>
                                    <th>fecha</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $conteo = 0;
                                while ($db->resultado()) {
                                    $conteo++;
                                    echo "<tr>
                                            <td>$conteo</td>
                                            <td>$dbnombreCompleto</td>
                                            <td>$dbemail</td>
                                            <td>" . date('d/m/Y', $dbfecha) . "</td>
                                        </tr>";
                                }

                                ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>


<?php require 'inc/footer.inc'; ?>