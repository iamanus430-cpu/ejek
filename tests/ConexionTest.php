<?php

use PHPUnit\Framework\TestCase;

class ConexionTest extends TestCase
{
    private $conexion;

    protected function setUp(): void
    {
        // Incluir la clase de conexión
        require_once __DIR__ . '/../modelo/conexion.php';
        $this->conexion = new conexion();
    }

    public function testConexionExiste()
    {
        $this->assertNotNull($this->conexion);
    }

    public function testConexionEsInstanciaDeConexion()
    {
        $this->assertInstanceOf(conexion::class, $this->conexion);
    }

    public function testConexionTieneMetodoConectar()
    {
        $this->assertTrue(method_exists($this->conexion, 'Conectar'));
    }

    public function testConexionTieneMetodoClose()
    {
        $this->assertTrue(method_exists($this->conexion, 'close'));
    }

    public function testConexionTieneMetodoGetConn()
    {
        $this->assertTrue(method_exists($this->conexion, 'get_conn'));
    }
}
