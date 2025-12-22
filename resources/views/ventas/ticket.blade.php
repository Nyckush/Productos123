<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket de Venta #{{ str_pad($venta->id_venta, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            font-size: 12px;
            width: 80mm;
            margin: 0 auto;
            padding: 10px 15px;
            color: #000;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px dashed #000;
        }
        
        .company-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .company-address {
            font-size: 10px;
            color: #555;
            margin-bottom: 3px;
        }
        
        .ticket-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin: 10px 0;
            padding: 5px 0;
            border-top: 1px solid #000;
            border-bottom: 1px solid #000;
        }
        
        .venta-info {
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px dashed #ccc;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
        }
        
        .info-label {
            font-weight: bold;
        }
        
        .products-table {
            width: 100%;
            margin: 15px 0;
            border-collapse: collapse;
        }
        
        .products-table th {
            text-align: left;
            font-weight: bold;
            padding: 5px 0;
            border-bottom: 1px solid #000;
        }
        
        .products-table td {
            padding: 4px 0;
            border-bottom: 1px dashed #ccc;
        }
        
        .product-name {
            max-width: 50mm;
            word-wrap: break-word;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .totals {
            margin-top: 15px;
            padding-top: 10px;
            border-top: 2px dashed #000;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .grand-total {
            font-size: 14px;
            font-weight: bold;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #000;
        }
        
        .footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 10px;
            color: #555;
        }
        
        .estado-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .estado-completada {
            background-color: #d4edda;
            color: #155724;
        }
        
        .estado-pendiente {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .estado-cancelada {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .barcode {
            text-align: center;
            margin: 15px 0;
            font-family: 'Libre Barcode 128', cursive;
            font-size: 30px;
        }
        
        .thank-you {
            text-align: center;
            font-style: italic;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <!-- Encabezado del ticket -->
    <div class="header">
        <div class="company-name">TIENDA COMERCIAL</div>
        <div class="company-address">Av. Principal #123, Ciudad</div>
        <div class="company-address">Tel: (123) 456-7890</div>
        <div class="company-address">RUC: 12345678901</div>
    </div>
    
    <!-- Título -->
    <div class="ticket-title">TICKET DE VENTA</div>
    
    <!-- Información de la venta -->
    <div class="venta-info">
        <div class="info-row">
            <span class="info-label">N° Ticket:</span>
            <span>#{{ str_pad($venta->id_venta, 6, '0', STR_PAD_LEFT) }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Fecha:</span>
            <span>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Estado:</span>
            <span>
                @php
                    $estadoClases = [
                        'Completada' => 'estado-completada',
                        'Pendiente' => 'estado-pendiente',
                        'Cancelada' => 'estado-cancelada'
                    ];
                @endphp
                <span class="estado-badge {{ $estadoClases[$venta->estado] ?? '' }}">
                    {{ $venta->estado }}
                </span>
            </span>
        </div>
        <div class="info-row">
            <span class="info-label">Pago:</span>
            <span>{{ $venta->metodo_pago }}</span>
        </div>
    </div>
    
    <!-- Productos -->
    <table class="products-table">
        <thead>
            <tr>
                <th>Cant.</th>
                <th>Descripción</th>
                <th class="text-right">Precio</th>
                <th class="text-right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($venta->detalleVentas as $detalle)
            <tr>
                <td>{{ $detalle->cantidad }}</td>
                <td class="product-name">{{ Str::limit($detalle->producto->descripcion, 30) }}</td>
                <td class="text-right">${{ number_format($detalle->precio_unitario, 2) }}</td>
                <td class="text-right">${{ number_format($detalle->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <!-- Totales -->
    <div class="totals">
        <div class="total-row">
            <span>Subtotal:</span>
            <span>${{ number_format($venta->total / 1.12, 2) }}</span>
        </div>
        <div class="total-row">
            <span>IVA (12%):</span>
            <span>${{ number_format($venta->total - ($venta->total / 1.12), 2) }}</span>
        </div>
        <div class="total-row grand-total">
            <span>TOTAL:</span>
            <span>${{ number_format($venta->total, 2) }}</span>
        </div>
    </div>
    
    <!-- Código de barras simulado -->
    <div class="barcode">
        *{{ str_pad($venta->id_venta, 6, '0', STR_PAD_LEFT) }}*
    </div>
    
    <!-- Mensaje de agradecimiento -->
    <div class="thank-you">
        ¡Gracias por su compra!
    </div>
    
    <!-- Pie de página -->
    <div class="footer">
        <div>Ticket generado el: {{ now()->format('d/m/Y H:i:s') }}</div>
        <div>Este ticket es su comprobante de pago</div>
        <div>Consérvelo para cualquier reclamo</div>
        <div>www.tienda-comercial.com</div>
    </div>
</body>
</html>