<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Startup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'founder_team',
        'category',
        'batch',
        'description',
        'story',
        'logo',
        'image',
        'status',
        'website_url',
        'email',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return str_starts_with($this->image, 'http')
            ? $this->image
            : asset(ltrim($this->image, '/'));
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (! $this->logo) {
            return null;
        }

        return str_starts_with($this->logo, 'http')
            ? $this->logo
            : asset(ltrim($this->logo, '/'));
    }

    public function getStatusVariantAttribute(): string
    {
        return match ($this->status) {
            'Komersial' => 'success',
            'Tahap MVP' => 'info',
            default => 'warning',
        };
    }
}
