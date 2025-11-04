<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    use HasFactory;

    protected $table = 'detalle_compras'; // nombre real de la tabla

    protected $fillable = [
        'id_compra',
        'id_proveedor',
        'serie_fac',
        'num_fac',
        'fecha_fac',
        'monto_fac',
        'estado',
    ];
}
