<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicine extends Model
{
    protected $primaryKey = 'medicine_id';
    public $timestamps = false;

    protected $fillable = [
        'category_id', 'name', 'company_name', 'generic_name', 'company',
        'drug_class', 'description', 'indications', 'dosage', 'side_effects',
        'contraindications', 'price', 'stock', 'type', 'dosage_form',
        'strength', 'image', 'is_featured', 'created_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'created_at' => 'datetime',
    ];
    protected $appends = ['image_url'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    /**
     * Full public image URL, matching the original React app's fallback behaviour.
     */
    public function getImageUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('images/default.png');
        }
        if (str_starts_with($this->image, 'http')) {
            return $this->image;
        }
        return asset('images/'.ltrim($this->image, '/'));
    }
}