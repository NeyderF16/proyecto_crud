<?php
$conexion = new mysqli('localhost', 'root', '', 'proyecto');

if ($conexion->connect_errno) {
    die('Error de conexión con la base de datos proyecto');
}
?>