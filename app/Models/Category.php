<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $primaryKey = 'category_id';
    public $timestamps = false;

    protected $fillable = ['name', 'icon', 'description', 'medicine_count'];

    public function medicines()
    {
        return $this->hasMany(Medicine::class, 'category_id', 'category_id');
    }
}
