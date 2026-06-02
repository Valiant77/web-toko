<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TransactionItem;
use App\Models\Stall;

class Transaction extends Model
{
    protected $fillable = [
        'stall_id',
        'total',
        'status',
        'paid_at'
    ];

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }
    public function stall()
    {
        return $this->belongsTo(Stall::class);
    }
}
