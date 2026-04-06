<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'total',
        'payment_method',
        'amount_received',
        'change_amount'
    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}