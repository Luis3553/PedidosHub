<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallesPedidos extends Model
{
    protected $table = 'detalles_pedidos';
    protected $fillable = [
        'pedido_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}
