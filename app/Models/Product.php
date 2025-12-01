<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion', 
        'precio',
        'stock',
        'category_id',
        'status'
    ];

    // Relación many-to-one con categories
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope para filtrar por precio mínimo
    public function scopePrecioMinimo($query, $precioMinimo)
    {
        return $query->where('precio', '>=', $precioMinimo);
    }

    // Scope para productos activos (prepara para ejercicio 8)
    public function scopeActivos($query)
    {
        return $query->where('status', 'activo');
    }
}