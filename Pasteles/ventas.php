<?php

require_once("../Conexion/autorizacion.php");
require_once("../Conexion/base_de_datos.php");

include_once "encabezado.php";

$sql = "
    SELECT
        v.total,
        v.fecha,
        v.id,
        v.nombre,
        v.pago,
        v.rfc,
        v.direccion,
        GROUP_CONCAT(
            p.id_producto,
            '|#|',
            IFNULL(pv.descripcion, ''),
            '|#|',
            pv.cantidad,
            '|#|',
            pv.precio,
            '|#|',
            pv.subtotal
            SEPARATOR '|@@|'
        ) AS pasteles
    FROM ventas v
    INNER JOIN productos_vendidos pv
        ON pv.id_venta = v.id
    INNER JOIN pasteles p
        ON p.id_producto = pv.id_producto
    GROUP BY v.id
    ORDER BY v.id DESC
    LIMIT 20
";

$sentencia = $conexion->query($sql);
$ventas = $sentencia->fetchAll(PDO::FETCH_OBJ);

?>

<style>

body{
    background-color:#121417;
    color:#e9ecef;
}

.card-dark-custom{
    background-color:#1b1e22;
    border:1px solid #2c3136;
}

.table-dark-custom{
    --bs-table-bg:#1b1e22;
    --bs-table-striped-bg:#22262b;
    --bs-table-hover-bg:rgba(255,193,7,.08);
    --bs-table-border-color:#2c3136;
}

.table-dark-custom thead th{
    background-color:#0d0f12 !important;
    color:#ffc107 !important;
    border-bottom:2px solid #2c3136;
    text-transform:uppercase;
    font-size:.85rem;
    letter-spacing:.03em;
}

.subtabla thead th{
    background-color:#22262b !important;
    color:#ffc107 !important;
    text-transform:none;
}

.table tbody td{
    vertical-align:middle;
}

</style>

<script>

window.onload = function Salida() {
    setTimeout(ejecutar, hora());
}

function hora() {

    var horaActual = new Date();
    var horaProgramada = new Date();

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

<div class="container-fluid px-3 px-md-4 pb-5">

    <div class="row justify-content-center">

        <div class="col-12">

            <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">

                <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

                    <h4 class="mb-0 text-light fw-bold">
                        Ventas Trigales de Oro
                        <span class="text-warning fs-6 fw-normal ms-2">
                            | Últimas <?php echo count($ventas); ?> ventas
                        </span>
                    </h4>

                </div>

                <div class="card-body p-3 p-md-4">

                    <div class="table-responsive">

                        <table class="table table-bordered table-striped table-hover table-dark-custom align-middle mb-0">

                            <thead>

                                <tr>

                                    <th>No. Venta</th>
                                    <th>Fecha</th>
                                    <th>Cliente</th>
                                    <th>Pago</th>
                                    <th>Productos vendidos</th>
                                    <th>Total</th>
                                    <th>Ver nota</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($ventas as $venta) { ?>

                                <tr>

                                    <td class="text-center fw-bold text-warning">
                                        <?php echo $venta->id; ?>
                                    </td>

                                    <td class="text-white fw-semibold text-center">
                                        <?php echo $venta->fecha; ?>
                                    </td>

                                    <td class="text-white fw-semibold">
                                        <?php echo htmlspecialchars($venta->nombre); ?>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge bg-info">
                                            <?php echo htmlspecialchars($venta->pago); ?>
                                        </span>
                                    </td>

                                    <td>

                                        <table class="table table-bordered table-sm subtabla mb-0">

                                            <thead>

                                                <tr>

                                                    <th class="text-center">
                                                        Código
                                                    </th>

                                                    <th class="text-center">
                                                        Cantidad
                                                    </th>

                                                    <th class="text-white fw-semibold text-center">
                                                        Descripción
                                                    </th>

                                                    <th class="text-center">
                                                        Precio
                                                    </th>

                                                    <th class="text-center">
                                                        Subtotal
                                                    </th>

                                                </tr>

                                            </thead>

                                            <tbody>

                                            <?php

                                            foreach (explode('|@@|', $venta->pasteles) as $productosConcatenados) {

                                                $producto = explode('|#|', $productosConcatenados);

                                                if (count($producto) < 5) {
                                                    continue;
                                                }

                                            ?>

                                                <tr>

                                                    <td class="text-center">
                                                        <?php echo $producto[0]; ?>
                                                    </td>

                                                    <td class="text-center">
                                                        <?php echo $producto[2]; ?>
                                                    </td>

                                                    <td>
                                                        <?php echo htmlspecialchars($producto[1]); ?>
                                                    </td>

                                                    <td class="text-center">
                                                        $
                                                        <?php echo number_format((float)$producto[3], 2); ?>
                                                    </td>

                                                    <td class="text-center">
                                                        $
                                                        <?php echo number_format((float)$producto[4], 2); ?>
                                                    </td>

                                                </tr>

                                            <?php } ?>

                                            </tbody>

                                        </table>

                                    </td>

                                    <td class="text-center">

                                        <span class="fw-bold text-success fs-5">
                                            $<?php echo number_format($venta->total, 2); ?>
                                        </span>

                                    </td>

                                    <td class="text-center">

                                        <a
                                            class="btn btn-warning btn-sm text-dark fw-bold"
                                            target="_blank"
                                            href="<?php echo '../Reportes/notaMaestra.php?id=' . $venta->id; ?>"
                                            title="Ver nota">

                                            <i class="fa fa-file-invoice"></i>

                                        </a>

                                    </td>

                                </tr>

                                <?php } ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php include_once "pie.php"; ?>