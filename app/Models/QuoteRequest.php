<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteRequest extends Model
{
    public const STATUSES = [
        'NEW' => 'New',
        'CONTACTED' => 'Contacted',
        'QUOTED' => 'Quoted',
        'WON' => 'Won',
        'LOST' => 'Lost',
    ];

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'product_id', 'quantity', 'project_type',
        'message', 'status', 'product_name', 'material',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(strtolower((string) $this->status));
    }

    /** Digits-only phone in international format for wa.me links (assumes Nigeria for local numbers). */
    public function getWhatsappNumberAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '234' . substr($digits, 1);
        }

        return $digits;
    }
}
