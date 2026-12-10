<?php
  include_once("../Conexion/autorizacion.php");
  include_once("../Conexion/base_de_datos.php");

  if (!isset($_GET["id"])) {
    header("Location: ./muestraRellenos.php");
    exit();
  }

  $id = $_GET["id"];
  $sentencia = $conexion->prepare("SELECT * FROM rellenos WHERE id = ?");
  $sentencia->execute([$id]);
  $relleno = $sentencia->fetch(PDO::FETCH_OBJ);

  if ($relleno === FALSE) {
    echo "<div class='alert alert-danger m-4'>¡No existe algún relleno con ese ID!</div>";
    exit();
  }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editar Relleno - Trigales de Oro</title>
  <link rel="icon" type="image/png" href="../logo 2016.png">
  
  <!-- Rutas locales y CDN de Bootstrap 5.3+ (necesario para data-bs-theme="dark") -->
  <link rel="stylesheet" href="../css/bootstrap.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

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
  </style>
</head>
<body>

  <!-- Barra superior oscura -->
  <nav class="navbar navbar-dark bg-black border-bottom border-secondary border-opacity-25 shadow-sm mb-4">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="../index.php">
        <img src="../logo 2016.png" alt="Logo" width="32" height="32" class="rounded">
        <span class="fw-bold text-warning">TRIGALES DE ORO</span>
      </a>
    </div>
  </nav>

  <!-- Contenedor principal -->
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-12 col-md-8 col-lg-5">
        
        <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">
          
          <!-- Cabecera de tarjeta -->
          <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4">
            <h5 class="mb-0 text-light">
              Editar Relleno: <span class="text-warning"><?php echo htmlspecialchars($relleno->nombreRelleno); ?></span>
            </h5>
          </div>

          <!-- Cuerpo del formulario -->
          <div class="card-body p-4">
            <form method="post" action="guardarDatosEditados.php">
              <input type="hidden" name="id" value="<?php echo htmlspecialchars($relleno->id); ?>">

              <!-- Descripción -->
              <div class="mb-3">
                <label for="nombre" class="form-label fw-semibold text-light text-opacity-75">Descripción del relleno</label>
                <input 
                  type="text" 
                  id="nombre" 
                  name="nombre" 
                  class="form-control form-control-lg bg-dark text-white border-secondary" 
                  value="<?php echo htmlspecialchars($relleno->nombreRelleno); ?>" 
                  required
                >
              </div>

              <!-- Precio -->
              <div class="mb-4">
                <label for="precio" class="form-label fw-semibold text-light text-opacity-75">Precio</label>
                <div class="input-group input-group-lg">
                  <span class="input-group-text bg-black text-warning border-secondary fw-bold">$</span>
                  <input 
                    type="text" 
                    id="precio" 
                    name="precio" 
                    class="form-control bg-dark text-white border-secondary" 
                    value="<?php echo htmlspecialchars($relleno->precio); ?>" 
                    maxlength="7" 
                    onkeypress="return soloNumeros(event)" 
                    required
                  >
                </div>
                <div class="form-text text-secondary">Ingresa el costo adicional por este relleno.</div>
              </div>

              <!-- Botones -->
              <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-3 border-top border-secondary border-opacity-25">
                <a class="btn btn-outline-light px-4" href="./muestraRellenos.php">
                  Cancelar
                </a>
                <button class="btn btn-warning px-4 fw-bold text-dark" type="submit">
                  Guardar cambios
                </button>
              </div>
            </form>
          </div>

        </div>

      </div>
    </div>
  </div>

  <!-- Scripts locales y de validación -->
  <script src="../js/bootstrap.bundle.min.js"></script>
  <?php if (file_exists("../funciones/funciones.php")) include_once("../funciones/funciones.php"); ?>
  <script>
    if (typeof soloNumeros !== 'function') {
      function soloNumeros(evt) {
        const charCode = (evt.which) ? evt.which : evt.keyCode;
        if (charCode !== 46 && charCode > 31 && (charCode < 48 || charCode > 57)) {
          return false;
        }
        return true;
      }
    }
  </script>
</body>
</html>