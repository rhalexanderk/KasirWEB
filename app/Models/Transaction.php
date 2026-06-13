<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TransactionItem;

class Transaction extends Model
{
    protected $fillable = [
        'total',
        'cash',
        'change'
    ];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
}