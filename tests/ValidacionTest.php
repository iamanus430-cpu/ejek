<?php

use PHPUnit\Framework\TestCase;

class ValidacionTest extends TestCase
{
    /**
     * Prueba para validar que un email válido sea aceptado
     */
    public function testEmailValido()
    {
        $email = "usuario@example.com";
        $this->assertTrue(filter_var($email, FILTER_VALIDATE_EMAIL) !== false);
    }

    /**
     * Prueba para validar que un email inválido sea rechazado
     */
    public function testEmailInvalido()
    {
        $email = "usuario_invalido@";
        $this->assertFalse(filter_var($email, FILTER_VALIDATE_EMAIL) !== false);
    }

    /**
     * Prueba para validar que una cadena vacía sea detectada
     */
    public function testCadenaVacia()
    {
        $cadena = "";
        $this->assertTrue(empty($cadena));
    }

    /**
     * Prueba para validar que una cadena no vacía sea detectada
     */
    public function testCadenaNoVacia()
    {
        $cadena = "Contenido válido";
        $this->assertFalse(empty($cadena));
    }

    /**
     * Prueba para validar que un número sea un entero
     */
    public function testNumeroEntero()
    {
        $numero = 42;
        $this->assertTrue(is_int($numero));
    }

    /**
     * Prueba para validar que una cadena numérica sea convertible a entero
     */
    public function testCadenaNumericaConvertible()
    {
        $cadena = "123";
        $this->assertTrue(is_numeric($cadena));
    }
}
