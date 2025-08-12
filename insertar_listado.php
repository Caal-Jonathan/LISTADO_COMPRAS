<?php 

include("conexion.php");

$con = connection();

$id = null;
$producto=$_POST['producto'];
$cantidad=$_POST['cantidad'];
$estado=$_POST['estado'];

$sql = "INSERT INTO listado_compras VALUES ('$id','$producto','$cantidad','$estado')";
$query = mysqli_query($con,$sql);

if($query){
    header("location: index.php");
}

?>