<?php
require_once '../entidades/Cliente.php';
require_once '../interfaces/ICliente.php';
require_once '../logica/LCliente.php';

if($_POST){
    if(!empty($_POST['txtNom']) && !empty($_POST['txtApe']) && !empty($_POST['txtDni'])){
        $cli=new Cliente();
        $cli->setNombres(trim($_POST['txtNom']));
        $cli->setApellidos(trim($_POST['txtApe']));
        $cli->setDni(trim($_POST['txtDni']));
        $log=new LCliente();
        $log->guardar($cli);
        header('Location: cargarclientes.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inserción de Clientes</title>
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
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.1), 0 4px 12px rgba(34, 197, 94, 0.2);
        }
        .form-group {
            animation: slideIn 0.5s ease-out forwards;
            opacity: 0;
        }
        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body class="bg-gradient-to-br from-green-50 via-emerald-50 to-teal-50 min-h-screen relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-30">
        <div class="absolute top-20 left-20 w-64 h-64 bg-green-300 rounded-full mix-blend-multiply filter blur-xl animate-blob"></div>
        <div class="absolute top-40 right-20 w-64 h-64 bg-emerald-300 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000"></div>
    </div>
    <div class="container mx-auto px-4 py-8 max-w-2xl relative z-10">
        <div class="glass-effect bg-white/90 rounded-2xl shadow-2xl p-8 fade-in backdrop-blur-lg border border-white/20">
            <div class="flex items-center space-x-3 mb-4">
                <div class="p-3 bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg">
                    <ph-user-plus class="ph ph-user-plus text-2xl text-white"></ph-user-plus>
                </div>
                <h1 class="text-3xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">Inserción de Clientes</h1>
            </div>
            <hr class="mb-6 border-gray-300 opacity-30">
            <div class="mb-6 flex flex-wrap gap-3">
                <a href="../index.php" class="btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg font-medium shadow-md">
                    <ph-house class="ph ph-house text-lg"></ph-house>
                    <span>Inicio</span>
                </a>
                <a href="cargarclientes.php" class="btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-medium shadow-md">
                    <ph-arrow-left class="ph ph-arrow-left text-lg"></ph-arrow-left>
                    <span>Volver</span>
                </a>
            </div>
            <form action="" method="post" class="space-y-6">
                <div class="form-group">
                    <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 mb-2">
                        <ph-user class="ph ph-user text-green-600"></ph-user>
                        <span>Nombres</span>
                    </label>
                    <input type="text" name="txtNom" placeholder="Ingrese Nombres" required
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-400">
                </div>
                <div class="form-group">
                    <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 mb-2">
                        <ph-user-focus class="ph ph-user-focus text-green-600"></ph-user-focus>
                        <span>Apellidos</span>
                    </label>
                    <input type="text" name="txtApe" placeholder="Ingrese Apellidos" required
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-400">
                </div>
                <div class="form-group">
                    <label class="flex items-center space-x-2 text-sm font-medium text-gray-700 mb-2">
                        <ph-credit-card class="ph ph-credit-card text-green-600"></ph-credit-card>
                        <span>DNI</span>
                    </label>
                    <input type="text" name="txtDni" placeholder="Ingrese DNI" required
                        class="input-focus w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 hover:border-green-400 font-mono">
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
