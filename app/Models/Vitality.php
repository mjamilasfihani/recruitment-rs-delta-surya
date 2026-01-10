<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vitality extends Model
{
    use Traits\Attribute\VitalityAttribute,
        Traits\Method\VitalityMethod,
        Traits\Relationship\VitalityRelationship,
        Traits\Scope\VitalityScope;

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
    protected $table = 'vitalities';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'checkup_date',
        'temperature',
        'blood_preasure', // --> updating via caster
        'blood_preasure_systole',
        'blood_preasure_diastole',
        'heart_rate',
        'respiration_rate',
        'body_count', // --> updating via caster
        'body_count_weight',
        'body_count_height',
        'notes',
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
