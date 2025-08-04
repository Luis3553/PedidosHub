<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarritoCompra extends Model
{
    protected $fillable = ['usuario_id', 'producto_id', 'cantidad', 'created_at', 'updated_at'];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }
}
