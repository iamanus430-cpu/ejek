<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';


$id= $_POST['id'];
$producto= $_POST['producto'];

$acceso = new modelo ();
$datos = $acceso->editar_producto($id,$producto);

if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Editó el producto: $producto (ID: $id)");
   }
   header("location: ../vistas/producto.php?msg=editado");
   exit;
}