<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Ventas AQP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes glow {
            0%, 100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
            50% { box-shadow: 0 0 40px rgba(59, 130, 246, 0.8); }
        }
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(2); opacity: 0; }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        .slide-in {
            animation: slideIn 0.4s ease-out;
        }
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        .glow-effect {
            animation: glow 2s ease-in-out infinite;
        }
        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            background-size: 2000px 100%;
            animation: shimmer 2s infinite;
        }
        .pulse-ring {
            position: relative;
        }
        .pulse-ring::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid currentColor;
            transform: translate(-50%, -50%);
            animation: pulse-ring 2s ease-out infinite;
        }
        .ph {
            transition: all 0.3s ease;
        }
        .group:hover .ph {
            transform: scale(1.1) rotate(5deg);
        }
        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }
        .card-hover::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }
        .card-hover:hover::after {
            left: 100%;
        }
        .card-hover:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        @keyframes gradient-shift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        .gradient-animated {
            background-size: 200% 200%;
            animation: gradient-shift 3s ease infinite;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 min-h-screen relative overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-20 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob"></div>
        <div class="absolute top-40 right-20 w-72 h-72 bg-blue-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-20 left-40 w-72 h-72 bg-green-300 rounded-full mix-blend-multiply filter blur-xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>
    <div class="container mx-auto px-4 py-8 max-w-6xl relative z-10">
        <div class="glass-effect bg-white/80 rounded-2xl shadow-2xl p-8 fade-in backdrop-blur-lg">
            <div class="text-center mb-8">
                <h1 class="text-5xl font-bold bg-gradient-to-r from-blue-600 via-purple-600 to-green-600 bg-clip-text text-transparent mb-2 animate-pulse">
                    Sistema de Ventas AQP
                </h1>
                <p class="text-gray-600 text-lg mt-2">Gestiona Familias, Categorías y Clientes</p>
            </div>
            <hr class="mb-8 border-gray-300 opacity-30">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <a href="presentacion/cargarfamilias.php" class="group relative card-hover gradient-animated bg-gradient-to-br from-purple-500 via-purple-600 to-purple-700 rounded-xl p-8 text-white text-center shadow-xl slide-in">
                    <div class="relative z-10">
                        <div class="float-animation inline-block">
                            <ph-users class="ph ph-users text-6xl mb-4 mx-auto drop-shadow-lg"></ph-users>
                        </div>
                        <h2 class="text-2xl font-bold mb-2">Familias</h2>
                        <p class="text-purple-100 text-sm">Gestiona familias de productos</p>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-br from-white/0 via-white/10 to-white/0 opacity-0 group-hover:opacity-100 rounded-xl transition-opacity duration-300"></div>
                    <div class="absolute top-2 right-2 w-3 h-3 bg-white rounded-full opacity-60 pulse-ring"></div>
                </a>
                <a href="presentacion/cargarcategorias.php" class="group relative card-hover gradient-animated bg-gradient-to-br from-blue-500 via-blue-600 to-blue-700 rounded-xl p-8 text-white text-center shadow-xl slide-in" style="animation-delay: 0.1s">
                    <div class="relative z-10">
                        <div class="float-animation inline-block">
                            <ph-folders class="ph ph-folders text-6xl mb-4 mx-auto drop-shadow-lg"></ph-folders>
                        </div>
                        <h2 class="text-2xl font-bold mb-2">Categorías</h2>
                        <p class="text-blue-100 text-sm">Administra categorías</p>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-br from-white/0 via-white/10 to-white/0 opacity-0 group-hover:opacity-100 rounded-xl transition-opacity duration-300"></div>
                    <div class="absolute top-2 right-2 w-3 h-3 bg-white rounded-full opacity-60 pulse-ring"></div>
                </a>
                <a href="presentacion/cargarclientes.php" class="group relative card-hover gradient-animated bg-gradient-to-br from-green-500 via-green-600 to-green-700 rounded-xl p-8 text-white text-center shadow-xl slide-in" style="animation-delay: 0.2s">
                    <div class="relative z-10">
                        <div class="float-animation inline-block">
                            <ph-user-circle class="ph ph-user-circle text-6xl mb-4 mx-auto drop-shadow-lg"></ph-user-circle>
                        </div>
                        <h2 class="text-2xl font-bold mb-2">Clientes</h2>
                        <p class="text-green-100 text-sm">Administra clientes</p>
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-br from-white/0 via-white/10 to-white/0 opacity-0 group-hover:opacity-100 rounded-xl transition-opacity duration-300"></div>
                    <div class="absolute top-2 right-2 w-3 h-3 bg-white rounded-full opacity-60 pulse-ring"></div>
                </a>
            </div>
        </div>
    </div>
    <style>
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        .animation-delay-4000 {
            animation-delay: 4s;
        }
    </style>
</body>
</html>