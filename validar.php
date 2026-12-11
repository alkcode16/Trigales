<?php

session_start();

require_once("./Conexion/base_de_datos.php");

$usuario = trim($_POST['user'] ?? '');
$clave   = trim($_POST['passw'] ?? '');

try {

    $stmt = $conexion->prepare(
        "SELECT *
         FROM users
         WHERE usuario = ?
           AND contrasena = ?"
    );

    $stmt->execute([
        $usuario,
        $clave
    ]);

    $usuarioEncontrado = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuarioEncontrado) {

        $_SESSION['user'] = $usuario;

        header("Location: Menu2.php");
        exit();

    } else {

        $_SESSION['mostrarModal'] = true;
        $_SESSION['modalTipo'] = "danger";
        $_SESSION['modalTitulo'] = "Acceso denegado";
        $_SESSION['modalMensaje'] = "El usuario o la contraseña son incorrectos.";
        $_SESSION['modalBoton'] = "Intentar nuevamente";

        header("Location: index.php");
        exit();
    }

} catch (PDOException $e) {

    $_SESSION['mostrarModal'] = true;
    $_SESSION['modalTipo'] = "danger";
    $_SESSION['modalTitulo'] = "Error de conexión";
    $_SESSION['modalMensaje'] = "Ocurrió un problema al validar el usuario.";
    $_SESSION['modalBoton'] = "Aceptar";

    header("Location: index.php");
    exit();
}

#session_start();
#
#require_once("./Conexion/base_de_datos.php");
#
#$usuario = trim($_POST['user']);
#$clave = trim($_POST['passw']);
#
#try {
#
#    $stmt = $conexion->prepare(
#        "SELECT * 
#        // --  FROM users
#        // --  WHERE usuario = ?
#        // --    AND contrasena = ?"
#    );
#
#    $stmt->execute([$usuario, $clave]);
#
#    $usuarioEncontrado = $stmt->fetch();
#
#    if ($usuarioEncontrado) {
#
#        $_SESSION['user'] = $usuario;
#
#        header("Location: Menu2.php");
#        exit();
#
#    } else {
#
#        echo "<br><br><center>Error al introducir los datos</center><br><br>";
#        echo "<center>El usuario o la contraseña son incorrectos</center>";
#        echo '<br><br><center><a href="index.php">Volver a intentarlo</a></center>';
#
#    }
#
#} catch (PDOException $e) {
#
#    die("Error: " . $e->getMessage());
#
#}

?>