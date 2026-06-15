<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';


$id= $_POST['id'];
$grupo= $_POST['grupo'];

$acceso = new modelo ();

$datos = $acceso->editar_grupo($id,$grupo);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Editó el grupo: $grupo (ID: $id)");
   }
   header("location: ../vistas/grupo.php?msg=editado");
   exit;
}



