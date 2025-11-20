<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Categorías</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Módulo de Categorías</h1>
        <hr>
        <a href="guardarcategoria.php" class="btn btn-success">Crear Nuevo</a>
        <?php
            require_once '../entidades/Categoria.php';
            require_once '../interfaces/ICategoria.php';
            require_once '../logica/LCategoria.php';
            $log=new LCategoria();
            $categorias= $log->cargar();
            $totalCategorias=count($categorias);
        ?>
        <p style="margin: 15px 0; color: #666;">Total de categorías: <strong><?=$totalCategorias?></strong></p>
        <?php
            if($totalCategorias > 0){
        ?>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Familia</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($categorias as $cat){
                        $familiaNombre=isset($cat->familiaNombre) ? $cat->familiaNombre : 'N/A';
                ?> 
                <tr>
                    <td><?=htmlspecialchars($cat->getIdCategoria(), ENT_QUOTES, 'UTF-8')?></td>
                    <td><?=htmlspecialchars($cat->getNombre(), ENT_QUOTES, 'UTF-8')?></td>
                    <td><?=htmlspecialchars($familiaNombre, ENT_QUOTES, 'UTF-8')?></td>
                    <td class="actions">
                        <a href="modificarcategoria.php?idcat=<?=htmlspecialchars($cat->getIdCategoria(), ENT_QUOTES, 'UTF-8')?>" class="btn-edit">Modificar</a>
                        <a href="borrarcategoria.php?idcat=<?=htmlspecialchars($cat->getIdCategoria(), ENT_QUOTES, 'UTF-8')?>" class="btn-delete">Borrar</a>
                    </td>
                </tr>
                <?php
                    }       
                ?>
            </tbody>
        </table>
        <?php
            } else {
        ?>
        <div class="alert">
            <p>No hay categorías registradas. <a href="guardarcategoria.php" class="btn btn-success">Crear la primera</a></p>
        </div>
        <?php
            }
        ?>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>

