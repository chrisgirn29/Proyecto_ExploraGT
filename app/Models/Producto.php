<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    protected $fillable = [
        'nombre',
        'stock',
        'stock_minimo',
        'precio_especial',
        'precio_compra',
        'precio_venta',
        'precio_mayorista',
        'marca',
        'estado',
        'id_categoria',
        'id_medida',
        'id_ubicacion',
        'usuario'
    ];

    // Relaciones
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function medida()
    {
        return $this->belongsTo(Medida::class, 'id_medida', 'id_medida');
    }

    public function ubicacion()
    {
        return $this->belongsTo(Ubicacion::class, 'id_ubicacion', 'id_ubicacion');
    }
}
