<?php 

include("conexion.php");

$con=connection();

$id = $_POST['ID'];
$producto = $_POST['producto'];
$cantidad = $_POST['cantidad'];
$estado = $_POST['estado'];


$sql = "UPDATE listado_compras SET producto = '$producto', cantidad = '$cantidad', estado = '$estado'  WHERE id = '$id'";
$query = mysqli_query($con,$sql);

if($query){
    header("location: index.php");
}

?>