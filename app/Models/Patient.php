<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    /** @use HasFactory<\Database\Factories\PatientFactory> */
    use HasFactory,
        SoftDeletes,
        Traits\Attribute\PatientAttribute,
        Traits\Method\PatientMethod,
        Traits\Relationship\PatientRelationship,
        Traits\Scope\PatientScope;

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
    protected $table = 'patients';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'doctor_id',
        'checkup_date',
        'first_name',
        'last_name',
        'name', // --> updating via caster
        'age',
        'gender',
        'date_of_birth',
        'address',
        'phone',
        'email',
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
