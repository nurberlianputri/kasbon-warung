<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DebtItem extends Model
{
    protected $fillable = [
        'debt_id', 'item_id', 'item_name',
        'quantity', 'price', 'subtotal',
    ];

    public function debt()
    {
        return $this->belongsTo(Debt::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}