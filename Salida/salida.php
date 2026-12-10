<?php

  require_once("../Conexion/autorizacion.php");
  require_once("../Conexion/base_de_datos.php");

  error_reporting(E_ALL);

  $sentencia = $conexion->query("SELECT * FROM pastelesstock");
  $salida = $sentencia->fetchAll(PDO::FETCH_OBJ);

  $sentencia2 = $conexion->query(
      "SELECT SUM(stockRuta1) AS total
      FROM pastelesstock"
  );
  $totalRuta1 = $sentencia2->fetch(PDO::FETCH_OBJ);

  $sentencia3 = $conexion->query(
      "SELECT SUM(stockRuta2) AS total
      FROM pastelesstock"
  );
  $totalRuta2 = $sentencia3->fetch(PDO::FETCH_OBJ);

?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salida - TRIGALES DE ORO</title>

    <link rel="icon" type="image/png" href="../logo 2016.png">

    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background-color: #121417;
            color: #e9ecef;
        }

        .card-dark-custom {
            background-color: #1b1e22;
            border: 1px solid #2c3136;
        }

        .table-dark-custom {
            --bs-table-bg: #1b1e22;
            --bs-table-striped-bg: #22262b;
            --bs-table-hover-bg: rgba(255, 193, 7, 0.08);
            --bs-table-border-color: #2c3136;
        }

        .table thead th {
            background-color: #0d0f12 !important;
            color: #ffc107;
            border-bottom: 2px solid #2c3136;
            white-space: nowrap;
            font-size: .85rem;
            text-transform: uppercase;
            letter-spacing: .03em;
            text-align: center;
        }

        .table tbody td {
            vertical-align: middle;
        }

        .ruta1 {
            background-color: rgba(255, 193, 7, .15) !important;
            color: #ffc107 !important;
            font-weight: bold;
        }

        .ruta2 {
            background-color: rgba(111, 66, 193, .15) !important;
            color: #c084fc !important;
            font-weight: bold;
        }

        .total-row {
            background-color: rgba(255, 255, 255, .03);
        }
    </style>

    <script>
        function deshabilitaRetroceso() {
            window.location.hash = "no-back-button";
            window.location.hash = "Again-No-back-button";

            window.onhashchange = function () {
                window.location.hash = "no-back-button";
            }
        }
    </script>

</head>

<body onload="deshabilitaRetroceso()">

    <!-- NAVBAR -->

    <nav class="navbar navbar-dark bg-black border-bottom border-secondary border-opacity-25 shadow-sm mb-4">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2" href="../Menu2.php">
                <img src="../logo 2016.png"
                    alt="Logo"
                    width="32"
                    height="32"
                    class="rounded">

                <span class="fw-bold text-warning">
                    TRIGALES DE ORO
                </span>
            </a>

        </div>
    </nav>

    <!-- CONTENEDOR PRINCIPAL -->

    <div class="container-fluid px-3 px-md-4 pb-5">

        <div class="row justify-content-center">

            <div class="col-12 col-xl-10">

                <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">

                    <!-- CABECERA -->

                    <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                        <h4 class="mb-0 text-light fw-bold">
                            Salida de Pasteles
                        </h4>

                        <div class="d-flex flex-wrap gap-2">
<!-- 
                            <a href="../Menu2.php"
                                class="btn btn-outline-light btn-sm px-3">
                                <i class="fa fa-arrow-left me-1"></i>
                                Volver al menú
                            </a> -->

                            <a href="./salidaReporte.php"
                                class="btn btn-warning btn-sm fw-bold text-dark px-3">
                                <i class="fa fa-file-pdf me-1"></i>
                                Generar reporte
                            </a>

                        </div>

                    </div>

                    <!-- CUERPO -->

                    <div class="card-body p-3 p-md-4">

                        <div class="table-responsive">

                            <table class="table table-bordered table-striped table-hover table-dark-custom align-middle mb-0">

                                <thead>
                                    <tr>
                                        <th>ID Pastel</th>
                                        <th>Pastel</th>
                                        <th>Ruta 1</th>
                                        <th>Ruta 2</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($salida as $datos) {

                                        $ruta1 = (int)$datos->stockRuta1;
                                        $ruta2 = (int)$datos->stockRuta2;
                                        $total = $ruta1 + $ruta2;

                                        $ruta1Mostrar = ($ruta1 == 0) ? "-" : $ruta1;
                                        $ruta2Mostrar = ($ruta2 == 0) ? "-" : $ruta2;
                                    ?>

                                        <tr>

                                            <td class="text-center fw-bold text-warning">
                                                <?php echo $datos->id_producto; ?>
                                            </td>

                                            <td class="fw-semibold">
                                                <?php echo $datos->pastel; ?>
                                            </td>

                                            <td class="text-center ruta1">
                                                <?php echo $ruta1Mostrar; ?>
                                            </td>

                                            <td class="text-center ruta2">
                                                <?php echo $ruta2Mostrar; ?>
                                            </td>

                                            <td class="text-center text-success fw-bold">
                                                <?php echo $total; ?>
                                            </td>

                                        </tr>

                                    <?php } ?>

                                    <tr class="total-row">

                                        <td></td>

                                        <td class="text-end text-warning fw-bold">
                                            Total de pasteles por ruta
                                        </td>

                                        <td class="text-center fw-bold text-warning">
                                            <?php echo $totalRuta1->total ?? 0; ?>
                                        </td>

                                        <td class="text-center fw-bold text-warning">
                                            <?php echo $totalRuta2->total ?? 0; ?>
                                        </td>

                                        <td class="text-center fw-bold text-success">
                                            <?php echo (($totalRuta1->total ?? 0) + ($totalRuta2->total ?? 0)); ?>
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                        <!-- BOTONES -->

                        <div class="row mt-4 g-3">

                            <div class="col-md-6 text-center">

                                <form action="reset.php" method="post">

                                    <button type="submit"
                                        class="btn btn-danger px-4">

                                        <i class="fa fa-power-off me-2"></i>
                                        Terminar día

                                    </button>

                                </form>

                            </div>

                            <div class="col-md-6 text-center">

                                <form action="salidaReporte.php" method="post">

                                    <button type="submit"
                                        class="btn btn-warning text-dark fw-bold px-4">

                                        <i class="fa fa-file-pdf me-2"></i>
                                        Generar reporte

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script src="../js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php include_once("../shared/modal-respuesta.php"); ?>
</body>

</html>