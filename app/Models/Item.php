<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'price'];

    public function debtItems()
    {
        return $this->hasMany(DebtItem::class);
    }
}