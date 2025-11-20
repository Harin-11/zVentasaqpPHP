<?php
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    require_once '../logica/LCliente.php';
    if(isset($_GET['idcli']) && !empty($_GET['idcli'])){
        $id=filter_var($_GET['idcli'], FILTER_VALIDATE_INT);
        if($id !== false){
            $log=new LCliente();
            $cli=$log->buscarPorId($id);
            if($cli){
                $log->borrar($id);
            }
        }
    }
    header('Location: cargarclientes.php');
    exit();
?>

