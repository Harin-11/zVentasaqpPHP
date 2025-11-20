<?php
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    require_once '../logica/LCliente.php';
    if($_POST){
        if(!empty($_POST['txtNom']) && !empty($_POST['txtApe']) && !empty($_POST['txtDni'])){
            $cli=new Cliente();
            $cli->setNombres(trim($_POST['txtNom']));
            $cli->setApellidos(trim($_POST['txtApe']));
            $cli->setDni(trim($_POST['txtDni']));
            $log=new LCliente();
            $log->guardar($cli);
            header('Location: cargarclientes.php');
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Clientes</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Inserción de Clientes</h1>
        <hr>
        <a href="cargarclientes.php" class="btn">Volver</a>
        <br><br>
        <form action="" method="post">
            <div class="form-group">
                <input type="text" name="txtNom" placeholder="Ingrese Nombres" required>
            </div>
            <div class="form-group">
                <input type="text" name="txtApe" placeholder="Ingrese Apellidos" required>
            </div>
            <div class="form-group">
                <input type="text" name="txtDni" placeholder="Ingrese DNI" required>
            </div>
            <div class="form-actions">
                <input type="submit" value="Guardar">
            </div>
        </form>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>

