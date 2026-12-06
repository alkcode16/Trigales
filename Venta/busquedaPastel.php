<?php
    include("../Conexion/conexion.php");
    $conectar = mysqli_connect($host, $usuariodb, $clavedb, $basededatos);
    $term = $_GET['term'] ?? '';
    // $sql="SELECT pastel FROM pasteles LIMIT 10";
    $sql = "SELECT id_producto, pastel
            FROM pasteles
            WHERE pastel LIKE ?
            LIMIT 10";
    $resultado=mysqli_query($conectar, $sql);
      $term = isset($_GET['term']) ? $_GET['term'] : '';

    $stmt = mysqli_prepare($conectar, $sql);

    $buscar = "%" . $term . "%";

    mysqli_stmt_bind_param($stmt, "s", $buscar);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    $json_array = [];

    while ($data = mysqli_fetch_assoc($resultado)) {
        $json_array[] = $data;
    }

    echo json_encode($json_array);

    mysqli_stmt_close($stmt);
    mysqli_close($conectar);
?>