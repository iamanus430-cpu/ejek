<?php

class modelo {
    private $conexion;
    private $conectar;
    private $conn;
    function __construct() {
        $this->conexion = new conexion();
        $this->conectar = $this->conexion->Conectar();
        $this->conn = $this->conexion->get_conn();
    }
//******* */ OBTENER
     public function obtener_estudiante() {
        $consulta = "SELECT estudiantes.id_est,estudiantes.nombre,estudiantes.apellidos,grupo.nombre_grupo,estudiantes.sexo FROM estudiantes INNER JOIN grupo ON estudiantes.id_grupo = grupo.id_grupo";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
    public function Obtener_grupo() {
       $consulta = "SELECT * FROM grupo";
       $res= mysqli_query( $this->conectar, $consulta);
       return $res;
        
    }
     public function obtener_modulo() {
        $consulta = "SELECT * FROM modulo";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function obtener_asigmodulo() {
        $consulta = "SELECT
`asignacion-modulos`.id_asignacion,
productos.nombre,
modulo.modulo,
`asignacion-modulos`.cant
FROM
`asignacion-modulos`
INNER JOIN modulo ON modulo.id_modulo = `asignacion-modulos`.id_modulo
INNER JOIN productos ON productos.id_producto = `asignacion-modulos`.id_producto
ORDER BY
modulo.modulo ASC


";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function obtener_producto() {
        $consulta = "SELECT * FROM productos";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
    public function obtener_productoID($id) {
        $consulta = "SELECT *FROM productos WHERE productos.id_producto = $id";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
      public function obtener_moduloID($id) {
        $consulta = "SELECT modulo.modulo FROM modulo WHERE modulo.id_modulo = $id";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
    public function obtener_estudianteID($id) {
        $consulta = "SELECT * FROM estudiantes WHERE estudiantes.id_est = $id";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function obtener_asignacionID($id) {
        $consulta = "SELECT
`asignacion-modulos`.id_asignacion,
`asignacion-modulos`.id_producto,
modulo.modulo,
productos.nombre,
`asignacion-modulos`.cant,
`asignacion-modulos`.id_modulo
FROM
`asignacion-modulos`
INNER JOIN modulo ON modulo.id_modulo = `asignacion-modulos`.id_modulo
INNER JOIN productos ON productos.id_producto = `asignacion-modulos`.id_producto
WHERE
`asignacion-modulos`.id_asignacion = $id";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
    public function obtener_entrega() {
        $consulta = "SELECT
entregas.id_entrega,
estado.id_estado,
estado.estado,
estado.id_color,
modulo.id_modulo,
modulo.modulo,
estudiantes.id_est,
estudiantes.nombre,
estudiantes.apellidos,
estudiantes.id_grupo,
estudiantes.sexo,
colores.color,
entregas.fecha_entrega,
entregas.fecha_limite
FROM
entregas
INNER JOIN estado ON estado.id_estado = entregas.id_estado
INNER JOIN modulo ON modulo.id_modulo = entregas.`id-modulo`
INNER JOIN estudiantes ON estudiantes.id_est = entregas.id_est
INNER JOIN colores ON colores.id_color = estado.id_color


";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function obtener_entregaID($id) {
        $consulta = "  SELECT
entregas.id_entrega,
estado.id_estado,
estado.estado,
estado.id_color,
modulo.id_modulo,
modulo.modulo,
estudiantes.id_est,
estudiantes.nombre,
estudiantes.apellidos,
estudiantes.id_grupo,
estudiantes.sexo,
colores.color,
entregas.fecha_entrega,
entregas.fecha_limite
FROM
entregas
INNER JOIN estado ON estado.id_estado = entregas.id_estado
INNER JOIN modulo ON modulo.id_modulo = entregas.`id-modulo`
INNER JOIN estudiantes ON estudiantes.id_est = entregas.id_est
INNER JOIN colores ON colores.id_color = estado.id_color
WHERE
entregas.id_entrega = $id

";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }

  

     public function obtener_estado() {
        $consulta = "SELECT
estado.id_estado,
estado.estado,
estado.id_color,
colores.color
FROM
estado
INNER JOIN colores ON colores.id_color = estado.id_color";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
   
 public function obtener_grupoID($id) {
        $consulta = " SELECT *
FROM
grupo
WHERE
grupo.id_grupo = $id";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }



    //****** */ GUARDAR
     public function GuardarGrupo($grupo) {
        $consulta = "INSERT INTO `grupo` ( `nombre_grupo`) VALUES ('$grupo')";
         $res= mysqli_query( $this->conectar, $consulta);
         return $res;
    }
     public function Guardarmodulo($modulo) {
        $consulta = "INSERT INTO `modulo` ( `modulo`) VALUES ('$modulo')";
         $res= mysqli_query( $this->conectar, $consulta);
        
         return $res;
    }
     public function Guardarproducto($producto) {
        $consulta = "INSERT INTO `productos` (`nombre`) VALUES ('$producto')";
         $res= mysqli_query( $this->conectar, $consulta);
        
         return $res;
    }
    
       public function GuardarEstudiante($nombre,$apellidos,$grupo,$sexo) {
        $consulta = "INSERT INTO `estudiantes` (`nombre`, `apellidos`, `id_grupo`, `sexo`) VALUES ('$nombre', '$apellidos', '$grupo', '$sexo')";
         $res= mysqli_query( $this->conectar, $consulta);
         return $res;

    }
    public function Guardarasignacion($modulo,$producto,$cantidad) {
        $consulta = "INSERT INTO `asignacion-modulos` (`id_producto`, `cant`, `id_modulo`) VALUES ('$producto', '$cantidad', '$modulo')";
         $res= mysqli_query( $this->conectar, $consulta);
        
         return $res;
    }
     public function editar_asignacion($id,$modulo,$producto,$cantidad) {
        $consulta = " UPDATE `asignacion-modulos` SET `id_producto`='$producto', `cant`='$cantidad', `id_modulo`='$modulo' WHERE (`id_asignacion`='$id')";
         $res= mysqli_query( $this->conectar, $consulta);
        
         return $res;
    }
    public function Guardarentrega($estudiante,$limite,$modulo,$estado,$entrega) {
        $consulta = " INSERT INTO `entregas` (`id_est`, `id-modulo`, `fecha_entrega`, `fecha_limite`, `id_estado`) VALUES ('$estudiante', '$modulo', '$entrega', '$limite', '$estado')";
         $res= mysqli_query( $this->conectar, $consulta);
        
         return $res;
    }
   
    













//******DELETE */

    public function del_grupo($id) {
        $consulta = "DELETE FROM `grupo` WHERE `id_grupo`='$id'";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function del_modulo($id) {
        $consulta = "DELETE FROM `modulo` WHERE `id_modulo`='$id'";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
    public function del_producto($id) {
        $consulta = "DELETE FROM `productos` WHERE `id_producto`='$id'";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
    public function del_estudiante($id) {
        $consulta = " DELETE FROM `estudiantes` WHERE (`id_est`='$id')";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
    public function del_asig($id){
        $consulta = " DELETE FROM `asignacion-modulos` WHERE (`id_asignacion`='$id')";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function del_entrega($id){
        $consulta = " DELETE FROM `entregas` WHERE (`id_entrega`='$id')";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
   









 //****EDITAR */   
     public function editar_modulo($id,$modulo) {
        $consulta = "UPDATE `modulo` SET `modulo`='$modulo' WHERE (`id_modulo`='$id')";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function editar_grupo($id,$grupo) {
        $consulta = "UPDATE `grupo` SET `nombre_grupo`='$grupo' WHERE (`id_grupo`='$id')";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function editar_producto($id,$producto) {
        $consulta = "UPDATE `productos` SET `nombre`='$producto' WHERE (`id_producto`='$id') ";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function editar_estudiante($id,$nombre,$apellidos,$grupo,$sexo) {
        $consulta = "UPDATE `estudiantes` SET `nombre`='$nombre', `apellidos`='$apellidos', `id_grupo`='$grupo', `sexo`='$sexo' WHERE (`id_est`='$id')  ";
        $res= mysqli_query( $this->conectar, $consulta);
        return $res;
    }
     public function editar_entrega($id,$estudiante,$limite,$modulo,$estado,$entrega) {
        $consulta = " UPDATE `entregas` SET `id_est`='$estudiante', `id-modulo`='$modulo', `fecha_entrega`='$entrega', `fecha_limite`='$limite', `id_estado`='$estado' WHERE (`id_entrega`='$id')";
         $res= mysqli_query( $this->conectar, $consulta);
        
         return $res;
    }
    public function verificar_login($usuario, $clave) {
    $usuario = mysqli_real_escape_string($this->conectar, $usuario);

    $consulta = "SELECT
usuarios.id_usuario,
usuarios.nombre_usuario,
usuarios.clave,
usuarios.`id-rol`,
roles.rol
FROM
usuarios
INNER JOIN roles ON roles.`id-rol` = usuarios.`id-rol`
WHERE
usuarios.nombre_usuario = '$usuario'
LIMIT 1

";

    $res = mysqli_query($this->conectar, $consulta);

    if (mysqli_num_rows($res) == 1) {
        $usuario_db = mysqli_fetch_assoc($res);

        if ($clave===$usuario_db['clave']) {
            return $usuario_db;  // Clave correcta
        } else {
            return false;        // Clave incorrecta
        }
    } else {
        return false;            // Usuario no existe
    }
}

    //****** TRAZAS */
    public function GuardarTraza($id_usuario, $accion) {
        $consulta = "INSERT INTO `trazas` (`id_usuario`, `accion`, `fecha`) VALUES ('$id_usuario', '$accion', NOW())";
        $res = mysqli_query($this->conectar, $consulta);
        return $res;
    }

    public function obtener_trazas() {
        $consulta = "SELECT trazas.id_traza, usuarios.nombre_usuario, trazas.accion, trazas.fecha 
                     FROM trazas 
                     INNER JOIN usuarios ON trazas.id_usuario = usuarios.id_usuario 
                     ORDER BY trazas.fecha DESC";
        $res = mysqli_query($this->conectar, $consulta);
        return $res;
    }



   
    
      
}
