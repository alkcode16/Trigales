<?php

    session_start();

    require_once("./Conexion/base_de_datos.php");

    $mostrarModal = $_SESSION['mostrarModal'] ?? false;
    $modalTipo    = $_SESSION['modalTipo'] ?? '';
    $modalTitulo  = $_SESSION['modalTitulo'] ?? '';
    $modalMensaje = $_SESSION['modalMensaje'] ?? '';
    $modalBoton   = $_SESSION['modalBoton'] ?? 'Aceptar';

    unset($_SESSION['mostrarModal']);
    unset($_SESSION['modalTipo']);
    unset($_SESSION['modalTitulo']);
    unset($_SESSION['modalMensaje']);
    unset($_SESSION['modalBoton']);

?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>TRIGALES DE ORO</title>

    <link rel="icon"
          type="image/png"
          href="logo 2016.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>

        body{
            background-color:#121417;
            color:#e9ecef;
            min-height:100vh;
        }

        .login-container{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:20px;
        }

        .login-card{
            width:100%;
            max-width:450px;
            background-color:#1b1e22;
            border:1px solid #2c3136;
        }

        .logo{
            width:120px;
            height:auto;
        }

        .form-control{
            background-color:#121417;
            border:1px solid #2c3136;
            color:#fff;
        }

        .form-control:focus{
            background-color:#121417;
            color:#fff;
            border-color:#ffc107;
            box-shadow:0 0 0 .25rem rgba(255,193,7,.15);
        }

        .form-control::placeholder{
            color:#6c757d;
        }

        .check-pass{
            cursor:pointer;
        }

    </style>

    <script>

        function myFunction() {

            const x = document.getElementById('passw');

            if (x.type === 'password') {
                x.type = 'text';
            } else {
                x.type = 'password';
            }

        }

    </script>

</head>

<body>

    <div class="login-container">

        <div class="card login-card shadow-lg rounded-4">

            <div class="card-header bg-black border-bottom border-secondary border-opacity-25 text-center py-4">

                <img src="logo 2016.png"
                     alt="Trigales de Oro"
                     class="logo mb-3">

                <h2 class="text-warning fw-bold mb-0">
                    TRIGALES DE ORO
                </h2>

            </div>

            <div class="card-body p-4 p-md-5">

                <h4 class="text-center text-light mb-4 fw-bold">
                    Inicio de Sesión
                </h4>

                <form action="validar.php" method="post">

                    <div class="mb-3">

                        <label class="form-label text-secondary">
                            Usuario
                        </label>

                        <input
                            type="text"
                            maxlength="50"
                            name="user"
                            class="form-control"
                            placeholder="Ingrese el nombre de usuario"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label text-secondary">
                            Contraseña
                        </label>

                        <input
                            type="password"
                            maxlength="100"
                            name="passw"
                            id="passw"
                            class="form-control"
                            placeholder="Ingrese la contraseña"
                            required>

                    </div>

                    <div class="form-check mb-4">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="verPassword"
                            onclick="myFunction()">

                        <label class="form-check-label check-pass"
                               for="verPassword">

                            Mostrar contraseña

                        </label>

                    </div>

                    <div class="d-grid">

                        <button
                            type="submit"
                            name="enviar"
                            class="btn btn-warning text-dark fw-bold py-2">

                            <i class="fa fa-right-to-bracket me-2"></i>
                            Iniciar sesión

                        </button>

                    </div>

                </form>

            </div>

            <div class="card-footer text-center bg-black border-top border-secondary border-opacity-25 py-3">

                <small class="text-secondary">
                    © <?php echo date('Y'); ?> Trigales de Oro
                </small>

            </div>

        </div>

    </div>

    <?php include_once("./shared/modal-respuesta.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>