<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf; // Agregar esta línea

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::orderBy('created_at', 'desc')->get();
        return view('productos.index', compact('productos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Producto::getCategorias();
        return view('productos.create', compact('categorias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'categoria' => 'required|in:Galletas,Limpieza,Lacteos,Alimento,Bebidas',
            'descripcion' => 'required|string|max:255',
            'costo_unitario' => 'required|numeric|min:0',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'vto' => 'nullable|date',
            'codigo_barra' => 'nullable|string|unique:productos,codigo_barra',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Manejar la carga de la foto
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('productos', 'public');
            $data['foto'] = $fotoPath;
        }

        Producto::create($data);

        return redirect()->route('productos.index')
                        ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Producto $producto)
    {
        return view('productos.show', compact('producto'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        $categorias = Producto::getCategorias();
        return view('productos.edit', compact('producto', 'categorias'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $request->validate([
            'categoria' => 'required|in:Galletas,Limpieza,Lacteos,Alimento,Bebidas',
            'descripcion' => 'required|string|max:255',
            'costo_unitario' => 'required|numeric|min:0',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'vto' => 'nullable|date',
            'codigo_barra' => 'nullable|string|unique:productos,codigo_barra,' . $producto->id_producto . ',id_producto',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        // Manejar la actualización de la foto
        if ($request->hasFile('foto')) {
            // Eliminar foto anterior si existe
            if ($producto->foto && Storage::disk('public')->exists($producto->foto)) {
                Storage::disk('public')->delete($producto->foto);
            }
            
            $fotoPath = $request->file('foto')->store('productos', 'public');
            $data['foto'] = $fotoPath;
        }

        $producto->update($data);

        return redirect()->route('productos.index')
                        ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        // Eliminar foto si existe
        if ($producto->foto && Storage::disk('public')->exists($producto->foto)) {
            Storage::disk('public')->delete($producto->foto);
        }

        $producto->delete();

        return redirect()->route('productos.index')
                        ->with('success', 'Producto eliminado exitosamente.');
    }

    /**
     * Download products list as PDF
     */
    public function downloadPdf()
    {
        $productos = Producto::orderBy('categoria')
                            ->orderBy('descripcion')
                            ->get();

        $pdf = Pdf::loadView('productos.pdf', compact('productos'))
                 ->setPaper('a4', 'landscape')
                 ->setOptions([
                     'defaultFont' => 'sans-serif',
                     'isHtml5ParserEnabled' => true,
                     'isRemoteEnabled' => true
                 ]);

        $filename = 'listado-productos-' . date('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }
}