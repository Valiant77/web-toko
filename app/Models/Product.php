<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Stall;

class Product extends Model
{
    protected $fillable = [
        'stall_id',
        'name',
        'price',
        'description'
    ];

    public function stall()
    {
        return $this->belongsTo(Stall::class);
    }
}
