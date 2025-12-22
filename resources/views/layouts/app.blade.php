<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema de Productos')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('/images/descarga.jpg');
            background-size: cover;
            background-position: center;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* Estilos para el panel lateral */
        #sidebar {
            min-height: 100vh;
            width: 250px;
            background-color: #343a40;
            color: white;
            transition: all 0.3s;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Por defecto está colapsado (solo iconos) */
        #sidebar {
            width: 70px;
        }

        #sidebar.expanded {
            width: 250px;
        }

        .sidebar-header {
            padding: 20px 15px;
            background-color: #212529;
            border-bottom: 1px solid #4b545c;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s;
            height: 70px;
        }

        #sidebar.expanded .sidebar-header {
            padding: 20px 15px;
            justify-content: space-between;
        }

        #sidebar:not(.expanded) .sidebar-header {
            padding: 20px 10px;
            justify-content: center;
        }

        .sidebar-header h3 {
            margin: 0;
            color: white;
            font-size: 1.2rem;
            transition: all 0.3s;
            white-space: nowrap;
            overflow: hidden;
            opacity: 0;
            width: 0;
        }

        #sidebar.expanded .sidebar-header h3 {
            opacity: 1;
            width: auto;
        }

        .logo-icon {
            font-size: 1.8rem;
        }

        #sidebar.expanded .logo-icon {
            font-size: 1.5rem;
        }

        .toggle-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 5px;
            transition: all 0.3s;
            opacity: 0;
            width: 0;
        }

        #sidebar.expanded .toggle-btn {
            opacity: 1;
            width: auto;
        }

        #sidebar:not(.expanded) .toggle-btn {
            margin: 0 auto;
            opacity: 1;
            width: auto;
        }

        .toggle-btn:hover {
            color: #0d6efd;
        }

        #sidebar:not(.expanded) .toggle-btn i {
            transform: rotate(180deg);
        }

        .sidebar-content {
            padding: 20px 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            padding: 0;
            position: relative;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: #adb5bd;
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            white-space: nowrap;
        }

        #sidebar.expanded .sidebar-menu a {
            padding: 12px 20px;
        }

        .sidebar-menu a:hover {
            color: white;
            background-color: #495057;
            border-left: 3px solid #0d6efd;
        }

        .sidebar-menu a.active {
            color: white;
            background-color: #495057;
            border-left: 3px solid #0d6efd;
        }

        .sidebar-menu i {
            width: 25px;
            margin-right: 0;
            text-align: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        #sidebar.expanded .sidebar-menu i {
            margin-right: 15px;
            font-size: 1.2rem;
        }

        .menu-text {
            transition: all 0.3s;
            overflow: hidden;
            opacity: 0;
            width: 0;
            margin: 0;
        }

        #sidebar.expanded .menu-text {
            opacity: 1;
            width: auto;
        }

        /* Tooltip para el modo colapsado */
        .tooltip-text {
            position: absolute;
            left: 70px;
            top: 50%;
            transform: translateY(-50%);
            background-color: #495057;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.9rem;
            white-space: nowrap;
            z-index: 1001;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            box-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }

        #sidebar:not(.expanded) .sidebar-menu li:hover .tooltip-text {
            opacity: 1;
            visibility: visible;
        }

        /* Contenido principal */
        #content {
            margin-left: 70px;
            transition: all 0.3s;
            min-height: 100vh;
            padding: 20px;
        }

        #content.expanded {
            margin-left: 250px;
        }

        /* Botón para expandir desde el contenido */
        .expand-sidebar-btn {
            background-color: #343a40;
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            transition: all 0.3s;
            display: none;
        }

        #content:not(.expanded) .expand-sidebar-btn {
            display: inline-block;
        }

        .expand-sidebar-btn:hover {
            background-color: #495057;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -250px;
                width: 250px !important;
            }
            
            #sidebar.expanded {
                margin-left: 0;
            }
            
            #sidebar:not(.expanded) {
                margin-left: -250px;
            }
            
            #sidebar.show {
                margin-left: 0;
            }
            
            #content {
                margin-left: 0 !important;
            }
            
            #content.expanded {
                margin-left: 0 !important;
            }
            
            .mobile-toggle {
                display: block;
                position: fixed;
                top: 15px;
                left: 15px;
                z-index: 999;
                background-color: #343a40;
                border: none;
                color: white;
                padding: 10px;
                border-radius: 5px;
            }

            .expand-sidebar-btn {
                display: none !important;
            }

            /* Mostrar siempre textos en móvil cuando el sidebar está visible */
            #sidebar.show .menu-text,
            #sidebar.show .sidebar-header h3,
            #sidebar.show .toggle-btn {
                opacity: 1 !important;
                width: auto !important;
            }

            #sidebar.show .sidebar-menu i {
                margin-right: 15px !important;
            }

            .tooltip-text {
                display: none;
            }
        }

        @media (min-width: 769px) {
            .mobile-toggle {
                display: none;
            }
        }
    </style>
</head>

<body>
    <!-- Panel lateral (inicia colapsado) -->
    <nav id="sidebar">
        <div class="sidebar-header">
          
            <h3>Sistema Productos</h3>
            <button class="toggle-btn" id="sidebarToggle" title="Mostrar panel">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        
        <div class="sidebar-content">
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                        <i class="fas fa-home"></i>
                        <span class="menu-text">Inicio</span>
                        <span class="tooltip-text">Inicio</span>
                    </a>
                </li>
                <li>
                        <a href="{{ route('productos.index') }}" class="{{ request()->routeIs('productos.*') ? 'active' : '' }}">   <i class="fas fa-box"></i>
                        <span class="menu-text">Productos</span>
                        <span class="tooltip-text">Productos</span>
                    </a>
                </li>

                    <li>
                        <a href="{{ route('ventas.create') }}" class="{{ request()->routeIs('ventas.*') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="menu-text">Ventas</span>
                            <span class="tooltip-text">Ventas</span>
                        </a>
                    </li>


                    <li>
                    <a href="#" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                        <i class="fas fa-list"></i>
                        <span class="menu-text">Categorías</span>
                        <span class="tooltip-text">Categorías</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="{{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                        <i class="fas fa-warehouse"></i>
                        <span class="menu-text">Inventario</span>
                        <span class="tooltip-text">Inventario</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
                        <i class="fas fa-chart-bar"></i>
                        <span class="menu-text">Reportes</span>
                        <span class="tooltip-text">Reportes</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i>
                        <span class="menu-text">Configuración</span>
                        <span class="tooltip-text">Configuración</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Botón para móvil -->
    <button class="mobile-toggle" id="mobileToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Contenido principal -->
    <div id="content">
    

        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const content = document.getElementById('content');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const mobileToggle = document.getElementById('mobileToggle');
            const expandSidebarBtn = document.getElementById('expandSidebarBtn');
            
            // Función para expandir el sidebar
            function expandSidebar() {
                if (window.innerWidth > 768) {
                    sidebar.classList.add('expanded');
                    content.classList.add('expanded');
                    sidebarToggle.title = "Ocultar panel";
                    const icon = sidebarToggle.querySelector('i');
                    icon.classList.remove('fa-chevron-right');
                    icon.classList.add('fa-chevron-left');
                }
            }
            
            // Función para colapsar el sidebar
            function collapseSidebar() {
                if (window.innerWidth > 768) {
                    sidebar.classList.remove('expanded');
                    content.classList.remove('expanded');
                    sidebarToggle.title = "Mostrar panel";
                    const icon = sidebarToggle.querySelector('i');
                    icon.classList.remove('fa-chevron-left');
                    icon.classList.add('fa-chevron-right');
                }
            }
            
            // Alternar sidebar en desktop
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    if (window.innerWidth > 768) {
                        if (sidebar.classList.contains('expanded')) {
                            collapseSidebar();
                        } else {
                            expandSidebar();
                        }
                    }
                });
            }
            
            // Botón para expandir desde el contenido
            if (expandSidebarBtn) {
                expandSidebarBtn.addEventListener('click', function() {
                    expandSidebar();
                    // Enfocar el botón de toggle para facilitar el cierre
                    setTimeout(() => {
                        sidebarToggle.focus();
                    }, 100);
                });
            }
            
            // Alternar sidebar en móvil
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    
                    // En móvil, siempre mostrar expandido
                    if (window.innerWidth < 769) {
                        sidebar.classList.add('expanded');
                    }
                    
                    // Cambiar icono
                    const icon = this.querySelector('i');
                    if (sidebar.classList.contains('show')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            }
            
            // Cerrar sidebar en móvil al hacer clic en un enlace
            const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
            sidebarLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth < 769) {
                        sidebar.classList.remove('show');
                        mobileToggle.querySelector('i').classList.remove('fa-times');
                        mobileToggle.querySelector('i').classList.add('fa-bars');
                    }
                });
            });
            
            // Cerrar sidebar en móvil al hacer clic fuera
            document.addEventListener('click', function(event) {
                if (window.innerWidth < 769 && 
                    !sidebar.contains(event.target) && 
                    !mobileToggle.contains(event.target) &&
                    sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                    mobileToggle.querySelector('i').classList.remove('fa-times');
                    mobileToggle.querySelector('i').classList.add('fa-bars');
                }
            });
            
            // Colapsar sidebar si se hace clic fuera en desktop
            document.addEventListener('click', function(event) {
                if (window.innerWidth > 768 && 
                    sidebar.classList.contains('expanded') &&
                    !sidebar.contains(event.target) &&
                    !expandSidebarBtn.contains(event.target) &&
                    !event.target.closest('.expand-sidebar-btn')) {
                    collapseSidebar();
                }
            });
            
       
            
            // Colapsar sidebar al salir el cursor (opcional, descomenta si lo quieres)
            /*
            sidebar.addEventListener('mouseleave', function() {
                if (window.innerWidth > 768 && sidebar.classList.contains('expanded')) {
                    collapseSidebar();
                }
            });
            */
            
            // Ajustar sidebar al cargar la página
            function adjustSidebar() {
                if (window.innerWidth < 769) {
                    sidebar.classList.remove('expanded');
                    content.classList.remove('expanded');
                }
            }
            
            // Ajustar al cambiar tamaño de ventana
            window.addEventListener('resize', adjustSidebar);
            adjustSidebar();
        });
    </script>
</body>
</html>