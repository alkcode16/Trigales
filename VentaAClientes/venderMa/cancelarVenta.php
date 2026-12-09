<?php

    session_start();

    unset($_SESSION["carrito"]);
    $_SESSION["carrito"] = [];
    // $_SESSION["cliente"] = [];

    header("Location: ../elegir.php");
    exit();

// session_start();

// unset($_SESSION["carrito"]);
// $_SESSION["carrito"] = [];

// header("Location: ./vender.php?status=2");
// header("Location: ../elegir.php");
?>
