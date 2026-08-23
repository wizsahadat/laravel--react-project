<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    public $timestamps = true;

    protected $fillable = [
        'user_id', 'patient_name', 'phone', 'location', 'lat', 'lng',
        'duration', 'notes', 'image_url', 'status', 'admin_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
