<?php
header('Content-Type: application/json');
require_once '../entidades/Cliente.php';
require_once '../interfaces/ICliente.php';
require_once '../logica/LCliente.php';

$log=new LCliente();
$pagina=isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$porPagina=isset($_GET['porPagina']) ? (int)$_GET['porPagina'] : 10;

$clientes=$log->cargarPaginado($pagina, $porPagina);
$total=$log->contarTotal();
$totalPaginas=ceil($total / $porPagina);

$resultado=array(
    'datos' => array(),
    'pagina' => $pagina,
    'totalPaginas' => $totalPaginas,
    'total' => $total
);

foreach($clientes as $cli){
    $resultado['datos'][]=array(
        'id' => $cli->getIdCliente(),
        'nombres' => $cli->getNombres(),
        'apellidos' => $cli->getApellidos(),
        'dni' => $cli->getDni()
    );
}

echo json_encode($resultado);
?>

