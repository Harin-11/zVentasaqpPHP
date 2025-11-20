<?php
    require_once '../entidades/Familia.php';
    require_once '../interfaces/IFamilia.php';
    require_once '../logica/LFamilia.php';
    $log=new LFamilia();
    
    if($_POST){
        if(!empty($_POST['txtNom']) && !empty($_POST['txtDes']) && !empty($_POST['txtId'])){
            $id=filter_var($_POST['txtId'], FILTER_VALIDATE_INT);
            if($id !== false){
                $fam=new Familia();
                $fam->setIdFamilia($id);
                $fam->setNombre(trim($_POST['txtNom']));
                $fam->setDescripcion(trim($_POST['txtDes']));
                $log->modificar($fam);
                header('Location: cargarfamilias.php');
                exit();
            }
        }
    }
    
    $id=$_GET['idfam'] ?? '';
    $fam=null;
    if($id){
        $id=filter_var($id, FILTER_VALIDATE_INT);
        if($id !== false){
            $fam=$log->buscarPorId($id);
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modificar Familia</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Modificación de Familias</h1>
        <hr>
        <a href="cargarfamilias.php" class="btn">Volver</a>
        <br><br>
        <?php
            if($fam){
        ?>
        <form action="" method="post">
            <input type="hidden" name="txtId" value="<?=htmlspecialchars($fam->getIdFamilia(), ENT_QUOTES, 'UTF-8')?>">
            <div class="form-group">
                <input type="text" name="txtNom" value="<?=htmlspecialchars($fam->getNombre(), ENT_QUOTES, 'UTF-8')?>" placeholder="Ingrese Nombre" required>
            </div>
            <div class="form-group">
                <input type="text" name="txtDes" value="<?=htmlspecialchars($fam->getDescripcion(), ENT_QUOTES, 'UTF-8')?>" placeholder="Ingrese Descripción" required>
            </div>
            <div class="form-actions">
                <input type="submit" value="Modificar">
            </div>
        </form>
        <?php
            } else {
        ?>
        <div class="alert alert-error">
            <p>No se encontró la familia especificada o no se proporcionó un ID válido.</p>
            <a href="cargarfamilias.php" class="btn">Volver a la lista</a>
        </div>
        <?php
            }
        ?>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>
