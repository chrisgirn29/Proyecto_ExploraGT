<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    // Indicar el nombre exacto de la tabla
    protected $table = 'empresa';

    protected $fillable = [
        'nombre_empresa', 'pais', 'departamento', 'municipio', 'direccion',
        'correo', 'telefono', 'fax', 'pagina_web', 'moneda', 'nit',
        'gerente', 'logo'
    ];
}
