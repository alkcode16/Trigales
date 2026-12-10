<?php
session_start();

require_once("../Conexion/base_de_datos.php");

// Variables para el modal
$mostrarModal = false;
$modalTipo = "";
$modalTitulo = "";
$modalMensaje = "";
$modalBoton = "Aceptar";

if ($_SESSION['user'] == null || $_SESSION['user'] == '') {
    echo '<br><br>';
    echo '<center>Usted no tiene autorización</center>';
    echo '<br><br>';
    echo '<center>Inicie sesión de forma correcta</center>';
    echo '<br><br>';
    echo '<center><a href="../index.php">Iniciar sesión</a></center>';
    die();
}

if (isset($_POST['si'])) {

    require_once("../Conexion/conexion.php");

    try {

        $sql = "
            UPDATE pastelesstock
            SET stockRuta1 = 0,
                stockRuta2 = 0
        ";

        $stmt = $conexion->prepare($sql);

        if ($stmt->execute()) {

            $mostrarModal = true;
            $modalTipo = "success";
            $modalTitulo = "Día finalizado";
            $modalMensaje = "Los valores de Ruta 1 y Ruta 2 fueron reiniciados correctamente.";
            $modalBoton = "Aceptar";

        } else {

            $mostrarModal = true;
            $modalTipo = "danger";
            $modalTitulo = "Error";
            $modalMensaje = "No fue posible reiniciar los valores.";
            $modalBoton = "Cerrar";
        }

    } catch (PDOException $e) {

        $mostrarModal = true;
        $modalTipo = "danger";
        $modalTitulo = "Error de base de datos";
        $modalMensaje = $e->getMessage();
        $modalBoton = "Cerrar";
    }
}

if (isset($_POST['no'])) {
    header("Location: salida.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Confirmar cierre de día - TRIGALES DE ORO</title>

    <link rel="icon" type="image/png" href="../logo 2016.png">

    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>

        body{
            background-color:#121417;
            color:#e9ecef;
        }

        .card-dark-custom{
            background-color:#1b1e22;
            border:1px solid #2c3136;
        }

        .warning-icon{
            font-size:5rem;
            color:#ffc107;
        }

        .btn-opcion{
            min-width:220px;
        }

    </style>

</head>

<body>

    <nav class="navbar navbar-dark bg-black border-bottom border-secondary border-opacity-25 shadow-sm mb-5">

        <div class="container">

            <a class="navbar-brand d-flex align-items-center gap-2"
               href="../Menu2.php">

                <img src="../logo 2016.png"
                     width="32"
                     height="32"
                     class="rounded">

                <span class="fw-bold text-warning">
                    TRIGALES DE ORO
                </span>

            </a>

            <span class="badge bg-dark border border-secondary text-light px-3 py-2">
                Conectado:
                <strong class="text-warning">
                    <?php echo htmlspecialchars($_SESSION['user']); ?>
                </strong>
            </span>

        </div>

    </nav>

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-md-10 col-lg-8">

                <div class="card card-dark-custom shadow-lg rounded-4">

                    <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3">

                        <h4 class="mb-0 text-center text-warning fw-bold">
                            Confirmación de cierre de día
                        </h4>

                    </div>

                    <div class="card-body text-center p-5">

                        <i class="fas fa-triangle-exclamation warning-icon mb-4"></i>

                        <h2 class="fw-bold text-warning">
                            ¿ESTÁ SEGURO(A)?
                        </h2>

                        <p class="fs-5 mt-4">
                            Está a punto de finalizar el día de trabajo.
                        </p>

                        <div class="alert alert-warning mt-4">

                            <strong>Importante:</strong><br>

                            Si continúa, los valores de:

                            <ul class="mb-0 mt-2 text-start">
                                <li>Stock Ruta 1</li>
                                <li>Stock Ruta 2</li>
                            </ul>

                            serán reiniciados a <strong>0</strong>.

                        </div>

                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>"
                              method="post"
                              class="mt-5">

                            <div class="d-flex flex-column flex-md-row justify-content-center gap-3">

                                <button type="submit"
                                        name="si"
                                        class="btn btn-danger btn-lg btn-opcion">

                                    <i class="fa fa-check me-2"></i>
                                    Sí, terminar día

                                </button>

                                <button type="submit"
                                        name="no"
                                        class="btn btn-outline-light btn-lg btn-opcion">

                                    <i class="fa fa-times me-2"></i>
                                    Cancelar

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <?php include_once("../shared/modal-respuesta.php"); ?>

    <?php if ($mostrarModal && $modalTipo === "success"): ?>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            var modalEl = document.getElementById('modalNotificacion');

            if (modalEl) {

                modalEl.addEventListener('hidden.bs.modal', function () {

                    window.location.href = "salida.php";

                });

            }

        });
    </script>

    <?php endif; ?>

    <script src="../js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>