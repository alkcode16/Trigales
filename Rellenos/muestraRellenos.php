<?php
  require_once("../Conexion/autorizacion.php");
  require_once("../Conexion/base_de_datos.php");
  include("../funciones/funciones.php");

  $sentencia = $conexion->query("SELECT * FROM rellenos");
  $rellenos = $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rellenos - TRIGALES DE ORO</title>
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
    .table-dark-custom {
      --bs-table-bg: #1b1e22;
      --bs-table-striped-bg: #22262b;
      --bs-table-hover-bg: rgba(255, 193, 7, 0.08);
      --bs-table-border-color: #2c3136;
    }
    .table thead th {
      background-color: #0d0f12 !important;
      color: #ffc107;
      border-bottom: 2px solid #2c3136;
      white-space: nowrap;
      font-size: 0.85rem;
      text-transform: uppercase;
      letter-spacing: 0.03em;
    }
    .table tbody td {
      vertical-align: middle;
      font-size: 0.9rem;
    }
    .form-control:focus {
      border-color: #ffc107;
      box-shadow: 0 0 0 0.25rem rgba(255, 193, 7, 0.2);
    }
  </style>
</head>

<body onload="deshabilitarRetroceso()">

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
  <div class="container-fluid px-3 px-md-4 pb-5">
    <div class="row justify-content-center">
      <div class="col-12 col-xl-10">

        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">

          <!-- Cabecera de tarjeta con acciones superiores -->
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
              <h4 class="mb-0 text-light fw-bold">
                Lista de Rellenos <span class="text-warning fs-6 fw-normal ms-2">| Total: <?php echo count($rellenos); ?></span>
              </h4>
            </div>

            <div class="d-flex flex-wrap gap-2">
              <a href="registroRellenos.php" class="btn btn-warning btn-sm fw-bold text-dark px-3">
                <i class="fa fa-plus me-1"></i> Nuevo Relleno
              </a>
              <!-- <a href="../Menu2.php" class="btn btn-outline-light btn-sm px-3">
                <i class="fa fa-arrow-left me-1"></i> Volver al Menú Principal
              </a> -->
            </div>
          </div>

          <!-- Cuerpo de tarjeta -->
          <div class="card-body p-3 p-md-4">

            <!-- Buscador rápido en tabla -->
            <div class="row mb-3">
              <div class="col-12 col-md-5 col-lg-4">
                <div class="input-group">
                  <span class="input-group-text bg-black text-warning border-secondary">
                    <i class="fa fa-search"></i>
                  </span>
                  <input
                    type="text"
                    id="buscarRelleno"
                    class="form-control bg-dark text-white border-secondary"
                    placeholder="Buscar por nombre o precio..."
                    onkeyup="filtrarRellenos()"
                  >
                </div>
              </div>
            </div>

            <!-- Tabla responsiva -->
            <div class="table-responsive">
              <table class="table table-bordered table-striped table-hover table-dark-custom align-middle mb-0" id="tablaRellenos">
                <thead class="text-center">
                  <tr>
                    <th>Id</th>
                    <th>Relleno</th>
                    <th>Precio</th>
                    <th>Editar</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($rellenos)): ?>
                    <tr>
                      <td colspan="4" class="text-center py-4 text-secondary">
                        No hay rellenos registrados.
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php $i = 1; ?>
                    <?php foreach ($rellenos as $datos): ?>
                      <tr>
                        <td class="text-center fw-bold text-warning"><?php echo $i; ?></td>
                        <td class="fw-semibold text-white"><?php echo htmlspecialchars($datos->nombreRelleno); ?></td>
                        <td class="text-center text-success fw-semibold">$<?php echo htmlspecialchars($datos->precio); ?></td>
                        <td class="text-center">
                          <a
                            class="btn btn-warning btn-sm text-dark fw-bold"
                            href="editar.php?id=<?php echo urlencode($datos->id); ?>"
                            title="Editar / Acciones"
                          >
                            <i class="fa fa-edit"></i>
                          </a>
                        </td>
                      </tr>
                      <?php $i++; ?>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>


          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="../js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php if (file_exists("../funciones/modal_notificacion.php")) include_once("../funciones/modal_notificacion.php"); ?>

  <script type="text/javascript">
    function filtrarRellenos() {
      const filtro = document.getElementById("buscarRelleno").value.toLowerCase();
      const filas = document.querySelectorAll("#tablaRellenos tbody tr");

      filas.forEach((fila) => {
        if (fila.cells.length < 4) return;
        const textoFila = fila.textContent.toLowerCase();
        fila.style.display = textoFila.includes(filtro) ? "" : "none";
      });
    }

    function deshabilitarRetroceso() {
      window.location.hash = "no-back-button";
      window.location.hash = "Again-No-back-button";
      window.onhashchange = function () {
        window.location.hash = "no-back-button";
      };
    }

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
      if (hora() <= 0) {
        window.location = "../Salida/salidaReporte.php";
      }
    }
  </script>
</body>
</html>