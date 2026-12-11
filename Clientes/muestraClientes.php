<?php
  require_once("../Conexion/autorizacion.php");
  require_once("../Conexion/base_de_datos.php");
  include("../funciones/funciones.php");

  $sentencia = $conexion->query("SELECT * FROM clientes ORDER BY id_nombre DESC");
  $clientes = $sentencia->fetchAll(PDO::FETCH_OBJ);
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Clientes - TRIGALES DE ORO</title>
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
    <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">

      <!-- Cabecera de tarjeta con acciones superiores -->
      <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
          <h4 class="mb-0 text-light fw-bold">
            Lista de los Clientes <span class="text-warning fs-6 fw-normal ms-2">| Total: <?php echo count($clientes); ?></span>
          </h4>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <a href="Registro.php" class="btn btn-warning btn-sm fw-bold text-dark px-3">
            <i class="fa fa-plus me-1"></i> Nuevo Cliente
          </a>
          <form action="../Reportes/ListaClientes.php" method="post" class="m-0">
            <button class="btn btn-warning fw-bold text-dark px-4" type="submit">
              <i class="fa fa-file-alt me-1"></i> GENERAR REPORTE
            </button>
          </form>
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
                id="buscarCliente"
                class="form-control bg-dark text-white border-secondary"
                placeholder="Buscar por nombre, RFC, ruta o pago..."
                onkeyup="filtrarClientes()"
              >
            </div>
          </div>
        </div>

        <!-- Tabla responsiva -->
        <div class="table-responsive">
          <table class="table table-bordered table-striped table-hover table-dark-custom align-middle mb-0" id="tablaClientes">
            <thead class="text-center">
              <tr>
                <th>No.</th>
                <th>ID Registro</th>
                <th>Nombre</th>
                <th>RFC</th>
                <th>Dirección</th>
                <th>Observaciones</th>
                <th>Clasif.</th>
                <th>Ruta</th>
                <th>Tipo de Pago</th>
                <th>Editar</th>
                <th>Eliminar</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($clientes)): ?>
                <tr>
                  <td colspan="11" class="text-center py-4 text-secondary">
                    No hay clientes registrados.
                  </td>
                </tr>
              <?php else: ?>
                <?php $i = 1; ?>
                <?php foreach ($clientes as $datos): ?>
                  <tr>
                    <td class="text-center fw-bold text-warning"><?php echo $i; ?></td>
                    <td class="text-center text-secondary"><?php echo htmlspecialchars($datos->id_nombre); ?></td>
                    <td class="fw-semibold text-white"><?php echo htmlspecialchars($datos->nombre); ?></td>
                    <td><code><?php echo htmlspecialchars($datos->rfc); ?></code></td>
                    <td><?php echo htmlspecialchars($datos->dir); ?></td>
                    <td class="text-light text-opacity-75"><?php echo htmlspecialchars($datos->obs); ?></td>
                    <td class="text-center">
                      <span class="badge bg-dark border border-secondary text-light">
                        <?php echo htmlspecialchars($datos->clasif); ?>
                      </span>
                    </td>
                    <td class="text-center">
                      <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                        <?php echo htmlspecialchars($datos->ruta); ?>
                      </span>
                    </td>
                    <td class="text-center"><?php echo htmlspecialchars($datos->tipo_pago); ?></td>
                    <td class="text-center">
                      <a
                        class="btn btn-warning btn-sm text-dark fw-bold"
                        href="editar.php?id=<?php echo urlencode($datos->id_nombre); ?>"
                        title="Editar cliente"
                      >
                        <i class="fa fa-edit"></i>
                      </a>
                    </td>
                    <td class="text-center">
                      <button
                        type="button"
                        class="btn btn-outline-danger btn-sm"
                        onclick="borrarClientes(<?php echo (int)$datos->id_nombre; ?>)"
                        title="Eliminar cliente"
                      >
                        <i class="fa fa-trash"></i>
                      </button>
                    </td>
                  </tr>
                  <?php $i++; ?>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <!-- Pie de acciones: Reporte y regreso al menú -->
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 pt-4 mt-4 border-top border-secondary border-opacity-25">
          <!-- <a href="../Menu2.php" class="btn btn-outline-light px-4">
            VOLVER AL MENÚ PRINCIPAL
          </a> -->

          <form action="../Reportes/ListaClientes.php" method="post" class="m-0">
            <button class="btn btn-warning fw-bold text-dark px-4" type="submit">
              <i class="fa fa-file-alt me-1"></i> GENERAR REPORTE
            </button>
          </form>
        </div>

      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="../js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script type="text/javascript">
    // Buscador instantáneo en la tabla
    function filtrarClientes() {
      const filtro = document.getElementById("buscarCliente").value.toLowerCase();
      const filas = document.querySelectorAll("#tablaClientes tbody tr");

      filas.forEach((fila) => {
        // Ignora la fila de "No hay clientes registrados" si no tiene celdas suficientes
        if (fila.cells.length < 11) return;
        const textoFila = fila.textContent.toLowerCase();
        fila.style.display = textoFila.includes(filtro) ? "" : "none";
      });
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
      if (hora() <= 0) {
        window.location = "../Salida/salidaReporte.php";
      }
    }

    function deshabilitarRetroceso() {
      window.location.hash = "no-back-button";
      window.location.hash = "Again-No-back-button";
      window.onhashchange = function () {
        window.location.hash = "no-back-button";
      };
    }
  </script>
</body>
</html>