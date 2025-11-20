<?php
header('Content-Type: application/json');
require_once '../entidades/Categoria.php';
require_once '../interfaces/ICategoria.php';
require_once '../logica/LCategoria.php';

$log=new LCategoria();
$pagina=isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$porPagina=isset($_GET['porPagina']) ? (int)$_GET['porPagina'] : 10;

$categorias=$log->cargarPaginado($pagina, $porPagina);
$total=$log->contarTotal();
$totalPaginas=ceil($total / $porPagina);

$resultado=array(
    'datos' => array(),
    'pagina' => $pagina,
    'totalPaginas' => $totalPaginas,
    'total' => $total
);

foreach($categorias as $cat){
    $resultado['datos'][]=array(
        'id' => $cat->getIdCategoria(),
        'nombre' => $cat->getNombre(),
        'familia' => isset($cat->familiaNombre) ? $cat->familiaNombre : 'Sin Familia'
    );
}

echo json_encode($resultado);
?>

