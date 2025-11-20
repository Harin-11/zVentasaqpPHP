<?php
require_once '../datos/DB.php';
require_once '../entidades/Categoria.php';
require_once '../interfaces/ICategoria.php';

class LCategoria implements ICategoria{
    public function cargar(){
        $db=new DB();
        $cn=$db->conectar();
        $sql="select c.idcategoria, c.nombre, c.idfamilia, COALESCE(f.nombre, 'Sin Familia') as nombrefamilia from categoria c left join familia f on c.idfamilia = f.idfamilia order by c.idcategoria";
        $ps=$cn->prepare($sql);
        $ps->execute();
        $filas=$ps->fetchAll(PDO::FETCH_NUM);
        $categorias=array();
        foreach($filas as $f){
            $cat=new Categoria();
            $cat->setIdCategoria($f[0]);
            $cat->setNombre($f[1]);
            $cat->setIdFamilia($f[2]);
            $cat->familiaNombre=isset($f[3]) ? $f[3] : 'Sin Familia';
            array_push($categorias, $cat);
        }
        return $categorias;
    }

    public function guardar(Categoria $categoria){
        $db=new DB();
        $cn=$db->conectar();
        $sql="insert into categoria (nombre, idfamilia) values (:nom, :idfam)";
        $ps=$cn->prepare($sql);
        $nom=$categoria->getNombre();
        $idfam=$categoria->getIdFamilia();
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':idfam', $idfam);
        $ps->execute();
    }

    public function modificar(Categoria $categoria){
        $db=new DB();
        $cn=$db->conectar();
        $sql="update categoria set nombre=:nom, idfamilia=:idfam where idcategoria=:id";
        $ps=$cn->prepare($sql);
        $nom=$categoria->getNombre();
        $idfam=$categoria->getIdFamilia();
        $id=$categoria->getIdCategoria();
        $ps->bindParam(':nom', $nom);
        $ps->bindParam(':idfam', $idfam);
        $ps->bindParam(':id', $id);
        $ps->execute();
    }

    public function borrar($idcategoria){
        $db=new DB();
        $cn=$db->conectar();
        $sql="delete from categoria where idcategoria=:id";
        $ps=$cn->prepare($sql);
        $ps->bindParam(':id', $idcategoria);
        $ps->execute();
    }

    public function buscarPorId($idcategoria){
        $db=new DB();
        $cn=$db->conectar();
        $sql="select * from categoria where idcategoria=:id";
        $ps=$cn->prepare($sql);
        $ps->bindParam(':id', $idcategoria);
        $ps->execute();
        $f=$ps->fetch(PDO::FETCH_NUM);
        if($f){
            $cat=new Categoria();
            $cat->setIdCategoria($f[0]);
            $cat->setNombre($f[1]);
            $cat->setIdFamilia($f[2]);
            return $cat;
        }
        return null;
    }

    public function cargarPaginado($pagina=1, $porPagina=10){
        $db=new DB();
        $cn=$db->conectar();
        $offset=($pagina - 1) * $porPagina;
        $sql="select c.idcategoria, c.nombre, c.idfamilia, COALESCE(f.nombre, 'Sin Familia') as nombrefamilia from categoria c left join familia f on c.idfamilia = f.idfamilia order by c.idcategoria LIMIT :limit OFFSET :offset";
        $ps=$cn->prepare($sql);
        $ps->bindValue(':limit', (int)$porPagina, PDO::PARAM_INT);
        $ps->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $ps->execute();
        $filas=$ps->fetchAll(PDO::FETCH_NUM);
        $categorias=array();
        foreach($filas as $f){
            $cat=new Categoria();
            $cat->setIdCategoria($f[0]);
            $cat->setNombre($f[1]);
            $cat->setIdFamilia($f[2]);
            $cat->familiaNombre=isset($f[3]) ? $f[3] : 'Sin Familia';
            array_push($categorias, $cat);
        }
        return $categorias;
    }

    public function contarTotal(){
        $db=new DB();
        $cn=$db->conectar();
        $sql="select count(*) from categoria";
        $ps=$cn->prepare($sql);
        $ps->execute();
        $resultado=$ps->fetch(PDO::FETCH_NUM);
        return (int)$resultado[0];
    }
}
?>