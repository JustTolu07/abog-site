<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUniqueSlug;

    protected $fillable = [
        'name', 'slug', 'category_id', 'description', 'materials', 'finish', 'dimensions', 'colour',
        'usage', 'customisation', 'lead_time', 'featured', 'published', 'display_order',
    ];

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'published' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function quoteRequests()
    {
        return $this->hasMany(QuoteRequest::class);
    }

    public function scopePublished($query)
    {
        return $query->where('published', true);
    }

    public function getCoverUrlAttribute(): ?string
    {
        $image = $this->images->firstWhere('is_cover', true) ?? $this->images->first();

        return $image ? $image->url : null;
    }
}
