<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use Traits\Attribute\InvoiceAttribute,
        Traits\Method\InvoiceMethod,
        Traits\Relationship\InvoiceRelationship,
        Traits\Scope\InvoiceScope;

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
    protected $table = 'invoices';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'patient_id',
        'is_archived',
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
