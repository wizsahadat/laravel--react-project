<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $primaryKey = 'item_id';
    public $timestamps = false;

    protected $fillable = [
        'order_id', 'medicine_id', 'quantity', 'unit_price', 'name', 'price', 'qty',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'price' => 'decimal:2',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class, 'medicine_id', 'medicine_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
}
