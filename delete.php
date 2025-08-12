<?php  
include("conexion.php");

$con = connection();

$id = $_GET['id'];

$sql = "DELETE FROM listado_compras WHERE id='$id' ";

$elim = mysqli_query($con, $sql);

if($elim){
    header("location: index.php");
}


?>