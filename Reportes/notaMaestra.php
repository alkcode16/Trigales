<?php
    require("../fpdf/fpdf.php");
    require("../Conexion/base_de_datos.php");

    // 2. Detectar si se pide una nota específica (?id=X) o la última venta registrada
    $idVenta = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    $sqlBase = "
        SELECT
            v.total,
            v.piezasVen,
            v.fecha,
            v.id,
            v.nombre,
            v.pago,
            v.rfc,
            v.direccion,
            v.obs,
            GROUP_CONCAT(
                CONCAT(
                    COALESCE(p.id_producto, ''),
                    '|#|',
                    COALESCE(pv.descripcion, p.pastel, ''),
                    '|#|',
                    COALESCE(pv.cantidad, 0),
                    '|#|',
                    COALESCE(pv.precio, 0),
                    '|#|',
                    COALESCE(pv.subtotal, 0)
                )
                SEPARATOR '|@@|'
            ) AS pasteles
        FROM ventas v
        INNER JOIN productos_vendidos pv
            ON pv.id_venta = v.id
        INNER JOIN pasteles p
            ON p.id_producto = pv.id_producto
    ";

    $groupBy = "
        GROUP BY
            v.id,
            v.total,
            v.piezasVen,
            v.fecha,
            v.nombre,
            v.pago,
            v.rfc,
            v.direccion,
            v.obs
    ";

    if ($idVenta > 0) {
        // Consulta preparada segura para reimprimir una venta específica por ID
        $sql = $sqlBase . " WHERE v.id = :id " . $groupBy . " LIMIT 1";
        $sentencia = $base_de_datos->prepare($sql);
        $sentencia->execute([':id' => $idVenta]);
    } else {
        // Consulta para imprimir automáticamente la última venta registrada
        $sql = $sqlBase . $groupBy . " ORDER BY v.id DESC LIMIT 1";
        $sentencia = $base_de_datos->query($sql);
    }

    $ventas = $sentencia->fetchAll(PDO::FETCH_OBJ);

    if (empty($ventas)) {
        die("No se encontró información para generar la nota solicitada.");
    }

    // 3. Configuración inicial del PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->SetAutoPageBreak(true, 2);
    $pdf->SetTextColor(255, 0, 0);

    // Función auxiliar interna para dibujar tanto el ORIGINAL como la COPIA sin duplicar código
    function dibujarSeccionNota($pdf, $venta, $ceros, $listaPasteles, $ventaTot, $totalFinal, $centavos, $dias, $tipoEtiqueta) {
        $fechaNota   = str_replace('-', '/', date('j-m-Y', strtotime("1 days", strtotime($venta->fecha))));
        $fechaPagare = str_replace('-', '/', date('j-m-Y', strtotime($dias, strtotime($venta->fecha))));

        // Folio en rojo (ajuste de coordenada Y si es COPIA según tu plantilla original)
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->SetTextColor(255, 0, 0);
        if ($tipoEtiqueta === "ORIGINAL") {
            $pdf->SetXY(182, 14);
        } else {
            $pdf->SetXY(180, 405);
        }
        $pdf->Cell(70, 6, utf8_decode($ceros), 0, 0, 'L');

        // Cabecera de datos del cliente
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetXY(175, 26);
        $pdf->Cell(70, 6, utf8_decode($venta->pago), 0, 0, 'L');
        $pdf->SetXY(35, 31);
        $pdf->Cell(70, 6, utf8_decode($venta->nombre), 0, 0, 'L');
        $pdf->SetXY(35, 36.5);
        $pdf->Cell(70, 6, utf8_decode($venta->direccion), 0, 0, 'L');
        $pdf->SetXY(35, 42);
        $pdf->Cell(70, 6, utf8_decode($venta->rfc), 0, 0, 'L');
        $pdf->SetXY(75, 42);
        $pdf->Cell(85, 6, utf8_decode($venta->obs), 0, 0, 'L');
        $pdf->SetXY(174, 36.5);
        $pdf->Cell(70, 6, utf8_decode($fechaNota), 0, 0, 'L');

        // Cuerpo de la nota (listado de productos)
        $pdf->SetFont('Arial', '', 10);
        $pdf->SetXY(10, 56);
        foreach ($listaPasteles as $pastelStr) {
            $datos       = explode('|#|', $pastelStr);
            $descripcion = $datos[1] ?? '';
            $cantidad    = $datos[2] ?? '0';
            $precio      = number_format((float)($datos[3] ?? 0), 2, '.', '');
            $subtotal    = number_format((float)($datos[4] ?? 0), 2, '.', '');

            $pdf->Cell(20, 6, utf8_decode($cantidad), 0, 0, 'C');
            $pdf->Cell(10, 6, "", 0, 0, 'C');
            $pdf->Cell(85, 6, utf8_decode($descripcion), 0, 0, 'L');
            $pdf->Cell(40, 6, utf8_decode("$" . $precio), 0, 0, 'R');
            $pdf->Cell(40, 6, utf8_decode("$" . $subtotal), 0, 0, 'C');
            $pdf->Ln(4);
        }

        // Totales e importe con letra
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetXY(20, 194);
        $pdf->Cell(70, 6, utf8_decode($venta->piezasVen), 0, 0, 'L');
        $pdf->SetXY(178, 194);
        $pdf->Cell(70, 6, utf8_decode($ventaTot), 0, 0, 'L');
        $pdf->SetXY(45, 205);
        $pdf->Cell(70, 6, utf8_decode("*" . $totalFinal . "  PESOS " . $centavos . "/100 M. N.*"), 0, 0, 'L');

        // Etiqueta ORIGINAL o COPIA
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetXY(145, 215);
        $pdf->SetTextColor(255, 0, 0);
        $pdf->Cell(70, 6, utf8_decode($tipoEtiqueta), 0, 0, 'L');
        $pdf->SetTextColor(0, 0, 0);
        $pdf->SetFont('Arial', 'B', 10);

        // Datos del pagaré
        $pdf->SetXY(165, 241);
        $pdf->Cell(70, 6, utf8_decode($ventaTot), 0, 0, 'L');
        $pdf->SetXY(20, 249);
        $pdf->Cell(70, 6, utf8_decode("*" . $totalFinal . "  PESOS " . $centavos . "/100 M. N.*"), 0, 0, 'L');
        $pdf->SetXY(15, 254);
        $pdf->Cell(70, 6, utf8_decode($fechaPagare), 0, 0, 'L');
        $pdf->SetXY(170, 252);
        $pdf->Cell(70, 6, utf8_decode("6"), 0, 0, 'L');
        $pdf->SetXY(165, 266);
        $pdf->Cell(70, 6, utf8_decode($fechaNota), 0, 0, 'L');

        // Pie de nota (nombre y dirección)
        $pdf->SetFont('Arial', 'I', 9);
        $pdf->SetXY(30, 276);
        $pdf->Cell(70, 6, utf8_decode($venta->nombre), 0, 0, 'L');
        $pdf->SetXY(30, 280);
        $pdf->Cell(70, 6, utf8_decode($venta->direccion), 0, 0, 'L');
    }

    // 4. Procesamiento de la venta y generación de ambas secciones
    foreach ($ventas as $venta) {
        $ceros = str_pad($venta->id, 4, "0", STR_PAD_LEFT);
        $dias  = ($venta->pago == "CONTADO") ? "1 days" : "8 days";

        $ventaTot    = number_format((float)$venta->total, 2, '.', '');
        $partesTotal = explode('.', $ventaTot);
        $entero      = (int)$partesTotal[0];
        $centavos    = $partesTotal[1];

        $GLOBALS['entero'] = $entero;
        include("conversor.php");
        convertir($entero); // Define $totalFinal

        $listaPasteles = !empty($venta->pasteles) ? explode('|@@|', $venta->pasteles) : [];

        // Dibujar ORIGINAL y COPIA usando la misma función maestra
        dibujarSeccionNota($pdf, $venta, $ceros, $listaPasteles, $ventaTot, $totalFinal, $centavos, $dias, "ORIGINAL");
        dibujarSeccionNota($pdf, $venta, $ceros, $listaPasteles, $ventaTot, $totalFinal, $centavos, $dias, "COPIA");
    }

    // 5. Descarga del archivo PDF
    $nombreArchivo = "NOTA_" . $ceros . "_" . date("Ymd_His") . ".pdf";
    $pdf->Output($nombreArchivo, "D");
?>