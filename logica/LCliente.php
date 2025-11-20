<?php
require_once '../datos/DB.php';
require_once '../entidades/Cliente.php';
require_once '../interfaces/ICliente.php';

class LCliente implements ICliente{
    public function cargar(){
        $db=new DB();
        $cn=$db->conectar();
        $sql="select * from cliente";
        $ps=$cn->prepare($sql);
        $ps->execute();
        $filas=$ps->fetchAll(PDO::FETCH_NUM);
        $clientes=array();
        foreach($filas as $f){
            $cli=new Cliente();
            $cli->setIdCliente($f[0]);
            $cli->setNombres($f[1]);
            $cli->setApellidos($f[2]);
            $cli->setDni($f[3]);
            array_push($clientes, $cli);
        }
        return $clientes;
    }

    public function guardar(Cliente $cliente){
        $db=new DB();
        $cn=$db->conectar();
        $sql="insert into cliente (nombres, apellidos, dni) values (:nom, :ape, :dni)";
        $ps=$cn->prepare($sql);
        $nom=$cliente->getNombres();
        $ape=$cliente->getApellidos();
        $dni=$cliente->getDni();
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':ape', $ape);
        $ps->bindParam(':dni', $dni);
        $ps->execute();
    }

    public function modificar(Cliente $cliente){
        $db=new DB();
        $cn=$db->conectar();
        $sql="update cliente set nombres=:nom, apellidos=:ape, dni=:dni where idcliente=:id";
        $ps=$cn->prepare($sql);
        $nom=$cliente->getNombres();
        $ape=$cliente->getApellidos();
        $dni=$cliente->getDni();
        $id=$cliente->getIdCliente();
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':ape', $ape);
        $ps->bindParam(':dni', $dni);
        $ps->bindParam(':id', $id);
        $ps->execute();
    }

    public function borrar($idcliente){
        $db=new DB();
        $cn=$db->conectar();
        $sql="delete from cliente where idcliente=:id";
        $ps=$cn->prepare($sql);
        $ps->bindParam(':id', $idcliente);
        $ps->execute();
    }

    public function buscarPorId($idcliente){
        $db=new DB();
        $cn=$db->conectar();
        $sql="select * from cliente where idcliente=:id";
        $ps=$cn->prepare($sql);
        $ps->bindParam(':id', $idcliente);
        $ps->execute();
        $f=$ps->fetch(PDO::FETCH_NUM);
        if($f){
            $cli=new Cliente();
            $cli->setIdCliente($f[0]);
            $cli->setNombres($f[1]);
            $cli->setApellidos($f[2]);
            $cli->setDni($f[3]);
            return $cli;
        }
        return null;
    }

    public function cargarPaginado($pagina=1, $porPagina=10){
        $db=new DB();
        $cn=$db->conectar();
        $offset=($pagina - 1) * $porPagina;
        $sql="select * from cliente ORDER BY idcliente LIMIT :limit OFFSET :offset";
        $ps=$cn->prepare($sql);
        $ps->bindValue(':limit', (int)$porPagina, PDO::PARAM_INT);
        $ps->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $ps->execute();
        $filas=$ps->fetchAll(PDO::FETCH_NUM);
        $clientes=array();
        foreach($filas as $f){
            $cli=new Cliente();
            $cli->setIdCliente($f[0]);
            $cli->setNombres($f[1]);
            $cli->setApellidos($f[2]);
            $cli->setDni($f[3]);
            array_push($clientes, $cli);
        }
        return $clientes;
    }

    public function contarTotal(){
        $db=new DB();
        $cn=$db->conectar();
        $sql="select count(*) from cliente";
        $ps=$cn->prepare($sql);
        $ps->execute();
        $resultado=$ps->fetch(PDO::FETCH_NUM);
        return (int)$resultado[0];
    }
}
?>