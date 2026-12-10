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
			P.id_producto,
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

<div class="mt-5">

    <h1>Ventas Trigales de Oro®</h1>

    <div class="table-responsive mt-3 mb-3">

        <table class="table table-bordered">

            <thead>

                <tr>
                    <th class="bg-success text-center text-white">
                        No. Venta
                    </th>

                    <th class="bg-success text-center text-white">
                        Fecha
                    </th>

                    <th class="bg-success text-center text-white">
                        Cliente
                    </th>

                    <th class="bg-success text-center text-white">
                        Pago
                    </th>

                    <th class="bg-success text-center text-white">
                        Productos vendidos
                    </th>

                    <th class="bg-success text-center text-white">
                        Total
                    </th>

                    <th class="bg-success text-center text-white">
                        Ver nota
                    </th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($ventas as $venta) { ?>

                    <tr>

                        <td class="text-center">
                            <?php echo $venta->id; ?>
                        </td>

                        <td class="text-center">
                            <?php echo $venta->fecha; ?>
                        </td>

                        <td class="text-center">
                            <?php echo $venta->nombre; ?>
                        </td>

                        <td class="text-center">
                            <?php echo $venta->pago; ?>
                        </td>

                        <td>

                            <table class="table table-bordered">

                                <thead>

                                    <tr>
                                        <th class="bg-warning text-center">
                                            Código
                                        </th>

                                        <th class="bg-warning text-center">
                                            Cantidad
                                        </th>

                                        <th class="bg-warning text-center">
                                            Descripción
                                        </th>

                                        <th class="bg-warning text-center">
                                            Precio
                                        </th>

                                        <th class="bg-warning text-center">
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
                                                <?php echo $producto[1]; ?>
                                            </td>

                                            <td class="text-center">
                                                <?php echo number_format((float)$producto[3], 2); ?>
                                            </td>

                                            <td class="text-center">
                                                <?php echo number_format((float)$producto[4], 2); ?>
                                            </td>

                                        </tr>

                                    <?php } ?>

                                </tbody>

                            </table>

                        </td>

                        <td class="text-center">
                            $ <?php echo number_format($venta->total, 2); ?>
                        </td>

                        <td class="text-center">
                            <a class="btn btn-warning" href="<?php echo "../Reportes/notaMaestra.php?id=" . $venta->id ?>">
                                <i class="fa fa-trash"></i>
                            </a>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

    <div class="text-center mt-3 mb-3">

        <a class="btn btn-primary" href="../Menu2.php">
            Volver al Menú Principal
        </a>

    </div>

</div>

<?php include_once "pie.php"; ?>