<?php

	session_start();

	require("../Conexion/base_de_datos.php");

	// 1. Validación de datos recibidos por POST (lógica del primer bloque)
	if (
		!isset($_POST["total"]) ||
		!isset($_POST["cliente"]) ||
		!isset($_POST["rfc"]) ||
		!isset($_POST["dir"])
	) {
		exit();
	}

	// 2. Validación del carrito en sesión
	if (
		!isset($_SESSION["carrito"]) ||
		empty($_SESSION["carrito"])
	) {
		header("Location: ./vender.php");
		exit();
	}

	// 3. Captura de variables (sin addslashes, PDO ya protege contra inyección SQL)
	$total     = $_POST["total"];
	$piezasTot = $_POST["piezasVen"] ?? 0;
	$cliente   = $_POST["cliente"];
	$rfc       = $_POST["rfc"];
	$direccion = $_POST["dir"];
	$obs       = $_POST["obs"] ?? "";
	$tipo_pago = $_POST["pago"] ?? "";

	// En el original cortabas la hora con substr; date("Y-m-d") obtiene solo la fecha directamente
	$ahora     = date("Y-m-d"); 

	try {
		// Asegurar que la variable de conexión coincida con base_de_datos.php ($conexion o $base_de_datos)
		$conexion->beginTransaction();

		// 4. Insertar cabecera de la venta
		$sentenciaVenta = $conexion->prepare(
			"INSERT INTO ventas
			(
				nombre,
				rfc,
				direccion,
				obs,
				fecha,
				piezasVen,
				pago,
				total
			)
			VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
		);

		$sentenciaVenta->execute([
			$cliente,
			$rfc,
			$direccion,
			$obs,
			$ahora,
			$piezasTot,
			$tipo_pago,
			$total
		]);

		// 5. Obtener el ID recién insertado de forma segura
		$idVenta = $conexion->lastInsertId();

		// 6. Preparar inserción de productos vendidos (estructura de 5 campos del código original)
		$sentenciaProducto = $conexion->prepare(
			#"INSERT INTO productos_vendidos
			#(
			#	id_producto,
			#	cantidad,
			#	precio,
			#	subtotal,
			#	id_venta
			#)
			#VALUES (?, ?, ?, ?, ?)"

			"INSERT INTO productos_vendidos
			(
				id_producto,
				descripcion,
				cantidad,
				precio,
				subtotal,
				id_venta
			)
			VALUES (?, ?, ?, ?, ?, ?)"
		);

		foreach ($_SESSION["carrito"] as $producto) {
			$sentenciaProducto->execute([
				$producto->id_producto,
				$producto->pastel,
				$producto->cantidad,
				$producto->p_menudeo,
				$producto->total,
				$idVenta
				
				#$producto->id_producto,
				#$producto->cantidad,
				#$producto->p_menudeo,
				#$producto->total,
				#$idVenta
			]);
		}

		// 7. Confirmar cambios en la base de datos
		$conexion->commit();

		// Vaciar carrito tras venta exitosa
		$_SESSION["carrito"] = [];

		header("Location: ./ventas.php");
		exit();

	} catch (Exception $e) {
		// Si algo falla, se revierte tanto la venta como los productos insertados
		if ($conexion->inTransaction()) {
			$conexion->rollBack();
		}

		header("Location: ./redireccionar.php");
		exit();
	}
#if(!isset($_POST["total"]) || !isset($_POST["cliente"]) || !isset($_POST["rfc"]) || !isset($_POST["dir"])) exit;
#
#session_start();
#
#if ($_SESSION["carrito"] == []) {
#	header("Location: ./vender.php");
#	exit;
#}
#
#$total =addslashes($_POST["total"]);
#$piezasTot = addslashes($_POST["piezasVen"]);
#$cliente=addslashes($_POST['cliente']);
#$rfc=addslashes($_POST['rfc']);
#$direccion=addslashes($_POST['dir']);
#$obs=addslashes($_POST['obs']);
#$tipo_pago=addslashes($_POST['pago']);
#//$vendedor=$_POST['ven'];
#require("../Conexion/base_de_datos.php");
#
#$ahora =substr(date("Y-m-d H:i:s"),0,-9);
#
#
#$sentencia = $base_de_datos->prepare("INSERT INTO ventas(nombre, rfc, direccion, obs, fecha, piezasVen, pago, total) VALUES (?, ?, ?, ?, ?, ?, ?, ?);");
#$sentencia->execute([$cliente, $rfc, $direccion, $obs, $ahora, $piezasTot, $tipo_pago, $total]);
#
#$sentencia = $base_de_datos->prepare("SELECT id FROM ventas ORDER BY id DESC LIMIT 1;");
#$sentencia->execute();
#$resultado = $sentencia->fetch(PDO::FETCH_OBJ);
#
#$idVenta = $resultado === false ? 1 : $resultado->id;
#
#$base_de_datos->beginTransaction();
#$sentencia = $base_de_datos->prepare("INSERT INTO productos_vendidos(id_producto, cantidad, precio, subtotal, id_venta) VALUES (?, ?, ?, ?, ?);");
#//$sentenciaExistencia = $base_de_datos->prepare("UPDATE articulos SET Stock = Stock - ? WHERE Sku = ?;");
#foreach ($_SESSION["carrito"] as $producto) {
#	$total += $producto->total;
#
#	$sentencia->execute([$producto->id_producto, $producto->cantidad, $producto->p_menudeo, $producto->total, $idVenta]);
#	//$sentenciaExistencia->execute([$producto->cantidad, $producto->Sku]);
#}
#$base_de_datos->commit();
#
#$sql = "SELECT * FROM ventas WHERE id='$idVenta'";
#$query = $base_de_datos -> prepare($sql);
#$query -> execute();
#$results = $query -> fetchAll(PDO::FETCH_OBJ);
#
#if ($query -> rowCount() > 0) {
#	header("Location: ventas.php");
#}else{
#	header("Location: redireccionar.php");
#}

?>
