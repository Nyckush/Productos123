@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <!-- Header de la Venta -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1 text-gray-800">
                        <i class="fas fa-receipt text-primary me-2"></i>Detalle de Venta
                    </h1>
                    <p class="text-muted mb-0">ID: #{{ str_pad($venta->id_venta, 6, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Volver
                    </a>
                    @if($venta->estado != 'Cancelada')
                    <a href="{{ route('ventas.edit', $venta->id_venta) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Editar
                    </a>
                    @endif
                </div>
            </div>

            <div class="row">
                <!-- Información Principal -->
                <div class="col-lg-8">
                    <!-- Tarjeta de Productos -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-boxes text-primary me-2"></i>Productos Vendidos
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Producto</th>
                                            <th class="text-center">Cantidad</th>
                                            <th class="text-end">Precio Unitario</th>
                                            <th class="text-end pe-4">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($venta->detalleVentas as $detalle)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                            <i class="fas fa-box text-muted"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="mb-0">{{ $detalle->producto->descripcion }}</h6>
                                                        <small class="text-muted">Código: {{ $detalle->producto->id_producto }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-primary rounded-pill fs-6 px-3">
                                                    {{ $detalle->cantidad }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <span class="text-muted">${{ number_format($detalle->precio_unitario, 2) }}</span>
                                            </td>
                                            <td class="text-end pe-4 fw-bold text-success">
                                                ${{ number_format($detalle->subtotal, 2) }}
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                      
                                        <tr>
                                            <td colspan="2" class="border-0"></td>
                                            <td class="text-end border-0 fw-bold fs-5">Total:</td>
                                            <td class="text-end pe-4 border-0 fw-bold fs-5 text-success">
                                                ${{ number_format($venta->total, 2) }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Panel Lateral -->
                <div class="col-lg-4">
                    <!-- Información de la Venta -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-info-circle text-primary me-2"></i>Información de la Venta
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Fecha y Hora</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-calendar text-primary me-2"></i>
                                    <span class="fw-semibold">{{ $venta->fecha_venta->format('d/m/Y') }}</span>
                                    <span class="text-muted mx-2">•</span>
                                    <i class="fas fa-clock text-primary me-2"></i>
                                    <span class="fw-semibold">{{ $venta->fecha_venta->format('H:i') }}</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Estado</label>
                                <div>
                                    @php
                                        $estadoConfig = [
                                            'Completada' => ['class' => 'success', 'icon' => 'check-circle'],
                                            'Pendiente' => ['class' => 'warning', 'icon' => 'clock'],
                                            'Cancelada' => ['class' => 'danger', 'icon' => 'times-circle']
                                        ];
                                        $config = $estadoConfig[$venta->estado];
                                    @endphp
                                    <span class="badge bg-{{ $config['class'] }} rounded-pill d-inline-flex align-items-center">
                                        <i class="fas fa-{{ $config['icon'] }} me-1"></i>
                                        {{ $venta->estado }}
                                    </span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Método de Pago</label>
                                <div class="d-flex align-items-center">
                                    @if($venta->metodo_pago == 'Efectivo')
                                        <i class="fas fa-money-bill-wave text-success me-2"></i>
                                    @else
                                        <i class="fas fa-exchange-alt text-info me-2"></i>
                                    @endif
                                    <span class="fw-semibold">{{ $venta->metodo_pago }}</span>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Total de Productos</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-cube text-primary me-2"></i>
                                    <span class="fw-semibold">{{ $venta->detalleVentas->sum('cantidad') }} unidades</span>
                                </div>
                            </div>

                            <div>
                                <label class="form-label text-muted small mb-1">Productos Diferentes</label>
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-boxes text-primary me-2"></i>
                                    <span class="fw-semibold">{{ $venta->detalleVentas->count() }} productos</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Acciones -->
                    @if($venta->estado != 'Cancelada')
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-cogs text-primary me-2"></i>Acciones
                            </h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('ventas.cancelar', $venta->id_venta) }}" method="POST" class="d-grid">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-outline-danger" 
                                        onclick="return confirm('¿Está seguro de que desea cancelar esta venta?')">
                                    <i class="fas fa-ban me-1"></i> Cancelar Venta
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center py-4">
                            <i class="fas fa-ban text-danger fa-2x mb-3"></i>
                            <h6 class="text-muted">Venta Cancelada</h6>
                            <small class="text-muted">Esta venta no puede ser modificada</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Resumen Rápido -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-3 border-end">
                                    <div class="py-2">
                                        <h4 class="text-primary mb-1">{{ $venta->detalleVentas->count() }}</h4>
                                        <small class="text-muted">Productos Diferentes</small>
                                    </div>
                                </div>
                                <div class="col-md-3 border-end">
                                    <div class="py-2">
                                        <h4 class="text-success mb-1">{{ $venta->detalleVentas->sum('cantidad') }}</h4>
                                        <small class="text-muted">Total Unidades</small>
                                    </div>
                                </div>
                                <div class="col-md-3 border-end">
                                    <div class="py-2">
                                        <h4 class="text-info mb-1">${{ number_format($venta->total / 1.12, 2) }}</h4>
                                        <small class="text-muted">Subtotal</small>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="py-2">
                                        <h4 class="text-success mb-1">${{ number_format($venta->total, 2) }}</h4>
                                        <small class="text-muted">Total Final</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .card {
        border-radius: 10px;
        border: 1px solid #e3e6f0;
    }
    
    .card-header {
        border-bottom: 1px solid #e3e6f0;
        background: #f8f9fc;
    }
    
    .table th {
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        color: #6c757d;
        border-bottom: 2px solid #e3e6f0;
    }
    
    .badge {
        font-size: 0.75rem;
    }
    
    .btn {
        border-radius: 6px;
        font-weight: 500;
    }
    
    .border-end {
        border-right: 1px solid #e3e6f0 !important;
    }
</style>
@endpush