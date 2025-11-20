<?php
    require_once '../entidades/Familia.php';
    require_once '../interfaces/IFamilia.php';
    require_once '../logica/LFamilia.php';
    if(isset($_GET['idfam']) && !empty($_GET['idfam'])){
        $id=filter_var($_GET['idfam'], FILTER_VALIDATE_INT);
        if($id !== false){
            $log=new LFamilia();
            $fam=$log->buscarPorId($id);
            if($fam){
                $log->borrar($id);
            }
        }
    }
    header('Location: cargarfamilias.php');
    exit();
?>

