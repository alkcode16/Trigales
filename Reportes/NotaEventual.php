<?php
  require("../fpdf/fpdf.php");
  session_start();

  if (empty($_SESSION['user'])) {
      echo '<br><br><center>Usted no tiene autorización</center>';
      echo '<br><br><center>Inicie sesión de forma correcta</center>';
      echo '<br><br><center><a href="../index.php">Iniciar sesión</a></center>';
      die();
  }

  require("../Conexion/base_de_datos.php");

  $sql = "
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
      ORDER BY v.id DESC
      LIMIT 1
  ";

  $sentencia = $base_de_datos->query($sql);
  $ventas = $sentencia->fetchAll(PDO::FETCH_OBJ);

  if (empty($ventas)) {
      die("No se encontraron ventas registradas.");
  }

  // INICIO DEL PDF
  $pdf = new FPDF();
  $pdf->AddPage();
  $pdf->SetFont('Arial', 'B', 11);
  $pdf->SetAutoPageBreak(true, 2);
  $pdf->SetTextColor(255, 0, 0);

  foreach ($ventas as $venta) {
      // Formato de folio con ceros a la izquierda
      $ceros = str_pad($venta->id, 4, "0", STR_PAD_LEFT);

      $dias = ($venta->pago == "CONTADO") ? "1 days" : "8 days";

      // Formateo del total y separación de centavos para el pagaré
      $ventaTot = number_format((float)$venta->total, 2, '.', '');
      $partesTotal = explode('.', $ventaTot);
      $entero   = (int)$partesTotal[0];
      $centavos = $partesTotal[1]; // Ej. "00" o "50"

      $GLOBALS['entero'] = $entero;
      include("conversor.php");
      convertir($entero); // Genera la variable $totalFinal

      // Descomponemos los productos de la venta actual
      $listaPasteles = !empty($venta->pasteles) ? explode('|@@|', $venta->pasteles) : [];

      ////////////////////////////////////////////////// HOJA 1: ORIGINAL ///////////////////////////////////////////////////
      $pdf->SetXY(182, 14);
      $pdf->Cell(70, 6, utf8_decode($ceros), 0, 0, 'L');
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
      $pdf->SetXY(70, 42);
      $pdf->Cell(90, 6, utf8_decode($venta->obs), 0, 0, 'L');
      $pdf->SetXY(174, 36.5);
      $pdf->Cell(70, 6, utf8_decode(str_replace('-', '/', date('j-m-Y', strtotime("1 days", strtotime($venta->fecha))))), 0, 0, 'L');

      // CUERPO DE LA NOTA (ORIGINAL)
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

      // TOTALES Y PAGARÉ (ORIGINAL)
      $pdf->SetFont('Arial', 'B', 10);
      $pdf->SetXY(20, 194);
      $pdf->Cell(70, 6, utf8_decode($venta->piezasVen), 0, 0, 'L');
      $pdf->SetXY(178, 194);
      $pdf->Cell(70, 6, utf8_decode($ventaTot), 0, 0, 'L');

      $pdf->SetXY(45, 205);
      $pdf->Cell(70, 6, utf8_decode("*" . $totalFinal . "  PESOS " . $centavos . "/100 M. N.*"), 0, 0, 'L');

      $pdf->SetFont('Arial', 'B', 12);
      $pdf->SetXY(145, 215);
      $pdf->SetTextColor(255, 0, 0);
      $pdf->Cell(70, 6, utf8_decode("ORIGINAL"), 0, 0, 'L');
      $pdf->SetTextColor(0, 0, 0);
      $pdf->SetFont('Arial', 'B', 10);

      $pdf->SetXY(165, 241);
      $pdf->Cell(70, 6, utf8_decode($ventaTot), 0, 0, 'L');
      $pdf->SetXY(20, 249);
      $pdf->Cell(70, 6, utf8_decode("*" . $totalFinal . "  PESOS " . $centavos . "/100 M. N.*"), 0, 0, 'L');
      $pdf->SetXY(15, 254);
      $pdf->Cell(70, 6, utf8_decode(str_replace('-', '/', date('j-m-Y', strtotime($dias, strtotime($venta->fecha))))), 0, 0, 'L');
      $pdf->SetXY(170, 252);
      $pdf->Cell(70, 6, utf8_decode("6"), 0, 0, 'L');
      $pdf->SetXY(165, 266);
      $pdf->Cell(70, 6, utf8_decode(str_replace('-', '/', date('j-m-Y', strtotime('1 days', strtotime($venta->fecha))))), 0, 0, 'L');

      $pdf->SetFont('Arial', 'I', 9);
      $pdf->SetXY(30, 276);
      $pdf->Cell(70, 6, utf8_decode($venta->nombre), 0, 0, 'L');
      $pdf->SetXY(30, 280);
      $pdf->Cell(70, 6, utf8_decode($venta->direccion), 0, 0, 'L');

      ////////////////////////////////////////////////// HOJA 2: COPIA ///////////////////////////////////////////////////
      $pdf->SetFont('Arial', 'B', 11);
      $pdf->SetTextColor(255, 0, 0);
      $pdf->SetXY(180, 405);
      $pdf->Cell(70, 6, utf8_decode($ceros), 0, 0, 'L');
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
      $pdf->SetXY(70, 42);
      $pdf->Cell(70, 6, utf8_decode($venta->obs), 0, 0, 'L');
      $pdf->SetXY(174, 36.5);
      $pdf->Cell(70, 6, utf8_decode(str_replace('-', '/', date('j-m-Y', strtotime("1 days", strtotime($venta->fecha))))), 0, 0, 'L');

      // CUERPO DE LA NOTA (COPIA)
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

      $pdf->SetFont('Arial', 'B', 10);
      $pdf->SetXY(20, 194);
      $pdf->Cell(70, 6, utf8_decode($venta->piezasVen), 0, 0, 'L');
      $pdf->SetXY(178, 194);
      $pdf->Cell(70, 6, utf8_decode($ventaTot), 0, 0, 'L');
      $pdf->SetXY(45, 205);
      $pdf->Cell(70, 6, utf8_decode("*" . $totalFinal . "  PESOS " . $centavos . "/100 M. N.*"), 0, 0, 'L');

      $pdf->SetFont('Arial', 'B', 12);
      $pdf->SetXY(145, 215);
      $pdf->SetTextColor(255, 0, 0);
      $pdf->Cell(70, 6, utf8_decode("COPIA"), 0, 0, 'L');
      $pdf->SetTextColor(0, 0, 0);
      $pdf->SetFont('Arial', 'B', 10);

      $pdf->SetXY(165, 241);
      $pdf->Cell(70, 6, utf8_decode($ventaTot), 0, 0, 'L');
      $pdf->SetXY(20, 249);
      $pdf->Cell(70, 6, utf8_decode("*" . $totalFinal . "  PESOS " . $centavos . "/100 M. N.*"), 0, 0, 'L');
      $pdf->SetXY(15, 254);
      $pdf->Cell(70, 6, utf8_decode(str_replace('-', '/', date('j-m-Y', strtotime($dias, strtotime($venta->fecha))))), 0, 0, 'L');
      $pdf->SetXY(170, 252);
      $pdf->Cell(70, 6, utf8_decode("6"), 0, 0, 'L');
      $pdf->SetXY(165, 266);
      $pdf->Cell(70, 6, utf8_decode(str_replace('-', '/', date('j-m-Y', strtotime('1 days', strtotime($venta->fecha))))), 0, 0, 'L');

      $pdf->SetFont('Arial', 'I', 9);
      $pdf->SetXY(30, 276);
      $pdf->Cell(70, 6, utf8_decode($venta->nombre), 0, 0, 'L');
      $pdf->SetXY(30, 280);
      $pdf->Cell(70, 6, utf8_decode($venta->direccion), 0, 0, 'L');
  }

  $nombreArchivo = "NOTA_" . $ceros . "_" . date("Ymd_His") . ".pdf";
  $pdf->Output($nombreArchivo, "D");
#require("../fpdf/fpdf.php");
#session_start();
#error_reporting(0);
#   require_once("../Conexion/conexion.php");
#   if($_SESSION['user']==null || $_SESSION['user']==''){
#     echo '<br>';
#     echo '<br>';
#     echo '<center> Usted no tiene autorización </center>';
#     echo '<br>';
#     echo '<br>';
#     echo '<center> Inicie sesión de forma correcta </center>';
#     echo '<br>';
#     echo '<br>';
#     echo '<center><a href="../index.php">Iniciar sesión</a></center>';
#     die();
#     //require_once("../Conexion/autorizacion.php");
#   }
#
#
#if(!isset($_SESSION["carrito"])) $_SESSION["carrito"] = [];
#
#require("../Conexion/base_de_datos.php");
#$sentencia = $base_de_datos->query("SELECT ventas.total, ventas.piezasVen, ventas.fecha, ventas.id,ventas.nombre,ventas.pago,ventas.rfc,ventas.direccion,ventas.obs, GROUP_CONCAT(productos_vendidos.cantidad, '..', pasteles.pastel, '..', productos_vendidos.precio, '..', productos_vendidos.subtotal SEPARATOR '__') AS pasteles FROM ventas INNER JOIN productos_vendidos ON productos_vendidos.id_venta = ventas.id INNER JOIN pasteles ON pasteles.id_producto = productos_vendidos.id_producto GROUP BY ventas.id ORDER BY ventas.id DESC LIMIT 1");
#$ventas = $sentencia->fetchAll(PDO::FETCH_OBJ);
#
#//INICIO DE LA HOJA 1
#
#$pdf=new FPDF();
#$pdf->AddPage();
#$pdf->SetFont('Arial','B',11);
#$pdf->SetAutoPageBreak(true,2);
#$pdf->SetTextColor(255,0,0);
#//$pdf->Image('../0001.jpg','0','0','210','297','JPG');
#foreach ($ventas as $venta) {
#
#if($venta->id<10){
#	$ceros="000";
#}else if($venta->id<100){
#	$ceros="00";
#}else if($venta->id<1000){
#	$ceros="0";
#}else{
#	$ceros="";
#}
#
#  if ($venta->pago=="CONTADO") {
#      $dias="1 days";
#  }else {
#      $dias="8 days";
#  }
#  setlocale(LC_ALL,"es_ES");
#  $dia = array("domingo","lunes","martes","mi&eacute;rcoles","jueves","viernes","s&aacute;bado");
#  //echo "Buenos d&iacute;as, hoy es ".$dia[strtotime("1 days",date("w"))];
#
#  $caracter="$venta->total";
#  $tam = strlen($caracter);
#  if (substr($caracter, -2)==".5"){
#
#    $cadena="5";
#    $ventaTotal=$venta->total."0";
#  }else {
#    $cadena="0";
#    $ventaTotal=$venta->total.".00";
#  }
#
#
#//////////////////////////////////////////////////CABECERA DE LA NOTA///////////////////////////////////////////////////
#  $pdf->SetXY(182,14);
#  $pdf->Cell(70,6,utf8_decode($ceros."".$venta->id),0,0,'L');
#  $pdf->SetFont('Arial','B',10);
#  $pdf->SetTextColor(0,0,0);
#  $pdf->SetXY(175,26);
#  $pdf->Cell(70,6,utf8_decode($venta->pago),0,0,'L');
#  $pdf->SetXY(35,31);
#  $pdf->Cell(70,6,utf8_decode($venta->nombre),0,0,'L');
#  $pdf->SetXY(35,36.5);
#  $pdf->Cell(70,6,utf8_decode($venta->direccion),0,0,'L');
#  $pdf->SetXY(35,42);
#  $pdf->Cell(70,6,utf8_decode($venta->rfc),0,0,'L');
#  $pdf->SetXY(70,42);
#  $pdf->Cell(90,6,utf8_decode($venta->obs),0,0,'L');
#  $pdf->SetXY(174,36.5);
#  $pdf->Cell(70,6,utf8_decode(str_replace('-','/',date('j-m-Y',strtotime("1 days",strtotime($venta->fecha))))),0,0,'L');
#////////////////////////////////////////777//CUERPO DE LA NOTA(CONTENIDO-VENTA)//////////////////////////////////////////////////////
#$pdf->SetFont('Arial','',10);
#$pdf->SetXY(10,56);
#foreach($_SESSION["carrito"] as $indice => $producto){
#
#      $pdf->Cell(20,6,utf8_decode($producto->cantidad),0,"Cell",'C');
#      $pdf->Cell(10,6,"",0,"Cell",'C');
#      $pdf->Cell(85,6,utf8_decode($producto->pastel),0,"Cell",'L');
#      //precio parcial
#      $caracter="$producto->p_eventual";
#      if (substr($producto->p_eventual, -3)==".00") {
#
#      }else {
#
#          if (substr($caracter, -2)==".5"){
#            $producto->p_eventual=$producto->p_eventual."0";
#          }else {
#            $producto->p_eventual=$producto->p_eventual.".00";
#          }
#      }
#      $pdf->Cell(40,6,utf8_decode("$".$producto->p_eventual),0,"Cell",'R');
#      //totales
#      $caracter2="$producto->total";
#      if (substr($producto->total, -3)==".00") {
#
#      }else {
#          if (substr($caracter2, -2)==".5"){
#            $producto->total=$producto->total."0";
#          }else {
#            $producto->total=$producto->total.".00";
#          }
#      }
#      $pdf->Cell(40,6,utf8_decode("$".$producto->total),0,"Cell",'C');
#      $pdf->Ln(4);
#
#}
#
#////////////////////////////////////////////////////////////////////DATOS///////////////////////////////////
#$pdf->SetFont('Arial','B',10);
#  $pdf->SetXY(20,194);
#  $pdf->Cell(70,6,utf8_decode($venta->piezasVen),0,0,'L');
#  $pdf->SetXY(178,194);
#  $ventaTot="$venta->total";
#    if (substr($ventaTot, -2)==".5"){
#      $ventaTot=$ventaTot."0";
#    }else {
#      $ventaTot=$ventaTot.".00";
#    }
#  $pdf->Cell(70,6,utf8_decode($ventaTot),0,0,'L');
#  $entero=substr($ventaTot,0, -3);
#  include("conversor.php");
#  convertir($entero);
#
#  $pdf->SetXY(45,205);
#  $pdf->Cell(70,6,utf8_decode("*".$totalFinal."  PESOS ".$cadena."0/100 M. N.*"),0,0,'L');
#  ////////////////////////////////////////////////////////ORIGINAL//////////////////////
#  $pdf->SetFont('Arial','B',12);
#  $pdf->SetXY(145,215);
#  $pdf->SetTextColor(255,0,0);
#  $pdf->Cell(70,6,utf8_decode("ORIGINAL"),0,0,'L');
#  $pdf->SetTextColor(0,0,0);
#  $pdf->SetFont('Arial','B',10);
#  /////////////////////////////////////////////////////////DATOS DEL PAGARE//////////////////////////////////////////////////////7
#  $pdf->SetXY(165,241);
#  $pdf->Cell(70,6,utf8_decode($ventaTot),0,0,'L');
#  $pdf->SetXY(20,249);
#  $pdf->Cell(70,6,utf8_decode("*".$totalFinal."  PESOS ".$cadena."0/100 M. N.*"),0,0,'L');
#
#  $pdf->SetXY(15,254);
#  $pdf->Cell(70,6,utf8_decode(str_replace('-','/',date('j-m-Y',strtotime($dias,strtotime($venta->fecha))))),0,0,'L');
#  //6%
#  $pdf->SetXY(170,252);
#  $pdf->Cell(70,6,utf8_decode("6"),0,0,'L');
#  $pdf->SetXY(165,266);
#  $pdf->Cell(70,6,utf8_decode(str_replace('-','/',date('j-m-Y',strtotime('1 days',strtotime($venta->fecha))))),0,0,'L');
#  //ULTIMA PARTE DE LA NOTA (NOMBRE Y RFC)
#  $pdf->SetFont('Arial','I',9);
#  $pdf->SetXY(30,276);
#  $pdf->Cell(70,6,utf8_decode($venta->nombre),0,0,'L');
#  $pdf->SetXY(30,280);
#  $pdf->Cell(70,6,utf8_decode($venta->direccion),0,0,'L');
#
#
#////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
#/////////////////////////////////////////////////////////////////HOJA COPIA//////////////////////////////////////////////////////////////
#////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
#$pdf->SetFont('Arial','B',11);
#$pdf->SetTextColor(255,0,0);
#$pdf->SetXY(180,405);
#$pdf->Cell(70,6,utf8_decode($ceros."".$venta->id),0,0,'L');
#$pdf->SetFont('Arial','B',10);
#$pdf->SetTextColor(0,0,0);
#$pdf->SetXY(175,26);
#$pdf->Cell(70,6,utf8_decode($venta->pago),0,0,'L');
#$pdf->SetXY(35,31);
#$pdf->Cell(70,6,utf8_decode($venta->nombre),0,0,'L');
#$pdf->SetXY(35,36.5);
#$pdf->Cell(70,6,utf8_decode($venta->direccion),0,0,'L');
#$pdf->SetXY(35,42);
#$pdf->Cell(70,6,utf8_decode($venta->rfc),0,0,'L');
#$pdf->SetXY(70,42);
#$pdf->Cell(70,6,utf8_decode($venta->obs),0,0,'L');
#$pdf->SetXY(174,36.5);
#$pdf->Cell(70,6,utf8_decode(str_replace('-','/',date('j-m-Y',strtotime("1 days",strtotime($venta->fecha))))),0,0,'L');
#
#//CONTENIDO 2
#$pdf->SetFont('Arial','',10);
#$pdf->SetXY(10,56);
#foreach($_SESSION["carrito"] as $indice => $producto){
#
#      $pdf->Cell(20,6,utf8_decode($producto->cantidad),0,"Cell",'C');
#      $pdf->Cell(10,6,"",0,"Cell",'C');
#      $pdf->Cell(85,6,utf8_decode($producto->pastel),0,"Cell",'L');
#      //precio parcial
#      /*
#      $caracter="$producto->p_eventual";
#      if (substr($caracter, -2)==".5"){
#        $producto->p_eventual=$producto->p_eventual."0";
#      }else {
#        $producto->p_eventual=$producto->p_eventual.".00";
#      }*/
#      $pdf->Cell(40,6,utf8_decode("$".$producto->p_eventual),0,"Cell",'R');
#      //totales
#      /*
#      $caracter2="$producto->total";
#      if (substr($caracter2, -2)==".5"){
#        $producto->total=$producto->total."0";
#      }else {
#        $producto->total=$producto->total.".00";
#      }*/
#      $pdf->Cell(40,6,utf8_decode("$".$producto->total),0,"Cell",'C');
#      $pdf->Ln(4);
#
#}
#$pdf->SetFont('Arial','B',10);
#$pdf->SetXY(20,194);
#$pdf->Cell(70,6,utf8_decode($venta->piezasVen),0,0,'L');
#$pdf->SetXY(178,194);
#$pdf->Cell(70,6,utf8_decode($ventaTot),0,0,'L');
#$pdf->SetXY(45,205);
#$pdf->Cell(70,6,utf8_decode("*".$totalFinal."  PESOS ".$cadena."0/100 M. N.*"),0,0,'L');
#////////////////////////////////////////////////////////7COPIA////////////////////////////////////////////////////////
#$pdf->SetFont('Arial','B',12);
#$pdf->SetXY(145,215);
#$pdf->SetTextColor(255,0,0);
#$pdf->Cell(70,6,utf8_decode("COPIA"),0,0,'L');
#$pdf->SetTextColor(0,0,0);
#$pdf->SetFont('Arial','B',10);
#//DATOS DEL PAGARE
#$pdf->SetXY(165,241);
#$pdf->Cell(70,6,utf8_decode($ventaTot),0,0,'L');
#$pdf->SetXY(20,249);
#$pdf->Cell(70,6,utf8_decode("*".$totalFinal."  PESOS ".$cadena."0/100 M. N.*"),0,0,'L');
#$pdf->SetXY(15,254);
#$pdf->Cell(70,6,utf8_decode(str_replace('-','/',date('j-m-Y',strtotime($dias,strtotime($venta->fecha))))),0,0,'L');
#//6%
#$pdf->SetXY(170,252);
#$pdf->Cell(70,6,utf8_decode("6"),0,0,'L');
#$pdf->SetXY(165,266);
#$pdf->Cell(70,6,utf8_decode(str_replace('-','/',date('j-m-Y',strtotime('1 days',strtotime($venta->fecha))))),0,0,'L');
#//ULTIMA PARTE DE LA NOTA (NOMBRE Y RFC)
#$pdf->SetFont('Arial','I',9);
#$pdf->SetXY(30,276);
#$pdf->Cell(70,6,utf8_decode($venta->nombre),0,0,'L');
#$pdf->SetXY(30,280);
#$pdf->Cell(70,6,utf8_decode($venta->direccion),0,0,'L');
#
#}
#
#// $pdf->Output("NOTA ".$ceros."".$venta->id.".pdf","D");
#  $nombreArchivo = "NOTA_".$ceros.$venta->id."_".date("Ymd_His").".pdf";
#
#  $pdf->Output($nombreArchivo, "D");

 ?>
