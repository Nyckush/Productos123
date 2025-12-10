@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Nueva Venta</h1>
        <a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Volver al Listado
        </a>
    </div>
    
    <form action="{{ route('ventas.store') }}" method="POST" id="venta-form">
        @csrf
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="metodo_pago" class="form-label">Método de Pago</label>
                    <select name="metodo_pago" id="metodo_pago" class="form-select" required>
                        <option value="">Seleccione un método de pago</option>
                        @foreach($metodosPago as $metodo)
                        <option value="{{ $metodo }}">{{ $metodo }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select name="estado" id="estado" class="form-select" required>
                        <option value="">Seleccione un estado</option>
                        @foreach($estados as $estado)
                        <option value="{{ $estado }}">{{ $estado }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-header bg-light py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-boxes me-2"></i>Productos
                    </h5>
                    <span class="badge bg-primary fs-6" id="contador-productos">1 producto</span>
                </div>
            </div>
            <div class="card-body">
                <div id="productos-container">
                    <div class="row producto-item mb-3 align-items-center">
                        <div class="col-md-5">
                            <label class="form-label small text-muted">Producto</label>
                            <select name="productos[0][id_producto]" class="form-select select-producto" required>
                                <option value="">Seleccionar Producto</option>
                                @foreach($productos as $producto)
                                <option value="{{ $producto->id_producto }}" 
                                        data-precio="{{ $producto->precio }}"
                                        data-stock="{{ $producto->stock }}"
                                        data-descripcion="{{ $producto->descripcion }}">
                                    {{ $producto->descripcion }} - ${{ number_format($producto->precio, 2) }} (Stock: {{ $producto->stock }})
                                </option>
                                @endforeach
                            </select>
                            <div class="form-text stock-info text-success" id="stock-info-0"></div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label small text-muted">Cantidad</label>
                            <input type="number" name="productos[0][cantidad]" class="form-control cantidad" min="1" value="1" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small text-muted">Subtotal</label>
                            <input type="text" class="form-control subtotal" readonly value="$0.00">
                        </div>
                        <div class="col-md-2 pt-4">
                            <button type="button" class="btn btn-outline-danger remove-producto" disabled>
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between mt-4">
                    <button type="button" id="agregar-producto" class="btn btn-outline-primary">
                        <i class="fas fa-plus me-1"></i> Agregar Producto
                    </button>
                    
                    <div class="text-end">
                        <h4 class="mb-0">Total: <span class="text-primary">$<span id="total-venta">0.00</span></span></h4>
                        <small class="text-muted" id="total-productos">0 productos</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="reset" class="btn btn-outline-secondary">Limpiar</button>
            <button type="submit" class="btn btn-primary" id="btn-crear-venta">
                <i class="fas fa-save me-1"></i> Crear Venta
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let productoCount = 1;
    let totalProductos = 0;
    
    // Actualizar contador de productos
    function actualizarContador() {
        const count = document.querySelectorAll('.producto-item').length;
        document.getElementById('contador-productos').textContent = count + (count === 1 ? ' producto' : ' productos');
        
        // Habilitar/deshabilitar botones de eliminar
        const removeButtons = document.querySelectorAll('.remove-producto');
        removeButtons.forEach(button => {
            button.disabled = count <= 1;
        });
    }
    
    // Agregar producto
    document.getElementById('agregar-producto').addEventListener('click', function() {
        const container = document.getElementById('productos-container');
        const newItem = document.querySelector('.producto-item').cloneNode(true);
        
        // Actualizar índices
        newItem.querySelectorAll('select, input').forEach(input => {
            input.name = input.name.replace('[0]', `[${productoCount}]`);
            input.value = input.type === 'number' ? '1' : '';
        });
        
        // Actualizar ID del elemento de stock
        const stockInfo = newItem.querySelector('.stock-info');
        if (stockInfo) {
            stockInfo.id = `stock-info-${productoCount}`;
            stockInfo.textContent = '';
        }
        
        container.appendChild(newItem);
        productoCount++;
        
        // Agregar event listeners al nuevo item
        agregarEventListeners(newItem);
        actualizarContador();
        calcularTotal();
    });
    
    // Función para agregar event listeners
    function agregarEventListeners(item) {
        const select = item.querySelector('.select-producto');
        const cantidad = item.querySelector('.cantidad');
        const subtotal = item.querySelector('.subtotal');
        const stockInfo = item.querySelector('.stock-info');
        
        function actualizarStockInfo() {
            if (select.value) {
                const stock = parseInt(select.selectedOptions[0].dataset.stock);
                const cant = parseInt(cantidad.value) || 0;
                
                if (stockInfo) {
                    if (cant > stock) {
                        stockInfo.textContent = `Stock insuficiente. Disponible: ${stock}`;
                        stockInfo.className = 'form-text stock-info text-danger';
                        cantidad.setCustomValidity('Cantidad excede el stock disponible');
                    } else {
                        stockInfo.textContent = `Stock disponible: ${stock}`;
                        stockInfo.className = 'form-text stock-info text-success';
                        cantidad.setCustomValidity('');
                    }
                }
            } else {
                if (stockInfo) {
                    stockInfo.textContent = '';
                }
                cantidad.setCustomValidity('');
            }
        }
        
        function calcularSubtotal() {
            const precio = select.selectedOptions[0]?.dataset.precio || 0;
            const cant = cantidad.value || 0;
            const sub = precio * cant;
            subtotal.value = '$' + sub.toFixed(2);
            calcularTotal();
            actualizarStockInfo();
        }
        
        select.addEventListener('change', function() {
            calcularSubtotal();
            // Restablecer cantidad a 1 cuando se cambia el producto
            cantidad.value = 1;
            calcularSubtotal();
        });
        
        cantidad.addEventListener('input', calcularSubtotal);
        
        // Eliminar producto
        item.querySelector('.remove-producto').addEventListener('click', function() {
            if (document.querySelectorAll('.producto-item').length > 1) {
                item.remove();
                calcularTotal();
                actualizarContador();
            }
        });
        
        // Inicializar el subtotal para el nuevo elemento
        calcularSubtotal();
    }
    
    // Calcular total general y contar productos
    function calcularTotal() {
        let total = 0;
        totalProductos = 0;
        
        document.querySelectorAll('.producto-item').forEach(item => {
            const precio = parseFloat(item.querySelector('.select-producto').selectedOptions[0]?.dataset.precio) || 0;
            const cantidad = parseInt(item.querySelector('.cantidad').value) || 0;
            total += precio * cantidad;
            totalProductos += cantidad;
        });
        
        document.getElementById('total-venta').textContent = total.toFixed(2);
        document.getElementById('total-productos').textContent = totalProductos + (totalProductos === 1 ? ' producto' : ' productos');
    }
    
    // Validación del formulario antes de enviar
    document.getElementById('venta-form').addEventListener('submit', function(e) {
        let valid = true;
        let mensajeError = '';
        
        // Verificar que al menos un producto tenga cantidad > 0
        const productosConCantidad = Array.from(document.querySelectorAll('.cantidad'))
            .filter(input => parseInt(input.value) > 0);
            
        if (productosConCantidad.length === 0) {
            valid = false;
            mensajeError = 'Debe agregar al menos un producto con cantidad mayor a cero.';
        }
        
        // Verificar que no haya productos que excedan el stock
        document.querySelectorAll('.producto-item').forEach(item => {
            const select = item.querySelector('.select-producto');
            const cantidad = item.querySelector('.cantidad');
            
            if (select.value && cantidad.value) {
                const stock = parseInt(select.selectedOptions[0].dataset.stock);
                const cant = parseInt(cantidad.value);
                
                if (cant > stock) {
                    valid = false;
                    mensajeError = `El producto "${select.selectedOptions[0].text.split(' - ')[0]}" excede el stock disponible (${stock}).`;
                }
            }
        });
        
        if (!valid) {
            e.preventDefault();
            alert(mensajeError);
        }
    });
    
    // Inicializar event listeners del primer item
    agregarEventListeners(document.querySelector('.producto-item'));
    actualizarContador();
    calcularTotal();
});
</script>

<style>
.producto-item {
    padding: 15px;
    border-radius: 8px;
    background-color: #f8f9fa;
    transition: all 0.2s;
}

.producto-item:hover {
    background-color: #e9ecef;
}

.stock-info {
    font-size: 0.8rem;
    margin-top: 5px;
}

.remove-producto:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.card-header {
    border-bottom: 1px solid rgba(0,0,0,.125);
}
</style>
@endsection