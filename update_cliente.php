<?php 
include 'header.php'; 
include 'conexion.php'; 

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $row = $conexion->query("SELECT * FROM cliente WHERE id_cliente = '$id'")->fetch_assoc();
    $deptos = $conexion->query("SELECT * FROM departamento ORDER BY nombre ASC");
    
    // Obtenemos el departamento actual para pre-seleccionarlo
    $id_ciudad_actual = $row['id_ciudad'];
    $ciu_actual = $conexion->query("SELECT id_departamento FROM ciudades WHERE id = '$id_ciudad_actual'")->fetch_assoc();
    $id_depto_actual = $ciu_actual['id_departamento'];
}

if(isset($_POST['actualizar'])){
    $id_cliente = $_POST['id_cliente'];
    $identificacion = $_POST['identificacion'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $id_ciudad = $_POST['id_ciudad'];
    $genero = $_POST['genero'];

    $sql = "UPDATE cliente SET identificacion='$identificacion', nombre='$nombre', apellido='$apellido', 
            id_ciudad='$id_ciudad', genero='$genero' WHERE id_cliente='$id_cliente'";
    
    if($conexion->query($sql)) {
        echo "<script>window.location='index_cliente.php';</script>";
    }
}
?>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card p-5 shadow-lg border-0">
                <div class="text-center mb-4">
                    <div class="bg-warning d-inline-block p-3 rounded-circle mb-3 shadow">
                        <i class="fas fa-user-edit fa-2x text-dark"></i>
                    </div>
                    <h3 class="fw-bold">Actualizar Cliente</h3>
                    <p class="text-muted">Modifique la información necesaria del registro</p>
                </div>

                <form action="update_cliente.php" method="POST">
                    <input type="hidden" name="id_cliente" value="<?php echo $row['id_cliente']; ?>">
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold small">CÉDULA / ID</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-id-card"></i></span>
                                <input type="text" name="identificacion" class="form-control border-2" value="<?php echo $row['identificacion']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">NOMBRE</label>
                            <input type="text" name="nombre" class="form-control border-2" value="<?php echo $row['nombre']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">APELLIDO</label>
                            <input type="text" name="apellido" class="form-control border-2" value="<?php echo $row['apellido']; ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">DEPARTAMENTO</label>
                        <select id="depto" class="form-select border-2" required>
                            <?php while($d = $deptos->fetch_assoc()): ?>
                                <option value="<?php echo $d['id']; ?>" <?php if($d['id'] == $id_depto_actual) echo 'selected'; ?>>
                                    <?php echo $d['nombre']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">CIUDAD</label>
                        <select id="ciudad" name="id_ciudad" class="form-select border-2" required>
                            </select>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded text-center border">
                        <label class="form-label fw-bold d-block small mb-3 text-uppercase">Género Actual</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="genero" value="Masculino" <?php if($row['genero']=='Masculino') echo 'checked'; ?>> Masculino
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="genero" value="Femenino" <?php if($row['genero']=='Femenino') echo 'checked'; ?>> Femenino
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="genero" value="Otro" <?php if($row['genero']=='Otro') echo 'checked'; ?>> Otro
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="actualizar" class="btn btn-primary fw-bold py-3 shadow">
                            <i class="fas fa-sync-alt me-2"></i>ACTUALIZAR INFORMACIÓN
                        </button>
                        <a href="index_cliente.php" class="btn btn-link text-muted mt-2">Volver al listado sin cambios</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        function cargarCiudades(id_depto, id_ciudad_seleccionar = null){
            $.ajax({
                type:'POST',
                url:'get_ciudades.php',
                data:'id_depto='+id_depto,
                success:function(html){
                    $('#ciudad').html(html);
                    if(id_ciudad_seleccionar) $('#ciudad').val(id_ciudad_seleccionar);
                }
            });
        }

        // Carga inicial al abrir el formulario
        cargarCiudades($('#depto').val(), <?php echo $id_ciudad_actual; ?>);

        // Cambio cuando el usuario elige otro depto
        $('#depto').on('change', function(){
            cargarCiudades($(this).val());
        });
    });
</script>
</body>
</html>