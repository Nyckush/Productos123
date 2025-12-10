<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Listado de Ventas</title>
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
        .resumen-ventas {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .resumen-item {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            border-left: 4px solid #007bff;
            margin: 5px;
            flex: 1;
            min-width: 150px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Listado de Ventas</h1>
        <div class="subtitle">Generado el: {{ date('d/m/Y H:i:s') }}</div>
    </div>

    <!-- Resumen -->
    <div class="resumen-ventas">
        <div class="resumen-item">
            <strong>Total Ventas:</strong> {{ $ventas->count() }}
        </div>
        <div class="resumen-item">
            <strong>Completadas:</strong> {{ $ventas->where('estado', 'Completada')->count() }}
        </div>
        <div class="resumen-item">
            <strong>Pendientes:</strong> {{ $ventas->where('estado', 'Pendiente')->count() }}
        </div>
        <div class="resumen-item">
            <strong>Canceladas:</strong> {{ $ventas->where('estado', 'Cancelada')->count() }}
        </div>
        <div class="resumen-item">
            <strong>Total General:</strong> ${{ number_format($ventas->sum('total'), 2) }}
        </div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th class="text-right">Total</th>
                <th>Método Pago</th>
                <th>Estado</th>
                <th>Productos</th>
                <th class="text-center">Cant. Productos</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
            <tr>
                <td>#{{ $venta->id_venta }}</td>
                <td>{{ $venta->fecha_venta->format('d/m/Y H:i') }}</td>
                <td class="text-right">${{ number_format($venta->total, 2) }}</td>
                <td>{{ $venta->metodo_pago }}</td>
                <td class="text-center">
                    <span class="badge {{ $venta->estado == 'Completada' ? 'bg-success' : ($venta->estado == 'Pendiente' ? 'bg-warning' : 'bg-danger') }}">
                        {{ $venta->estado }}
                    </span>
                </td>
                <td>
                    @foreach($venta->productos->take(3) as $producto)
                        • {{ $producto->descripcion }} ({{ $producto->pivot->cantidad }})<br>
                    @endforeach
                    @if($venta->productos->count() > 3)
                        <em>+{{ $venta->productos->count() - 3 }} más</em>
                    @endif
                </td>
                <td class="text-center">{{ $venta->productos->count() }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <strong>Resumen Financiero:</strong><br>
        • Total Ventas Completadas: ${{ number_format($ventas->where('estado', 'Completada')->sum('total'), 2) }}<br>
        • Promedio por Venta: ${{ number_format($ventas->avg('total'), 2) }}<br>
        • Venta más alta: ${{ number_format($ventas->max('total'), 2) }}<br>
        • Venta más baja: ${{ number_format($ventas->min('total'), 2) }}
    </div>

    <div class="footer">
        Sistema de Gestión de Ventas | Página <span class="pageNumber"></span>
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