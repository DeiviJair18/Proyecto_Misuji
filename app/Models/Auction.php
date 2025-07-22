<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Auction extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'start_date',
        'end_date',
        'highest_bid',
        'status',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
} 