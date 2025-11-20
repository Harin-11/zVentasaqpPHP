<?php
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    require_once '../logica/LFamilia.php';
    if($_POST){
        if(!empty($_POST['txtNom']) && !empty($_POST['selFamilia'])){
            $idfam=filter_var($_POST['selFamilia'], FILTER_VALIDATE_INT);
            if($idfam !== false){
                $cat=new Categoria();
                $cat->setNombre(trim($_POST['txtNom']));
                $cat->setIdFamilia($idfam);
                $log=new LCategoria();
                $log->guardar($cat);
                header('Location: cargarcategorias.php');
                exit();
            }
        }
    }
    $logFamilia=new LFamilia();
    $familias=$logFamilia->cargar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Categorías</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Inserción de Categorías</h1>
        <hr>
        <a href="cargarcategorias.php" class="btn">Volver</a>
        <br><br>
        <form action="" method="post">
            <div class="form-group">
                <input type="text" name="txtNom" placeholder="Ingrese Nombre" required>
            </div>
            <div class="form-group">
                <select name="selFamilia" required>
                    <option value="">Seleccione una Familia</option>
                    <?php
                        foreach($familias as $fam){
                    ?>
                    <option value="<?=htmlspecialchars($fam->getIdFamilia(), ENT_QUOTES, 'UTF-8')?>">
                        <?=htmlspecialchars($fam->getNombre(), ENT_QUOTES, 'UTF-8')?>
                    </option>
                    <?php
                        }
                    ?>
                </select>
            </div>
            <div class="form-actions">
                <input type="submit" value="Guardar">
            </div>
        </form>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>

