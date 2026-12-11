<?php

  session_start();

  require_once("Conexion/conexion.php");

  try {

      $sql = "
          UPDATE pastelesstock
          SET stockRuta1 = 0,
              stockRuta2 = 0
      ";

      $stmt = $conexion->prepare($sql);

      if ($stmt->execute()) {

          session_unset();
          session_destroy();

          header("Location: index.php");
          exit();

      } else {

          $_SESSION['mostrarModal'] = true;
          $_SESSION['modalTipo'] = "danger";
          $_SESSION['modalTitulo'] = "Error";
          $_SESSION['modalMensaje'] = "No fue posible reiniciar los valores.";
          $_SESSION['modalBoton'] = "Aceptar";

          header("Location: Menu2.php");
          exit();
      }

  } catch (PDOException $e) {

      $_SESSION['mostrarModal'] = true;
      $_SESSION['modalTipo'] = "danger";
      $_SESSION['modalTitulo'] = "Error de base de datos";
      $_SESSION['modalMensaje'] = $e->getMessage();
      $_SESSION['modalBoton'] = "Aceptar";

      header("Location: Menu2.php");
      exit();
  }

?>
