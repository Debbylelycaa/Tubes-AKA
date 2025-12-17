<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id', 'user_id', 'product',
        'category', 'quantity', 'price',
        'is_promo', 'transaction_time'
    ];
}
