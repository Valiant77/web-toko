<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merchant;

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
}