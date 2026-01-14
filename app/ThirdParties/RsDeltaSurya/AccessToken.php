<?php

namespace App\ThirdParties\RsDeltaSurya;

// use Illuminate\Database\Eloquent\Casts\Attribute;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property-read int|string $id
 * @property-read \Illuminate\Support\Carbon $valid_until
 * @property-read string $token_type
 * @property-read int $expires_in
 * @property-read string $access_token
 * @property-read \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Support\Carbon $updated_at
 *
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
 *
 * @property-read Pivot|null $pivot Interact with pivotable relation.
 *
 * @method static Builder<static>|static valid() Scope a query to only include valid tokens.
 * @method static Builder<static>|static expire() Scope a query to only include expire tokens.
 */
class AccessToken extends Model
{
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
    protected $table = 'rs_delta_surya_access_tokens';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'valid_until',
        'token_type',
        'expires_in',
        'access_token',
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

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::created(function (AccessToken $token) {
            $token->updateQuietly([
                'valid_until' => $token->created_at->addSeconds($token->expires_in),
            ]);
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, class-string|string>
     */
    protected function casts(): array
    {
        return [
            'valid_until' => 'datetime',
        ];
    }

    /**
     * Redem the token credentials so (serialize).
     */
    public function redeem(): array
    {
        return ['token' => $this->access_token, 'type' => $this->token_type];
    }

    /**
     * Determine if the current token is valid.
     */
    public function isValid(): bool
    {
        return $this->freshTimestamp()->greaterThan($this->valid_until);
    }

    /**
     * Determine if current token is expired.
     */
    public function isExpire(): bool
    {
        return $this->freshTimestamp()->lessThan($this->valid_until);
    }

    /**
     * Scope a query to only include valid tokens.
     */
    protected function scopeValid(Builder $query): void
    {
        $query->whereFuture('valid_until');
    }

    /**
     * Scope a query to only include expire tokens.
     */
    protected function scopeExpire(Builder $query): void
    {
        $query->wherePast('valid_until');
    }
}
