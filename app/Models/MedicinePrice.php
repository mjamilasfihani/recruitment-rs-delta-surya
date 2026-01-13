<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicinePrice extends Model
{
    use Traits\Attribute\MedicinePriceAttribute,
        Traits\Method\MedicinePriceMethod,
        Traits\Relationship\MedicinePriceRelationship,
        Traits\Scope\MedicinePriceScope;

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
    protected $table = 'medicine_prices';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'id',
        'medicine_id',
        'unit_price',
        'start_date', // --> updating via caster
        'start_date_value',
        'start_date_formatted',
        'end_date', // --> updating via caster
        'end_date_value',
        'end_date_formatted',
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
     * Get the value indicating whether the IDs are incrementing.
     *
     * @return bool
     */
    public function getIncrementing()
    {
        return false;
    }

    /**
     * Get the auto-incrementing key type.
     *
     * @return string
     */
    public function getKeyType()
    {
        return 'string';
    }
}
