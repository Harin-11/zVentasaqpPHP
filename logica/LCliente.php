<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    class LCliente implements ICliente{
        public function cargar(){
            $db=new DB(); //declaramos nuestra instancia DB para consumir el método conectar
            $cn=$db->conectar(); //obtenemos la conexión que retorna nuestro método
            $sql="select * from cliente"; //consulta a ejecutar
            $ps=$cn->prepare($sql); //preparamos la query
            $ps->execute(); //ejecutamos la query
            $filas=$ps->fetchAll(PDO::FETCH_NUM); //obtenemos todas las filas de la ejecución
            $clientes= array(); //declaramos una lista de tamaño dinámico
            foreach($filas as $f){ //iteramos nuestras filas
                $cli=new Cliente(); //declaramos un objeto de tipo cliente para setearle nuestra fila
                $cli->setIdCliente($f[0]);
                $cli->setNombres($f[1]);
                $cli->setApellidos($f[2]);
                $cli->setDni($f[3]);
                array_push($clientes, $cli); //agregamos nuestro objeto con la fila seteada a nuestra lista de clientes
            }
            return $clientes; //devolvemos el listado de clientes poblado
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
    }
?>

