<?php
require_once '../entidades/Cliente.php';
interface ICliente{
    public function cargar();
    public function guardar(Cliente $cliente);
    public function modificar(Cliente $cliente);
    public function borrar($idcliente);
    public function buscarPorId($idcliente);
}
?>