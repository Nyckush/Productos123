<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'productos';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'id_producto';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'categoria',
        'descripcion',
        'costo_unitario',
        'precio',
        'stock',
        'vto',
        'codigo_barra',
        'foto'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'costo_unitario' => 'decimal:2',
        'precio' => 'decimal:2',
        'stock' => 'integer',
        'vto' => 'date',
    ];

    /**
     * Get the ventas for the producto.
     */
    public function ventas(): BelongsToMany
    {
        return $this->belongsToMany(
            Ventas::class,
            'detalle_ventas',
            'id_producto',
            'id_venta'
        )
        ->withPivot('cantidad', 'precio_unitario', 'subtotal', 'id_detalle')
        ->withTimestamps();
    }

    /**
     * Get the detalle_ventas for the producto.
     */
    public function detalleVentas()
    {
        return $this->hasMany(DetalleVenta::class, 'id_producto');
    }

    /**
     * Get the categoria options.
     *
     * @return array
     */
    public static function getCategorias()
    {
        return [
            'Galletas',
            'Limpieza', 
            'Lacteos',
            'Alimento',
            'Bebidas'
        ];
    }

    /**
     * Check if the product is expired.
     *
     * @return bool
     */
    public function estaVencido()
    {
        if (!$this->vto) {
            return false;
        }
        
        return $this->vto->isPast();
    }

    /**
     * Check if the product is low in stock.
     *
     * @param int $threshold
     * @return bool
     */
    public function stockBajo($threshold = 5)
    {
        return $this->stock <= $threshold;
    }

    /**
     * Calculate the profit margin.
     *
     * @return float
     */
    public function margenGanancia()
    {
        if ($this->costo_unitario == 0) {
            return 0;
        }
        
        return (($this->precio - $this->costo_unitario) / $this->costo_unitario) * 100;
    }

    /**
     * Update stock after sale.
     *
     * @param int $cantidad
     * @return bool
     */
    public function reducirStock($cantidad)
    {
        if ($this->stock >= $cantidad) {
            $this->stock -= $cantidad;
            return $this->save();
        }
        return false;
    }

    /**
     * Restore stock (for cancelled sales).
     *
     * @param int $cantidad
     * @return bool
     */
    public function aumentarStock($cantidad)
    {
        $this->stock += $cantidad;
        return $this->save();
    }

    /**
     * Scope a query to only include products in a specific category.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $categoria
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    /**
     * Scope a query to only include products with stock.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeConStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    /**
     * Scope a query to only include products that are expired or about to expire.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $days
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorVencer($query, $days = 30)
    {
        return $query->whereNotNull('vto')
                    ->where('vto', '<=', now()->addDays($days));
    }
}