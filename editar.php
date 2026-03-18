<?php

session_start();

require 'lib/errores.php';
require 'lib/config.php';
require 'lib/helpers.php';

spl_autoload_register(function ($clase) {
    require_once "lib/$clase.php";
});

if (!$_SESSION['idUsuario'] && !$_SESSION['nombre'] && !$_SESSION['rol']) {
    header('Location: index.php');
    exit;
}

if ($_SESSION['rol'] == 'registrado') {
    header("Location: admin.php");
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

?>
<?php require 'inc/cabecera.inc'; ?>

<div class="izq">
    <div class="perfil">
        <img class="img-responsive img-circle" src='<?php echo $uImagen; ?>' alt="Foto Perfil">
    </div>
    <div class="nombre">
        <h4 class="text-center"><?php echo ucwords($uNombre); ?></h4>
    </div>

    <div class="nav-admin">
        <span>Administracion</span>
        <nav>
            <a href="editar.php">Usuarios</a>
            <a href="crearNewUser.php">Crear Usuarios</a>
            <a href="#">Roles</a>
            <a href="#">Logs</a>
        </nav>
    </div>

</div>
<div class="der">
    <?php if ($_SESSION['rol'] == 'administrador') : ?>

        <div class="cabecera-pagina">
            <h1 class="titulo-pagina">
                Directorio de administración
                <small>Administrar y revisar todos los usuarios registrados.</small>
            </h1>
            <div class="fecha pull-right">
                <i class="glyphicon glyphicon-calendar"></i>
                <span><?php echo "$mes $diaN, $anio - $dia2 " ?></span>
            </div><!--campo para fecha-->
        </div><!--cabecera pagina-->

        <div class="bt container-fluid">
            <div class="bt btn pull-right">
                <a href="admin.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-refresh"></i> inicio
                </a>
            </div>
        </div>

        <div class="container-fluid">

            <?php if (isset($_GET['editar'])) : ?>

                <div class="row">
                    <div class="col-sm-5">

                        <?php

                        $eID = $_GET['editar'];

                        $db->preparar("SELECT 
                                        nombre,
                                        email, 
                                        telefono, 
                                        direccion, 
                                        edad
                                    FROM usuarios 
                                    WHERE idUsuario = ?");
                        $db->prep()->bind_param('i', $eID);
                        $db->ejecutar();
                        $db->prep()->bind_result(
                            $enombre,
                            $eemail,
                            $etelefono,
                            $edireccion,
                            $eedad,
                        );
                        $db->resultado();
                        $db->liberar();
                        ?>

                        <form class="form-centro" action="actualizar.php" enctype="multipart/form-data" method="POST" role="form">
                            <legend>Actualizar datos</legend>

                            <div class="form-group">
                                <input name="nombre" type="hidden" class="form-control" value="<?php echo $enombre; ?>">
                            </div>
                            <div class="form-group">
                                <input name="email" type="text" class="form-control" id="" placeholder="<?php echo $eemail; ?>">
                            </div>
                            <div class="form-group">
                                <input name="contrasena" type="password" class="form-control" id="" placeholder="contraseña......">
                            </div>
                            <div class="form-group">
                                <input name="conficontrasena" type="password" class="form-control" id="" placeholder="confirmar contraseña.....">
                            </div>
                            <div class="form-group">
                                <input name="telefono" type="text" class="form-control" id="" placeholder="<?php echo $etelefono; ?>">
                            </div>
                            <div class="form-group">
                                <input name="direccion" type="text" class="form-control" id="" placeholder="<?php echo $edireccion; ?>">
                            </div>
                            <div class="form-group">
                                <input name="edad" type="text" class="form-control" id="" placeholder="<?php echo $eedad; ?>">
                            </div>

                            <div class="form-group">
                                <input name="id" type="hidden" class="form-control" value="<?php echo $eID ?>">
                            </div>

                            <div class="form-group">
                                <label for="">Elija su foto de Perfil</label>
                                <input name="foto" type="file" class="form-control" id="">
                            </div>

                            <button type="submit" class="btn btn-primary">Actualizar</button>

                        </form>

                    </div><!--formulario de datos-->
                </div><!--row formulario de datos-->
            <?php elseif ($_GET['confirEliminar']) : ?>

                <div class="row">
                    <div class="col-sm-5 col-centrar">
                        <div class="caja text-center">
                            <h2>¿Seguro deseas eliminar este registro?</h2>
                            <a class="btn btn-danger" href=' <?php echo "editar.php?eliminar={$_GET['confirEliminar']}"; ?>'>Si</a>
                            <a class="btn btn-info" href='editar.php'>No</a>
                        </div>
                    </div><!--confirmar eliminar-->

                <?php elseif ($_GET['eliminar']) : ?>

                    <div class="row">
                        <div class="col-sm-5 col-centrar">
                            <div class="caja text-center">

                                <?php

                                $eliminar = $_GET['eliminar'];

                                $db->preparar("SELECT nombre FROM usuarios WHERE idUsuario = ?");
                                $db->prep()->bind_param('i', $eliminar);
                                $db->ejecutar();
                                $db->prep()->bind_result($name);
                                $db->resultado();
                                $db->liberar();


                                $db->preparar("DELETE FROM usuarios WHERE idUsuario = ?");
                                $db->prep()->bind_param('i', $eliminar);
                                $db->ejecutar();

                                if ($db->filasAfectadas() > 0) {
                                    echo "Registro eliminado correctamente<br>
                                    Serás redireccionado en 5 seg.<br>";
                                    header("Refresh:5; url=editar.php");

                                    borrarCarpetas("fotos/$name");
                                }

                                $db->liberar();


                                ?>

                            </div><!--consulta para eliminar-->
                        </div>


                    <?php else : ?>

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="caja">
                                    <div class="caja-cabecera">

                                        <h3><i class="glyphicon glyphicon-user"></i>
                                            Gestión de usuarios</h3>

                                        <div class="col-sm-4 pull-right">
                                            <form id="busqueda" action="" method="GET">
                                                <div class="input-group">
                                                    <input name="busqueda" type="text" class="form-control" placeholder="Ingrese su busqueda.....">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="submit">Buscar</button>
                                                    </span>
                                                </div>
                                            </form>
                                        </div>
                                    </div><!--caja cabecera-->
                                    <div class="caja-cuerpo">
                                        <table class="table table-cell">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Nombre</th>
                                                    <th>email</th>
                                                    <th>cédula</th>
                                                    <th>teléfono</th>
                                                    <th>dirección</th>
                                                    <th>edad</th>
                                                    <th>ciudad</th>
                                                    <th>departamento</th>
                                                    <th>codigo postal</th>
                                                    <th>fecha</th>
                                                    <th>acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                <?php

                                                if ($_GET['busqueda']) {
                                                    if (empty($_GET['busqueda'])) {
                                                        trigger_error("El campo de búsqueda no puede estar vacío", E_USER_ERROR);
                                                        exit;
                                                    }
                                                    $consulta = "SELECT 
                                                                idUsuario,
                                                                CONCAT( nombre,' ',apellido) AS nombreCompleto, 
                                                                email, cedula, telefono, direccion, edad, 
                                                                ciudad, departamento, codigopostal, fecha 
                                                            FROM usuarios
                                                            WHERE nombre LIKE";

                                                    $busqueda = explode(" ", $_GET['busqueda']);


                                                    for ($i = 0; $i < count($busqueda); $i++) {
                                                        if ($busqueda[$i] != '') {
                                                            if ($i != 0) {
                                                                $consulta .= ' OR nombre LIKE';
                                                            }
                                                            $consulta .= " '%$busqueda[$i]%'";
                                                        }
                                                    }

                                                    $consulBusqueda = "SELECT
                                                                    COUNT(idUsuario)
                                                                    FROM usuarios
                                                                    WHERE nombre LIKE
                                                                    ";

                                                    for ($i = 0; $i < count($busqueda); $i++) {
                                                        if ($busqueda[$i] != '') {
                                                            if ($i != 0) {
                                                                $consulBusqueda .= ' OR nombre LIKE';
                                                            }
                                                            $consulBusqueda .= " '%$busqueda[$i]%'";
                                                        }
                                                    }
                                                    $db->preparar($consulBusqueda);
                                                    $db->ejecutar();
                                                    $db->prep()->bind_result($contador);
                                                    $db->resultado();
                                                    $db->liberar();

                                                    $porPagina = 5;
                                                    $paginas = ceil($contador / $porPagina);
                                                    $pagina = (isset($_GET['pagina'])) ? (int)$_GET['pagina'] : 1;
                                                    $iniciar = ($pagina - 1) * $porPagina;

                                                    $consulta .= " ORDER BY fecha
                                                LIMIT $iniciar, $porPagina";
                                                } else {

                                                    $db->preparar("SELECT 
                                                            COUNT(idUsuario)
                                                            FROM usuarios");
                                                    $db->ejecutar();
                                                    $db->prep()->bind_result($contador);
                                                    $db->resultado();
                                                    $db->liberar();

                                                    $porPagina = 7;
                                                    $paginas = ceil($contador / $porPagina);
                                                    $pagina = (isset($_GET['pagina'])) ? (int)$_GET['pagina'] : 1;
                                                    $iniciar = ($pagina - 1) * $porPagina;

                                                    $consulta = "SELECT 
                                                                idUsuario,
                                                                CONCAT( nombre,' ',apellido) AS nombreCompleto, 
                                                                email, cedula, telefono, direccion, edad, 
                                                                ciudad, departamento, codigopostal, fecha 
                                                            FROM usuarios
                                                            ORDER BY fecha
                                                            LIMIT $iniciar, $porPagina";
                                                }

                                                $db->preparar($consulta);
                                                $db->ejecutar();
                                                $db->prep()->bind_result($dbid, $dbnombreCompleto, $dbemail, $dbcedula, $dbtelefono, $dbdireccion, $dbedad, $dbciudad, $dbdepartamento, $dbcodigopostal, $dbfecha);

                                                if (isset($_GET['busqueda'])) {
                                                    if ($contador > 1) {
                                                        echo "<h3>$contador Resultados encontrados</h3>";
                                                    } else {
                                                        echo "<h3>$contador Resultado encontrado</h3>";
                                                    }
                                                }

                                                $conteo = $iniciar;
                                                while ($db->resultado()) {
                                                    $conteo++;
                                                    echo "<tr>
                                            <td>$conteo</td>
                                            <td>$dbnombreCompleto</td>
                                            <td>$dbemail</td>
                                            <td>$dbcedula</td>
                                            <td>$dbtelefono</td>
                                            <td>$dbdireccion</td>
                                            <td>$dbedad</td>
                                            <td>$dbciudad</td>
                                            <td>$dbdepartamento</td>
                                            <td>$dbcodigopostal</td>
                                            <td>" . date('d/m/Y', $dbfecha) . "</td>
                                            <td>
                                            <a class='btn btn-success acciones' href='editar.php?editar=$dbid'>
                                            <i class='glyphicon glyphicon-edit'></i></a>
                                            <a class='btn btn-danger acciones' href='editar.php?confirEliminar=$dbid'>
                                            <i class='glyphicon glyphicon-remove'></i></a>
                                            </td>
                                        </tr>";
                                                }

                                                $db->liberar();

                                                ?>

                                            </tbody>
                                        </table>

                                        <?php $anterior = ($pagina - 1);
                                        $sgte = ($pagina + 1);

                                        if (isset($_GET['busqueda'])) {
                                            $pagAnterior = "?pagina=$anterior&busqueda={$_GET['busqueda']}";
                                            $pagSigte = "?pagina=$sgte&busqueda={$_GET['busqueda']}";
                                        } else {
                                            $pagAnterior = "?pagina=$anterior";
                                            $pagSigte = "?pagina=$sgte";
                                        }

                                        ?>

                                        <nav>
                                            <ul class="pagination">
                                                <?php if (!($pagina <= 1)) :  ?>
                                                    <li>
                                                        <a href="<?php echo "$pagAnterior"; ?>" aria-label="Anterior">
                                                            <span aria-hidden="true">&laquo;</span>
                                                        </a>
                                                    </li>
                                                <?php endif; ?>

                                                <?php

                                                if (isset($_GET['busqueda'])) {
                                                    if ($paginas >= 1) {
                                                        for ($x = 1; $x <= $paginas; $x++) {
                                                            echo ($x == $pagina) ? "<li><a href='?pagina=$x&busqueda={$_GET['busqueda']}'>$x</a></li>" : "<li><a href='?pagina=$x&busqueda={$_GET['busqueda']}'>$x</a></li>";
                                                        }
                                                    }
                                                } else {
                                                    if ($paginas >= 1) {
                                                        for ($x = 1; $x <= $paginas; $x++) {
                                                            echo ($x == $pagina) ? "<li><a href='?pagina=$x'>$x</a></li>" : "<li><a href='?pagina=$x'>$x</a></li>";
                                                        }
                                                    }
                                                }


                                                ?>

                                                <?php if (!($pagina >= $paginas)) :  ?>
                                                    <li>
                                                        <a href="<?php echo "$pagSigte"; ?>" aria-label="Siguiente">
                                                            <span aria-hidden="true">&raquo;</span>
                                                        </a>
                                                    </li>
                                                <?php endif; ?>
                                            </ul>
                                        </nav>
                                    </div><!--caja cuerpo-->
                                </div><!--caja cuerpo-->
                            </div>
                        </div><!--row-->

                    <?php endif; ?>

                    </div><!--row -->

                </div><!--row eliminar-->

        </div><!--container-fluid-->
    <?php endif; ?>
</div>
<?php require 'inc/footer.inc'; ?>