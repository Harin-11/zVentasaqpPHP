<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Clientes</title>
    <link rel="stylesheet" href="../assets/estilos.css">
</head>
<body>
    <div class="container">
        <h1>Módulo de Clientes</h1>
        <hr>
        <a href="../index.php" class="btn">Inicio</a>
        <a href="guardarcliente.php" class="btn btn-success">Crear Nuevo</a>
        <?php
        require_once '../entidades/Cliente.php';
        require_once '../interfaces/ICliente.php';
        require_once '../logica/LCliente.php';
        $log=new LCliente();
        $clientes=$log->cargar();
        ?>
        <?php
        if(count($clientes) > 0){
        ?>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombres</th>
                    <th>Apellidos</th>
                    <th>DNI</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach($clientes as $cli){
                ?>
                <tr>
                    <td><?=htmlspecialchars($cli->getIdCliente(), ENT_QUOTES, 'UTF-8')?></td>
                    <td><?=htmlspecialchars($cli->getNombres(), ENT_QUOTES, 'UTF-8')?></td>
                    <td><?=htmlspecialchars($cli->getApellidos(), ENT_QUOTES, 'UTF-8')?></td>
                    <td><?=htmlspecialchars($cli->getDni(), ENT_QUOTES, 'UTF-8')?></td>
                    <td class="actions">
                        <a href="modificarcliente.php?idcli=<?=htmlspecialchars($cli->getIdCliente(), ENT_QUOTES, 'UTF-8')?>" class="btn-edit">Modificar</a>
                        <a href="borrarcliente.php?idcli=<?=htmlspecialchars($cli->getIdCliente(), ENT_QUOTES, 'UTF-8')?>" class="btn-delete">Borrar</a>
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
            <p>No hay clientes registrados. <a href="guardarcliente.php" class="btn btn-success">Crear el primero</a></p>
        </div>
        <?php
        }
        ?>
    </div>
    <script src="../assets/script.js"></script>
</body>
</html>