<?php


class conexion {
    
    private $conn;

    function __construct() {
       
    }

    public function Conectar() {

        return $this->conn = mysqli_connect("localhost", "root", "", "aseopersonal");

    }

    public function close() {
        $this->conn->Close();
    }

//--------------------------------------------------------------------

    public function get_conn() {
        return $this->conn;
    }

}
