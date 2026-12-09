<?php

$fecha = date("Y-m-d_H-i-s");
$archivo = "respaldo_" . $fecha . ".sql";

$comando = "C:\\xampp\\mysql\\bin\\mysqldump.exe -uroot pasteleria > {$archivo}";
exec($comando);

header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="'.$archivo.'"');
readfile($archivo);

unlink($archivo);

?>