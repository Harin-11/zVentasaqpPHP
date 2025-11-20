<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    class LCategoria implements ICategoria{
        public function cargar(){
            $db=new DB(); //declaramos nuestra instancia DB para consumir el método conectar
            $cn=$db->conectar(); //obtenemos la conexión que retorna nuestro método
            $sql="select c.idcategoria, c.nombre, c.idfamilia, COALESCE(f.nombre, 'Sin Familia') as nombrefamilia from categoria c left join familia f on c.idfamilia = f.idfamilia order by c.idcategoria"; //consulta a ejecutar con left join
            $ps=$cn->prepare($sql); //preparamos la query
            $ps->execute(); //ejecutamos la query
            $filas=$ps->fetchAll(PDO::FETCH_NUM); //obtenemos todas las filas de la ejecución
            $categorias= array(); //declaramos una lista de tamaño dinámico
            foreach($filas as $f){ //iteramos nuestras filas
                $cat=new Categoria(); //declaramos un objeto de tipo categoria para setearle nuestra fila
                $cat->setIdCategoria($f[0]);
                $cat->setNombre($f[1]);
                $cat->setIdFamilia($f[2]);
                //guardamos el nombre de la familia en una propiedad temporal
                $cat->familiaNombre=isset($f[3]) ? $f[3] : 'Sin Familia';
                array_push($categorias, $cat); //agregamos nuestro objeto con la fila seteada a nuestra lista de categorias
            }
            return $categorias; //devolvemos el listado de categorias poblado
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
    }
?>

