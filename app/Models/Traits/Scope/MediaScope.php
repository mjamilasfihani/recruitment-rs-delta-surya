<?php

namespace App\Models\Traits\Scope;

use Illuminate\Database\Eloquent\Builder;

/**
 * @method static Builder<static>|static album(null|string $collection) Scope a query to only include media by a given album collection.
 */
trait MediaScope
{
    /**
     * Scope a query to only include media by a given album collection.
     */
    protected function scopeAlbum(Builder $query, ?string $collection): void
    {
        $query->where('collection', $collection);
    }
}
