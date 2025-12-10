<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Ventas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Estadísticas generales
        $totalProductos = Producto::count();
        $totalVentas = Ventas::where('estado', 'Completada')->count();
        $stockBajo = Producto::where('stock', '<=', 5)->count();
        $productosVencidos = Producto::whereNotNull('vto')
                                    ->where('vto', '<', now())
                                    ->count();

        // Ventas del mes actual
        $ventasMesActual = Ventas::where('estado', 'Completada')
                                ->whereMonth('fecha_venta', now()->month)
                                ->whereYear('fecha_venta', now()->year)
                                ->sum('total');

        // Productos más vendidos (últimos 30 días)
        $productosMasVendidos = DB::table('detalle_ventas as dv')
                                ->join('ventas as v', 'dv.id_venta', '=', 'v.id_venta')
                                ->join('productos as p', 'dv.id_producto', '=', 'p.id_producto')
                                ->where('v.estado', 'Completada')
                                ->where('v.fecha_venta', '>=', now()->subDays(30))
                                ->select('p.descripcion', DB::raw('SUM(dv.cantidad) as total_vendido'))
                                ->groupBy('p.id_producto', 'p.descripcion')
                                ->orderBy('total_vendido', 'desc')
                                ->limit(5)
                                ->get();

        // Productos con stock bajo
        $productosStockBajo = Producto::where('stock', '<=', 5)
                                    ->orderBy('stock', 'asc')
                                    ->limit(5)
                                    ->get();

        // Productos próximos a vencer (próximos 30 días)
        $productosPorVencer = Producto::whereNotNull('vto')
                                    ->where('vto', '>=', now())
                                    ->where('vto', '<=', now()->addDays(30))
                                    ->orderBy('vto', 'asc')
                                    ->limit(5)
                                    ->get();

        // Ventas recientes
        $ventasRecientes = Ventas::with(['productos'])
                                ->where('estado', 'Completada')
                                ->orderBy('fecha_venta', 'desc')
                                ->limit(5)
                                ->get();

        return view('home', compact(
            'totalProductos',
            'totalVentas',
            'stockBajo',
            'productosVencidos',
            'ventasMesActual',
            'productosMasVendidos',
            'productosStockBajo',
            'productosPorVencer',
            'ventasRecientes'
        ));
    }
}