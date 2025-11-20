<?php
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    if(isset($_GET['idcat']) && !empty($_GET['idcat'])){
        $id=filter_var($_GET['idcat'], FILTER_VALIDATE_INT);
        if($id !== false){
            $log=new LCategoria();
            $cat=$log->buscarPorId($id);
            if($cat){
                $log->borrar($id);
            }
        }
    }
    header('Location: cargarcategorias.php');
    exit();
?>

