<?php
header('Content-Type: application/json');
require_once '../entidades/Familia.php';
require_once '../interfaces/IFamilia.php';
require_once '../logica/LFamilia.php';

$log=new LFamilia();
$pagina=isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$porPagina=isset($_GET['porPagina']) ? (int)$_GET['porPagina'] : 10;

$familias=$log->cargarPaginado($pagina, $porPagina);
$total=$log->contarTotal();
$totalPaginas=ceil($total / $porPagina);

$resultado=array(
    'datos' => array(),
    'pagina' => $pagina,
    'totalPaginas' => $totalPaginas,
    'total' => $total
);

foreach($familias as $fam){
    $resultado['datos'][]=array(
        'id' => $fam->getIdFamilia(),
        'nombre' => $fam->getNombre(),
        'descripcion' => $fam->getDescripcion()
    );
}

echo json_encode($resultado);
?>

