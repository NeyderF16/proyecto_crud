<?php 
include 'header.php'; 
include 'conexion.php'; 

$search = isset($_GET['buscar']) ? $conexion->real_escape_string($_GET['buscar']) : '';
$sql = "SELECT c.id_cliente, c.identificacion, c.nombre, c.apellido, c.genero, 
               ciu.nombre AS ciudad, dep.nombre AS departamento 
        FROM cliente c
        INNER JOIN ciudades ciu ON c.id_ciudad = ciu.id
        INNER JOIN departamento dep ON ciu.id_departamento = dep.id";

if (!empty($search)) {
    $sql .= " WHERE c.nombre LIKE '%$search%' OR c.identificacion LIKE '%$search%' OR ciu.nombre LIKE '%$search%'";
}
$sql .= " ORDER BY c.id_cliente DESC";
$resultado = $conexion->query($sql);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Clientes Registrados</h2>
            <p class="text-muted">Gestión de base de datos nacional</p>
        </div>
        <a href="insert_cliente.php" class="btn btn-success shadow-sm fw-bold">
            <i class="fas fa-plus me-2"></i>NUEVO REGISTRO
        </a>
    </div>

    <div class="card p-4 mb-5">
        <form action="index_cliente.php" method="GET" class="mb-4">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
                <input type="text" name="buscar" class="form-control border-start-0 shadow-none" placeholder="Buscar por nombre, cédula o ciudad..." value="<?php echo $search; ?>">
                <button class="btn btn-primary px-4 fw-bold" type="submit">FILTRAR</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-secondary small text-uppercase">
                        <th>Identificación</th>
                        <th>Nombre y Apellido</th>
                        <th class="text-center">Género</th>
                        <th>Ubicación</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold text-dark"><?php echo $row['identificacion']; ?></td>
                        <td><?php echo $row['nombre'] . " " . $row['apellido']; ?></td>
                        <td class="text-center">
                            <?php 
                            $g = $row['genero'];
                            $badge = ($g == "Masculino") ? "bg-primary" : (($g == "Femenino") ? "bg-danger" : "bg-info text-dark");
                            ?>
                            <span class="badge <?php echo $badge; ?> rounded-pill px-3 py-2"><?php echo $g; ?></span>
                        </td>
                        <td>
                            <div class="small fw-bold"><?php echo $row['ciudad']; ?></div>
                            <div class="small text-muted"><?php echo $row['departamento']; ?></div>
                        </td>
                        <td class="text-center">
                            <a href="update_cliente.php?id=<?php echo $row['id_cliente']; ?>" class="btn btn-light btn-sm border me-1 text-warning"><i class="fas fa-edit"></i></a>
                            <a href="delete_cliente.php?id=<?php echo $row['id_cliente']; ?>" class="btn btn-light btn-sm border text-danger" onclick="return confirm('¿Eliminar?')"><i class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>