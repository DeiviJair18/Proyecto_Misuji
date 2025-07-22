<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MiCoinsTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'amount',
        'transaction_type',
        'description',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    /**
     * Obtiene el usuario de la transacción
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope para filtrar por tipo de transacción
     */
    public function scopeByType($query, $type)
    {
        return $query->where('transaction_type', $type);
    }

    /**
     * Scope para filtrar transacciones positivas (ganancias)
     */
    public function scopePositive($query)
    {
        return $query->where('amount', '>', 0);
    }

    /**
     * Scope para filtrar transacciones negativas (gastos)
     */
    public function scopeNegative($query)
    {
        return $query->where('amount', '<', 0);
    }
}
