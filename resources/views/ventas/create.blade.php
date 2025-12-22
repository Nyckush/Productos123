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
                    <span class="badge bg-primary fs-6" id="contador-productos">0 productos</span>
                </div>
            </div>
            <div class="card-body">
                <!-- Buscador de productos -->
                <div class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" 
                               class="form-control" 
                               id="buscador-producto" 
                               placeholder="Buscar producto por nombre, código o categoría..."
                               autocomplete="off">
                        <button class="btn btn-outline-secondary" type="button" id="btn-limpiar-busqueda">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="resultados-busqueda" class="list-group mt-2 d-none" style="max-height: 200px; overflow-y: auto;">
                        <!-- Los resultados de búsqueda aparecerán aquí -->
                    </div>
                </div>

                <!-- Lista de productos seleccionados -->
                <div id="productos-container">
                    <div class="table-responsive">
                        <table class="table table-hover" id="tabla-productos">
                            <thead class="table-light">
                                <tr>
                                    <th width="40%">Producto</th>
                                    <th width="15%">Precio Unit.</th>
                                    <th width="15%">Cantidad</th>
                                    <th width="15%">Subtotal</th>
                                    <th width="15%" class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="productos-seleccionados">
                                <!-- Los productos seleccionados aparecerán aquí -->
                                <tr id="sin-productos">
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                                        <p class="mb-0">No hay productos agregados. Busque y agregue productos desde el buscador.</p>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Total:</td>
                                    <td class="fw-bold fs-5 text-primary" id="total-venta">$0.00</td>
                                    <td></td>
                                </tr>
                                <tr>
                                    <td colspan="5" class="small text-muted text-end">
                                        <span id="total-productos">0 productos</span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Campos ocultos para enviar los datos del formulario -->
        <div id="productos-form-data" class="d-none">
            <!-- Los campos de formulario se generarán aquí -->
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <button type="reset" class="btn btn-outline-secondary" id="btn-limpiar-form">Limpiar</button>
            <button type="submit" class="btn btn-primary" id="btn-crear-venta" disabled>
                <i class="fas fa-save me-1"></i> Crear Venta
            </button>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let productosSeleccionados = [];
    let indiceProducto = 0;
    const delayBusqueda = 300;
    let timeoutBusqueda = null;
    
    // Elementos DOM
    const buscador = document.getElementById('buscador-producto');
    const resultadosDiv = document.getElementById('resultados-busqueda');
    const tablaBody = document.getElementById('productos-seleccionados');
    const sinProductosRow = document.getElementById('sin-productos');
    const totalVentaSpan = document.getElementById('total-venta');
    const totalProductosSpan = document.getElementById('total-productos');
    const contadorProductosSpan = document.getElementById('contador-productos');
    const productosFormData = document.getElementById('productos-form-data');
    const btnCrearVenta = document.getElementById('btn-crear-venta');
    const btnLimpiarBusqueda = document.getElementById('btn-limpiar-busqueda');
    const btnLimpiarForm = document.getElementById('btn-limpiar-form');

    // Template para resultado de búsqueda
    const templateResultado = (producto) => `
        <button type="button" class="list-group-item list-group-item-action producto-resultado" 
                data-id="${producto.id_producto}"
                data-descripcion="${producto.descripcion}"
                data-precio="${producto.precio}"
                data-stock="${producto.stock}"
                data-categoria="${producto.categoria}">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">${producto.descripcion}</h6>
                    <small class="text-muted">Categoría: ${producto.categoria}</small>
                </div>
                <div class="text-end">
                    <span class="badge bg-primary">$${parseFloat(producto.precio).toFixed(2)}</span>
                    <span class="badge bg-secondary ms-1">Stock: ${producto.stock}</span>
                </div>
            </div>
        </button>
    `;

    // Template para fila de producto seleccionado
    const templateFilaProducto = (producto, indice) => `
        <tr id="producto-${producto.id}" data-index="${indice}">
            <td>
                <input type="hidden" name="productos[${indice}][id_producto]" value="${producto.id}">
                <div class="fw-bold">${producto.descripcion}</div>
                <div class="small text-muted">
                    <span class="badge bg-light text-dark me-2">${producto.categoria}</span>
                    Stock: <span class="stock-disponible">${producto.stock}</span>
                </div>
                <div class="text-danger small stock-error" style="display: none;"></div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">$</span>
                    <input type="text" class="form-control precio-unitario" 
                           value="${parseFloat(producto.precio).toFixed(2)}" readonly>
                </div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <button type="button" class="btn btn-outline-secondary btn-cantidad" data-action="decrement">
                        <i class="fas fa-minus"></i>
                    </button>
                    <input type="number" name="productos[${indice}][cantidad]" 
                           class="form-control text-center cantidad" 
                           value="${producto.cantidad}" min="1" max="${producto.stock}"
                           data-id="${producto.id}">
                    <button type="button" class="btn btn-outline-secondary btn-cantidad" data-action="increment">
                        <i class="fas fa-plus"></i>
                    </button>
                </div>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <span class="input-group-text">$</span>
                    <input type="text" class="form-control subtotal" 
                           value="${(producto.precio * producto.cantidad).toFixed(2)}" readonly>
                </div>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-outline-danger btn-sm btn-eliminar-producto">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `;

    // Función para buscar productos
// Función para buscar productos (versión simplificada)
function buscarProductos(termino) {
    if (termino.length < 2) {
        resultadosDiv.classList.add('d-none');
        return;
    }

    // Convertir los productos PHP a JavaScript
    const productosDisponibles = @json($productos);
    
    // Filtrar localmente
    const resultados = productosDisponibles.filter(producto => {
        const busqueda = termino.toLowerCase();
        return producto.descripcion.toLowerCase().includes(busqueda) ||
               producto.categoria.toLowerCase().includes(busqueda);
    }).slice(0, 10); // Limitar a 10 resultados
    
    console.log('Productos filtrados:', resultados); // Para depuración
    mostrarResultados(resultados);
}

    // Función para mostrar resultados de búsqueda
    function mostrarResultados(productos) {
        if (productos.length === 0) {
            resultadosDiv.innerHTML = `
                <div class="list-group-item text-center text-muted">
                    No se encontraron productos
                </div>
            `;
            resultadosDiv.classList.remove('d-none');
            return;
        }

        resultadosDiv.innerHTML = productos.map(producto => templateResultado(producto)).join('');
        resultadosDiv.classList.remove('d-none');

        // Agregar event listeners a los resultados
        document.querySelectorAll('.producto-resultado').forEach(btn => {
            btn.addEventListener('click', function() {
                agregarProducto({
                    id: this.dataset.id,
                    descripcion: this.dataset.descripcion,
                    precio: parseFloat(this.dataset.precio),
                    stock: parseInt(this.dataset.stock),
                    categoria: this.dataset.categoria,
                    cantidad: 1
                });
                
                // Limpiar búsqueda
                buscador.value = '';
                resultadosDiv.classList.add('d-none');
                buscador.focus();
            });
        });
    }

    // Función para agregar producto a la venta
    function agregarProducto(producto) {
        // Verificar si el producto ya está agregado
        const productoExistente = productosSeleccionados.find(p => p.id == producto.id);
        
        if (productoExistente) {
            // Incrementar cantidad si ya existe
            const cantidadActual = productoExistente.cantidad;
            if (cantidadActual < productoExistente.stock) {
                productoExistente.cantidad++;
                actualizarFilaProducto(productoExistente);
            } else {
                mostrarAlerta('Stock insuficiente', 'El producto ha alcanzado el stock máximo disponible.', 'warning');
            }
        } else {
            // Agregar nuevo producto
            producto.index = indiceProducto++;
            productosSeleccionados.push(producto);
            
            // Ocultar mensaje "sin productos"
            if (sinProductosRow) {
                sinProductosRow.style.display = 'none';
            }
            
            // Agregar fila a la tabla
            tablaBody.insertAdjacentHTML('beforeend', templateFilaProducto(producto, producto.index));
            
            // Agregar event listeners a la nueva fila
            const nuevaFila = document.getElementById(`producto-${producto.id}`);
            agregarEventListenersFila(nuevaFila);
        }
        
        actualizarTotales();
        actualizarContador();
        actualizarFormData();
        habilitarBotonCrear();
    }

    // Función para agregar event listeners a una fila de producto
    function agregarEventListenersFila(fila) {
        const indice = fila.dataset.index;
        const producto = productosSeleccionados.find(p => p.index == indice);
        
        if (!producto) return;
        
        // Botones de incremento/decremento
        fila.querySelectorAll('.btn-cantidad').forEach(btn => {
            btn.addEventListener('click', function() {
                const action = this.dataset.action;
                const inputCantidad = fila.querySelector('.cantidad');
                let cantidad = parseInt(inputCantidad.value);
                
                if (action === 'increment') {
                    if (cantidad < producto.stock) {
                        cantidad++;
                    } else {
                        mostrarAlerta('Stock máximo', 'No puede exceder el stock disponible.', 'warning');
                    }
                } else if (action === 'decrement') {
                    if (cantidad > 1) {
                        cantidad--;
                    } else {
                        // Eliminar producto si la cantidad es 1 y se decrementa
                        eliminarProducto(producto.id);
                        return;
                    }
                }
                
                inputCantidad.value = cantidad;
                producto.cantidad = cantidad;
                actualizarSubtotal(fila, producto);
                actualizarTotales();
                actualizarFormData();
            });
        });
        
        // Input de cantidad
        const inputCantidad = fila.querySelector('.cantidad');
        inputCantidad.addEventListener('change', function() {
            let cantidad = parseInt(this.value);
            
            if (isNaN(cantidad) || cantidad < 1) {
                cantidad = 1;
                this.value = 1;
            }
            
            if (cantidad > producto.stock) {
                cantidad = producto.stock;
                this.value = producto.stock;
                mostrarAlerta('Stock máximo', 'La cantidad no puede exceder el stock disponible.', 'warning');
            }
            
            producto.cantidad = cantidad;
            actualizarSubtotal(fila, producto);
            actualizarTotales();
            actualizarFormData();
        });
        
        // Botón eliminar
        fila.querySelector('.btn-eliminar-producto').addEventListener('click', function() {
            eliminarProducto(producto.id);
        });
    }

    // Función para actualizar subtotal de una fila
    function actualizarSubtotal(fila, producto) {
        const subtotal = producto.precio * producto.cantidad;
        fila.querySelector('.subtotal').value = subtotal.toFixed(2);
        
        // Validar stock
        const stockError = fila.querySelector('.stock-error');
        if (producto.cantidad > producto.stock) {
            stockError.textContent = `Stock insuficiente. Máximo: ${producto.stock}`;
            stockError.style.display = 'block';
        } else {
            stockError.style.display = 'none';
        }
    }

    // Función para actualizar fila de producto existente
    function actualizarFilaProducto(producto) {
        const fila = document.getElementById(`producto-${producto.id}`);
        if (fila) {
            const inputCantidad = fila.querySelector('.cantidad');
            inputCantidad.value = producto.cantidad;
            inputCantidad.max = producto.stock;
            actualizarSubtotal(fila, producto);
        }
    }

    // Función para eliminar producto
    function eliminarProducto(idProducto) {
        productosSeleccionados = productosSeleccionados.filter(p => p.id != idProducto);
        
        // Eliminar fila de la tabla
        const fila = document.getElementById(`producto-${idProducto}`);
        if (fila) {
            fila.remove();
        }
        
        // Mostrar mensaje "sin productos" si no hay productos
        if (productosSeleccionados.length === 0 && sinProductosRow) {
            sinProductosRow.style.display = '';
        }
        
        actualizarTotales();
        actualizarContador();
        actualizarFormData();
        habilitarBotonCrear();
    }

    // Función para actualizar totales
    function actualizarTotales() {
        let totalVenta = 0;
        let totalCantidad = 0;
        
        productosSeleccionados.forEach(producto => {
            totalVenta += producto.precio * producto.cantidad;
            totalCantidad += producto.cantidad;
        });
        
        totalVentaSpan.textContent = `$${totalVenta.toFixed(2)}`;
        totalProductosSpan.textContent = `${totalCantidad} producto${totalCantidad !== 1 ? 's' : ''}`;
    }

    // Función para actualizar contador
    function actualizarContador() {
        const count = productosSeleccionados.length;
        contadorProductosSpan.textContent = `${count} producto${count !== 1 ? 's' : ''}`;
    }

    // Función para actualizar datos del formulario
    function actualizarFormData() {
        productosFormData.innerHTML = '';
        
        productosSeleccionados.forEach((producto, index) => {
            productosFormData.innerHTML += `
                <input type="hidden" name="productos[${index}][id_producto]" value="${producto.id}">
                <input type="hidden" name="productos[${index}][cantidad]" value="${producto.cantidad}">
            `;
        });
    }

    // Función para habilitar/deshabilitar botón de crear venta
    function habilitarBotonCrear() {
        btnCrearVenta.disabled = productosSeleccionados.length === 0;
    }

    // Función para mostrar alerta
    function mostrarAlerta(titulo, mensaje, tipo = 'error') {
        // Puedes implementar un sistema de notificaciones más elegante aquí
        alert(`${titulo}: ${mensaje}`);
    }

    // Función para limpiar formulario
    function limpiarFormulario() {
        productosSeleccionados = [];
        indiceProducto = 0;
        tablaBody.innerHTML = `
            <tr id="sin-productos">
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="fas fa-shopping-cart fa-2x mb-3"></i>
                    <p class="mb-0">No hay productos agregados. Busque y agregue productos desde el buscador.</p>
                </td>
            </tr>
        `;
        buscador.value = '';
        resultadosDiv.classList.add('d-none');
        actualizarTotales();
        actualizarContador();
        actualizarFormData();
        habilitarBotonCrear();
    }

    // Event Listeners
    buscador.addEventListener('input', function() {
        clearTimeout(timeoutBusqueda);
        timeoutBusqueda = setTimeout(() => {
            buscarProductos(this.value.trim());
        }, delayBusqueda);
    });

    buscador.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            resultadosDiv.classList.add('d-none');
        }
    });

    document.addEventListener('click', function(e) {
        if (!buscador.contains(e.target) && !resultadosDiv.contains(e.target)) {
            resultadosDiv.classList.add('d-none');
        }
    });

    btnLimpiarBusqueda.addEventListener('click', function() {
        buscador.value = '';
        resultadosDiv.classList.add('d-none');
        buscador.focus();
    });

    btnLimpiarForm.addEventListener('click', limpiarFormulario);

    // Validación del formulario
    document.getElementById('venta-form').addEventListener('submit', function(e) {
        if (productosSeleccionados.length === 0) {
            e.preventDefault();
            mostrarAlerta('Error', 'Debe agregar al menos un producto a la venta.', 'error');
            return;
        }
        
        // Verificar stock
        let stockInsuficiente = false;
        let mensajeError = '';
        
        productosSeleccionados.forEach(producto => {
            if (producto.cantidad > producto.stock) {
                stockInsuficiente = true;
                mensajeError = `El producto "${producto.descripcion}" excede el stock disponible (${producto.stock}).`;
            }
        });
        
        if (stockInsuficiente) {
            e.preventDefault();
            mostrarAlerta('Stock insuficiente', mensajeError, 'error');
        }
    });

    // Inicializar
    habilitarBotonCrear();
});
</script>

<style>
#resultados-busqueda {
    position: absolute;
    z-index: 1000;
    width: 100%;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.producto-resultado:hover {
    background-color: #f8f9fa;
    cursor: pointer;
}

.producto-resultado.active {
    background-color: #0d6efd;
    color: white;
}

#tabla-productos tbody tr:hover {
    background-color: rgba(0,0,0,.02);
}

.input-group-sm .btn {
    padding: 0.25rem 0.5rem;
}

.stock-error {
    font-size: 0.75rem;
    margin-top: 2px;
}

#sin-productos {
    background-color: #f8f9fa;
}

#btn-crear-venta:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>
@endsection