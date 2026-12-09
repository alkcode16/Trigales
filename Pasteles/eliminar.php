<?php
    include_once "../Conexion/base_de_datos.php";

    if(!isset($_GET["id"])) exit();
    $id = $_GET["id"];

    $sentenciaStock = $conexion->prepare("DELETE FROM pastelesstock WHERE id_producto = ?");
    $sentenciaStock->execute([$id]);

    $sentencia = $conexion->prepare("DELETE FROM pasteles WHERE id_producto=?");
    $sentencia->execute([$id]);

    header("Location: muestraPasteles.php");


?>