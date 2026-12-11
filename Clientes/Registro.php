<?php
  require_once("../Conexion/autorizacion.php");
  require_once("../Conexion/base_de_datos.php");

//   $mensajeAlerta = "";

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

          $conexion = null;

        //   $mensajeAlerta = '
        //     <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
        //       <strong>¡Registro exitoso!</strong> Se insertaron correctamente los datos del cliente.
        //       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        //     </div>
        //     <script>alert("Se insertaron correctamente los datos");</script>';

        // Si todo sale bien:
          $mostrarModal = true;
          $modalTipo    = "success";
          $modalTitulo  = "¡Registro Exitoso!";
          $modalMensaje = "Los datos se guardaron correctamente.";

      } catch (PDOException $e) {
          $errorSeguro = addslashes($e->getMessage());
        //   $mensajeAlerta = '
        //     <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
        //       <strong>Error MySQL:</strong> ' . htmlspecialchars($e->getMessage()) . '
        //       <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        //     </div>
        //     <script>alert("Error al insertar los datos:\n' . $errorSeguro . '");</script>';
        // Si ocurre un error:
          $mostrarModal = true;
          $modalTipo    = "danger";
          $modalTitulo  = "Error al Guardar";
          $modalMensaje = "Detalle: " . htmlspecialchars($e->getMessage());
      }
  }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro de Clientes - TRIGALES DE ORO</title>
  <link rel="icon" type="image/png" href="../logo 2016.png">

  <!-- Rutas locales y CDN de Bootstrap 5.3+ -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- MODAL RESPUESTA -->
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
    .form-control:focus, .form-select:focus {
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
      <div class="col-12 col-md-10 col-lg-7">

        <!-- Alerta visual (en caso de éxito o error) -->

        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">
          
          <!-- Cabecera de tarjeta -->
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4">
            <h5 class="mb-0 text-light">
              Registro de Clientes <span class="text-warning fs-6 fw-normal ms-2">| Ingrese datos del cliente</span>
            </h5>
          </div>

          <!-- Cuerpo del formulario -->
          <div class="card-body p-4">
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
              
              <div class="row g-3">
                
                <!-- Nombre del Cliente -->
                <div class="col-12">
                  <label for="nombre" class="form-label fw-semibold text-light text-opacity-75">Nombre completo / Razón social <span class="text-warning">*</span></label>
                  <input 
                    type="text" 
                    id="nombre"
                    maxlength="50" 
                    name="nombre" 
                    placeholder="EJ. JUAN PÉREZ LÓPEZ" 
                    class="form-control bg-dark text-white border-secondary uppercase-input" 
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <!-- RFC -->
                <div class="col-12 col-md-6">
                  <label for="rfc" class="form-label fw-semibold text-light text-opacity-75">RFC <span class="text-warning">*</span></label>
                  <input 
                    type="text" 
                    id="rfc"
                    maxlength="13" 
                    name="rfc" 
                    placeholder="13 CARACTERES ALFANUMÉRICOS" 
                    title="Acepta 13 caracteres alfanumericos"
                    class="form-control bg-dark text-white border-secondary uppercase-input" 
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <!-- Tipo de Pago -->
                <div class="col-12 col-md-6">
                  <label for="tipo_pago" class="form-label fw-semibold text-light text-opacity-75">Tipo de Pago <span class="text-warning">*</span></label>
                  <select
                    id="tipo_pago"
                    name="tipo_pago"
                    class="form-select bg-dark text-white border-secondary"
                    required>

                    <option value="">Seleccione un tipo de pago</option>
                    <option value="CONTADO">CONTADO</option>
                    <option value="CREDITO">CRÉDITO</option>

                  </select>
                </div>

                <!-- Dirección -->
                <div class="col-12">
                  <label for="dir" class="form-label fw-semibold text-light text-opacity-75">Dirección <span class="text-warning">*</span></label>
                  <input 
                    type="text" 
                    id="dir"
                    maxlength="100" 
                    name="dir" 
                    placeholder="CALLE, NÚMERO, COLONIA..." 
                    class="form-control bg-dark text-white border-secondary uppercase-input" 
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <!-- Clasificación -->
                <div class="col-12 col-md-6">
                  <label for="clasif" class="form-label fw-semibold text-light text-opacity-75">Clasificación <span class="text-warning">*</span></label>
                  <select
                    id="clasif"
                    name="clasif"
                    class="form-select bg-dark text-white border-secondary"
                    required>

                    <option value="">Seleccione una clasificación</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>

                  </select>
                </div>

                <!-- Ruta -->
                <div class="col-12 col-md-6">
                  <label for="ruta" class="form-label fw-semibold text-light text-opacity-75">Ruta <span class="text-warning">*</span></label>
                  <select
                    id="ruta"
                    name="ruta"
                    class="form-select bg-dark text-white border-secondary"
                    required>
                    <option value="">Seleccione una ruta</option>
                    <option value="1">Ruta 1</option>
                    <option value="2">Ruta 2</option>
                  </select>
                </div>

                <!-- Observaciones -->
                <div class="col-12">
                  <label for="obs" class="form-label fw-semibold text-light text-opacity-75">Observaciones <span class="text-secondary fw-normal">(Opcional)</span></label>
                  <input 
                    type="text" 
                    id="obs"
                    maxlength="50" 
                    name="obs" 
                    placeholder="NOTAS ADICIONALES DEL CLIENTE" 
                    class="form-control bg-dark text-white border-secondary uppercase-input" 
                    onkeyup="this.value=this.value.toUpperCase();"
                  >
                </div>

              </div>

              <!-- Botones de acción -->
              <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-4 mt-4 border-top border-secondary border-opacity-25">
                <!-- <a class="btn btn-outline-light px-4" href="../Menu2.php">
                  Volver al menú principal
                </a> -->
                <button type="submit" name="enviar" class="btn btn-warning px-4 fw-bold text-dark">
                  Registrar Cliente
                </button>
              </div>

            </form>
          </div>

        </div>

      </div>
    </div>
  </div>

  <!-- Scripts locales y funciones -->
  <script src="../js/bootstrap.bundle.min.js"></script>
  <?php if (file_exists("../funciones/funciones.php")) include_once("../funciones/funciones.php"); ?>

  <script type="text/javascript">
    // Respaldo de seguridad para soloNumeros si funciones.php no estuviera disponible
    if (typeof soloNumeros !== 'function') {
      function soloNumeros(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
          return false;
        }
        return true;
      }
    }

    // Temporizador original hacia reporte de salida (23:55:00)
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
</body>
</html>