<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $table = 'compras'; // nombre real de la tabla

    protected $fillable = [
        'id_compra',
        'id_producto',
        'cantidad',
        'monto',
        'usuario',
        'estado',
    ];
}
