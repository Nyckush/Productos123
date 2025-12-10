@extends('layouts.app')

@section('title', 'Lista de Productos')

@section('content')
<div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="mb-0"><i class="fas fa-list"></i> Lista de Productos</h4>
    <div>
        <a href="{{ route('productos.downloadPdf') }}" class="btn btn-success me-2">
            <i class="fas fa-file-pdf"></i> Descargar PDF
        </a>
        <a href="{{ route('productos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Producto
        </a>
    </div>
</div>
    
    <!-- Filtros y Búsqueda -->
    <div class="card-body border-bottom">
        <div class="row">
            <!-- Búsqueda en tiempo real -->
            <div class="col-md-6 mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" id="buscarProducto" class="form-control" placeholder="Buscar productos...">
                </div>
            </div>
            
            <!-- Filtro por categoría -->
            <div class="col-md-6 mb-3">
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-filter"></i></span>
                    <select id="filtroCategoria" class="form-select">
                        <option value="">Todas las categorías</option>
                        @foreach(App\Models\Producto::getCategorias() as $categoria)
                            <option value="{{ $categoria }}">{{ $categoria }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        
        <!-- Información de resultados -->
        <div id="infoResultados" class="text-muted small mb-2"></div>
    </div>
    
    <!-- Lista de productos -->
    <div class="card-body">
        @if($productos->count() > 0)
            <div class="productos-lista " id="listaProductos">
                @foreach($productos as $producto)
                <div class="producto-fila bg-white" data-categoria="{{ $producto->categoria }}" data-descripcion="{{ strtolower($producto->descripcion) }}">
                    <div class="imagen">
                        @if($producto->foto)
                            <img src="{{ asset('storage/' . $producto->foto) }}" alt="Foto del producto" class="img-thumbnail">
                        @else
                            <div class="sin-imagen">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="descripcion">
                        <div class="producto-id">ID: {{ $producto->id_producto }}</div>
                        <h6 class="producto-titulo">{{ $producto->descripcion }}</h6>

                     <div class="precio">
                          ${{ number_format($producto->precio, 2) }}
                    </div>                     

                    </div>
                    
                    <div class="producto-col producto-col-categoria">
                        <i style="font-weight: bold; padding-right: 10px;">Categoria:</i>
                        <span> {{ $producto->categoria }}</span>
                    </div>
                    
                   
                    
                    <div class="producto-col producto-col-stock">
                        <i style="font-weight: bold; padding-right: 10px;">Stock:</i>
                        <span class="badge {{ $producto->stockBajo() ? 'bg-warning' : 'bg-success' }}">
                            {{ $producto->stock }}
                        </span>
                    </div>
                    
                    <div class="producto-col producto-col-vencimiento">
                          <i style="font-weight: bold; padding-right: 10px;">Vto:</i>
                        @if($producto->vto)
                            <span class="badge {{ $producto->estaVencido() ? 'bg-danger' : 'bg-info' }}">
                                {{ $producto->vto->format('d/m/Y') }}
                            </span>
                        @else
                            <span class="badge bg-secondary">N/A</span>
                        @endif
                    </div>
                    
                    <div class="acciones">
                        <div class="btn-group" role="group">
                            <i style="font-weight: bold; text-align: center"> Acciones:</i>
                            <a href="{{ route('productos.show', $producto) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                                Ver
                            </a>
                            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                                Editar
                            </a>
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="width: 100%;" onclick="return confirm('¿Estás seguro de eliminar este producto?')">
                                    <i class="fas fa-trash"></i>
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle"></i> No hay productos registrados.
            </div>
        @endif
    </div>
</div>

<style>
    .productos-lista {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    
    .producto-fila {
        display: flex;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 12px 15px;
        transition: all 0.2s ease;
        width: 100%;
    }
    
    .producto-col {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-content: center;
        width: 200px;
        border-right: solid 1px darkgray;
        padding-left: 20px;
        padding-right: 20px;
    }

    .producto-fila:hover {
        background-color: #f8f9fa;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .imagen {
        justify-content: center;
        flex-shrink: 0;
    }
    
    .imagen img {
        width: 150px;
        height: 150px;
        object-fit: cover;
    }
    
    .sin-imagen {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        border-radius: 4px;
        color: #6c757d;
        font-size: 20px;
    }
    
    .descripcion {
        flex-direction: column;
        align-items: flex-start;
        width: 60%;
    }
    
    .producto-id {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 4px;
    }
    
    .producto-titulo {
        margin: 0;
        font-weight: 500;
        color: #333;
        font-size: 25px;
    }
    
    .producto-col-categoria {
        align-items: center;
    }
    
    .precio  {
        margin-top: 10px;
        justify-content: center;
        font-weight: 600;
        color: #28a745;
        font-size: 21px;
        align-items: center;
        margin-left: 10px;
    }
    
    .producto-col-stock {
        align-items: center;
    }

    .producto-col-stock span {
        font-size: 14px;
    }
    
    .producto-col-vencimiento {
        align-items: center;
    }

    .producto-col-vencimiento span {
        font-size: 14px;
    }
    
    .acciones {
        display: flex;
        flex-direction: column;
        justify-content: center;
        width: 50%;
    }
    
    .btn-group {
        flex-direction: column;
        width: 60%;
        margin-left: auto;
        margin-right:auto;
    }

    .btn-group a {
        margin-bottom: 10px;
    }
    
    /* Estilos para productos filtrados */
    .producto-fila.filtrado {
        display: none;
    }
    
    /* Responsive */
    @media (max-width: 1200px) {
        .producto-col-descripcion {
            min-width: 150px;
        }
        
        .producto-col-categoria {
            width: 100px;
        }
        
        .producto-col-vencimiento {
            width: 110px;
        }
    }
    
    @media (max-width: 992px) {
        .producto-fila {
            flex-wrap: wrap;
            padding: 15px;
        }
        
        .producto-col {
            margin-bottom: 10px;
        }
        
        .producto-col-imagen {
            width: 60px;
        }
        
        .producto-col-descripcion {
            flex: 1;
            min-width: 150px;
        }
        
        .producto-col-categoria,
        .producto-col-precio,
        .producto-col-stock,
        .producto-col-vencimiento {
            width: auto;
            flex: 1;
            justify-content: flex-start;
        }
        
        .producto-col-acciones {
            width: 100%;
            justify-content: flex-end;
            margin-bottom: 0;
        }
    }
    
    @media (max-width: 576px) {
        .producto-fila {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .producto-col {
            width: 100% !important;
            justify-content: flex-start;
            margin-bottom: 8px;
        }
        
        .producto-col-acciones {
            justify-content: center;
            margin-top: 10px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const buscarInput = document.getElementById('buscarProducto');
    const filtroCategoria = document.getElementById('filtroCategoria');
    const listaProductos = document.getElementById('listaProductos');
    const infoResultados = document.getElementById('infoResultados');
    const productos = document.querySelectorAll('.producto-fila');
    
    // Contador de productos visibles
    function actualizarContador() {
        const productosVisibles = document.querySelectorAll('.producto-fila:not(.filtrado)').length;
        const totalProductos = productos.length;
        
        if (productosVisibles === totalProductos) {
            infoResultados.textContent = `Mostrando todos los ${totalProductos} productos`;
        } else {
            infoResultados.textContent = `Mostrando ${productosVisibles} de ${totalProductos} productos`;
        }
    }
    
    // Función para filtrar productos
    function filtrarProductos() {
        const textoBusqueda = buscarInput.value.toLowerCase();
        const categoriaSeleccionada = filtroCategoria.value;
        
        productos.forEach(producto => {
            const descripcion = producto.getAttribute('data-descripcion');
            const categoria = producto.getAttribute('data-categoria');
            
            // Verificar si coincide con la búsqueda y el filtro
            const coincideBusqueda = descripcion.includes(textoBusqueda);
            const coincideCategoria = !categoriaSeleccionada || categoria === categoriaSeleccionada;
            
            // Mostrar u ocultar producto según los criterios
            if (coincideBusqueda && coincideCategoria) {
                producto.classList.remove('filtrado');
            } else {
                producto.classList.add('filtrado');
            }
        });
        
        actualizarContador();
    }
    
    // Eventos para búsqueda en tiempo real
    buscarInput.addEventListener('input', filtrarProductos);
    filtroCategoria.addEventListener('change', filtrarProductos);
    
    // Inicializar contador
    actualizarContador();
});
</script>
@endsection