<?php
    require_once("../Conexion/autorizacion.php");
    require_once("../Conexion/base_de_datos.php");

    $mensajeAlerta = "";

// Procesamiento del formulario con PDO
if (isset($_POST['enviar'])) {
    // Convertimos a mayúsculas desde PHP también por seguridad
    $nom_cte   = mb_strtoupper(trim($_POST['nombre']), 'UTF-8');
    $rfc_cte   = mb_strtoupper(trim($_POST['rfc']), 'UTF-8');
    $dir       = mb_strtoupper(trim($_POST['dir']), 'UTF-8');
    $obs       = mb_strtoupper(trim($_POST['obs'] ?? ''), 'UTF-8');
    $clasif    = trim($_POST['clasif']);
    $ruta      = trim($_POST['ruta']);
    $tipo_pago = mb_strtoupper(trim($_POST['tipo_pago']), 'UTF-8');

    try {
        $sql = "INSERT INTO clientes 
                (nombre, rfc, dir, obs, clasif, ruta, tipo_pago) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $sentencia = $conexion->prepare($sql);
        $sentencia->execute([
            $nom_cte,
            $rfc_cte,
            $dir,
            $obs,
            $clasif,
            $ruta,
            $tipo_pago
        ]);

        // Cerrar conexión en PDO (opcional, PHP la cierra al finalizar el script)
        $conexion = null;

        $mensajeAlerta = '<script>alert("Se insertaron correctamente los datos");</script>';

    } catch (PDOException $e) {
        $errorSeguro = addslashes($e->getMessage());
        $mensajeAlerta = '
            <script>alert("Error al insertar los datos:\n' . $errorSeguro . '");</script>
            <br><b>Error MySQL:</b> ' . htmlspecialchars($e->getMessage());
    }
}

?>


<DOCTIPE html>
<html lang="es">
 <head>
    <meta charset="UTF-8">
     <title>TRIGALES DE ORO</title>
     <link rel="icon" type="image/png" href="../logo 2016.png">

     <?php include("../funciones/funciones.php"); ?>

     <link rel="stylesheet" href="estilo_registro.css">

  </head>
    <body>
    <h1>REGISTRO DE CLIENTES</h1>
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
    Conectado: <?php echo ' "'. $_SESSION['user'].'"'; ?>
        <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="post" class="form-register">
        <h2 class="form-titulo">INGRESE DATOS DEL CLIENTE</h2>
        <div class="contenedor-inputs">
            <input type="text" maxlength="50" name="nombre" placeholder="NOMBRE" class=input-100 required style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();">
            <input type="text" maxlength="13" name="rfc" placeholder="RFC" class=input-100 required style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();" title="Acepta 13 caracteres alfanumericos">
            <input type="text" maxlength="100" name="dir" placeholder="DIRECCIÓN" class=input-100 required style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();">
            <input type="text" maxlength="50" name="obs" placeholder="OBSERVACIONES  (ES OPCIONAL)" class=input-100 style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();">


            <input type="text" maxlength="01" name="clasif" onkeypress="return soloNumeros(event)" onpaste="return false" placeholder="CLASIFICACION(1,2,3 ó 4)" class=input-10 required>
            <input type="text" maxlength="01" name="ruta" onkeypress="return soloNumeros(event)" onpaste="return false" placeholder="RUTA (1 Ó 2)" class=input-10 required>
            <input type="text" maxlength="07" name="tipo_pago" placeholder="CREDITO Ó CONTADO" class=input-10 required style="text-transform:uppercase;" onkeyup="javascript:this.value=this.value.toUpperCase();">
            <input type="submit" name = "enviar" value="REGISTRAR CLIENTE" class="btn-registrar" required>

         </div>
        </form>
        <br>
        <br>
          <center><a  href="../Menu2.php">VOLVER AL MENÚ PRINCIPAL</a> </center>
          <br>
          
          <?php echo $mensajeAlerta; ?>
     </body>
</html>

<script type="text/javascript">

window.onload = function () {

    var tiempo = hora();

    if (tiempo > 0) {
        setTimeout(ejecutar, tiempo);
    }

};

function hora() {

    var horaActual = new Date();
    var horaProgramada = new Date();

    horaProgramada.setHours(23);
    horaProgramada.setMinutes(55);
    horaProgramada.setSeconds(0);
    horaProgramada.setMilliseconds(0);

    return horaProgramada.getTime() - horaActual.getTime();
}

function ejecutar() {
    window.location.href = "../Salida/salidaReporte.php";
}

</script>
