<?php
  require_once("../Conexion/autorizacion.php");
  require_once("../Conexion/base_de_datos.php");

  $mostrarModal = false;
  $modalTipo    = "success";
  $modalTitulo  = "";
  $modalMensaje = "";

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

          $mostrarModal = true;
          $modalTipo    = "success";
          $modalTitulo  = "¡Registro Exitoso!";
          $modalMensaje = "El relleno <strong>" . htmlspecialchars($relleno) . "</strong> ($" . htmlspecialchars($precio) . ") se guardó correctamente.";

      } catch (PDOException $e) {
          $mostrarModal = true;

          if ($e->getCode() == '23000') {
              $modalTipo    = "warning";
              $modalTitulo  = "Relleno Duplicado";
              $modalMensaje = "No se pudo guardar porque ya existe un registro con el relleno <strong>" . htmlspecialchars($relleno) . "</strong>.";
          } else {
              $modalTipo    = "danger";
              $modalTitulo  = "Error al Insertar Datos";
              $modalMensaje = "Ocurrió un problema en la base de datos (línea " . (int)$e->getLine() . "):<br><small class='text-secondary'>" . htmlspecialchars($e->getMessage()) . "</small>";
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registrar Relleno - TRIGALES DE ORO</title>
  <link rel="icon" type="image/png" href="../logo 2016.png">

  <!-- Rutas locales y CDN -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer">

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
      <div class="col-12 col-md-9 col-lg-7">

        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">

          <!-- Cabecera de tarjeta -->
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4">
            <h5 class="mb-0 text-light fw-bold">
              Registrar Relleno <span class="text-warning fs-6 fw-normal ms-2">| Catálogo de rellenos</span>
            </h5>
          </div>

          <!-- Cuerpo del formulario -->
          <div class="card-body p-4">
            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">

              <div class="row g-3">

                <!-- Nombre del relleno -->
                <div class="col-12">
                  <label for="relleno" class="form-label fw-semibold text-light text-opacity-75">
                    Nombre del Relleno <span class="text-warning">*</span>
                  </label>
                  <input
                    type="text"
                    id="relleno"
                    maxlength="100"
                    name="relleno"
                    placeholder="EJ. FRESA NATURAL, ZARZAMORA, CAJETA..."
                    class="form-control bg-dark text-white border-secondary uppercase-input"
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <!-- Precio -->
                <div class="col-12">
                  <label for="precio" class="form-label fw-semibold text-light text-opacity-75">
                    Precio <span class="text-warning">*</span>
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-warning border-secondary fw-bold">$</span>
                    <input
                      type="text"
                      id="precio"
                      maxlength="50"
                      name="precio"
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
              <div class="d-grid gap-2 d-md-flex justify-content-md-between align-items-md-center pt-4 mt-4 border-top border-secondary border-opacity-25">
                <!-- <a class="btn btn-outline-light px-4" href="../Menu2.php">
                  <i class="fa fa-arrow-left me-1"></i> Volver al Menú Principal
                </a> -->
                <button type="submit" name="enviar" class="btn btn-warning px-4 fw-bold text-dark">
                  <i class="fa fa-save me-1"></i> Registrar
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php if (file_exists("../funciones/funciones.php")) include_once("../funciones/funciones.php"); ?>

  <!-- Modal reutilizable -->
  <?php include_once("../shared/modal-respuesta.php"); ?>

  <script type="text/javascript">
    if (typeof soloNumeros !== 'function') {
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
    }
  </script>
</body>
</html>