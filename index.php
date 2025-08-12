<?php  
include("conexion.php");

$con = connection();
$sql = "SELECT * FROM listado_compras";
$query = mysqli_query($con, $sql);
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTADO_COMPRAS</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Iconos -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- Header con fondo -->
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
            <a href="update.php?id=3" class="btn btn-warning me-2">
                <i class="bi bi-pencil-square"></i> Editar (Prueba)
            </a>
            <a href="agregar.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Agregar
            </a>
        </nav>
    </div>
</header>

<!-- Contenido principal -->
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bi bi-cart-check"></i> Listado de Compras</h4>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover table-striped align-middle mb-0 text-center">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Estado</th>
                        <th colspan="2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_array($query)): ?>
                    <tr>
                        <td><?= $row['ID'] ?></td>
                        <td><?= $row['producto'] ?></td>
                        <td><?= $row['cantidad'] ?></td>
                        <td>
                            <?php if($row['estado'] == "Pendiente"): ?>
                                <span class="badge bg-warning text-dark"><?= $row['estado'] ?></span>
                            <?php elseif($row['estado'] == "Completado"): ?>
                                <span class="badge bg-success"><?= $row['estado'] ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary"><?= $row['estado'] ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="update.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-warning">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                        </td>
                        <td>
                            <a href="delete.php?id=<?= $row['ID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar este registro?')">
                                <i class="bi bi-trash"></i> Eliminar
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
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