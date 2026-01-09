<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum;

final class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory,
        Notifiable,
        // Sanctum\HasApiTokens,
        SoftDeletes,
        Traits\Attribute\UserAttribute,
        Traits\Method\UserMethod,
        Traits\Relationship\UserRelationship,
        Traits\Scope\UserScope;

    /**
     * Type is ADMIN.
     *
     * @var string
     */
    public const TYPE_ADMIN = 'admin';

    /**
     * Type is DOCTOR.
     *
     * @var string
     */
    public const TYPE_DOCTOR = 'doctor';

    /**
     * Type is PHARMACIST
     *
     * @var string
     */
    public const TYPE_PHARMACIST = 'pharmacist';

    /**
     * Type is PATIENT
     *
     * @var string
     */
    public const TYPE_PATIENT = 'patient';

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
    protected $table = 'users';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'type',
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The relationships that should always be loaded.
     *
     * @var list<string>
     */
    protected $with = [];
}
