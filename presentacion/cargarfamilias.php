<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Familias</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Módulo de Familias</h1>
        <hr>
        <a href="../index.php" class="btn">Inicio</a>
        <a href="guardarfamilia.php" class="btn btn-success">Crear Nuevo</a>
        <?php
        require_once '../entidades/Familia.php';
        require_once '../interfaces/IFamilia.php';
        require_once '../logica/LFamilia.php';
        $log=new LFamilia();
        $familias=$log->cargar();
        ?>
        <?php
        if(count($familias) > 0){
        ?>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($familias as $fam){
                ?>
                <tr>
                    <td><?=htmlspecialchars($fam->getIdFamilia(), ENT_QUOTES, 'UTF-8')?></td>
                    <td><?=htmlspecialchars($fam->getNombre(), ENT_QUOTES, 'UTF-8')?></td>
                    <td><?=htmlspecialchars($fam->getDescripcion(), ENT_QUOTES, 'UTF-8')?></td>
                    <td class="actions">
                        <a href="modificarfamilia.php?idfam=<?=htmlspecialchars($fam->getIdFamilia(), ENT_QUOTES, 'UTF-8')?>" class="btn-edit">Modificar</a>
                        <a href="borrarfamilia.php?idfam=<?=htmlspecialchars($fam->getIdFamilia(), ENT_QUOTES, 'UTF-8')?>" class="btn-delete">Borrar</a>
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
            <p>No hay familias registradas. <a href="guardarfamilia.php" class="btn btn-success">Crear la primera</a></p>
        </div>
        <?php
        }
        ?>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>