@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h1 class="mb-0"><i class="fas fa-shopping-cart"></i> Lista de Ventas</h1>
            <div>
                <a href="{{ route('ventas.downloadPdf') }}" class="btn btn-success me-2" id="btnDescargarPdf">
                    <i class="fas fa-file-pdf"></i> Descargar PDF
                </a>
                <a href="{{ route('ventas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nueva Venta
                </a>
            </div>
        </div>
        
   

        <!-- Resumen -->
        <div class="card-body bg-light">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body py-2">
                            <h6 class="card-title mb-1">Total Ventas</h6>
                            <h4 class="mb-0">{{ $ventas->count() }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body py-2">
                            <h6 class="card-title mb-1">Ventas Completadas</h6>
                            <h4 class="mb-0">{{ $ventas->where('estado', 'Completada')->count() }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body py-2">
                            <h6 class="card-title mb-1">Ventas Pendientes</h6>
                            <h4 class="mb-0">{{ $ventas->where('estado', 'Pendiente')->count() }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body py-2">
                            <h6 class="card-title mb-1">Ventas Canceladas</h6>
                            <h4 class="mb-0">{{ $ventas->where('estado', 'Cancelada')->count() }}</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de ventas -->
        <div class="card-body">
            @if($ventas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Total</th>
                                <th>Método Pago</th>
                                <th>Estado</th>
                                <th>Productos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ventas as $venta)
                            <tr>
                                <td>
                                    <strong>#{{ $venta->id_venta }}</strong>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $venta->fecha_venta->format('d/m/Y') }}</small><br>
                                    <small>{{ $venta->fecha_venta->format('H:i') }}</small>
                                </td>
                                <td>
                                    <strong class="text-success">${{ number_format($venta->total, 2) }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <i class="fas fa-{{ $venta->metodo_pago == 'Efectivo' ? 'money-bill' : 'exchange-alt' }}"></i>
                                        {{ $venta->metodo_pago }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ $venta->estado == 'Completada' ? 'success' : ($venta->estado == 'Pendiente' ? 'warning' : 'danger') }} text-dark">
                                        <i class="fas fa-{{ $venta->estado == 'Completada' ? 'check-circle' : ($venta->estado == 'Pendiente' ? 'clock' : 'times-circle') }}"></i>
                                        {{ $venta->estado }}
                                    </span>
                                </td>
                                <td>
                                    <small>
                                        <strong>{{ $venta->productos->count() }} productos</strong><br>
                                        @foreach($venta->productos->take(2) as $producto)
                                            {{ $producto->descripcion }} ({{ $producto->pivot->cantidad }})<br>
                                        @endforeach
                                        @if($venta->productos->count() > 2)
                                            <em>+{{ $venta->productos->count() - 2 }} más</em>
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('ventas.show', $venta->id_venta) }}" class="btn btn-info btn-sm" title="Ver detalle">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('ventas.edit', $venta->id_venta) }}" class="btn btn-warning btn-sm" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($venta->estado != 'Cancelada')
                                        <form action="{{ route('ventas.cancelar', $venta->id_venta) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Cancelar venta" onclick="return confirm('¿Estás seguro de cancelar esta venta?')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Resumen financiero -->
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="card bg-light">
                            <div class="card-body">
                                <h6 class="card-title"><i class="fas fa-chart-bar"></i> Resumen Financiero</h6>
                                <div class="row text-center">
                                    <div class="col-md-4">
                                        <strong>Total General:</strong>
                                        <span class="text-success">${{ number_format($ventas->sum('total'), 2) }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Ventas Completadas:</strong>
                                        <span class="text-success">${{ number_format($ventas->where('estado', 'Completada')->sum('total'), 2) }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Promedio por Venta:</strong>
                                        <span class="text-info">${{ number_format($ventas->avg('total'), 2) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> No hay ventas registradas.
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .table th {
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
    }
    .badge {
        font-size: 0.75rem;
    }
    .card .card-body.py-2 {
        padding: 0.5rem 1rem !important;
    }
    .btn-group .btn {
        margin-right: 2px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Aplicar filtros
    document.getElementById('btnAplicarFiltros').addEventListener('click', function() {
        const form = document.getElementById('filtrosForm');
        const params = new URLSearchParams(new FormData(form)).toString();
        window.location.href = '{{ route("ventas.index") }}?' + params;
    });

    // Limpiar filtros
    document.getElementById('btnLimpiarFiltros').addEventListener('click', function() {
        window.location.href = '{{ route("ventas.index") }}';
    });

    // Descargar PDF con filtros aplicados
    document.getElementById('btnDescargarPdf').addEventListener('click', function(e) {
        e.preventDefault();
        const form = document.getElementById('filtrosForm');
        const params = new URLSearchParams(new FormData(form)).toString();
        window.location.href = '{{ route("ventas.downloadPdf") }}?' + params;
    });

    // Establecer valores de filtros desde URL
    const urlParams = new URLSearchParams(window.location.search);
    document.getElementById('filtroEstado').value = urlParams.get('estado') || '';
    document.getElementById('filtroMetodoPago').value = urlParams.get('metodo_pago') || '';
    document.getElementById('filtroFechaInicio').value = urlParams.get('fecha_inicio') || '';
    document.getElementById('filtroFechaFin').value = urlParams.get('fecha_fin') || '';
});
</script>
@endsection