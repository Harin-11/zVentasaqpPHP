<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Módulo de Familias</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link rel="stylesheet" href="../assets/efectos.css">
    <style>
        .table-row:hover { 
            background: linear-gradient(90deg, rgba(168, 85, 247, 0.1), rgba(168, 85, 247, 0.05)) !important;
            box-shadow: 0 4px 12px rgba(168, 85, 247, 0.15);
        }
        .table-row::before {
            background: linear-gradient(to bottom, #a855f7, #9333ea);
        }
        thead tr {
            background: linear-gradient(to-r, #9333ea, #a855f7, #9333ea);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-purple-50 to-pink-100 min-h-screen">
    <div class="container mx-auto px-4 py-8 max-w-7xl">
        <div class="bg-white rounded-2xl shadow-2xl p-8 fade-in">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center mb-6 gap-4">
                <div class="flex items-center space-x-3">
                    <ph-users class="ph ph-users text-4xl text-purple-600"></ph-users>
                    <h1 class="text-3xl font-bold text-gray-800">Módulo de Familias</h1>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="../index.php" class="btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-gray-500 to-gray-600 text-white rounded-lg font-medium shadow-md">
                        <ph-house class="ph ph-house text-lg"></ph-house>
                        <span>Inicio</span>
                    </a>
                    <a href="guardarfamilia.php" class="btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-green-500 to-green-600 text-white rounded-lg font-medium shadow-md">
                        <ph-plus-circle class="ph ph-plus-circle text-lg"></ph-plus-circle>
                        <span>Crear Nuevo</span>
                    </a>
                </div>
            </div>
            <hr class="mb-6 border-gray-300">
            <div id="loading" class="text-center py-12">
                <div class="inline-block relative">
                    <ph-spinner class="ph ph-spinner text-6xl text-purple-500 mx-auto animate-spin drop-shadow-lg"></ph-spinner>
                    <div class="absolute inset-0 animate-ping">
                        <ph-spinner class="ph ph-spinner text-6xl text-purple-300 opacity-30"></ph-spinner>
                    </div>
                </div>
                <p class="mt-4 text-gray-600 font-medium animate-pulse">Cargando datos...</p>
                <div class="mt-4 w-64 mx-auto h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full shimmer-loading"></div>
                </div>
            </div>
            <div id="contenido" class="hidden">
                <div class="mb-4 flex justify-between items-center flex-wrap gap-4">
                    <div class="flex items-center space-x-3">
                        <p class="text-gray-600">Total: <span id="total" class="badge stat-number bg-gradient-to-r from-purple-500 to-purple-600 text-white px-3 py-1"></span> familias</p>
                    </div>
                    <select id="porPagina" class="btn-action px-4 py-2 border-2 border-purple-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all duration-200 hover:border-purple-500 hover:shadow-md cursor-pointer">
                        <option value="5">5 por página</option>
                        <option value="10" selected>10 por página</option>
                        <option value="20">20 por página</option>
                        <option value="50">50 por página</option>
                    </select>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-purple-600 via-purple-700 to-purple-600 text-white relative overflow-hidden">
                                <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider align-middle"><ph-hash class="ph ph-hash inline mr-2"></ph-hash>Id</th>
                                <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider align-middle"><ph-tag class="ph ph-tag inline mr-2"></ph-tag>Nombre</th>
                                <th class="px-6 py-4 text-left font-semibold uppercase tracking-wider align-middle"><ph-file-text class="ph ph-file-text inline mr-2"></ph-file-text>Descripción</th>
                                <th class="px-6 py-4 text-center font-semibold uppercase tracking-wider align-middle"><ph-gear class="ph ph-gear inline mr-2"></ph-gear>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tablaBody" class="bg-white">
                        </tbody>
                    </table>
                </div>
                <div id="paginacion" class="mt-6 flex justify-center items-center space-x-2">
                </div>
            </div>
            <div id="sinDatos" class="hidden text-center py-12">
                <ph-users class="ph ph-users text-6xl text-gray-400 mx-auto mb-4"></ph-users>
                <p class="text-gray-600 text-xl mb-4">No hay familias registradas</p>
                <a href="guardarfamilia.php" class="inline-flex items-center space-x-2 px-6 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition duration-200 transform hover:scale-105">
                    <ph-plus-circle class="ph ph-plus-circle"></ph-plus-circle>
                    <span>Crear la primera</span>
                </a>
            </div>
        </div>
    </div>
    <script>
        let paginaActual=1;
        let porPagina=10;

        function cargarDatos(){
            document.getElementById('loading').classList.remove('hidden');
            document.getElementById('contenido').classList.add('hidden');
            document.getElementById('sinDatos').classList.add('hidden');

            fetch(`api_familias.php?pagina=${paginaActual}&porPagina=${porPagina}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('loading').classList.add('hidden');
                    if(data.total === 0){
                        document.getElementById('sinDatos').classList.remove('hidden');
                    } else {
                        const totalEl=document.getElementById('total');
                        totalEl.textContent=data.total;
                        totalEl.classList.add('stat-number');
                        setTimeout(() => totalEl.classList.remove('stat-number'), 800);
                        mostrarTabla(data.datos);
                        mostrarPaginacion(data.pagina, data.totalPaginas);
                        document.getElementById('contenido').classList.remove('hidden');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('loading').classList.add('hidden');
                    alert('Error al cargar los datos');
                });
        }

        function mostrarTabla(datos){
            const tbody=document.getElementById('tablaBody');
            tbody.innerHTML='';
            datos.forEach((item, index) => {
                const tr=document.createElement('tr');
                tr.className='table-row border-b hover:bg-purple-50';
                tr.style.opacity='0';
                tr.innerHTML=`
                    <td class="px-6 py-4 text-left align-middle font-mono font-semibold text-gray-700">#${item.id}</td>
                    <td class="px-6 py-4 text-left align-middle font-medium text-gray-800">${item.nombre}</td>
                    <td class="px-6 py-4 text-left align-middle text-gray-700">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-800 border border-purple-200 max-w-md truncate" title="${item.descripcion}">
                            ${item.descripcion}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center align-middle">
                        <div class="flex items-center justify-center gap-2 flex-wrap">
                            <a href="modificarfamilia.php?idfam=${item.id}" class="btn-action inline-flex items-center space-x-1.5 px-4 py-2 bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-lg font-medium shadow-md hover:shadow-lg whitespace-nowrap">
                                <ph-pencil class="ph ph-pencil"></ph-pencil>
                                <span>Modificar</span>
                            </a>
                            <a href="borrarfamilia.php?idfam=${item.id}" class="btn-action inline-flex items-center space-x-1.5 px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-lg font-medium shadow-md hover:shadow-lg whitespace-nowrap" onclick="return confirm('¿Está seguro de eliminar esta familia?')">
                                <ph-trash class="ph ph-trash"></ph-trash>
                                <span>Borrar</span>
                            </a>
                        </div>
                    </td>
                `;
                tbody.appendChild(tr);
                setTimeout(() => {
                    tr.style.animation=`slideInRow 0.4s ease-out ${index * 0.05}s forwards`;
                }, 10);
            });
        }

        function mostrarPaginacion(pagina, totalPaginas){
            const paginacion=document.getElementById('paginacion');
            paginacion.innerHTML='';

            if(totalPaginas <= 1) return;

            if(pagina > 1){
                const btnAnterior=document.createElement('button');
                btnAnterior.className='btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg font-medium shadow-md';
                btnAnterior.innerHTML='<ph-caret-left class="ph ph-caret-left text-lg"></ph-caret-left><span>Anterior</span>';
                btnAnterior.onclick=() => {
                    paginaActual--;
                    cargarDatos();
                };
                paginacion.appendChild(btnAnterior);
            }

            for(let i=1; i <= totalPaginas; i++){
                if(i === 1 || i === totalPaginas || (i >= pagina - 2 && i <= pagina + 2)){
                    const btn=document.createElement('button');
                    btn.className=`btn-action px-4 py-2 mx-1 rounded-lg font-medium transition duration-200 ${i === pagina ? 'bg-gradient-to-r from-purple-600 to-purple-700 text-white shadow-md scale-110' : 'bg-gray-200 text-gray-700 hover:bg-gray-300 hover:scale-105'}`;
                    btn.textContent=i;
                    btn.onclick=() => {
                        paginaActual=i;
                        cargarDatos();
                    };
                    paginacion.appendChild(btn);
                } else if(i === pagina - 3 || i === pagina + 3){
                    const span=document.createElement('span');
                    span.className='px-2 text-gray-500';
                    span.textContent='...';
                    paginacion.appendChild(span);
                }
            }

            if(pagina < totalPaginas){
                const btnSiguiente=document.createElement('button');
                btnSiguiente.className='btn-action inline-flex items-center space-x-2 px-5 py-2.5 bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-lg font-medium shadow-md';
                btnSiguiente.innerHTML='<span>Siguiente</span><ph-caret-right class="ph ph-caret-right text-lg"></ph-caret-right>';
                btnSiguiente.onclick=() => {
                    paginaActual++;
                    cargarDatos();
                };
                paginacion.appendChild(btnSiguiente);
            }
        }

        document.getElementById('porPagina').addEventListener('change', function(){
            porPagina=parseInt(this.value);
            paginaActual=1;
            cargarDatos();
        });

        cargarDatos();
    </script>
</body>
</html>
