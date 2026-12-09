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
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Salida TRIGALES DE ORO</title>

    <link rel="icon" type="image/png" href="../logo 2016.png">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/bootstrap.css">

    <style>
        body {
            background: #0fc712;
        }

        h1 {
            background: yellow;
            border-radius: 25px;
        }

        table {
            background: white;
        }

        thead {
            background: #0097FF;
        }

        .ruta1 {
            background: #FFD500;
        }

        .ruta2 {
            background: #D55DFC;
        }

        a {
            color: black;
            font-size: 20px;
            text-decoration: none;
        }
    </style>

    <script>
        function deshabilitaRetroceso() {
            window.location.hash = "no-back-button";
            window.location.hash = "Again-No-back-button";

            window.onhashchange = function() {
                window.location.hash = "no-back-button";
            }
        }
    </script>
</head>

<body onload="deshabilitaRetroceso()">

    <div class="mt-5">
        <header>
            <h1 class="text-center">
                Salida de Pasteles Trigales de Oro®
            </h1>
        </header>
    </div>

    <br>

    <div class="container">

        <div class="opciones">
            <div class="row">

                <div class="col-md-4">
                    <a href="../Menu2.php">
                        <input class="btn btn-danger"
                               type="button"
                               value="Volver al Menú Principal">
                    </a>
                </div>

                <div class="col-md-4 text-center">
                    <a href="./salidaReporte.php">
                        <input class="btn btn-warning"
                               type="button"
                               value="GENERAR REPORTE">
                    </a>
                </div>

                <div class="col-md-4"></div>

            </div>
        </div>

        <br><br>

        <div class="table-responsive mt-3">

            <table class="table table-hover">

                <thead>
                    <tr>
                        <th class="text-center">Id Pastel</th>
                        <th class="text-center">Pastel</th>
                        <th class="text-center">Ruta 1</th>
                        <th class="text-center">Ruta 2</th>
                        <th class="text-center">Total de Pastel</th>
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
                            <td class="text-center">
                                <?php echo $datos->id_producto; ?>
                            </td>

                            <td>
                                <?php echo $datos->pastel; ?>
                            </td>

                            <td class="text-center ruta1">
                                <?php echo $ruta1Mostrar; ?>
                            </td>

                            <td class="text-center ruta2">
                                <?php echo $ruta2Mostrar; ?>
                            </td>

                            <td class="text-center">
                                <?php echo $total; ?>
                            </td>
                        </tr>

                    <?php } ?>

                    <tr>
                        <td></td>

                        <td class="text-end">
                            <strong>Total de pasteles por ruta</strong>
                        </td>

                        <td class="text-center">
                            <?php echo $totalRuta1->total ?? 0; ?>
                        </td>

                        <td class="text-center">
                            <?php echo $totalRuta2->total ?? 0; ?>
                        </td>

                        <td class="text-center">
                            <?php echo (($totalRuta1->total ?? 0) + ($totalRuta2->total ?? 0)); ?>
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        <div class="row">

            <div class="col-md-4"></div>

            <div class="col-md-4 text-center">
                <form action="reset.php" method="post">
                    <input class="btn btn-danger"
                           type="submit"
                           value="Terminar dia">
                </form>
            </div>

            <div class="col-md-4"></div>

        </div>

        <br><br>

        <div class="row mb-5">

            <div class="col-md-4"></div>

            <div class="col-md-4 text-center">
                <form action="salidaReporte.php" method="post">
                    <input class="btn btn-warning"
                           type="submit"
                           value="GENERAR REPORTE">
                </form>
            </div>

            <div class="col-md-4"></div>

        </div>

    </div>

</body>

</html>