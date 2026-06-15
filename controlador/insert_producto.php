<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';



$producto= $_POST['producto'];

$acceso = new modelo ();
$datos = $acceso->Guardarproducto($producto);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Insertó un nuevo producto: $producto");
   }
   header("location: ../vistas/producto.php?msg=ok");
   exit;
}