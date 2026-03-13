<?php
include 'conexion.php'; 


if (isset($_GET['id'])) {
    $id = $_GET['id'];

    
    $sql = "DELETE FROM cliente WHERE id_cliente = '$id'";

    if ($conexion->query($sql)) {
        
        header('Location: index_cliente.php');
    } else {
        echo "Error al eliminar el registro: " . $conexion->error;
    }
} else {
    echo "ID no encontrado.";
}
?>