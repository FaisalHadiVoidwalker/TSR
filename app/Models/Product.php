<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'image',
        'stock',
        'is_po',
    ];

    protected $casts = [
        'is_po' => 'boolean',
    ];

    public function getPhotoUrlAttribute(): string
    {
        if (!$this->image) {
            return asset('img/hero-product.png');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, '/')) {
            return $this->image;
        }

        return asset('img/' . $this->image);
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->is_po ? 'Pre-Order' : 'Ready';
    }

    public function getStatusKeyAttribute(): string
    {
        return $this->is_po ? 'pre_order' : 'ready';
    }
}
