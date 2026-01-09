<?php

namespace App\Models\Traits\Method;

use App\Support\File;
use App\Support\FileManager;
use Illuminate\Support\Facades\Storage;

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
trait MediaMethod
{
    /**
     * Get the file instance of current model.
     *
     * Kindly Reminder : The reserved files is meant to be "read-only" labeled.
     *
     * Also, feel free to check up the config, so on we do not make any silly mistakes in the future.
     */
    public function file(): FileManager
    {
        return new FileManager(disk: Storage::disk("{$this->disk}-{$this->path}"), file: new File(
            name: $this->name,
            originalName: $this->file_name,
            mime: $this->mime_type,
            path: $this->path,
            disk: $this->disk,
            hash: $this->file_hash,
            collection: $this->collection,
            size: $this->size,
        ));
    }
}
