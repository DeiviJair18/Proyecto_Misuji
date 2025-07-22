<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'total_amount',
        'points_earned',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'points_earned' => 'integer',
    ];

    /**
     * Obtiene el usuario que realizó la venta
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtiene el producto vendido
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
