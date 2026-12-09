<?php

session_start();

$_SESSION["cliente"] = [];

if (!isset($_POST["nombre"])) {
    header("Location: ./elegir.php");
    exit();
}

$nombre = trim($_POST["nombre"]);

require("../Conexion/base_de_datos.php");

$sentencia = $conexion->prepare(
    "SELECT *
     FROM clientes
     WHERE nombre = ?
     LIMIT 1"
);

$sentencia->execute([$nombre]);

$cliente = $sentencia->fetch(PDO::FETCH_OBJ);

if ($cliente) {

    $_SESSION["cliente"][] = $cliente;

    header("Location: ./elegir.php?status=2");
    exit();
}

header("Location: ./elegir.php?status=1");
exit();