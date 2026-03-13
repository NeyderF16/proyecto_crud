<?php
include 'conexion.php';
$id_depto = $_POST['id_depto'];
$res = $conexion->query("SELECT * FROM ciudades WHERE id_departamento = '$id_depto'");

echo '<option value="">Seleccione Ciudad...</option>';
while($c = $res->fetch_assoc()){
    echo '<option value="'.$c['id'].'">'.$c['nombre'].'</option>';
}
?>