<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PatientVitality extends Model
{
    use Traits\Attribute\PatientVitalityAttribute,
        Traits\Method\PatientVitalityMethod,
        Traits\Relationship\PatientVitalityRelationship,
        Traits\Scope\PatientVitalityScope;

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
    protected $table = 'patient_vitalities';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'temperature',
        'blood_preassure', // --> updating via caster
        'blood_preassure_systole',
        'blood_preassure_diastole',
        'heart_rate',
        'respiration_rate',
        'body_count', // --> updating via caster
        'body_count_height',
        'body_count_weight',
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
