<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Familia.php';
    require_once '../interfaces/IFamilia.php';
    class LFamilia implements IFamilia{
        public function cargar(){
            $db=new DB(); //declaramos nuestra instancia DB para consumir el método conectar
            $cn=$db->conectar(); //obtenemos la conexión que retorna nuestro método
            $sql="select * from familia"; //consulta a ejecutar
            $ps=$cn->prepare($sql); //preparamos la query
            $ps->execute(); //ejecutamos la query
            $filas=$ps->fetchAll(PDO::FETCH_NUM); //obtenemos todas las filas de la ejecución
            $familias= array(); //declaramos una lista de tamaño dinámico
            foreach($filas as $f){ //iteramos nuestras filas
                $fam=new Familia(); //declaramos un objeto de tipo familia para setearle nuestra fila
                $fam->setIdFamilia($f[0]);
                $fam->setNombre($f[1]);
                $fam->setDescripcion($f[2]);
                array_push($familias, $fam); //agregamos nuestro objeto con la fila seteada a nuestra lista de familias
            }
            return $familias; //devolvemos el listado de familias poblado
        }

        public function guardar(Familia $familia){
            $db=new DB();
            $cn=$db->conectar();
            $sql="insert into familia (nombre, descripcion) values (:nom, :des)";
            $ps=$cn->prepare($sql);
            $nom=$familia->getNombre();
            $des=$familia->getDescripcion();
            $ps->bindParam(':nom', $nom);
            $ps->bindParam(':des', $des);
            $ps->execute();
        }

        public function modificar(Familia $familia){
            $db=new DB();
            $cn=$db->conectar();
            $sql="update familia set nombre=:nom, descripcion=:des where idfamilia=:id";
            $ps=$cn->prepare($sql);
            $nom=$familia->getNombre();
            $des=$familia->getDescripcion();
            $id=$familia->getIdFamilia();
            $ps->bindParam(':nom', $nom);
            $ps->bindParam(':des', $des);
            $ps->bindParam(':id', $id);
            $ps->execute();
        }

        public function borrar($idfamilia){
            $db=new DB();
            $cn=$db->conectar();
            $sql="delete from familia where idfamilia=:id";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':id', $idfamilia);
            $ps->execute();
        }

        public function buscarPorId($idfamilia){
            $db=new DB();
            $cn=$db->conectar();
            $sql="select * from familia where idfamilia=:id";
            $ps=$cn->prepare($sql);
            $ps->bindParam(':id', $idfamilia);
            $ps->execute();
            $f=$ps->fetch(PDO::FETCH_NUM);
            if($f){
                $fam=new Familia();
                $fam->setIdFamilia($f[0]);
                $fam->setNombre($f[1]);
                $fam->setDescripcion($f[2]);
                return $fam;
            }
            return null;
        }
    }
?>