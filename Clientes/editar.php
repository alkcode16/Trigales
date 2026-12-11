<?php

	require_once("../Conexion/autorizacion.php");
	require_once("../Conexion/base_de_datos.php");

	if (!isset($_GET["id"])) {
		exit();
	}

	$id = $_GET["id"];

	$sentencia = $conexion->prepare(
		"SELECT * FROM clientes WHERE id_nombre = ?"
	);

	$sentencia->execute([$id]);

	$cliente = $sentencia->fetch(PDO::FETCH_OBJ);

	if ($cliente === FALSE) {
		echo "¡No existe algún cliente con ese ID!";
		exit();
	}

?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        Editar Cliente - TRIGALES DE ORO
    </title>

    <link rel="icon"
          type="image/png"
          href="../logo 2016.png">

    <link rel="stylesheet"
          href="../css/bootstrap.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{
            background-color:#121417;
            color:#e9ecef;
        }

        .card-dark-custom{
            background-color:#1b1e22;
            border:1px solid #2c3136;
        }

        .form-control:focus,
        .form-select:focus{
            border-color:#ffc107;
            box-shadow:0 0 0 .25rem rgba(255,193,7,.20);
        }

        .uppercase-input{
            text-transform:uppercase;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-dark bg-black border-bottom border-secondary border-opacity-25 shadow-sm mb-4">

    <div class="container">

        <a class="navbar-brand d-flex align-items-center gap-2"
           href="../Menu2.php">

            <img src="../logo 2016.png"
                 alt="Logo"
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
                <?php echo htmlspecialchars($_SESSION['user'] ?? ''); ?>
            </strong>

        </span>

    </div>

</nav>

<div class="container py-3 pb-5">

    <div class="row justify-content-center">

        <div class="col-12 col-md-10 col-lg-7">

            <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">

                <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4">

                    <h5 class="mb-0 text-light">

                        Editar Cliente

                        <span class="text-warning fs-6 fw-normal ms-2">
                            | <?php echo htmlspecialchars($cliente->nombre); ?>
                        </span>

                    </h5>

                </div>

                <div class="card-body p-4">

                    <form method="post"
                          action="guardarDatosEditados.php">

                        <input type="hidden"
                               name="id"
                               value="<?php echo $cliente->id_nombre; ?>">

                        <div class="row g-3">

                            <!-- Nombre -->

                            <div class="col-12">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Nombre completo / Razón social

                                    <span class="text-warning">*</span>

                                </label>

                                <input
                                    type="text"
                                    name="nombre"
                                    maxlength="50"
                                    required
                                    class="form-control bg-dark text-white border-secondary uppercase-input"
                                    value="<?php echo htmlspecialchars($cliente->nombre); ?>"
                                    onkeyup="this.value=this.value.toUpperCase();">

                            </div>

                            <!-- RFC -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    RFC

                                    <span class="text-warning">*</span>

                                </label>

                                <input
                                    type="text"
                                    name="rfc"
                                    maxlength="13"
                                    required
                                    class="form-control bg-dark text-white border-secondary uppercase-input"
                                    value="<?php echo htmlspecialchars($cliente->rfc); ?>"
                                    onkeyup="this.value=this.value.toUpperCase();">

                            </div>

                            <!-- Tipo de pago -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Tipo de Pago

                                    <span class="text-warning">*</span>

                                </label>

                                <select
                                    name="tipo_pago"
                                    class="form-select bg-dark text-white border-secondary"
                                    required>

                                    <option value="CONTADO"
                                        <?= strtoupper($cliente->tipo_pago) == 'CONTADO' ? 'selected' : '' ?>>
                                        CONTADO
                                    </option>

                                    <option value="CREDITO"
                                        <?= strtoupper($cliente->tipo_pago) == 'CREDITO' ? 'selected' : '' ?>>
                                        CRÉDITO
                                    </option>

                                </select>

                            </div>

                            <!-- Dirección -->

                            <div class="col-12">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Dirección

                                    <span class="text-warning">*</span>

                                </label>

                                <input
                                    type="text"
                                    name="dir"
                                    required
                                    maxlength="100"
                                    class="form-control bg-dark text-white border-secondary uppercase-input"
                                    value="<?php echo htmlspecialchars($cliente->dir); ?>"
                                    onkeyup="this.value=this.value.toUpperCase();">

                            </div>

                            <!-- Clasificación -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Clasificación

                                    <span class="text-warning">*</span>

                                </label>

                                <select
                                    name="clasif"
                                    class="form-select bg-dark text-white border-secondary"
                                    required>

                                    <option value="1" <?= $cliente->clasif == 1 ? 'selected' : '' ?>>1</option>
                                    <option value="2" <?= $cliente->clasif == 2 ? 'selected' : '' ?>>2</option>
                                    <option value="3" <?= $cliente->clasif == 3 ? 'selected' : '' ?>>3</option>
                                    <option value="4" <?= $cliente->clasif == 4 ? 'selected' : '' ?>>4</option>
                                    <option value="5" <?= $cliente->clasif == 5 ? 'selected' : '' ?>>5</option>

                                </select>

                            </div>

                            <!-- Ruta -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Ruta

                                    <span class="text-warning">*</span>

                                </label>

                                <select
                                    name="ruta"
                                    class="form-select bg-dark text-white border-secondary"
                                    required>

                                    <option value="1"
                                        <?= $cliente->ruta == 1 ? 'selected' : '' ?>>

                                        Ruta 1

                                    </option>

                                    <option value="2"
                                        <?= $cliente->ruta == 2 ? 'selected' : '' ?>>

                                        Ruta 2

                                    </option>

                                </select>

                            </div>

                            <!-- Observaciones -->

                            <div class="col-12">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Observaciones

                                </label>

                                <input
                                    type="text"
                                    name="obs"
                                    maxlength="50"
                                    class="form-control bg-dark text-white border-secondary uppercase-input"
                                    value="<?php echo htmlspecialchars($cliente->obs); ?>"
                                    onkeyup="this.value=this.value.toUpperCase();">

                            </div>

                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-4 mt-4 border-top border-secondary border-opacity-25">

                            <a
                                class="btn btn-outline-light px-4"
                                href="./muestraClientes.php">

                                Cancelar

                            </a>

                            <button
                                type="submit"
                                class="btn btn-warning fw-bold text-dark px-4">

                                Guardar Cambios

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="../js/bootstrap.bundle.min.js"></script>

</body>

</html>