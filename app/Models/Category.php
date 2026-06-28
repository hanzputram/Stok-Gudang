<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'color',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getProductCountAttribute(): int
    {
        return $this->products()->count();
    }

    public function getBadgeClassAttribute(): string
    {
        return match ($this->color) {
            'green' => 'badge-green',
            'yellow' => 'badge-yellow',
            'red' => 'badge-red',
            'purple' => 'badge-purple',
            'gray' => 'badge-gray',
            default => 'badge-blue',
        };
    }
}
