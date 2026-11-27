<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Support\ImageStorage;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasUniqueSlug;

    protected $fillable = [
        'name', 'slug', 'description', 'cover_image', 'display_order', 'featured', 'active',
    ];

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'featured' => 'boolean',
            'active' => 'boolean',
        ];
    }

    /** Products in display order (for public pages). Do not aggregate on this relation: use items(). */
    public function products()
    {
        return $this->hasMany(Product::class)->orderBy('display_order');
    }

    /** Unordered relation, safe for count()/withCount() on every database. */
    public function items()
    {
        return $this->hasMany(Product::class);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return ImageStorage::url($this->cover_image);
    }
}
