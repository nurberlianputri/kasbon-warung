<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Debt extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'customer_id', 'debt_date', 'due_date',
        'total_amount', 'status', 'note', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'debt_date' => 'date',
            'due_date' => 'date',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class)->withTrashed();
    }

    public function items()
    {
        return $this->hasMany(DebtItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getPaidAmountAttribute(): int
    {
        return (int) $this->payments()->sum('amount');
    }

    public function getRemainingAttribute(): int
    {
        return $this->total_amount - $this->paid_amount;
    }

    public function refreshStatus(): void
    {
        $paid = $this->paid_amount;

        $this->status = match (true) {
            $paid <= 0 => 'belum_bayar',
            $paid >= $this->total_amount => 'lunas',
            default => 'sebagian',
        };
        $this->save();
    }
}