<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'order_id';
    public $timestamps = false;

    protected $fillable = [
        'user_id', 'total_amount', 'status', 'delivery_address', 'phone',
        'payment_method', 'payment_note', 'notes', 'payment', 'created_at',
        'name', 'address', 'total', 'delivery_status',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
