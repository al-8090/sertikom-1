<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'ticket_id',
        'visit_date',
        'quantity',
        'total_amount',
        'school_name',
        'pic_name',
        'pic_phone',
        'notes',
        'approval_status',
        'rejection_reason',
        'payment_status',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function eTicket()
    {
        return $this->hasOne(ETicket::class);
    }
}
