<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Constantes para los estados
    const STATE_ACTIVE = 1;
    const STATE_SOLD_OUT = 2;
    const STATE_OTHER = 3;

    protected $fillable = [
        'name',
        'description',
        'price',
        'size',
        'state',
        'points',
        'image_url',
        'stock',
        'category_id', // agregado
    ];

    /**
     * Obtiene el texto del estado
     */
    public function getStateTextAttribute()
    {
        return $this->getStateText($this->state);
    }

    /**
     * Obtiene el texto del estado basado en el número
     */
    public static function getStateText($state)
    {
        switch ($state) {
            case self::STATE_ACTIVE:
                return 'Activo';
            case self::STATE_SOLD_OUT:
                return 'Agotado';
            case self::STATE_OTHER:
                return 'Otro';
            default:
                return 'Desconocido';
        }
    }

    /**
     * Obtiene el color del estado
     */
    public function getStateColorAttribute()
    {
        return $this->getStateColor($this->state);
    }

    /**
     * Obtiene el color del estado basado en el número
     */
    public static function getStateColor($state)
    {
        switch ($state) {
            case self::STATE_ACTIVE:
                return 'text-green-600';
            case self::STATE_SOLD_OUT:
                return 'text-red-600';
            case self::STATE_OTHER:
                return 'text-yellow-600';
            default:
                return 'text-gray-600';
        }
    }

    /**
     * Obtiene todas las opciones de estado disponibles
     */
    public static function getStateOptions()
    {
        return [
            self::STATE_ACTIVE => 'Activo',
            self::STATE_SOLD_OUT => 'Agotado',
            self::STATE_OTHER => 'Otro',
        ];
    }

    /**
     * Obtiene todas las ventas del producto
     */
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}
