<?php 
	require_once("../../Conexion/base_de_datos.php");
	include_once "encabezadoVentas.php";

	$sentencia = $conexion->query("SELECT id_producto,pastel,linea,p_mayoreo FROM pasteles");
	$productos = $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<style>
		.sku{
			background:  #F45671;
		}
</style>
	<div class="col-xs-12">
		<h1>Productos "Trigales de Oro"</h1>
		<br>
		<table class="table table-bordered">
			<thead>
				<tr>
					<th class="sku">CODIGO</th>
					<th>PASTEL</th>
					<th>LINEA</th>
					<th>PRECIO DE MAYOREO</th>

				</tr>
			</thead>
			<tbody>
				<?php foreach($productos as $producto){ ?>
				<tr>
					<td class="sku"><?php echo $producto->id_producto ?></td>
					<td><?php echo $producto->pastel?></td>
					<td><?php echo $producto->linea?></td>
					<td><?php echo $producto->p_mayoreo?></td>
				</tr>
				<?php } ?>
			</tbody>
		</table>
	</div>
	<br><br>

		<br><br>
<?php include_once "../pie.php" ?>
