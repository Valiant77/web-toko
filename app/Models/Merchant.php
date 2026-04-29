<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Merchant extends Model
{
    protected $fillable = [
        'name',
        'phone'
    ];

    protected function casts(): array
    {
        return [
            'is_verified'
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
