<?php $archivo = $_SERVER['SCRIPT_NAME']; ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Portal</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/estilos.css">
</head>

<body class="<?php if ($archivo == '/portal/index.php') {
                    echo 'bg';
                } ?> ">

    <?php if ($archivo != "/portal/index.php" and $archivo != "/portal/registro.php" and $archivo != "/portal/login.php" and $archivo != "/portal/logout.php") : ?>
        <header>
            <a href="admin.php" class="logo">
                <i class="glyphicon glyphicon-fire"></i>
                <span>Portal</span>
            </a>
            <!-- Contenido que se muestra si la página actual es diferente del index  
     Static navbar -->
            <nav class="navbar navbar-default navbar-fixed-top">
                <div class="container-fluid">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header">
                        <button class="navbar-toggle collapsed" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-expanded="false">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav nav">
                            <!-- <li class="active"><a href="#">Link <span class="sr-only">(current)</span></a></li> -->

                            <?php if ($_SESSION['rol'] == 'administrador') : ?>

                                <li><a href="editar.php" class="mas">Editar &nbsp; &nbsp;<i class="glyphicon glyphicon-edit "></i></a></li>
                                <li><a href="#" class="mas"><i class="glyphicon glyphicon-plus-sign "></i></a></li>
                                <!-- <li class="dropdown">
                            <a class=" dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false" aria-haspopup="true">
                                Dropdown <span class="caret"></span></a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Action</a></li>
                                <li><a class="dropdown-item" href="#">Another action</a></li>
                                <li><a class="dropdown-item" href="#">Separate Link</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a class="dropdown-item" href="#">Something else here</a></li>
                            </ul>
                        </li> -->

                            <?php endif; ?>

                        </ul>
                        <ul class="nav navbar-nav navbar-right">
                            <li><a href="logout.php">Cerrar Sessión &nbsp;<i class="glyphicon glyphicon-log-out"></i> </a></li>
                        </ul>
                    </div>
                </div><!-- ./container fluip-->
            </nav>
        </header>
    <?php endif; ?>