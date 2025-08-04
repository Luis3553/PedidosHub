<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'precio', 'cantidad', 'imagen', 'descripcion', 'categoria_id'];
    public function pedidos()
    {
        return $this->hasMany(Pedido::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}
