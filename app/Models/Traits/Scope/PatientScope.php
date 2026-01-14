<?php

namespace App\Models\Traits\Scope;

use App\Enums\RecipeStatus;
use Illuminate\Database\Eloquent\Builder;

/**
 * @method static Builder<static>|static recipeWas(RecipeStatus $status) Scope a query to only include patients of a given recipe status.
 */
trait PatientScope
{
    /**
     * Scope a query to only include patients of a given recipe status.
     */
    protected function scopeRecipeWas(Builder $query, RecipeStatus $status): void
    {
        $query->whereRelation('recipe', 'status', $status);
    }
}
