<?php
	require_once("../Conexion/autorizacion.php");
	require("../Conexion/base_de_datos.php");
	include_once "encabezado.php";

	if (!isset($_SESSION["carrito"])) {
		$_SESSION["carrito"] = [];
	}

	$granTotal = 0;
	$piezasVen = 0;

	$sentencia = $conexion->prepare("SELECT * FROM rellenos");
	$sentencia->execute();
	$rellenos = $sentencia->fetchAll(PDO::FETCH_OBJ);
	$mostrarModal = false;
	$modalTipo    = "info";
	$modalTitulo  = "";
	$modalMensaje = "";


if (isset($_GET["status"])) {
    $mostrarModal = true;

    switch ($_GET["status"]) {
        case "1":
            $modalTipo    = "success";
            $modalTitulo  = "¡Venta Realizada!";
            $modalMensaje = "La venta se registró correctamente en el sistema.";
            break;
        case "2":
            $modalTipo    = "info";
            $modalTitulo  = "Venta Cancelada";
            $modalMensaje = "Se canceló la venta y se limpió el carrito.";
            break;
        case "3":
            $modalTipo    = "info";
            $modalTitulo  = "Producto Quitados";
            $modalMensaje = "El producto fue quitado de la lista de venta.";
            break;
        case "4":
            $modalTipo    = "warning";
            $modalTitulo  = "Producto No Encontrado";
            $modalMensaje = "El pastel que buscas no existe en el catálogo.";
            break;
        case "5":
            $modalTipo    = "warning";
            $modalTitulo  = "Producto Agotado";
            $modalMensaje = "No hay existencia disponible para el producto seleccionado.";
            break;
        default:
            $modalTipo    = "danger";
            $modalTitulo  = "Error en la Venta";
            $modalMensaje = "Algo salió mal mientras se realizaba la venta.";
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vender - TRIGALES DE ORO</title>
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
        Bienvenido: <strong class="text-warning"><?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?></strong>
      </span>
    </div>
  </nav>

  <!-- Contenedor principal -->
  <div class="container-fluid px-3 px-md-4 pb-5">
    <div class="row justify-content-center">
      <div class="col-12 col-xl-11">

        <!-- Alertas por parámetro status -->
        <?php
        if (isset($_GET["status"])) {
            if ($_GET["status"] === "1") {
        ?>
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                  <i class="fa fa-check-circle me-2"></i>
                  <strong>¡Correcto!</strong> Venta realizada correctamente.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php
            } elseif ($_GET["status"] === "2") {
        ?>
                <div class="alert alert-info alert-dismissible fade show shadow-sm mb-4" role="alert">
                  <i class="fa fa-info-circle me-2"></i>
                  <strong>Venta cancelada.</strong>
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php
            } elseif ($_GET["status"] === "3") {
        ?>
                <div class="alert alert-info alert-dismissible fade show shadow-sm mb-4" role="alert">
                  <i class="fa fa-info-circle me-2"></i>
                  <strong>¡Ok!</strong> Producto quitado de la lista.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php
            } elseif ($_GET["status"] === "4") {
        ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                  <i class="fa fa-exclamation-triangle me-2"></i>
                  <strong>Error:</strong> El producto que buscas no existe.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php
            } elseif ($_GET["status"] === "5") {
        ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                  <i class="fa fa-exclamation-triangle me-2"></i>
                  <strong>Error:</strong> El producto está agotado.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php
            } else {
        ?>
                <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
                  <i class="fa fa-times-circle me-2"></i>
                  <strong>Error:</strong> Algo salió mal mientras se realizaba la venta.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
        <?php
            }
        }
        ?>

        <!-- Tarjeta 1: Agregar producto al carrito -->
        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden mb-4">
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
            <h4 class="mb-0 text-light fw-bold">
              Vender <span class="text-warning fs-6 fw-normal ms-2">| Trigales de Oro</span>
            </h4>
            <a class="btn btn-outline-light btn-sm px-3" onclick="myFunction()">
              <i class="fa fa-arrow-left me-1"></i> Volver al Menú Principal
            </a>
          </div>

          <div class="card-body p-3 p-md-4">
            <form method="post" action="agregarAlCarrito.php">
              <div class="row g-3">

                <!-- Nombre del pastel -->
                <div class="col-12">
                  <label for="codigo" class="form-label fw-semibold text-light text-opacity-75">
                    Ingrese el Nombre del Pastel: <span class="text-warning">*</span>
                  </label>
                  <input
                    autocomplete="on"
                    autofocus
                    class="form-control form-control-lg bg-dark text-white border-secondary uppercase-input"
                    name="codigo"
                    required
                    type="text"
                    id="codigo"
                    placeholder="ESCRIBE EL NOMBRE DE PRODUCTO"
                    onkeyup="this.value=this.value.toUpperCase();"
                  >
                </div>

                <!-- Cantidad -->
                <div class="col-12 col-sm-6 col-lg-2">
                  <label for="cantidad" class="form-label fw-semibold text-light text-opacity-75">
                    Cantidad <span class="text-warning">*</span>
                  </label>
                  <input
                    type="text"
                    class="form-control bg-dark text-white border-secondary"
                    name="cantidad"
                    id="cantidad"
                    value=""
                    placeholder="CANTIDAD"
                    onkeypress="return soloNumeros(event)"
                    maxlength="3"
                    required
                  >
                </div>

                <!-- Texto opcional -->
                <div class="col-12 col-sm-6 col-lg-2">
                  <label for="texto" class="form-label fw-semibold text-light text-opacity-75">
                    Texto <span class="text-secondary fw-normal">(Opcional)</span>
                  </label>
                  <input
                    type="text"
                    id="texto"
                    class="form-control bg-dark text-white border-secondary uppercase-input"
                    name="texto"
                    maxlength="25"
                    placeholder="TEXTO"
                    onkeyup="this.value=this.value.toUpperCase();"
                  >
                </div>

                <!-- Rellenos / cubiertos -->
                <div class="col-12 col-sm-6 col-lg-3">
                  <label for="relleno" class="form-label fw-semibold text-light text-opacity-75">
                    Rellenos / cubiertos:
                  </label>
                  <select id="relleno" name="relleno" class="form-select bg-dark text-white border-secondary">
                    <option disabled>--Relleno de : --</option>
                    <option value="0" selected>Sin relleno</option>
                    <?php foreach ($rellenos as $relleno): ?>
                      <option value="<?php echo htmlspecialchars($relleno->id); ?>">
                        <?php echo htmlspecialchars($relleno->nombreRelleno); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <!-- Cantidad de barquillos -->
                <div class="col-12 col-sm-6 col-lg-3">
                  <label for="barquillo" class="form-label fw-semibold text-light text-opacity-75">
                    Cant. barq:
                  </label>
                  <select id="barquillo" name="barquillo" class="form-select bg-dark text-white border-secondary">
                    <option disabled>--Escoja una opcion: --</option>
                    <option selected>Sin barquillos</option>
                    <option>13</option>
                    <option>14</option>
                  </select>
                </div>

                <!-- Botón agregar -->
                <div class="col-12 col-lg-2 d-flex align-items-end">
                  <button class="btn btn-warning w-100 fw-bold text-dark" type="submit" name="aceptar" value="Agregar">
                    <i class="fa fa-plus me-1"></i> Agregar
                  </button>
                </div>

              </div>
            </form>
          </div>
        </div>

        <!-- Tarjeta 2: Carrito y totales -->
        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden mb-4">
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4">
            <h5 class="mb-0 text-light fw-bold">Detalle de Productos en Venta</h5>
          </div>

          <div class="card-body p-3 p-md-4">
            <div class="table-responsive mb-4">
              <table class="table table-bordered table-striped table-hover table-dark-custom align-middle mb-0">
                <thead class="text-center">
                  <tr>
                    <th>Cantidad</th>
                    <th>Producto vendido</th>
                    <th>Precio venta</th>
                    <th>Total</th>
                    <th>Quitar</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($_SESSION["carrito"])): ?>
                    <tr>
                      <td colspan="5" class="text-center py-4 text-secondary">
                        No hay productos agregados en la venta actual.
                      </td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($_SESSION["carrito"] as $indice => $producto):
                      $granTotal += $producto->total;
                      $piezasVen += $producto->cantidad;
                    ?>
                      <tr>
                        <td class="text-center fw-bold text-warning"><?php echo htmlspecialchars($producto->cantidad); ?></td>
                        <td class="fw-semibold text-white"><?php echo htmlspecialchars($producto->pastel); ?></td>
                        <td class="text-center">$<?php echo htmlspecialchars($producto->p_menudeo); ?></td>
                        <td class="text-center fw-bold text-success">$<?php echo htmlspecialchars($producto->total); ?></td>
                        <td class="text-center">
                          <a
                            class="btn btn-outline-danger btn-sm"
                            href="quitarDelCarrito.php?indice=<?php echo urlencode($indice); ?>"
                            title="Quitar producto"
                          >
                            <i class="fa fa-trash"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>

            <!-- Totales destacados -->
            <div class="row g-3">
              <div class="col-12 col-sm-6">
                <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-secondary border-opacity-25">
                  <div class="text-secondary small text-uppercase fw-semibold">Total a Pagar</div>
                  <div class="fs-3 fw-bold text-warning">$ <?php echo htmlspecialchars($granTotal); ?></div>
                </div>
              </div>
              <div class="col-12 col-sm-6">
                <div class="p-3 rounded-3 bg-black bg-opacity-50 border border-secondary border-opacity-25">
                  <div class="text-secondary small text-uppercase fw-semibold">Total Piezas</div>
                  <div class="fs-3 fw-bold text-light"><?php echo htmlspecialchars($piezasVen); ?></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Tarjeta 3: Datos de la nota y cierre de venta -->
        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden mb-4">
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4">
            <h5 class="mb-0 text-light fw-bold">Ingrese los datos de la nota</h5>
          </div>

          <div class="card-body p-3 p-md-4">
            <form action="./terminarVenta.php" method="POST">
              <div class="row g-3">

                <div class="col-12 col-md-6">
                  <label for="cliente_nota" class="form-label fw-semibold text-light text-opacity-75">
                    Nombre del Cliente <span class="text-warning">*</span>
                  </label>
                  <input
                    id="cliente_nota"
                    class="form-control bg-dark text-white border-secondary uppercase-input"
                    type="text"
                    name="cliente"
                    placeholder="INGRESE EL NOMBRE DEL CLIENTE"
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <div class="col-12 col-md-6">
                  <label for="rfc_nota" class="form-label fw-semibold text-light text-opacity-75">
                    RFC del Cliente <span class="text-warning">*</span>
                  </label>
                  <input
                    id="rfc_nota"
                    class="form-control bg-dark text-white border-secondary uppercase-input"
                    maxlength="13"
                    type="text"
                    name="rfc"
                    placeholder="INGRESE EL RFC DEL CLIENTE"
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <div class="col-12">
                  <label for="dir_nota" class="form-label fw-semibold text-light text-opacity-75">
                    Dirección del Cliente <span class="text-warning">*</span>
                  </label>
                  <input
                    id="dir_nota"
                    class="form-control bg-dark text-white border-secondary uppercase-input"
                    type="text"
                    name="dir"
                    placeholder="INGRESE LA DIRECCIÓN DEL CLIENTE"
                    onkeyup="this.value=this.value.toUpperCase();"
                    required
                  >
                </div>

                <div class="col-12 col-md-8">
                  <label for="obs_nota" class="form-label fw-semibold text-light text-opacity-75">
                    Observaciones <span class="text-secondary fw-normal">(Opcional)</span>
                  </label>
                  <input
                    id="obs_nota"
                    class="form-control bg-dark text-white border-secondary uppercase-input"
                    maxlength="30"
                    type="text"
                    name="obs"
                    placeholder="OBSERVACIONES"
                    onkeyup="this.value=this.value.toUpperCase();"
                  >
                </div>

                <div class="col-12 col-md-4">
                  <label for="pago_nota" class="form-label fw-semibold text-light text-opacity-75">
                    Tipo de Pago
                  </label>
                  <select id="pago_nota" class="form-select bg-dark text-white border-secondary" name="pago">
                    <option value="CONTADO" selected>CONTADO</option>
                    <option value="CREDITO">CREDITO</option>
                  </select>
                </div>

              </div>

              <input name="total" type="hidden" value="<?php echo htmlspecialchars($granTotal); ?>">
              <input name="piezasVen" type="hidden" value="<?php echo htmlspecialchars($piezasVen); ?>">

			  <?php $carritoVacio = empty($_SESSION["carrito"]); ?>
              <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 pt-4 mt-4 border-top border-secondary border-opacity-25">
				<a href="./cancelarVenta.php" class="btn btn-outline-danger px-4">
						<i class="fa fa-ban me-1"></i> Cancelar venta
					</a>
					<button
						type="submit"
						id="btnTerminarVenta"
						class="btn <?php echo $carritoVacio ? 'btn-secondary' : 'btn-success'; ?> px-4 fw-bold"
						<?php echo $carritoVacio ? 'disabled aria-disabled="true"' : ''; ?>
						title="<?php echo $carritoVacio ? 'Agrega al menos un producto al carrito para terminar la venta' : 'Finalizar venta'; ?>"
					>
						<i class="fa fa-check-circle me-1"></i> Terminar venta
					</button>
                </div>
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
  <!-- <script src="../js/busquedaPasteles.js"></script> -->

  <script type="text/javascript">
    if (typeof soloNumeros !== 'function') {
      function soloNumeros(evt) {
        var charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode > 31 && (charCode < 48 || charCode > 57)) {
          return false;
        }
        return true;
      }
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

    (function () {
      var formVenta = document.getElementById("formTerminarVenta");
      var btnTerminar = document.getElementById("btnTerminarVenta");
      var carritoVacio = <?php echo $carritoVacio ? 'true' : 'false'; ?>;

      if (formVenta) {
        formVenta.addEventListener("submit", function (e) {
          if (carritoVacio || (btnTerminar && btnTerminar.disabled)) {
            e.preventDefault();
          }
        });
      }
    })();

  </script>

  <?php include_once "pie.php"; ?>
</body>
</html>