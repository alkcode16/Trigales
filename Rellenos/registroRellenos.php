<?php
  require_once("../Conexion/autorizacion.php");
  require_once("../Conexion/base_de_datos.php");

  $mensajeAlerta = "";

  if (isset($_POST['enviar'])) {
      $relleno = mb_strtoupper(trim($_POST['relleno']), 'UTF-8');
      $precio  = trim($_POST['precio']);

      try {
          $sql = "INSERT INTO rellenos (nombreRelleno, precio) VALUES (:rell, :pre)";
          $resultado = $conexion->prepare($sql);
          $resultado->execute([
              ':rell' => $relleno,
              ':pre'  => $precio
          ]);

          $resultado->closeCursor();
          $mensajeAlerta = '<script>alert("Se insertaron correctamente los datos");</script>';

      } catch (PDOException $e) {
          $errorSeguro = addslashes($e->getMessage());
          $mensajeAlerta = '
              <script>alert("Error al insertar los datos:\n' . $errorSeguro . '");</script>
              <br><b>Error en línea ' . $e->getLine() . ':</b> ' . htmlspecialchars($e->getMessage());
      } finally {
          $conexion = null;
      }
  }

?>



<html lang="es">
 <head>
    <meta charset="UTF-8">
     <title>TRIGALES DE ORO</title>

     <?php include("../funciones/funciones.php"); ?>


     <link rel="stylesheet" href="estilo_registro.css">
     <link rel="icon" type="image/png" href="../logo 2016.png">
  </head>

    <body>
      <br>
    <h1>Registrar Relleno</h1>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    Conectado: <?php echo ' "'. $_SESSION['user'].'"'; ?>
        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" class="form-register">
        <h2 class="form-titulo">Registre algun relleno</h2>


        <div class="contenedor-inputs">
            <input type="text" maxlength="100" name="relleno" placeholder="NOMBRE DEL RELLENO" class=input-100 required style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();"><br><br>

            <input type="text" maxlength="50" name="precio" onkeypress="return soloNumeros(event)" onpaste="return false" placeholder="PRECIO" class=input-100 required>

        <input type="submit" name="enviar" style="margin: 40px" value="REGISTRAR" class="btn-terminar" required>

         </div>
        </form>
        <br>
        <br>
        <?php echo $mensajeAlerta; ?>
    </body>
    <center>  <a href="../Menu2.php">VOLVER AL MENÚ PRINCIPAL</a>  </center>
</html>
