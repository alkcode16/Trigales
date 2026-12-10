<?php
  require_once("../Conexion/autorizacion.php");
  require_once("../Conexion/base_de_datos.php");

  $mensajeAlerta = "";

  if (isset($_POST['enviar'])) {
      $id        = mb_strtoupper(trim($_POST['id']), 'UTF-8');
      $nombre    = mb_strtoupper(trim($_POST['nombre_pastel']), 'UTF-8');
      $linea     = mb_strtoupper(trim($_POST['linea']), 'UTF-8');
      $mayoreo   = trim($_POST['p_may']);
      $medio     = trim($_POST['p_medio']);
      $eventual  = trim($_POST['p_event']);
      $temporada = trim($_POST['p_temp']);
      $menudeo   = trim($_POST['p_men']);

      try {
          $sql = "INSERT INTO pasteles 
                  (id_producto, pastel, linea, p_mayoreo, p_medio, p_eventual, p_temporada, p_menudeo) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

          $sentencia = $conexion->prepare($sql);
          $sentencia->execute([
              $id,
              $nombre,
              $linea,
              $mayoreo,
              $medio,
              $eventual,
              $temporada,
              $menudeo
          ]);

        //   $mensajeAlerta = '
        //     <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
        //       <strong>¡Producto registrado!</strong> Se insertaron correctamente los datos del pastel.
        //       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        //     </div>
        //     <script>alert("Se insertaron correctamente los datos");</script>';
                // Si todo sale bien:
          $mostrarModal = true;
          $modalTipo    = "success";
          $modalTitulo  = "¡Registro Exitoso!";
          $modalMensaje = "Los datos se guardaron correctamente.";

      } catch (PDOException $e) {
          // Código 23000 en SQLSTATE corresponde a clave primaria o índice único duplicado
          if ($e->getCode() == '23000') {
            //   $mensajeAlerta = '
            //     <div class="alert alert-warning alert-dismissible fade show shadow-sm mb-4" role="alert">
            //       <strong>ID Duplicado:</strong> Ya existe un pastel registrado con ese ID de producto.
            //       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            //     </div>
            //     <script>alert("Error al insertar los datos\nSe insertaron datos existentes (ID duplicado)");</script>';
            
            // Si ocurre un error:
            $mostrarModal = true;
            $modalTipo    = "danger";
            $modalTitulo  = "Error al Guardar";
            // $modalMensaje = "Detalle: " . htmlspecialchars($e->getMessage());
            $modalMensaje = "Ya existe un pastel registrado con ese ID de producto";

          } else {
              $errorSeguro = addslashes($e->getMessage());
            //   $mensajeAlerta = '
            //     <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            //       <strong>Error MySQL:</strong> ' . htmlspecialchars($e->getMessage()) . '
            //       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            //     </div>
            //     <script>alert("Error al insertar los datos:\n' . $errorSeguro . '");</script>';
            $mostrarModal = true;
            $modalTipo    = "danger";
            $modalTitulo  = "Error al Guardar";
            $modalMensaje = "Detalle: " . htmlspecialchars($e->getMessage());
          }
      } finally {
          $conexion = null;
      }
  }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro de Pastel - TRIGALES DE ORO</title>
  <link rel="icon" type="image/png" href="../logo 2016.png">

  <!-- Rutas locales y CDN de Bootstrap 5.3+ -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <?php include_once("../shared/modal-respuesta.php"); ?>

  <style>
    body {
      background-color: #121417;
      color: #e9ecef;
    }
    .card-dark-custom {
      background-color: #1b1e22;
      border: 1px solid #2c3136;
    }
    .form-control:focus {
      border-color: #ffc107;
      box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.2);
    }
    .uppercase-input {
      text-transform: uppercase;
    }
  </style>
</head>
<body>

  <!-- Barra superior oscura -->
  <nav class="navbar navbar-dark bg-black border-bottom border-secondary border-opacity-25 shadow-sm mb-4">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="../Menu2.php">
        <img src="../logo 2016.png" alt="Logo" width="32" height="32" class="rounded">
        <span class="fw-bold text-warning">TRIGALES DE ORO</span>
      </a>
      <span class="badge bg-dark border border-secondary text-light px-3 py-2">
        Conectado: <strong class="text-warning"><?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?></strong>
      </span>
    </div>
  </nav>

  <!-- Contenedor principal -->
  <div class="container py-3 pb-5">
    <div class="row justify-content-center">
      <div class="col-12 col-md-10 col-lg-8">

        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">
          
          <!-- Cabecera de tarjeta -->
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4">
            <h5 class="mb-0 text-light">
              Registro de Pastel <span class="text-warning fs-6 fw-normal ms-2">| Catálogo de productos</span>
            </h5>
          </div>

          <!-- Cuerpo del formulario -->
          <div class="card-body p-4">
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
              
              <!-- Sección 1: Datos Generales -->
              <h6 class="text-warning text-uppercase fw-bold mb-3 small tracking-wide">Información General</h6>
              <div class="row g-3 mb-4">
                
                <!-- ID del Producto -->
                <div class="col-12 col-md-4">
                  <label for="id" class="form-label fw-semibold text-light text-opacity-75">ID del Producto <span class="text-warning">*</span></label>
                  <input 
                    type="text" 
                    id="id"
                    maxlength="50" 
                    name="id" 
                    onkeypress="return soloNumeros(event)" 
                    placeholder="EJ. 105" 
                    class="form-control bg-dark text-white border-secondary uppercase-input" 
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <!-- Nombre del Pastel -->
                <div class="col-12 col-md-8">
                  <label for="nombre_pastel" class="form-label fw-semibold text-light text-opacity-75">Nombre del Pastel <span class="text-warning">*</span></label>
                  <input 
                    type="text" 
                    id="nombre_pastel"
                    maxlength="50" 
                    name="nombre_pastel" 
                    onpaste="return false"
                    placeholder="EJ. TRES LECHES CON DURAZNO" 
                    class="form-control bg-dark text-white border-secondary uppercase-input" 
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <!-- Línea -->
                <div class="col-12">
                  <label for="linea" class="form-label fw-semibold text-light text-opacity-75">Línea <span class="text-warning">*</span></label>
                  <input 
                    type="text" 
                    id="linea"
                    maxlength="50" 
                    name="linea" 
                    placeholder="EJ. TRADICIONAL, ESPECIAL, GOURMET..." 
                    class="form-control bg-dark text-white border-secondary uppercase-input" 
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

              </div>

              <!-- Sección 2: Lista de Precios -->
              <h6 class="text-warning text-uppercase fw-bold mb-3 pt-3 border-top border-secondary border-opacity-25 small">Lista de Precios</h6>
              <div class="row g-3">

                <!-- Precio Mayoreo -->
                <div class="col-12 col-sm-6 col-md-4">
                  <label for="p_may" class="form-label fw-semibold text-light text-opacity-75">Precio Mayoreo <span class="text-warning">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-warning border-secondary fw-bold">$</span>
                    <input 
                      type="text" 
                      id="p_may"
                      maxlength="5" 
                      name="p_may" 
                      onkeypress="return soloNumeros(event)" 
                      onpaste="return false" 
                      placeholder="0.00" 
                      class="form-control bg-dark text-white border-secondary" 
                      required
                    >
                  </div>
                </div>

                <!-- Precio Medio -->
                <div class="col-12 col-sm-6 col-md-4">
                  <label for="p_medio" class="form-label fw-semibold text-light text-opacity-75">Precio Medio <span class="text-warning">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-warning border-secondary fw-bold">$</span>
                    <input 
                      type="text" 
                      id="p_medio"
                      maxlength="5" 
                      name="p_medio" 
                      onkeypress="return soloNumeros(event)" 
                      onpaste="return false" 
                      placeholder="0.00" 
                      class="form-control bg-dark text-white border-secondary" 
                      required
                    >
                  </div>
                </div>

                <!-- Precio Eventual -->
                <div class="col-12 col-sm-6 col-md-4">
                  <label for="p_event" class="form-label fw-semibold text-light text-opacity-75">Precio Eventual <span class="text-warning">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-warning border-secondary fw-bold">$</span>
                    <input 
                      type="text" 
                      id="p_event"
                      maxlength="5" 
                      name="p_event" 
                      onkeypress="return soloNumeros(event)" 
                      onpaste="return false" 
                      placeholder="0.00" 
                      class="form-control bg-dark text-white border-secondary" 
                      required
                    >
                  </div>
                </div>

                <!-- Precio Temporada -->
                <div class="col-12 col-sm-6 col-md-6">
                  <label for="p_temp" class="form-label fw-semibold text-light text-opacity-75">Precio Temporada <span class="text-warning">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-warning border-secondary fw-bold">$</span>
                    <input 
                      type="text" 
                      id="p_temp"
                      maxlength="5" 
                      name="p_temp" 
                      onkeypress="return soloNumeros(event)" 
                      onpaste="return false" 
                      placeholder="0.00" 
                      class="form-control bg-dark text-white border-secondary" 
                      required
                    >
                  </div>
                </div>

                <!-- Precio Menudeo -->
                <div class="col-12 col-sm-6 col-md-6">
                  <label for="p_men" class="form-label fw-semibold text-light text-opacity-75">Precio Menudeo <span class="text-warning">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-warning border-secondary fw-bold">$</span>
                    <input 
                      type="text" 
                      id="p_men"
                      maxlength="5" 
                      name="p_men" 
                      onkeypress="return soloNumeros(event)" 
                      onpaste="return false" 
                      placeholder="0.00" 
                      class="form-control bg-dark text-white border-secondary" 
                      required
                    >
                  </div>
                </div>

              </div>

              <!-- Botones de acción -->
              <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-4 mt-4 border-top border-secondary border-opacity-25">
                <!-- <a class="btn btn-outline-light px-4" href="../Menu2.php">
                  Volver al menú principal
                </a> -->
                <button type="submit" name="enviar" class="btn btn-warning px-4 fw-bold text-dark">
                  Registrar Producto
                </button>
              </div>

            </form>
          </div>

        </div>

      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="../js/bootstrap.bundle.min.js"></script>

  <script type="text/javascript">
    // Validación numérica original con soporte para punto decimal
    function soloNumeros(e) {
      var key = e.keyCode || e.which;
      var teclado = String.fromCharCode(key);
      var numeros = "0123456789.";
      var especiales = [8, 37, 38, 46];
      var teclado_especial = false;

      for (var i in especiales) {
        if (key == especiales[i]) {
          teclado_especial = true;
        }
      }

      if (numeros.indexOf(teclado) == -1 && !teclado_especial) {
        return false;
      }
    }

    // Temporizador hacia reporte de salida (23:55:00)
    window.onload = function Salida() {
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
      window.location = "../Salida/salidaReporte.php";
    }
  </script>
</body>
</html>