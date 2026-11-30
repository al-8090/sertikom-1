<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'name',
        'category',
        'description',
        'terms',
        'price',
        'min_participants',
        'is_active',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
