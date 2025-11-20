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
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../assets/efectos.css">
    <style>
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .input-focus {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .input-focus:focus {
            transform: scale(1.02);
            box-shadow: 0 0 0 4px rgba(234, 179, 8, 0.1), 0 4px 12px rgba(234, 179, 8, 0.2);
        }
        .form-group {
            animation: slideIn 0.5s ease-out forwards;
            opacity: 0;
        }
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-30">
        <div class="absolute top-20 left-20 w-64 h-64 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl animate-blob"></div>
        <div class="absolute top-40 right-20 w-64 h-64 bg-orange-300 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000"></div>
    </div>
    <div class="container mx-auto px-4 py-8 max-w-2xl relative z-10">
        <div class="glass-effect bg-white/90 rounded-2xl shadow-2xl p-8 fade-in backdrop-blur-lg border border-white/20">
            <div class="flex items-center space-x-3 mb-4">
                <div class="p-3 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-lg shadow-lg">
                    <ph-pencil class="ph ph-pencil text-2xl text-white"></ph-pencil>
                </div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-yellow-600 to-orange-600 bg-clip-text text-transparent">Modificación de Categorías</h1>
            </div>
            <hr class="mb-6 border-gray-300 opacity-30">
            <div class="mb-6 flex flex-wrap gap-3">
                <a href="../index.php" class="btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg font-medium shadow-md">
                    <ph-house class="ph ph-house text-lg"></ph-house>
                    <span>Inicio</span>
                </a>
                <a href="cargarcategorias.php" class="btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg font-medium shadow-md">
                    <ph-arrow-left class="ph ph-arrow-left text-lg"></ph-arrow-left>
                    <span>Volver</span>
                </a>
            </div>
            <?php
            if($cat){
            ?>
            <form action="" method="post" class="space-y-6">
                <input type="hidden" name="txtId" value="<?=htmlspecialchars($cat->getIdCategoria(), ENT_QUOTES, 'UTF-8')?>">
                <div class="form-group">
                    <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 mb-2">
                        <ph-tag class="ph ph-tag text-blue-600"></ph-tag>
                        <span>Nombre de la Categoría</span>
                    </label>
                    <input type="text" name="txtNom" value="<?=htmlspecialchars($cat->getNombre(), ENT_QUOTES, 'UTF-8')?>" placeholder="Ingrese Nombre" required
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 hover:border-blue-400">
                </div>
                <div class="form-group">
                    <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 mb-2">
                        <ph-folders class="ph ph-folders text-blue-600"></ph-folders>
                        <span>Familia</span>
                    </label>
                    <select name="selFamilia" required
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 hover:border-blue-400 cursor-pointer">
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
                <div class="pt-4">
                    <button type="submit" class="btn-action flex items-center justify-center space-x-2 w-full px-6 py-3 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg font-semibold text-lg shadow-lg">
                        <ph-check-circle class="ph ph-check-circle text-xl"></ph-check-circle>
                        <span>Modificar</span>
                    </button>
                </div>
            </form>
            <?php
            } else {
            ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
                <p class="text-red-700 mb-4">No se encontró la categoría especificada o no se proporcionó un ID válido.</p>
                <div class="space-x-3">
                    <a href="../index.php" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition duration-200">
                        Inicio
                    </a>
                    <a href="cargarcategorias.php" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition duration-200">
                        Volver a la lista
                    </a>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>
</html>
