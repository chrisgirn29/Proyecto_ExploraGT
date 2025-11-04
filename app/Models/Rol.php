<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    use HasFactory;

    // Nombre de la tabla en la BD
    protected $table = 'rols';

    // Nombre de la clave primaria
    protected $primaryKey = 'id';

    // Laravel maneja automáticamente created_at y updated_at
    public $timestamps = true;

    // Campos que se pueden asignar masivamente
    protected $fillable = [
        'id',
        'nombre',
        'descripcion'
    ];
}
