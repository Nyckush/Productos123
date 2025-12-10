@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-description', 'Resumen general del sistema')

@section('content')

<!-- Acciones rápidas -->
<div class="row mb-4">
    <div class="col-12">
        <div class="  contenedorTarjetas">
            <div class="card-header bg-gradient-primary text-white py-3 bg-dark">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-bolt me-2 text-primary"></i>Acciones Rápidas
                </h6>
            </div>
            <div class="card-body p-4">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('ventas.create') }}" class="btn btn-success btn-lg w-100 py-4 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-cash-register fa-2x mb-3"></i>
                            <span class="fw-semibold">Nueva Venta</span>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('productos.create') }}" class="btn btn-primary btn-lg w-100 py-4 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-plus-circle fa-2x mb-3"></i>
                            <span class="fw-semibold">Nuevo Producto</span>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('productos.index') }}" class="btn btn-info btn-lg w-100 py-4 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-boxes fa-2x mb-3"></i>
                            <span class="fw-semibold">Ver Inventario</span>
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('ventas.index') }}" class="btn btn-warning btn-lg w-100 py-4 h-100 d-flex flex-column justify-content-center">
                            <i class="fas fa-list fa-2x mb-3"></i>
                            <span class="fw-semibold">Ver Ventas</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Estadísticas principales -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow-sm h-100 py-2 border-0">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Productos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalProductos }}</div>
                        <div class="mt-2">
                            <span class="text-success small">
                                <i class="fas fa-box me-1"></i>En inventario
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-primary opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow-sm h-100 py-2 border-0">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Ventas Totales
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalVentas }}</div>
                        <div class="mt-2">
                            <span class="text-success small">
                                <i class="fas fa-shopping-cart me-1"></i>Transacciones
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart fa-2x text-success opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow-sm h-100 py-2 border-0">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Stock Bajo
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stockBajo }}</div>
                        <div class="mt-2">
                            <span class="text-warning small">
                                <i class="fas fa-exclamation-triangle me-1"></i>Requieren atención
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow-sm h-100 py-2 border-0">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Productos Vencidos
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $productosVencidos }}</div>
                        <div class="mt-2">
                            <span class="text-danger small">
                                <i class="fas fa-calendar-times me-1"></i>Por retirar
                            </span>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar-times fa-2x text-danger opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Ventas del mes -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header  py-3 border-bottom bg-dark">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-chart-line me-2 text-primary"></i>Ventas del Mes
                </h6>
            </div>
            <div class="card-body text-center py-5">
                <div class="display-4 text-success fw-bold mb-3">${{ number_format($ventasMesActual, 2) }}</div>
                <p class="text-muted mb-4">Total en ventas completadas</p>
                <div class="mt-3">
                    <i class="fas fa-dollar-sign fa-4x text-success opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Productos más vendidos -->
    <div class="col-xl-8 col-md-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark py-3 border-bottom">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-star me-2 text-primary"></i>Productos Más Vendidos (30 días)
                </h6>
            </div>
            <div class="card-body p-0">
                @if($productosMasVendidos->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($productosMasVendidos as $producto)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-primary rounded-pill me-3">{{ $loop->iteration }}</span>
                                <span class="text-truncate" style="max-width: 70%;">
                                    {{ $producto->descripcion }}
                                </span>
                            </div>
                            <span class="badge bg-primary rounded-pill px-3 py-2">{{ $producto->total_vendido }} unidades</span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-chart-bar fa-3x text-muted mb-3 opacity-50"></i>
                        <p class="text-muted">No hay datos de ventas recientes</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Productos con stock bajo -->
    <div class="col-xl-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-exclamation-circle me-2 text-warning"></i>Productos con Stock Bajo
                </h6>
            </div>
            <div class="card-body p-0">
                @if($productosStockBajo->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Producto</th>
                                    <th class="text-center">Stock</th>
                                    <th class="pe-4">Categoría</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosStockBajo as $producto)
                                <tr class="{{ $producto->stock == 0 ? 'table-danger' : '' }}">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-box text-muted me-2"></i>
                                            {{ $producto->descripcion }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-{{ $producto->stock == 0 ? 'danger' : 'warning' }} rounded-pill px-3">
                                            {{ $producto->stock }}
                                        </span>
                                    </td>
                                    <td class="pe-4">
                                        <span class="badge bg-secondary">{{ $producto->categoria }}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center p-3 border-top">
                        <a href="{{ route('productos.index') }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-cog me-1"></i> Gestionar Stock
                        </a>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                        <p class="text-muted mb-0">Todo el stock está en niveles adecuados</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Productos por vencer -->
    <div class="col-xl-6 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white py-3">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-clock me-2 text-info"></i>Próximos a Vencer (30 días)
                </h6>
            </div>
            <div class="card-body p-0">
                @if($productosPorVencer->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Producto</th>
                                    <th class="text-center">Vencimiento</th>
                                    <th class="pe-4">Días Restantes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($productosPorVencer as $producto)
                                @php
                                   $diasRestantes = floor(now()->diffInDays($producto->vto, false));
                                @endphp
                                <tr class="{{ $diasRestantes <= 7 ? 'table-warning' : '' }}">
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar text-muted me-2"></i>
                                            {{ $producto->descripcion }}
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        {{ $producto->vto->format('d/m/Y') }}
                                    </td>
                                    <td class="pe-4">
                                        <span class="badge bg-{{ $diasRestantes <= 7 ? 'warning' : 'info' }} rounded-pill px-3">
                                            {{ $diasRestantes }} días
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                        <p class="text-muted mb-0">No hay productos próximos a vencer</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Ventas recientes -->
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark py-3 border-bottom">
                <h6 class="m-0 font-weight-bold text-white">
                    <i class="fas fa-history me-2 text-primary"></i>Ventas Recientes
                </h6>
            </div>
            <div class="card-body p-0">
                @if($ventasRecientes->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ID Venta</th>
                                    <th>Fecha</th>
                                    <th>Total</th>
                                    <th>Método Pago</th>
                                    <th class="pe-4">Productos</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ventasRecientes as $venta)
                                <tr>
                                    <td class="ps-4 fw-bold text-primary">#{{ $venta->id_venta }}</td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold">{{ $venta->fecha_venta->format('d/m/Y') }}</span>
                                            <small class="text-muted">{{ $venta->fecha_venta->format('H:i') }}</small>
                                        </div>
                                    </td>
                                    <td class="fw-bold text-success">${{ number_format($venta->total, 2) }}</td>
                                    <td>
                                        <span class="badge bg-secondary rounded-pill px-3">
                                            {{ $venta->metodo_pago }}
                                        </span>
                                    </td>
                                    <td class="pe-4">
                                        <small class="text-muted">
                                            @foreach($venta->productos as $producto)
                                            {{ $producto->descripcion }}{{ !$loop->last ? ', ' : '' }}
                                            @endforeach
                                        </small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center p-3 border-top">
                        <a href="{{ route('ventas.index') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-list me-1"></i> Ver Todas las Ventas
                        </a>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3 opacity-50"></i>
                        <p class="text-muted">No hay ventas recientes</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .contenedorTarjetas {
     border-radius: 10px;
   box-shadow: 0 4px 15px #5a5a5a95;
   background: url('/images/descarga (3).jpg');
    }
    
    .card:hover {
        transform: translateY(-2px);
    }
    
    .card-header {
        border-radius: 12px 12px 0 0 !important;
    }
    
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }
    
    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }
    
    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }
    
    .border-left-danger {
        border-left: 4px solid #e74a3b !important;
    }
    
    .btn {
        border-radius: 8px;
        transition: all 0.3s ease;
        border: none;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    
    .table th {
        border-top: none;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        color: #6c757d;
    }
    
    .list-group-item {
        border-left: none;
        border-right: none;
        transition: background-color 0.2s ease;
    }
    
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
    
    .badge {
        font-weight: 500;
    }
    
   
</style>

@endsection

