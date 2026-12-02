<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'provider', 'quota', 'gb', 'detail', 'duration', 'price', 'bonus_votes', 'recommended_order', 'is_active', 'is_featured_landing', 'is_highlighted'])]
class DataPackage extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gb' => 'integer',
            'price' => 'integer',
            'bonus_votes' => 'integer',
            'recommended_order' => 'integer',
            'is_active' => 'boolean',
            'is_featured_landing' => 'boolean',
            'is_highlighted' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Purchase, $this>
     */
    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Konversi model paket menjadi array tampilan GasVote.
     *
     * @return array<string, mixed>
     */
    public function toViewArray(): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'provider' => $this->provider,
            'quota' => $this->quota,
            'gb' => $this->gb,
            'detail' => $this->detail,
            'duration' => $this->duration,
            'price' => $this->price,
            'bonus' => $this->bonus_votes,
            'recommended_order' => $this->recommended_order,
            'highlighted' => $this->is_highlighted,
            'selected' => $this->is_highlighted,
            'status' => $this->is_active ? 'Aktif' : 'Nonaktif',
            'name' => "{$this->provider} {$this->quota}",
        ];
    }
}
