<?php
    require_once '../entidades/Categoria.php';
    require_once '../interfaces/ICategoria.php';
    require_once '../logica/LCategoria.php';
    require_once '../logica/LFamilia.php';
    $log=new LCategoria();
    
    if($_POST){
        if(!empty($_POST['txtNom']) && !empty($_POST['selFamilia']) && !empty($_POST['txtId'])){
            $id=filter_var($_POST['txtId'], FILTER_VALIDATE_INT);
            $idfam=filter_var($_POST['selFamilia'], FILTER_VALIDATE_INT);
            if($id !== false && $idfam !== false){
                $cat=new Categoria();
                $cat->setIdCategoria($id);
                $cat->setNombre(trim($_POST['txtNom']));
                $cat->setIdFamilia($idfam);
                $log->modificar($cat);
                header('Location: cargarcategorias.php');
                exit();
            }
        }
    }
    
    $id=$_GET['idcat'] ?? '';
    $cat=null;
    if($id){
        $id=filter_var($id, FILTER_VALIDATE_INT);
        if($id !== false){
            $cat=$log->buscarPorId($id);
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
    <title>Modificar Categoría</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Modificación de Categorías</h1>
        <hr>
        <a href="cargarcategorias.php" class="btn">Volver</a>
        <br><br>
        <?php
            if($cat){
        ?>
        <form action="" method="post">
            <input type="hidden" name="txtId" value="<?=htmlspecialchars($cat->getIdCategoria(), ENT_QUOTES, 'UTF-8')?>">
            <div class="form-group">
                <input type="text" name="txtNom" value="<?=htmlspecialchars($cat->getNombre(), ENT_QUOTES, 'UTF-8')?>" placeholder="Ingrese Nombre" required>
            </div>
            <div class="form-group">
                <select name="selFamilia" required>
                    <option value="">Seleccione una Familia</option>
                    <?php
                        foreach($familias as $fam){
                            $selected=($fam->getIdFamilia() == $cat->getIdFamilia()) ? 'selected' : '';
                    ?>
                    <option value="<?=htmlspecialchars($fam->getIdFamilia(), ENT_QUOTES, 'UTF-8')?>" <?=$selected?>>
                        <?=htmlspecialchars($fam->getNombre(), ENT_QUOTES, 'UTF-8')?>
                    </option>
                    <?php
                        }
                    ?>
                </select>
            </div>
            <div class="form-actions">
                <input type="submit" value="Modificar">
            </div>
        </form>
        <?php
            } else {
        ?>
        <div class="alert alert-error">
            <p>No se encontró la categoría especificada o no se proporcionó un ID válido.</p>
            <a href="cargarcategorias.php" class="btn">Volver a la lista</a>
        </div>
        <?php
            }
        ?>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>

