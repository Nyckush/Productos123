@extends('layouts.app')

@section('title', 'Detalles del Producto')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0"><i class="fas fa-eye"></i> Detalles del Producto</h4>
        <div class="btn-group">
            <a href="{{ route('productos.edit', $producto) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Editar
            </a>
            <a href="{{ route('productos.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center">
                @if($producto->foto)
                    <img src="{{ asset('storage/' . $producto->foto) }}" alt="Foto del producto" class="img-fluid rounded mb-3" style="max-height: 300px;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center mb-3" style="height: 300px;">
                        <i class="fas fa-image text-muted" style="font-size: 100px;"></i>
                    </div>
                @endif
                
                <div class="mt-3">
                    <span class="badge bg-{{ $producto->stockBajo() ? 'warning' : 'success' }} fs-6">
                        Stock: {{ $producto->stock }}
                    </span>
                </div>
            </div>

            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Información Básica</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">ID:</th>
                                <td>{{ $producto->id_producto }}</td>
                            </tr>
                            <tr>
                                <th>Descripción:</th>
                                <td>{{ $producto->descripcion }}</td>
                            </tr>
                            <tr>
                                <th>Categoría:</th>
                                <td>
                                    <span class="badge bg-secondary">{{ $producto->categoria }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Código Barra:</th>
                                <td>{{ $producto->codigo_barra ?? 'N/A' }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <h5>Información Financiera</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Costo Unitario:</th>
                                <td>${{ number_format($producto->costo_unitario, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Precio Venta:</th>
                                <td>${{ number_format($producto->precio, 2) }}</td>
                            </tr>
                            <tr>
                                <th>Margen Ganancia:</th>
                                <td>
                                    <span class="badge bg-success">{{ number_format($producto->margenGanancia(), 2) }}%</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Valor Stock:</th>
                                <td>${{ number_format($producto->costo_unitario * $producto->stock, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        <h5>Información Adicional</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="20%">Vencimiento:</th>
                                <td>
                                    @if($producto->vto)
                                        <span class="badge {{ $producto->estaVencido() ? 'bg-danger' : 'bg-info' }}">
                                            {{ $producto->vto->format('d/m/Y') }}
                                            @if($producto->estaVencido())
                                                (VENCIDO)
                                            @endif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">N/A</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Estado Stock:</th>
                                <td>
                                    @if($producto->stockBajo())
                                        <span class="badge bg-warning">STOCK BAJO</span>
                                    @elseif($producto->stock == 0)
                                        <span class="badge bg-danger">SIN STOCK</span>
                                    @else
                                        <span class="badge bg-success">STOCK NORMAL</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Creado:</th>
                                <td>{{ $producto->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Actualizado:</th>
                                <td>{{ $producto->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection