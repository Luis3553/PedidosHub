<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'facturas';
    protected $fillable = [
        'usuario_id',
        'pedido_id',
        'metodo_pago_id',
        'total',
        'fecha',
    ];

    // En Factura.php
    public function usuario()
    {
        return $this->belongsTo(Usuario::class);
    }
    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }
    public function metodoPago()
    {
        return $this->belongsTo(MetodoPago::class);
    }
}
