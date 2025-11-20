<?php
    require_once '../entidades/Familia.php';
    require_once '../interfaces/IFamilia.php';
    require_once '../logica/LFamilia.php';
    if($_POST){
        if(!empty($_POST['txtNom']) && !empty($_POST['txtDes'])){
            $fam=new Familia();
            $fam->setNombre(trim($_POST['txtNom']));
            $fam->setDescripcion(trim($_POST['txtDes']));
            $log=new LFamilia();
            $log->guardar($fam);
            header('Location: cargarfamilias.php');
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Familias</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Inserción de Familias</h1>
        <hr>
        <a href="cargarfamilias.php" class="btn">Volver</a>
        <br><br>
        <form action="" method="post">
            <div class="form-group">
                <input type="text" name="txtNom" placeholder="Ingrese Nombre" required>
            </div>
            <div class="form-group">
                <input type="text" name="txtDes" placeholder="Ingrese Descripción" required>
            </div>
            <div class="form-actions">
                <input type="submit" value="Guardar">
            </div>
        </form>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>
