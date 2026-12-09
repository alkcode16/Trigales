<?php

require_once("../Conexion/autorizacion.php");
require("../Conexion/base_de_datos.php");
include_once "encabezado.php";

if (!isset($_SESSION["cliente"])) {
    $_SESSION["cliente"] = [];
}

$array = $_SESSION["cliente"];

$clasif = array_column($array, 'clasif');

$ruta = "./elegir.php";

if (!empty($clasif)) {

    switch ($clasif[0]) {

        case "1":
            $ruta = "venderMa/vender.php";
            break;

        case "2":
            $ruta = "venderMe/vender.php";
            break;

        case "3":
            $ruta = "venderEv/vender.php";
            break;

        case "4":
            $ruta = "venderTemp/vender.php";
            break;

        case "5":
            $ruta = "venderMen/vender.php";
            break;
    }
}
?>

<style>
    .sku {
        background: #F45671;
    }
</style>

<script type="text/javascript">
    window.onload = function Salida() {
        setTimeout('ejecutar()', hora());
    }

    function hora() {
        horaActual = new Date();
        horaProgramada = new Date();

        horaProgramada.setHours(23);
        horaProgramada.setMinutes(55);
        horaProgramada.setSeconds(0);

        return horaProgramada.getTime() - horaActual.getTime();
    }

    function ejecutar() {

        if (hora() <= 0) {
            window.location = "../Salida/salidaReporte.php";
        }

    }
</script>

<div class="col-xs-12">

    <h1>Elegir Cliente "Trigales de Oro"</h1>

    <?php
    if (isset($_GET["status"])) {

        if ($_GET["status"] == "1") {
    ?>
            <div class="alert alert-danger">
                <strong>Cliente No Encontrado</strong>
            </div>
        <?php
        } elseif ($_GET["status"] == "2") {
        ?>
            <div class="alert alert-success">
                <strong>Cliente Encontrado</strong>
            </div>
    <?php
        }
    }
    ?>

    <div class="row mt-5">

        <form method="post" action="buscarCliente.php">

            <div class="col-md-12 mb-3">
                <label for="codigo">
                    Ingrese el Nombre del Cliente:
                </label>
            </div>

            <div class="col-md-12 mb-3">
                <input
                    autocomplete="on"
                    autofocus
                    class="form-control"
                    name="nombre"
                    type="text"
                    id="codigo"
                    placeholder="Escribe el Nombre"
                    style="text-transform:uppercase;"
                    onkeyup="javascript:this.value=this.value.toUpperCase();"
                    required>
            </div>

            <div class="col-md-12 mb-5">
                <input
                    class="btn btn-primary"
                    type="submit"
                    value="Buscar Cliente">
            </div>

        </form>

    </div>

    <div class="table-responsive mb-3">

        <table class="table table-bordered">

            <thead class="bg-warning text-center">

                <tr>
                    <th>ID</th>
                    <th>NOMBRE</th>
                    <th>RFC</th>
                    <th>DIRECCIÓN</th>
                    <th>OBSERVACIONES</th>
                    <th>CLASIFICACION</th>
                    <th>RUTA</th>
                    <th>TIPO DE PAGO</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($_SESSION["cliente"] as $cliente) { ?>

                    <tr>

                        <td><?php echo $cliente->id_nombre; ?></td>

                        <td><?php echo $cliente->nombre; ?></td>

                        <td><?php echo $cliente->rfc; ?></td>

                        <td><?php echo $cliente->dir; ?></td>

                        <td><?php echo $cliente->obs; ?></td>

                        <td><?php echo $cliente->clasif; ?></td>

                        <td><?php echo $cliente->ruta; ?></td>

                        <td><?php echo $cliente->tipo_pago; ?></td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <div class="row">

        <div class="col-md-12 text-center">
            <form action="<?php echo $ruta; ?>" method="POST">

                <input
                    class="btn btn-success"
                    type="submit"
                    value="Aceptar">

            </form>

        </div>

    </div>

    <div class="row mt-5">

        <div class="col-md-12 text-center">

            <a class="btn btn-danger" onclick="myFunctionClientes()">
                Volver al Menú Principal
            </a>

        </div>

    </div>

</div>

<script src="../js/busquedaClientes.js"></script>

<br><br>

<?php include_once "pie.php"; ?>