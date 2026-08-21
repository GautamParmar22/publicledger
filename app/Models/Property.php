<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    protected $fillable = [
        'declaration_id',
        'person_id',
        'property_type',
        'ownership_type',
        'description',
        'address',
        'village',
        'city',
        'district',
        'state_id',
        'area',
        'area_unit',
        'acquisition_date',
        'acquisition_method',
        'purchase_price',
        'declared_value',
        'annual_income',
        'encumbrance',
        'source_document_id',
        'metadata'
    ];

    protected $casts = [
        'area' => 'decimal:4',
        'purchase_price' => 'decimal:2',
        'declared_value' => 'decimal:2',
        'annual_income' => 'decimal:2',
        'acquisition_date' => 'date',
        'metadata' => 'array'
    ];

    /**
     * Get the declaration containing the property.
     */
    public function declaration()
    {
        // GP - 21-08-2026 code comment - Property declaration relationship
        return $this->belongsTo(Declaration::class);
    }

    /**
     * Get the person owning the property.
     */
    public function person()
    {
        // GP - 21-08-2026 code comment - Property person relationship
        return $this->belongsTo(Person::class);
    }

    /**
     * Get the state associated with the property location.
     */
    public function state()
    {
        // GP - 21-08-2026 code comment - Property state relationship
        return $this->belongsTo(State::class);
    }

    /**
     * Get the source document verifying the property.
     */
    public function document()
    {
        // GP - 21-08-2026 code comment - Property document relationship
        return $this->belongsTo(SourceDocument::class, 'source_document_id');
    }
}
