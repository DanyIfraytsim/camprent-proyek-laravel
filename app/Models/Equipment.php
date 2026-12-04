<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * MATERI 13 - Eloquent ORM: relasi, scope, accessor, route key binding.
 */
class Equipment extends Model
{
    // "equipment" tidak punya bentuk jamak di Laravel, nama tabel ditulis eksplisit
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

    /** URL /katalog/{slug} memakai slug, bukan id. */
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

    // ---- Query scopes (KF-04: cari & saring) ----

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

    // ---- Accessor ----

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => $this->photo ? Storage::disk('public')->url($this->photo) : null);
    }

    /** Spesifikasi satu baris per item -> array untuk ditampilkan sebagai daftar. */
    protected function specList(): Attribute
    {
        return Attribute::get(fn () => array_values(array_filter(
            array_map('trim', preg_split('/\R/', (string) $this->specs) ?: [])
        )));
    }
}
