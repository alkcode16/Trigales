<?php
require_once("../Conexion/autorizacion.php");
require("../Conexion/base_de_datos.php");

if (!isset($_SESSION["cliente"])) {
    $_SESSION["cliente"] = [];
}

$array = $_SESSION["cliente"];

$clasif = array_column($array, 'clasif');

$ruta = "./elegir.php";

if (!empty($clasif)) {

    switch ($clasif[0]) {

        case "1":
            $ruta = "venderMa/vender.php";
            break;

        case "2":
            $ruta = "venderMe/vender.php";
            break;

        case "3":
            $ruta = "venderEv/vender.php";
            break;

        case "4":
            $ruta = "venderTemp/vender.php";
            break;

        case "5":
            $ruta = "venderMen/vender.php";
            break;
    }

}

include_once "encabezado.php";
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elegir Cliente - TRIGALES DE ORO</title>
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
    .sku {
      background: #F45671;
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
  <div class="container-fluid px-3 px-md-4 pb-5">
    <div class="row justify-content-center">
      <div class="col-12 col-xl-11">

        <!-- Alertas de búsqueda por GET status -->
        <?php
        if (isset($_GET["status"])) {
            if ($_GET["status"] == "1") {
        ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                  <i class="fa fa-exclamation-circle me-2"></i>
                  <strong>Cliente No Encontrado</strong>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php
            } elseif ($_GET["status"] == "2") {
        ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                  <i class="fa fa-check-circle me-2"></i>
                  <strong>Cliente Encontrado</strong>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php
            }
        }
        ?>

        <!-- Tarjeta principal -->
        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">

          <!-- Cabecera de tarjeta -->
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
              <h4 class="mb-0 text-light fw-bold">
                Elegir Cliente <span class="text-warning fs-6 fw-normal ms-2">| Trigales de Oro</span>
              </h4>
            </div>

            <!-- <div>
              <a class="btn btn-outline-danger btn-sm px-3" onclick="myFunctionClientes()">
                <i class="fa fa-arrow-left me-1"></i> Volver al Menú Principal
              </a>
            </div> -->
          </div>

          <!-- Cuerpo de tarjeta -->
          <div class="card-body p-3 p-md-4">

            <!-- Formulario de búsqueda de cliente -->
            <form method="post" action="buscarCliente.php" class="mb-4">
              <div class="row g-3 align-items-end">
                <div class="col-12 col-md-8 col-lg-9">
                  <label for="codigo" class="form-label fw-semibold text-light text-opacity-75">
                    Ingrese el Nombre del Cliente:
                  </label>
                  <div class="input-group">
                    <span class="input-group-text bg-black text-warning border-secondary">
                      <i class="fa fa-user-search"></i>
                    </span>
                    <input
                      autocomplete="on"
                      autofocus
                      class="form-control form-control-lg bg-dark text-white border-secondary uppercase-input"
                      name="nombre"
                      type="text"
                      id="codigo"
                      placeholder="ESCRIBE EL NOMBRE"
                      onkeyup="this.value=this.value.toUpperCase();"
                      required
                    >
                  </div>
                </div>

                <div class="col-12 col-md-4 col-lg-3 d-grid">
                  <button class="btn btn-warning btn-lg fw-bold text-dark" type="submit">
                    <i class="fa fa-search me-1"></i> Buscar Cliente
                  </button>
                </div>
              </div>
            </form>

            <!-- Tabla de cliente(s) en sesión -->
            <div class="table-responsive mb-4">
              <table class="table table-bordered table-striped table-hover table-dark-custom align-middle mb-0">
                <thead class="text-center">
                  <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>RFC</th>
                    <th>Dirección</th>
                    <th>Observaciones</th>
                    <th>Clasificación</th>
                    <th>Ruta</th>
                    <th>Tipo de Pago</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($_SESSION["cliente"])): ?>
                    <tr>
                      <td colspan="8" class="text-center py-4 text-secondary">
                        No hay ningún cliente seleccionado todavía. Busca uno para continuar.
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($_SESSION["cliente"] as $cliente): ?>
                      <tr>
                        <td class="text-center text-secondary"><?php echo htmlspecialchars($cliente->id_nombre); ?></td>
                        <td class="fw-semibold text-white"><?php echo htmlspecialchars($cliente->nombre); ?></td>
                        <td><code><?php echo htmlspecialchars($cliente->rfc); ?></code></td>
                        <td><?php echo htmlspecialchars($cliente->dir); ?></td>
                        <td class="text-light text-opacity-75"><?php echo htmlspecialchars($cliente->obs); ?></td>
                        <td class="text-center">
                          <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                            <?php echo htmlspecialchars($cliente->clasif); ?>
                          </span>
                        </td>
                        <td class="text-center">
                          <span class="badge bg-dark border border-secondary text-light">
                            <?php echo htmlspecialchars($cliente->ruta); ?>
                          </span>
                        </td>
                        <td class="text-center"><?php echo htmlspecialchars($cliente->tipo_pago); ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <!-- Acciones inferiores: Aceptar (ir a ruta de venta) y Volver al menú -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 pt-3 border-top border-secondary border-opacity-25">
              <!-- <a class="btn btn-outline-light px-4" onclick="myFunctionClientes()">
                Volver al Menú Principal
              </a> -->
            <?php    $sinAsignacion = empty($_SESSION["cliente"]); ?>
              <form action="<?php echo htmlspecialchars($ruta); ?>" method="POST" class="m-0">
                <button 
                    class="btn <?php echo $sinAsignacion ? 'btn-secondary' : 'btn-success'; ?> px-5 fw-bold" 
                    <?php echo $sinAsignacion ? 'disabled aria-disabled="true"' : ''; ?>
                    type="submit">
                  <i class="fa fa-check me-1"></i> Aceptar
                </button>
              </form>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script src="../js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../js/busquedaClientes.js"></script>

  <script type="text/javascript">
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

  <?php include_once "pie.php"; ?>
</body>
</html>