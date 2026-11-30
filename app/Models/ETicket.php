<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ETicket extends Model
{
    protected $fillable = [
        'order_id',
        'ticket_code',
        'is_used',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'is_used' => 'boolean',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
