<?php
require_once '../entidades/Familia.php';
require_once '../interfaces/IFamilia.php';
require_once '../logica/LFamilia.php';

if($_POST){
    if(!empty($_POST['txtNom']) && !empty($_POST['txtDes'])){
        $fam=new Familia();
        $fam->setNombre(trim($_POST['txtNom']));
        $fam->setDescripcion(trim($_POST['txtDes']));
        $log=new LFamilia();
        $log->guardar($fam);
        header('Location: cargarfamilias.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Familias</title>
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
            box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.1), 0 4px 12px rgba(168, 85, 247, 0.2);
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
<body class="bg-gradient-to-br from-purple-50 via-pink-50 to-fuchsia-50 min-h-screen relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-30">
        <div class="absolute top-20 left-20 w-64 h-64 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl animate-blob"></div>
        <div class="absolute top-40 right-20 w-64 h-64 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000"></div>
    </div>
    <div class="container mx-auto px-4 py-8 max-w-2xl relative z-10">
        <div class="glass-effect bg-white/90 rounded-2xl shadow-2xl p-8 fade-in backdrop-blur-lg border border-white/20">
            <div class="flex items-center space-x-3 mb-4">
                <div class="p-3 bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg">
                    <ph-users-plus class="ph ph-users-plus text-2xl text-white"></ph-users-plus>
                </div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-pink-600 bg-clip-text text-transparent">Inserción de Familias</h1>
            </div>
            <hr class="mb-6 border-gray-300 opacity-30">
            <div class="mb-6 flex flex-wrap gap-3">
                <a href="../index.php" class="btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg font-medium shadow-md">
                    <ph-house class="ph ph-house text-lg"></ph-house>
                    <span>Inicio</span>
                </a>
                <a href="cargarfamilias.php" class="btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg font-medium shadow-md">
                    <ph-arrow-left class="ph ph-arrow-left text-lg"></ph-arrow-left>
                    <span>Volver</span>
                </a>
            </div>
            <form action="" method="post" class="space-y-6">
                <div class="form-group">
                    <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 mb-2">
                        <ph-tag class="ph ph-tag text-purple-600"></ph-tag>
                        <span>Nombre de la Familia</span>
                    </label>
                    <input type="text" name="txtNom" placeholder="Ingrese Nombre" required
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 hover:border-purple-400">
                </div>
                <div class="form-group">
                    <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 mb-2">
                        <ph-file-text class="ph ph-file-text text-purple-600"></ph-file-text>
                        <span>Descripción</span>
                    </label>
                    <input type="text" name="txtDes" placeholder="Ingrese Descripción" required
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 hover:border-purple-400">
                </div>
                <div class="pt-4">
                    <button type="submit" class="btn-action flex items-center justify-center space-x-2 w-full px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-semibold text-lg shadow-lg">
                        <ph-floppy-disk class="ph ph-floppy-disk text-xl"></ph-floppy-disk>
                        <span>Guardar</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
