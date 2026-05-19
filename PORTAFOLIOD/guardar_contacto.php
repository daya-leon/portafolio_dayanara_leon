<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $cedula = $_POST['cedula'];
    $telefono = $_POST['telefono'];
    $mensaje = $_POST['mensaje'];

    $linea = "Fecha: " . date('Y-m-d H:i:s') . " | Nombre: $nombre | Cédula: $cedula | Msj: $mensaje" . PHP_EOL;

    // Guardamos en el archivo de texto
    if (file_put_contents("contactos_recibidos.txt", $linea, FILE_APPEND)) {
        echo "Guardado en servidor";
    } else {
        echo "Error al escribir archivo";
    }
}
?>