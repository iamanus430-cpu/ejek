<!--Eliminar Estudiantes-->
    <?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';

$id = $_GET['id'];

$acceso = new modelo();
$datos = $acceso->del_asig($id);
if ($datos) {
    if (isset($_SESSION['id_usuario'])) {
        $acceso->GuardarTraza($_SESSION['id_usuario'], "Eliminó la asignación con ID: $id");
    }
}

header("location: ../vistas/asignacion.php");

