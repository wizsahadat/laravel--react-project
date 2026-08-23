<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryMan extends Model
{
    protected $primaryKey = 'delivery_man_id';
    public $timestamps = false;

    protected $fillable = ['name', 'phone', 'email', 'vehicle', 'area', 'status', 'created_at'];

    public function orders()
    {
        return $this->hasMany(Order::class, 'delivery_man_id', 'delivery_man_id');
    }
}
