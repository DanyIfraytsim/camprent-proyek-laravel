<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;




class Equipment extends Model
{
    
    protected $table = 'equipment';

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'specs',
        'photo', 'price_per_day', 'stock', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_day' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function rentalItems(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }

    

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        return $query->when($term, fn (Builder $q) => $q->where('name', 'like', '%'.$term.'%'));
    }

    public function scopeInCategory(Builder $query, ?string $slug): Builder
    {
        return $query->when($slug, fn (Builder $q) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)));
    }

    

    protected function photoUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->photo) return Storage::disk('public')->url($this->photo);
            $path = 'images/equipment/'.$this->slug.'.webp';
            return is_file(public_path($path)) ? asset($path) : null;
        });
    }

    
    protected function specList(): Attribute
    {
        return Attribute::get(fn () => array_values(array_filter(
            array_map('trim', preg_split('/\R/', (string) $this->specs) ?: [])
        )));
    }
}
