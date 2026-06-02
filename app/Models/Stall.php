<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merchant;
use App\Models\Product;
use App\Models\Transaction;

class Stall extends Model
{
    protected $fillable = [
        'merchant_id',
        'name',
        'address',
        'status'
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}