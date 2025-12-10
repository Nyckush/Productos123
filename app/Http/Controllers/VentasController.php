<?php

namespace App\Http\Controllers;

use App\Models\Ventas;
use App\Models\Producto;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf; // Agregar esta línea

class VentasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ventas = Ventas::with(['productos', 'detalleVentas'])
                        ->orderBy('fecha_venta', 'desc')
                        ->get();
        
        return view('ventas.index', compact('ventas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $productos = Producto::conStock()->get();
        $metodosPago = ['Efectivo', 'Transferencia'];
        $estados = ['Completada', 'Pendiente', 'Cancelada'];
        
        return view('ventas.create', compact('productos', 'metodosPago', 'estados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1',
            'metodo_pago' => 'required|in:Efectivo,Transferencia',
            'estado' => 'required|in:Completada,Pendiente,Cancelada'
        ]);

        try {
            DB::beginTransaction();

            // Calcular total
            $total = 0;
            $productosData = [];

            foreach ($request->productos as $productoVenta) {
                $producto = Producto::findOrFail($productoVenta['id_producto']);
                
                // Verificar stock disponible
                if ($producto->stock < $productoVenta['cantidad']) {
                    throw new \Exception("Stock insuficiente para: {$producto->descripcion}. Stock disponible: {$producto->stock}");
                }

                $subtotal = $productoVenta['cantidad'] * $producto->precio;
                $total += $subtotal;

                $productosData[$producto->id_producto] = [
                    'cantidad' => $productoVenta['cantidad'],
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $subtotal
                ];
            }

            // Crear la venta
            $venta = Ventas::create([
                'fecha_venta' => now(),
                'total' => $total,
                'metodo_pago' => $request->metodo_pago,
                'estado' => $request->estado
            ]);

            // Asociar productos a la venta
            $venta->productos()->attach($productosData);

            // Reducir stock si la venta está completada
            if ($request->estado === 'Completada') {
                foreach ($request->productos as $productoVenta) {
                    $producto = Producto::find($productoVenta['id_producto']);
                    $producto->reducirStock($productoVenta['cantidad']);
                }
            }

            DB::commit();

            return redirect()->route('ventas.show', $venta->id_venta)
                            ->with('success', 'Venta creada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                            ->with('error', 'Error al crear la venta: ' . $e->getMessage())
                            ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $venta = Ventas::with(['productos', 'detalleVentas.producto'])
                        ->findOrFail($id);
        
        return view('ventas.show', compact('venta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $venta = Ventas::with(['productos'])->findOrFail($id);
        $productos = Producto::conStock()->get();
        $metodosPago = ['Efectivo', 'Transferencia'];
        $estados = ['Completada', 'Pendiente', 'Cancelada'];
        
        return view('ventas.edit', compact('venta', 'productos', 'metodosPago', 'estados'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'productos' => 'required|array|min:1',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad' => 'required|integer|min:1',
            'metodo_pago' => 'required|in:Efectivo,Transferencia',
            'estado' => 'required|in:Completada,Pendiente,Cancelada'
        ]);

        try {
            DB::beginTransaction();

            $venta = Ventas::with(['productos'])->findOrFail($id);
            $estadoAnterior = $venta->estado;

            // Restaurar stock si la venta anterior estaba completada
            if ($estadoAnterior === 'Completada') {
                foreach ($venta->productos as $producto) {
                    $producto->aumentarStock($producto->pivot->cantidad);
                }
            }

            // Calcular nuevo total
            $total = 0;
            $productosData = [];

            foreach ($request->productos as $productoVenta) {
                $producto = Producto::findOrFail($productoVenta['id_producto']);
                
                // Verificar stock disponible
                $stockNecesario = $productoVenta['cantidad'];
                if ($request->estado === 'Completada' && $producto->stock < $stockNecesario) {
                    throw new \Exception("Stock insuficiente para: {$producto->descripcion}. Stock disponible: {$producto->stock}");
                }

                $subtotal = $productoVenta['cantidad'] * $producto->precio;
                $total += $subtotal;

                $productosData[$producto->id_producto] = [
                    'cantidad' => $productoVenta['cantidad'],
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $subtotal
                ];
            }

            // Actualizar la venta
            $venta->update([
                'total' => $total,
                'metodo_pago' => $request->metodo_pago,
                'estado' => $request->estado
            ]);

            // Sincronizar productos
            $venta->productos()->sync($productosData);

            // Actualizar stock si la venta está completada
            if ($request->estado === 'Completada') {
                foreach ($request->productos as $productoVenta) {
                    $producto = Producto::find($productoVenta['id_producto']);
                    $producto->reducirStock($productoVenta['cantidad']);
                }
            }

            DB::commit();

            return redirect()->route('ventas.show', $venta->id_venta)
                            ->with('success', 'Venta actualizada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                            ->with('error', 'Error al actualizar la venta: ' . $e->getMessage())
                            ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $venta = Ventas::with(['productos'])->findOrFail($id);

            // Restaurar stock si la venta estaba completada
            if ($venta->estado === 'Completada') {
                foreach ($venta->productos as $producto) {
                    $producto->aumentarStock($producto->pivot->cantidad);
                }
            }

            // Eliminar detalles de venta
            $venta->detalleVentas()->delete();
            
            // Eliminar la venta
            $venta->delete();

            DB::commit();

            return redirect()->route('ventas.index')
                            ->with('success', 'Venta eliminada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                            ->with('error', 'Error al eliminar la venta: ' . $e->getMessage());
        }
    }

    /**
     * Cancelar una venta.
     */
    public function cancelar($id)
    {
        try {
            DB::beginTransaction();

            $venta = Ventas::with(['productos'])->findOrFail($id);

            if ($venta->estado === 'Cancelada') {
                return redirect()->back()->with('error', 'La venta ya está cancelada.');
            }

            // Restaurar stock si la venta estaba completada
            if ($venta->estado === 'Completada') {
                foreach ($venta->productos as $producto) {
                    $producto->aumentarStock($producto->pivot->cantidad);
                }
            }

            $venta->update(['estado' => 'Cancelada']);

            DB::commit();

            return redirect()->back()->with('success', 'Venta cancelada exitosamente.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al cancelar la venta: ' . $e->getMessage());
        }
    }

    /**
     * Obtener información de un producto para venta.
     */
    public function getProductoInfo($id)
    {
        $producto = Producto::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'producto' => [
                'id_producto' => $producto->id_producto,
                'descripcion' => $producto->descripcion,
                'precio' => $producto->precio,
                'stock' => $producto->stock,
                'categoria' => $producto->categoria
            ]
        ]);
    }

    /**
     * Download sales list as PDF
     */
    public function downloadPdf(Request $request)
    {
        $query = Ventas::with(['productos', 'detalleVentas']);

        // Aplicar filtros si existen
        if ($request->has('estado') && $request->estado != '') {
            $query->where('estado', $request->estado);
        }

        if ($request->has('metodo_pago') && $request->metodo_pago != '') {
            $query->where('metodo_pago', $request->metodo_pago);
        }

        if ($request->has('fecha_inicio') && $request->fecha_inicio != '') {
            $query->whereDate('fecha_venta', '>=', $request->fecha_inicio);
        }

        if ($request->has('fecha_fin') && $request->fecha_fin != '') {
            $query->whereDate('fecha_venta', '<=', $request->fecha_fin);
        }

        $ventas = $query->orderBy('fecha_venta', 'desc')->get();

        $pdf = Pdf::loadView('ventas.pdf', compact('ventas'))
                 ->setPaper('a4', 'landscape')
                 ->setOptions([
                     'defaultFont' => 'sans-serif',
                     'isHtml5ParserEnabled' => true,
                     'isRemoteEnabled' => true
                 ]);

        $filename = 'listado-ventas-' . date('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }
}