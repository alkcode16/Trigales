<?php
  require_once("./Conexion/autorizacion.php");
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menú - TRIGALES DE ORO</title>
  <link rel="icon" type="image/png" href="logo 2016.png">

  <!-- Rutas locales y CDN de Bootstrap 5.3+ -->
  <!-- <link rel="stylesheet" href="css/bootstrap.min.css"> -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body, html {
      height: 100%;
      margin: 0;
      overflow-x: hidden;
      background-color: #121417;
      color: #e9ecef;
    }

    /* Estructura en dos columnas: Sidebar + Área dinámica */
    .wrapper {
      display: flex;
      height: 100vh;
      width: 100vw;
    }

    /* Barra Lateral Oscura */
    #sidebar {
      width: 265px;
      min-width: 265px;
      background-color: #0d0f12;
      border-right: 1px solid #2c3136;
      display: flex;
      flex-direction: column;
      overflow-y: auto;
      transition: all 0.3s ease;
    }

    #sidebar .sidebar-header {
      padding: 22px 15px;
      background-color: #08090b;
      text-align: center;
      border-bottom: 1px solid #2c3136;
    }

    #sidebar .nav-link {
      color: #adb5bd;
      padding: 11px 18px;
      border-radius: 10px;
      margin: 3px 12px;
      transition: 0.25s;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 500;
    }

    #sidebar .nav-link:hover,
    #sidebar .nav-link[aria-expanded="true"] {
      background-color: rgba(255, 193, 7, 0.15);
      color: #ffc107 !important;
    }

    #sidebar .nav-link.active-home {
      background-color: #ffc107;
      color: #121417 !important;
      font-weight: 700;
    }

    /* Submenús desplegables */
    .submenu {
      background-color: #16191d;
      margin: 2px 14px 6px 14px;
      border-radius: 8px;
      padding: 6px 0;
      border-left: 2px solid #ffc107;
    }

    .submenu a {
      color: #ced4da;
      padding: 8px 18px;
      display: block;
      text-decoration: none;
      font-size: 0.88rem;
      transition: 0.2s;
    }

    .submenu a:hover {
      background-color: rgba(255, 193, 7, 0.12);
      color: #ffc107;
      padding-left: 22px;
    }

    /* Contenedor derecho */
    #content {
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      height: 100vh;
      background-color: #121417;
      position: relative;
    }

    /* Tarjeta de bienvenida */
    .welcome-card {
      background-color: #1b1e22;
      border: 1px solid #2c3136;
    }

    /* Marco donde cargan las pantallas internas */
    iframe#mainFrame {
      width: 100%;
      height: 100%;
      border: none;
      background-color: #121417;
    }

    /* Responsivo para pantallas pequeñas */
    @media (max-width: 768px) {
      #sidebar {
        position: fixed;
        z-index: 1050;
        height: 100vh;
        margin-left: -265px;
      }
      #sidebar.show-sidebar {
        margin-left: 0;
      }
    }
  </style>
</head>

<body onload="deshabilitaRetroceso()">

  <div class="wrapper">
    
    <!-- =====================================================================
         MENÚ LATERAL FIJO EN MODO OSCURO
         ===================================================================== -->
    <nav id="sidebar">
      <div class="sidebar-header">
        <a href="#inicio" onclick="mostrarInicio()" class="text-decoration-none">
          <img src="./logo 2016.png" alt="Logo Trigales de Oro" width="56" class="mb-2 rounded shadow-sm"><br>
          <span class="fw-bold text-warning fs-6 tracking-wide">TRIGALES DE ORO</span>
        </a>
        <div class="mt-2">
          <span class="badge bg-dark border border-secondary text-light px-2 py-1 fw-normal">
            Usuario: <strong class="text-warning"><?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?></strong>
          </span>
        </div>
      </div>

      <ul class="nav flex-column mt-3 flex-grow-1">
        
        <!-- Inicio -->
        <li class="nav-item">
          <a class="nav-link active-home" id="btnInicio" href="#inicio" onclick="mostrarInicio()">
            <span>🏠 Inicio</span>
          </a>
        </li>

        <!-- Clientes -->
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="collapse" href="#menuClientes" role="button" aria-expanded="false">
            <span>👥 Clientes</span>
            <span class="small">▾</span>
          </a>
          <div class="collapse submenu" id="menuClientes">
            <a href="Clientes/Registro.php" target="mainFrame" onclick="abrirPantalla()">Registrar Clientes</a>
            <a href="Clientes/muestraClientes.php" target="mainFrame" onclick="abrirPantalla()">Mostrar todos los Clientes</a>
          </div>
        </li>

        <!-- Pasteles -->
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="collapse" href="#menuPasteles" role="button" aria-expanded="false">
            <span>🎂 Pasteles</span>
            <span class="small">▾</span>
          </a>
          <div class="collapse submenu" id="menuPasteles">
            <a href="Pasteles/Pasteles.php" target="mainFrame" onclick="abrirPantalla()">Registrar Pastel</a>
            <a href="Pasteles/muestraPasteles.php" target="mainFrame" onclick="abrirPantalla()">Mostrar todos los Pasteles</a>
            <a href="Rellenos/registroRellenos.php" target="mainFrame" onclick="abrirPantalla()">Registrar Relleno</a>
            <a href="Rellenos/muestraRellenos.php" target="mainFrame" onclick="abrirPantalla()">Mostrar Rellenos</a>
          </div>
        </li>

        <!-- Ventas -->
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="collapse" href="#menuVentas" role="button" aria-expanded="false">
            <span>🛒 Ventas</span>
            <span class="small">▾</span>
          </a>
          <div class="collapse submenu" id="menuVentas">
            <a href="VentaAClientes/elegir.php" target="mainFrame" onclick="abrirPantalla()">Hacer Venta a Clientes</a>
            <a href="./redireccionar.php" target="mainFrame" onclick="abrirPantalla()">Venta de Mostrador</a>
            <a href="Pasteles/ventas.php" target="mainFrame" onclick="abrirPantalla()">Mostrar Ventas</a>
          </div>
        </li>

        <!-- Salida -->
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="collapse" href="#menuSalida" role="button" aria-expanded="false">
            <span>📤 Salida</span>
            <span class="small">▾</span>
          </a>
          <div class="collapse submenu" id="menuSalida">
            <a href="Salida/salida.php" target="mainFrame" onclick="abrirPantalla()">Mostrar Salida</a>
            <a href="Salida/salidaReporte.php" target="mainFrame" onclick="abrirPantalla()">Descargar PDF</a>
          </div>
        </li>

        <!-- Detalle -->
        <li class="nav-item">
          <a class="nav-link" data-bs-toggle="collapse" href="#menuDetalle" role="button" aria-expanded="false">
            <span>📊 Detalle</span>
            <span class="small">▾</span>
          </a>
          <div class="collapse submenu" id="menuDetalle">
            <a href="Reportes/totalVentas.php" target="mainFrame" onclick="abrirPantalla()">Ventas del día</a>
          </div>
        </li>

      </ul>

      <!-- Acciones inferiores fijas -->
      <div class="p-3 border-top border-secondary border-opacity-25 d-grid gap-2">
        <a href="respaldo.php" target="mainFrame" onclick="abrirPantalla()" class="btn btn-outline-warning btn-sm fw-semibold">
          💾 Generar respaldo
        </a>
        <!-- <button type="button" class="btn btn-outline-danger btn-sm" onclick="myFunction2()">
          Cerrar sesión
        </button> -->
        <button
            type="button"
            class="btn btn-outline-danger btn-sm"
            data-bs-toggle="modal"
            data-bs-target="#modalCerrarSesion">

            Cerrar sesión
        </button>

      </div>
    </nav>

    <!-- =====================================================================
         ÁREA DE CONTENIDO DERECHO
         ===================================================================== -->
    <div id="content">
      
      <!-- Barra superior solo visible en celulares/tablets para abrir el menú -->
      <div class="d-md-none bg-black border-bottom border-secondary border-opacity-25 p-2 d-flex justify-content-between align-items-center">
        <button class="btn btn-outline-warning btn-sm" onclick="toggleSidebar()">☰ Menú</button>
        <span class="text-warning fw-bold small">TRIGALES DE ORO</span>
      </div>

      <!-- Pantalla de Bienvenida (se oculta al abrir cualquier módulo) -->
      <div id="pantallaBienvenida" class="container my-auto py-5">
        <div class="row justify-content-center">
          <div class="col-12 col-md-8 col-lg-6">
            <div class="card welcome-card shadow-lg rounded-4 p-4 p-md-5 text-center">
              
              <p class="text-secondary mb-2">
                Bienvenido Usuario <strong class="text-warning">"<?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?>"</strong>
              </p>
              
              <h1 class="fw-bold text-white mb-4">TRIGALES DE ORO ®</h1>
              
              <div class="my-3">
                <a href="ds/ea.php" target="mainFrame" onclick="abrirPantalla()">
                  <img src="logo 2016.png" width="180" alt="Logo Trigales de Oro" class="img-fluid rounded-3 shadow">
                </a>
              </div>

              <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-2 fs-6">
                  ¡EL SABOR DE LA CALIDAD!
                </span>
              </div>

            </div>
          </div>
        </div>
      </div>

      <!-- Iframe donde cargan todas tus páginas sin perder el menú lateral -->
      <iframe id="mainFrame" name="mainFrame" style="display: none;"></iframe>

    </div>
  </div>

  <!-- Scripts locales y CDN -->
  <script src="js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <?php if (file_exists("funciones/funciones.php")) include_once("funciones/funciones.php"); ?>

  <script type="text/javascript">
    function abrirPantalla() {
      document.getElementById('pantallaBienvenida').style.display = 'none';
      document.getElementById('mainFrame').style.display = 'block';
      document.getElementById('btnInicio').classList.remove('active-home');
      // Cierra el sidebar automáticamente en móviles
      document.getElementById('sidebar').classList.remove('show-sidebar');
    }

    function mostrarInicio() {
      document.getElementById('mainFrame').style.display = 'none';
      document.getElementById('pantallaBienvenida').style.display = 'block';
      document.getElementById('btnInicio').classList.add('active-home');
      document.getElementById('sidebar').classList.remove('show-sidebar');
    }

    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('show-sidebar');
    }

    // Temporizador original de salida automática (17:16:30)
    window.onload = function Salida() {
      var tiempo = hora();
      if (tiempo > 0) {
        setTimeout(ejecutar, tiempo);
      }
    };

    function hora() {
      var horaActual = new Date();
      var horaProgramada = new Date();
      horaProgramada.setHours(17);
      horaProgramada.setMinutes(16);
      horaProgramada.setSeconds(30);
      horaProgramada.setMilliseconds(0);
      return horaProgramada.getTime() - horaActual.getTime();
    }

    function ejecutar() {
      window.location = "Salida/salidaReporte.php";
    }
  </script>
  <?php include_once("./shared/modal-confirmacion.php"); ?>
</body>
</html>