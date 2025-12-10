<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Listado de Productos</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #333;
            font-size: 24px;
        }
        .header .subtitle {
            color: #666;
            font-size: 14px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        .table td {
            border: 1px solid #dee2e6;
            padding: 8px;
        }
        .table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .bg-success { background-color: #d4edda; color: #155724; }
        .bg-warning { background-color: #fff3cd; color: #856404; }
        .bg-danger { background-color: #f8d7da; color: #721c24; }
        .bg-info { background-color: #d1ecf1; color: #0c5460; }
        .bg-secondary { background-color: #e2e3e5; color: #383d41; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .summary {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Listado de Productos</h1>
        <div class="subtitle">Generado el: {{ date('d/m/Y H:i:s') }}</div>
    </div>

    <div class="summary">
        <strong>Total de productos:</strong> {{ $productos->count() }} |
        <strong>Stock total:</strong> {{ $productos->sum('stock') }} |
        <strong>Valor total del inventario:</strong> ${{ number_format($productos->sum(function($producto) { return $producto->stock * $producto->precio; }), 2) }}
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Descripción</th>
                <th>Categoría</th>
                <th class="text-right">Precio</th>
                <th class="text-right">Costo</th>
                <th class="text-center">Stock</th>
                <th>Vencimiento</th>
                <th>Código Barras</th>
                <th class="text-right">Margen %</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
            <tr>
                <td>{{ $producto->id_producto }}</td>
                <td>{{ $producto->descripcion }}</td>
                <td>{{ $producto->categoria }}</td>
                <td class="text-right">${{ number_format($producto->precio, 2) }}</td>
                <td class="text-right">${{ number_format($producto->costo_unitario, 2) }}</td>
                <td class="text-center">
                    <span class="badge {{ $producto->stockBajo() ? 'bg-warning' : 'bg-success' }}">
                        {{ $producto->stock }}
                    </span>
                </td>
                <td class="text-center">
                    @if($producto->vto)
                        <span class="badge {{ $producto->estaVencido() ? 'bg-danger' : 'bg-info' }}">
                            {{ $producto->vto->format('d/m/Y') }}
                        </span>
                    @else
                        <span class="badge bg-secondary">N/A</span>
                    @endif
                </td>
                <td>{{ $producto->codigo_barra ?? 'N/A' }}</td>
                <td class="text-right">{{ number_format($producto->margenGanancia(), 1) }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Sistema de Gestión de Productos | Página <span class="pageNumber"></span>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $text = "Página {PAGE_NUM} de {PAGE_COUNT}";
            $size = 10;
            $font = $fontMetrics->getFont("sans-serif");
            $width = $fontMetrics->get_text_width($text, $font, $size) / 2;
            $x = ($pdf->get_width() - $width) / 2;
            $y = $pdf->get_height() - 35;
            $pdf->page_text($x, $y, $text, $font, $size);
        }
    </script>
</body>
</html>