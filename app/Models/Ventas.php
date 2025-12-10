<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ventas extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'ventas';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id_venta';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'fecha_venta',
        'total',
        'metodo_pago',
        'estado'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'fecha_venta' => 'datetime',
        'total' => 'decimal:2',
    ];

    /**
     * Get the productos for the venta.
     */
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(
            Producto::class,
            'detalle_ventas',
            'id_venta',
            'id_producto'
        )
        ->withPivot('cantidad', 'precio_unitario', 'subtotal', 'id_detalle')
        ->withTimestamps();
    }

    /**
     * Get the detalle_ventas for the venta.
     */
    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class, 'id_venta');
    }

    /**
     * Calculate total from detalle_ventas.
     */
    public function calcularTotal()
    {
        return $this->detalleVentas->sum('subtotal');
    }

    /**
     * Check if venta has productos.
     */
    public function tieneProductos()
    {
        return $this->productos()->count() > 0;
    }
}