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

crearUsuarios($_POST);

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
                Crear un nuevo Usuario
                <small>Rellene los datos que aparecen a continuación para añadir un nuevo usuario al sistema.</small>
            </h1>
            <div class="fecha pull-right">
                <i class="glyphicon glyphicon-calendar"></i>
                <span><?php echo "$mes $diaN, $anio - $dia2 " ?></span>
            </div>
        </div>

        <div class="bt container-fluid">
            <div class="bt btn pull-right">
                <a href="admin.php" class="btn btn-default">
                    <i class="glyphicon glyphicon-refresh"></i> inicio
                </a>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-7">
                    <?php if ($ok) : ?>

                        <h2>Saludos <?php echo $nombre ?></h2>

                        <img class='img-responsive' src="<?php echo $rutaSubida; ?>" alt="Foto de Perfil">

                        <p>
                            Usuario creado correctamente. Haz click en el boton para regresar.
                        </p>
                        <a class="btn btn-primary" href="index.php">Regresar</a>

                    <?php else : ?>

                        <form action="" enctype="multipart/form-data" method="POST" role="form">
                            <div class="caja">
                                <legend>Informacion personal</legend>
                                <div class="form-group">
                                    <input name="nombre" type="text" class="form-control" id="" placeholder="Nombre....">
                                </div>
                                <div class="form-group">
                                    <input name="apellido" type="text" class="form-control" id="" placeholder="Apellido....">
                                </div>
                                <div class="form-group">
                                    <input name="cedula" type="text" class="form-control" id="" placeholder="Numero de Cedula....">
                                </div>
                                <div class="form-group">
                                    <input name="telefono" type="text" class="form-control" id="" placeholder="Numero de Telefono....">
                                </div>
                                <div class="form-group">
                                    <input name="edad" type="text" class="form-control" id="" placeholder="Edad....">
                                </div>
                            </div>
                            <div class="caja">
                                <legend>Credenciales de la Cuenta</legend>
                                <div class="form-group">
                                    <input name="email" type="text" class="form-control" id="" placeholder="Email....">
                                </div>
                                <div class="form-group">
                                    <input name="contrasena" type="password" class="form-control" id="" placeholder="Contraseña....">
                                </div>
                                <div class="form-group">
                                    <input name="conficontrasena" type="password" class="form-control" id="" placeholder="Confirmar Contraseña....">
                                </div>
                            </div>

                            <div class="caja">
                                <div class="form-group">
                                    <label for="">Rol del Usuario</label>
                                    <select name="rol" id="" class="form-control">
                                        <option value="registrado">Registrado</option>
                                        <!-- <option value="editor">Editor</option> -->
                                        <option value="administrador">Administrador</option>
                                    </select>
                                </div>
                            </div>
                            <div class="caja">
                                <legend>Lugar de Residencia</legend>
                                <div class="form-group">
                                    <input name="direccion" type="text" class="form-control" id="" placeholder="Dirección....">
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
                            </div>
                            <div class="caja">
                                <div class="form-group">
                                    <label for="">Elija su foto de Perfil</label>
                                    <input name="foto" type="file" class="form-control" id="">
                                </div>
                            </div>
                            <div class="caja ">
                                <a href="admin.php" class="btn btn-default ">cancelar</a>
                                <button type="submit" class="btn btn-primary pull-right">crear usuario</button>
                            </div>

                        </form>

                    <?php endif;  ?>
                </div>
            </div>

        </div>


    <?php else :

        if ($_SESSION['rol'] == 'registrado') {
            header("Location: registrados.php");
            exit;
        }

    ?>

    <?php endif; ?>

</div>


<?php require 'inc/footer.inc'; ?>