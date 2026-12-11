<?php

require_once("../Conexion/autorizacion.php");
require_once("../Conexion/base_de_datos.php");

if (!isset($_GET["id"])) {
    exit();
}

$id = $_GET["id"];

$sentencia = $conexion->prepare(
    "SELECT * FROM pasteles WHERE id_producto = ?"
);

$sentencia->execute([$id]);

$pastel = $sentencia->fetch(PDO::FETCH_OBJ);

if ($pastel === false) {

    echo "¡No existe un pastel con ese ID!";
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
        Editar Pastel - TRIGALES DE ORO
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

        .form-control:focus{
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

        <div class="col-12 col-md-10 col-lg-8">

            <div class="card card-dark-custom shadow-lg rounded-4 overflow-hidden">

                <div class="card-header bg-black bg-opacity-50 border-bottom border-secondary border-opacity-25 py-3 px-4">

                    <h5 class="mb-0 text-light">

                        Editar Pastel

                        <span class="text-warning fs-6 fw-normal ms-2">

                            | <?php echo htmlspecialchars($pastel->pastel); ?>

                        </span>

                    </h5>

                </div>

                <div class="card-body p-4">

                    <form method="post"
                          action="guardarDatosEditados.php">

                        <input
                            type="hidden"
                            name="id_producto"
                            value="<?php echo $pastel->id_producto; ?>">

                        <div class="row g-3">

                            <!-- Nombre -->

                            <div class="col-12">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Nombre del Pastel

                                    <span class="text-warning">*</span>

                                </label>

                                <input
                                    required
                                    name="pastel"
                                    type="text"
                                    maxlength="100"
                                    class="form-control bg-dark text-white border-secondary uppercase-input"
                                    value="<?php echo htmlspecialchars($pastel->pastel); ?>"
                                    onkeyup="this.value=this.value.toUpperCase();">

                            </div>

                            <!-- Línea -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Línea

                                    <span class="text-warning">*</span>

                                </label>

                                <input
                                    required
                                    name="linea"
                                    type="text"
                                    maxlength="50"
                                    class="form-control bg-dark text-white border-secondary uppercase-input"
                                    value="<?php echo htmlspecialchars($pastel->linea); ?>"
                                    onkeyup="this.value=this.value.toUpperCase();">

                            </div>

                            <!-- Precio Mayoreo -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Precio Mayoreo

                                </label>

                                <input
                                    required
                                    name="p_mayoreo"
                                    type="number"
                                    step="0.01"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?php echo $pastel->p_mayoreo; ?>">

                            </div>

                            <!-- Precio Medio -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Precio Medio

                                </label>

                                <input
                                    required
                                    name="p_medio"
                                    type="number"
                                    step="0.01"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?php echo $pastel->p_medio; ?>">

                            </div>

                            <!-- Precio Eventual -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Precio Eventual

                                </label>

                                <input
                                    required
                                    name="p_eventual"
                                    type="number"
                                    step="0.01"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?php echo $pastel->p_eventual; ?>">

                            </div>

                            <!-- Precio Temporada -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Precio Temporada

                                </label>

                                <input
                                    required
                                    name="p_temporada"
                                    type="number"
                                    step="0.01"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?php echo $pastel->p_temporada; ?>">

                            </div>

                            <!-- Precio Menudeo -->

                            <div class="col-12 col-md-6">

                                <label class="form-label fw-semibold text-light text-opacity-75">

                                    Precio Menudeo

                                </label>

                                <input
                                    required
                                    name="p_menudeo"
                                    type="number"
                                    step="0.01"
                                    class="form-control bg-dark text-white border-secondary"
                                    value="<?php echo $pastel->p_menudeo; ?>">

                            </div>

                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end pt-4 mt-4 border-top border-secondary border-opacity-25">

                            <a
                                class="btn btn-outline-light px-4"
                                href="./muestraPasteles.php">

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