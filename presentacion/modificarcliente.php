<?php
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    require_once '../logica/LCliente.php';
    $log=new LCliente();
    
    if($_POST){
        if(!empty($_POST['txtNom']) && !empty($_POST['txtApe']) && !empty($_POST['txtDni']) && !empty($_POST['txtId'])){
            $id=filter_var($_POST['txtId'], FILTER_VALIDATE_INT);
            if($id !== false){
                $cli=new Cliente();
                $cli->setIdCliente($id);
                $cli->setNombres(trim($_POST['txtNom']));
                $cli->setApellidos(trim($_POST['txtApe']));
                $cli->setDni(trim($_POST['txtDni']));
                $log->modificar($cli);
                header('Location: cargarclientes.php');
                exit();
            }
        }
    }
    
    $id=$_GET['idcli'] ?? '';
    $cli=null;
    if($id){
        $id=filter_var($id, FILTER_VALIDATE_INT);
        if($id !== false){
            $cli=$log->buscarPorId($id);
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Cliente</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Modificación de Clientes</h1>
        <hr>
        <a href="cargarclientes.php" class="btn">Volver</a>
        <br><br>
        <?php
            if($cli){
        ?>
        <form action="" method="post">
            <input type="hidden" name="txtId" value="<?=htmlspecialchars($cli->getIdCliente(), ENT_QUOTES, 'UTF-8')?>">
            <div class="form-group">
                <input type="text" name="txtNom" value="<?=htmlspecialchars($cli->getNombres(), ENT_QUOTES, 'UTF-8')?>" placeholder="Ingrese Nombres" required>
            </div>
            <div class="form-group">
                <input type="text" name="txtApe" value="<?=htmlspecialchars($cli->getApellidos(), ENT_QUOTES, 'UTF-8')?>" placeholder="Ingrese Apellidos" required>
            </div>
            <div class="form-group">
                <input type="text" name="txtDni" value="<?=htmlspecialchars($cli->getDni(), ENT_QUOTES, 'UTF-8')?>" placeholder="Ingrese DNI" required>
            </div>
            <div class="form-actions">
                <input type="submit" value="Modificar">
            </div>
        </form>
        <?php
            } else {
        ?>
        <div class="alert alert-error">
            <p>No se encontró el cliente especificado o no se proporcionó un ID válido.</p>
            <a href="cargarclientes.php" class="btn">Volver a la lista</a>
        </div>
        <?php
            }
        ?>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>

