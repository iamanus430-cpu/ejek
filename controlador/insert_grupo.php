<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';



$grupo= $_POST['grupo'];


$acceso = new modelo ();
$datos = $acceso->GuardarGrupo($grupo);
if ($datos) {
   if (isset($_SESSION['id_usuario'])) {
       $acceso->GuardarTraza($_SESSION['id_usuario'], "Insertó un nuevo grupo: $grupo");
   }
   header("location: ../vistas/grupo.php?msg=ok");
   exit;
}