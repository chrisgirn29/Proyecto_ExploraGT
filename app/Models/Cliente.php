<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';

    protected $fillable = [
        'nombre',
        'nit',
        'direccion',
        'dpi',
        'condicion',
        'telefono',
        'estado',
        'tipo_cliente',
        'usuario'
    ];

    public $timestamps = true;
}
