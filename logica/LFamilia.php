<?php
require_once '../datos/DB.php';
require_once '../entidades/Familia.php';
require_once '../interfaces/IFamilia.php';

class LFamilia implements IFamilia{
    public function cargar(){
        $db=new DB();
        $cn=$db->conectar();
        $sql="select * from familia";
        $ps=$cn->prepare($sql);
        $ps->execute();
        $filas=$ps->fetchAll(PDO::FETCH_NUM);
        $familias=array();
        foreach($filas as $f){
            $fam=new Familia();
            $fam->setIdFamilia($f[0]);
            $fam->setNombre($f[1]);
            $fam->setDescripcion($f[2]);
            array_push($familias, $fam);
        }
        return $familias;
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

    public function cargarPaginado($pagina=1, $porPagina=10){
        $db=new DB();
        $cn=$db->conectar();
        $offset=($pagina - 1) * $porPagina;
        $sql="select * from familia ORDER BY idfamilia LIMIT :limit OFFSET :offset";
        $ps=$cn->prepare($sql);
        $ps->bindValue(':limit', (int)$porPagina, PDO::PARAM_INT);
        $ps->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $ps->execute();
        $filas=$ps->fetchAll(PDO::FETCH_NUM);
        $familias=array();
        foreach($filas as $f){
            $fam=new Familia();
            $fam->setIdFamilia($f[0]);
            $fam->setNombre($f[1]);
            $fam->setDescripcion($f[2]);
            array_push($familias, $fam);
        }
        return $familias;
    }

    public function contarTotal(){
        $db=new DB();
        $cn=$db->conectar();
        $sql="select count(*) from familia";
        $ps=$cn->prepare($sql);
        $ps->execute();
        $resultado=$ps->fetch(PDO::FETCH_NUM);
        return (int)$resultado[0];
    }
}
?>