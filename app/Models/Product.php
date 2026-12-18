<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'sku',
        'description',
        'price',
        'stock',
        'image',
        'is_active',
    ];

    protected function casts(): array{
        return [
            'price'=> 'decimal:2',
            'stock'=> 'integer',
            'is_active'=> 'boolean'
        ];
    }

    protected static function booted(): void
    {
        static::creating(function ($product) {
            $product->created_by = auth()->id();
            $product->updated_by = auth()->id();
        });

        static::updating(function ($product) {
            $product->updated_by = auth()->id();
        });
    }
}
