<?php 
include 'header.php'; 
include 'conexion.php'; 
$deptos = $conexion->query("SELECT * FROM departamento ORDER BY nombre ASC");
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card p-5 shadow-lg border-0">
                <div class="text-center mb-4">
                    <div class="bg-success d-inline-block p-3 rounded-circle mb-3 shadow">
                        <i class="fas fa-user-plus fa-2x text-white"></i>
                    </div>
                    <h3 class="fw-bold">Nuevo Cliente</h3>
                    <p class="text-muted">Complete todos los campos del formulario</p>
                </div>

                <form action="insert_cliente.php" method="POST">
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold small">CÉDULA / ID</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-id-card"></i></span>
                                <input type="text" name="identificacion" class="form-control" placeholder="Ej: 102030" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">NOMBRE</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold small">APELLIDO</label>
                            <input type="text" name="apellido" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">DEPARTAMENTO</label>
                        <select id="depto" class="form-select border-2" required>
                            <option value="">Seleccione Departamento...</option>
                            <?php while($d = $deptos->fetch_assoc()): ?>
                                <option value="<?php echo $d['id']; ?>"><?php echo $d['nombre']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">CIUDAD</label>
                        <select id="ciudad" name="id_ciudad" class="form-select border-2" required disabled>
                            <option value="">Esperando departamento...</option>
                        </select>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded text-center">
                        <label class="form-label fw-bold d-block small mb-3 text-uppercase">Género</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="genero" value="Masculino" required> Masculino
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="genero" value="Femenino"> Femenino
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="genero" value="Otro"> Otro
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" name="enviar" class="btn btn-success fw-bold py-3 shadow">
                            <i class="fas fa-save me-2"></i>GUARDAR REGISTRO
                        </button>
                        <a href="index_cliente.php" class="btn btn-link text-muted">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function(){
        $('#depto').on('change', function(){
            var id_depto = $(this).val();
            if(id_depto){
                $.ajax({
                    type:'POST',
                    url:'get_ciudades.php',
                    data:'id_depto='+id_depto,
                    success:function(html){
                        $('#ciudad').html(html).prop('disabled', false);
                    }
                }); 
            }
        });
    });
</script>
</body>
</html>