<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use Traits\Attribute\RecipeAttribute,
        Traits\Method\RecipeMethod,
        Traits\Relationship\RecipeRelationship,
        Traits\Scope\RecipeScope;

    /**
     * The database connection that should be used by the model.
     *
     * @var \UnitEnum|string|null
     */
    protected $connection = 'mysql';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'recipes';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [];

    /**
     * The relationships that should always be loaded.
     *
     * @var list<string>
     */
    protected $with = [];
}
