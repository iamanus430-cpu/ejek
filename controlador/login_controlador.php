<?php
error_reporting(0);
session_start();

include '../modelo/conexion.php';
include '../modelo/modelo.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['username'] ?? '');
    $clave   = $_POST['password'] ?? '';

    if (empty($usuario) || empty($clave)) {
        $_SESSION['login_error'] = "Por favor completa todos los campos";
        header("Location: ../vistas/index.php");
        exit();
    }

    $modelo = new modelo();
    $user = $modelo->verificar_login($usuario, $clave);

    if ($user) {
        // LOGIN EXITOSO
        $_SESSION['id_usuario']    = $user['id_usuario'];
        $_SESSION['nombre_usuario']= $user['nombre_usuario'];
        $_SESSION['rol']           = $user['rol'];
        $_SESSION['id_rol']        = $user['id-rol'];

        // GUARDAR TRAZA
        $modelo->GuardarTraza($user['id_usuario'], "Inicio de sesión exitoso");
      
         $_SESSION['login_success'] = "¡Bienvenido, " . $user['nombre_usuario'] . "!";
           
       // Redirección según rol (opcional, pero muy útil)
       if ($user['id-rol']) {
           
                header("Location: ../login.php");
              exit();
        }
       
    } else {
        // LOGIN FALLIDO
        $_SESSION['login_error'] = "Usuario o contraseña incorrectos";
        header("Location: ../login.php");
        exit();
    }
}
?>
