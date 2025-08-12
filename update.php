<?php
include("conexion.php");

$con = connection();
$id = $_GET['id'];

$sql = "SELECT * FROM listado_compras WHERE ID = '$id'";
$query = mysqli_query($con, $sql);
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Producto</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Header -->
<header class="bg-dark text-white shadow-sm">
    <div class="container py-3 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="IMAGES/carrito.jpg" alt="" width="80" height="80" class="me-3 rounded-circle border border-light">
            <h2 class="m-0">Gestor de Compras</h2>
        </div>
        <nav>
            <a href="index.php" class="btn btn-outline-light me-2">
                <i class="bi bi-house-door"></i> Inicio
            </a>
            <a href="agregar.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Agregar
            </a>
        </nav>
    </div>
</header>

<!-- Formulario -->
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Editar Producto</h4>
        </div>
        <div class="card-body">
            <form action="edit_listado.php" method="post" class="row g-3">
                <!-- ID oculto -->
                <input type="hidden" name="ID" value="<?= $row['ID'] ?>">

                <div class="col-md-4">
                    <label class="form-label">Producto</label>
                    <input type="text" name="producto" class="form-control" value="<?= $row['producto'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Cantidad</label>
                    <input type="number" name="cantidad" class="form-control" value="<?= $row['cantidad'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select" required>
                        <option value="<?= $row['estado'] ?>"><?= $row['estado'] ?> (Actual)</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Completado">Completado</option>
                        <option value="En Proceso">En Proceso</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center py-3 mt-5">
    &copy; TODOS LOS DERECHOS RESERVADOS: JONATHAN CAAL / <?= date("d-m-Y") ?>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>