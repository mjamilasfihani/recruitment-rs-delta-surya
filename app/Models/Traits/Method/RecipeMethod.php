<?php

namespace App\Models\Traits\Method;

use App\Enums\RecipeStatus;

/**
 * @method static static make(array $attributes = []) Create and return an un-saved model instance.
 * @method static static create(array $attributes = []) Save a new model and return the instance.
 * @method static static forceCreate(array $attributes) Save a new model and return the instance. Allow mass-assignment.
 * @method static static updateOrCreate(array $attributes, array $values = []) Create or update a record matching the attributes, and fill it with values.
 * @method static static firstOrNew(array $attributes = [], array $values = []) Get the first record matching the attributes or instantiate it.
 * @method static static firstOrCreate(array $attributes = [], array $values = []) Get the first record matching the attributes. If the record is not found, create it.
 * @method static static|null firstWhere((\Closure(\Illuminate\Database\Eloquent\Builder<static>|static): mixed)|string|array|\Illuminate\Contracts\Database\Query\Expression $column, mixed $operator = null, mixed $value = null, string $boolean = 'and') Add a basic where clause to the query, and return the first result.
 * @method static static firstOrFail(array|string $columns = ['*'], string|null $message = null) Execute the query and get the first result or throw an exception.
 * @method static static|null first(array|string $columns = ['*']) Execute the query and get the first result.
 * @method static static findOrFail(int|string $id, array|string $columns = ['*']) Find a model by its primary key or throw an exception.
 * @method static static findOrNew(int|string $id, array|string $columns = ['*']) Find a model by its primary key or return fresh model instance.
 * @method static static|null find(int|string $id, array|string $columns = ['*']) Find a model by its primary key.
 */
trait RecipeMethod
{
    /**
     * Determine the status of the current recipe.
     */
    public function statusWere(RecipeStatus $status): bool
    {
        return $status === $this->status;
    }

    /**
     * Recipes status is Pending.
     */
    public function wasPending(): bool
    {
        return $this->statusWere(RecipeStatus::Pending);
    }

    /**
     * Recipes status is Ready.
     */
    public function wasReady(): bool
    {
        return $this->statusWere(RecipeStatus::Ready);
    }
}
